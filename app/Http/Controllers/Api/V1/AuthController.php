<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApiRegisterUserRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use App\Services\UserRegistrationService;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use GuzzleHttp\Client;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\TransientToken;

class AuthController extends Controller
{
    public function __construct(
        protected UserRegistrationService $userRegistrationService
    ) {}

    /**
     * Register a new user. Requires prior email verification via the 3-step flow.
     */
    public function register(ApiRegisterUserRequest $request): JsonResponse
    {
        $user = $this->userRegistrationService->register($request->validated(), $request->ip());

        // Issue Sanctum token for the mobile device.
        $deviceName = $request->input('device_name', 'Mobile App');
        $tokenResult = $user->createToken($deviceName);

        return ApiResponse::created([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'privacy_consent_given' => $user->hasGivenPrivacyConsent(),
            ],
            'token' => $tokenResult->plainTextToken,
        ]);
    }

    /**
     * Authenticate with email + password and return a Sanctum bearer token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $user = Auth::user();

        // Issue a new Sanctum token for this mobile device/session.
        $deviceName = $request->input('device_name', 'Mobile App');
        $tokenResult = $user->createToken($deviceName);

        return ApiResponse::success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'privacy_consent_given' => $user->hasGivenPrivacyConsent(),
            ],
            'token' => $tokenResult->plainTextToken,
        ]);
    }

    /**
     * Verify a Google id_token from the native Sign-In SDK, find/create/link user, issue Sanctum token.
     */
    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => 'required|string',
            'device_name' => 'sometimes|string|max:255',
            'nonce' => 'sometimes|string', // ASVS V10.5.1
        ]);

        if (strlen(trim($validated['id_token'])) === 0) {
            return ApiResponse::validationErrors(['id_token' => ['The id token is required.']], 'Validation failed');
        }

        try {
            // ASVS V10.5.1: Pass nonce for validation
            $payload = $this->verifyGoogleIdToken($validated['id_token'], $validated['nonce'] ?? null);
        } catch (\UnexpectedValueException $e) {
            return ApiResponse::unprocessable('Invalid or tampered id token.');
        } catch (\RuntimeException $e) {
            // Google JWKS endpoint unreachable — degrade gracefully.
            return ApiResponse::serverError('Authentication service temporarily unavailable. Please try again.');
        }

        // Find or create user by Google sub (google_id).
        $user = User::where('google_id', $payload->sub)->first();

        if (! $user) {
            // Check if a user exists with this email — link the social account.
            $user = User::findByEmail($payload->email);
        }

        if ($user) {
            // Link google_id to existing account without touching email_verified_at.
            // Changing verification state here would let anyone with a Google account
            // for a given email bypass the email-verification gate on an existing
            // password-auth account.
            if (! $user->google_id) {
                $user->update([
                    'google_id' => $payload->sub,
                    'avatar' => $payload->picture ?? null,
                ]);
            }
        } else {
            // Create new user — Google has already verified the email.
            $user = User::create([
                'name' => $payload->name ?? 'User',
                'email' => $payload->email,
                'email_verified_at' => now(),
                'google_id' => $payload->sub,
                'avatar' => $payload->picture ?? null,
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        // Issue Sanctum token for the mobile device.
        $deviceName = $request->input('device_name', 'Mobile App');
        $tokenResult = $user->createToken($deviceName);

        return ApiResponse::success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'privacy_consent_given' => $user->hasGivenPrivacyConsent(),
            ],
            'token' => $tokenResult->plainTextToken,
        ]);
    }

    /**
     * Verify a Google-issued id_token against Google's public keys.
     *
     * @throws \UnexpectedValueException Token is invalid, tampered, expired, or wrong audience/issuer.
     * @throws \RuntimeException Google JWKS endpoint unreachable.
     */
    private function verifyGoogleIdToken(string $idToken, ?string $nonce = null): object
    {
        // Decode header (unverified) to get kid for key lookup.
        $header = json_decode(base64_decode(strtr(explode('.', $idToken)[0], '-_', '+/')), true);

        if (! is_array($header) || ! isset($header['kid'])) {
            throw new \UnexpectedValueException('Invalid token header.');
        }

        // ASVS V9.2.2: Prevent cross-JWT confusion by verifying the explicit typ header
        // or OIDC-specific claims. Google id_tokens always use typ=JWT.
        if (! isset($header['typ']) || strtoupper($header['typ']) !== 'JWT') {
            throw new \UnexpectedValueException('Invalid token type.');
        }

        // Fetch Google's public keys.
        $jwksUrl = 'https://www.googleapis.com/oauth2/v3/certs';
        $http = new Client(['timeout' => 5, 'connect_timeout' => 3]);

        try {
            $response = $http->get($jwksUrl);
            $body = (string) $response->getBody();
            $jwks = json_decode($body, true);
        } catch (\Throwable) {
            throw new \RuntimeException('Unable to reach Google authentication service.');
        }

        if (! is_array($jwks) || ! isset($jwks['keys'])) {
            throw new \UnexpectedValueException('Invalid JWKS response from Google.');
        }

        // Find the key matching the token's kid.
        $key = null;
        foreach ($jwks['keys'] as $k) {
            if (($k['kid'] ?? null) === $header['kid']) {
                $key = $k;
                break;
            }
        }

        if (! $key) {
            throw new \UnexpectedValueException('Token signed with unknown key.');
        }

        // Convert JWK to PEM.
        $pem = $this->jwkToPem($key);

        // Verify the token (signature + algorithm only — aud/iss checked manually below).
        JWT::$leeway = 1; // 1s clock skew tolerance.
        $verified = JWT::decode($idToken, new Key($pem, 'RS256'));

        // Validate issuer.
        $iss = $verified->iss ?? '';
        if (! in_array($iss, ['https://accounts.google.com', 'accounts.google.com'], true)) {
            throw new \UnexpectedValueException('Invalid token issuer.');
        }

        // Validate audience (must match our client ID).
        $expectedAudience = $this->googleAudience();
        if (is_array($expectedAudience)) {
            if (! in_array($verified->aud ?? '', $expectedAudience, true)) {
                throw new \UnexpectedValueException('Token audience does not match.');
            }
        } else {
            if (($verified->aud ?? '') !== $expectedAudience) {
                throw new \UnexpectedValueException('Token audience does not match.');
            }
        }

        // Google must have verified the email.
        if (! ($verified->email_verified ?? false)) {
            throw new \UnexpectedValueException('Google email not verified.');
        }

        // ASVS V10.5.1: Verify nonce to prevent replay attacks
        if ($nonce !== null && ($verified->nonce ?? '') !== $nonce) {
            throw new \UnexpectedValueException('Invalid token nonce.');
        }

        return $verified;
    }

    /**
     * Convert a JWK (RSA public key) to PEM format.
     *
     * @param  array<string, mixed>  $jwk
     */
    private function jwkToPem(array $jwk): string
    {
        $modulus = JWT::urlsafeB64Decode($jwk['n']);
        $exponent = JWT::urlsafeB64Decode($jwk['e']);

        // Build RSA public key components in ASN.1 DER format.
        $modulusBytes = $this->intToBytes($modulus);
        $exponentBytes = $this->intToBytes($exponent);

        $sequence = pack('Ca*a*', 0x30, $this->lengthPrefixed(strlen($modulusBytes) + strlen($exponentBytes) + 4),
            pack('Ca*a*', 0x02, $this->lengthPrefixed(strlen($modulusBytes)), $modulusBytes)
            .pack('Ca*a*', 0x02, $this->lengthPrefixed(strlen($exponentBytes)), $exponentBytes));

        // Wrap in RSA public key OID header.
        $oid = pack('H*', '300D06092A864886F70D0101010500'); // OID for rsaEncryption
        $fullCert = $oid.$this->lengthPrefixed(strlen($sequence)).$sequence;

        return "-----BEGIN PUBLIC KEY-----\n"
            .chunk_split(base64_encode($fullCert), 64, "\n")
            ."-----END PUBLIC KEY-----\n";
    }

    /**
     * Convert a byte string to an ASN.1 INTEGER (big-endian, minimal encoding).
     */
    private function intToBytes(string $bytes): string
    {
        // Strip leading zeros but keep at least one byte.
        $bytes = ltrim($bytes, "\x00");

        // Add leading zero if high bit is set (to keep it positive in ASN.1).
        if (ord($bytes[0]) & 0x80) {
            $bytes = "\x00".$bytes;
        }

        return $bytes;
    }

    /**
     * ASN.1 length encoding (short form for lengths < 128).
     */
    private function lengthPrefixed(int $length): string
    {
        if ($length < 0x80) {
            return chr($length);
        }

        // Long form — not expected for Google's keys but handle it.
        $bytes = '';
        while ($length > 0) {
            $bytes = chr($length & 0xFF).$bytes;
            $length >>= 8;
        }

        return chr(0x80 | strlen($bytes)).$bytes;
    }

    /**
     * Determine the Google audience (client ID(s)) to validate against.
     *
     * @return array<int, string>|string
     */
    private function googleAudience(): array|string
    {
        $audiences = config('services.google.audiences', []);

        if (! empty($audiences)) {
            return $audiences;
        }

        // Fallback to single client ID.
        return (string) config('services.google.client_id', 'localhost');
    }

    /**
     * Request a password reset link. Always delivers the token via email —
     * never in the API response — and always responds identically regardless
     * of whether the email exists, so submitting a known/guessed email alone
     * proves nothing about account existence or the reset token (ASVS 5.0
     * V6.4.3: the reset process must require proof of mailbox ownership, not
     * just knowledge of the email address).
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink($request->only('email'));

        return ApiResponse::success(null, 'If that email exists, a password reset link has been sent.');
    }

    /**
     * Reset the user's password using a token delivered by email from forgotPassword.
     * Uses the same Password broker as the web NewPasswordController.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reset_token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['reset_token'],
            ],
            function ($user) use ($validated) {
                $user->forceFill([
                    'password' => Hash::make($validated['password']),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PasswordReset) {
            return ApiResponse::success(null, 'Password has been reset successfully.');
        }

        throw ValidationException::withMessages([
            'reset_token' => [__($status)],
        ]);
    }

    /**
     * Send a 6-digit verification code to the user's email.
     */
    public function sendVerificationCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'consent' => 'required|accepted',
        ]);

        $email = $validated['email'];

        // Rate limit.
        $key = "email_verification_send_{$email}";
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => ["Too many verification attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        // Generate and store the code.
        // ASVS V11.5.1: Increase code entropy to 6 digits
        $code = (string) str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put("email_verification_code_{$email}", $code, now()->addMinutes(10));

        // Store temp registration data (mirrors EmailVerificationController).
        $tempDataKey = "temp_registration_data_{$email}";
        Cache::put($tempDataKey, [
            'email' => $email,
            'consent' => true,
            'created_at' => now(),
        ], now()->addMinutes(30));

        // Send the verification email.
        $this->sendVerificationCodeEmail($email, $code);

        RateLimiter::hit($key, 60);

        return ApiResponse::success(null, 'Verification code sent to your email.');
    }

    /**
     * Verify the 6-digit email verification code and mark the email as verified.
     */
    public function verifyCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|string|size:6',
        ]);

        $email = $validated['email'];
        $code = $validated['verification_code'];
        $cacheKey = "email_verification_code_{$email}";

        // Check if code exists and matches.
        $storedCode = Cache::get($cacheKey);

        if (! $storedCode || $storedCode !== $code) {
            throw ValidationException::withMessages([
                'verification_code' => ['The verification code is invalid or has expired.'],
            ]);
        }

        // Mark email as verified in temporary storage so register() can proceed.
        $tempDataKey = "temp_registration_data_{$email}";
        $tempData = Cache::get($tempDataKey);

        if (! $tempData) {
            throw ValidationException::withMessages([
                'email' => ['Email verification session has expired. Please start over.'],
            ]);
        }

        $tempData['email_verified'] = true;
        Cache::put($tempDataKey, $tempData, now()->addMinutes(30));

        // Clear the verification code.
        Cache::forget($cacheKey);

        return ApiResponse::success(null, 'Email verified successfully.');
    }

    /**
     * Return the authenticated user's profile data.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return ApiResponse::success([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => optional($user->email_verified_at)->toIso8601String(),
            'avatar' => $user->avatar,
            'google_id' => $user->google_id ? 'linked' : null,
            'privacy_consent_given' => $user->hasGivenPrivacyConsent(),
        ]);
    }

    /**
     * Revoke the current device's Sanctum token.
     */
    public function logout(Request $request): JsonResponse
    {
        // Revoke the current device's Sanctum token if it's a real DB-backed token.
        $token = $request->user()->currentAccessToken();

        if ($token && ! $token instanceof TransientToken) {
            $token->delete();
        }

        return ApiResponse::success(null, 'Logged out successfully.');
    }

    /**
     * Revoke all Sanctum tokens for the user (log out from every device).
     */
    public function logoutAll(Request $request): JsonResponse
    {
        // Delete all personal access tokens owned by this user.
        PersonalAccessToken::where('tokenable_type', get_class($request->user()))
            ->where('tokenable_id', $request->user()->getAuthIdentifier())
            ->delete();

        return ApiResponse::success(null, 'Logged out from all devices.');
    }

    /**
     * Update the user's password (authenticated — requires current_password).
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['password' => Hash::make($request->validated('password'))]);

        return ApiResponse::success(null, 'Password updated successfully.');
    }

    /**
     * List active devices (Sanctum tokens) for the current user.
     */
    public function devices(Request $request): JsonResponse
    {
        $tokens = PersonalAccessToken::where('tokenable_type', get_class($request->user()))
            ->where('tokenable_id', $request->user()->getAuthIdentifier())
            ->select('id', 'name', 'last_used_at')
            ->orderByDesc('last_used_at')
            ->get();

        return ApiResponse::success([
            'devices' => $tokens->map(fn ($t) => [
                'id' => (string) $t->id,
                'device_name' => $t->name,
                'last_used_at' => $t->last_used_at?->toIso8601String(),
            ]),
        ]);
    }

    /**
     * Revoke a specific device's token by token ID.
     */
    public function revokeDevice(Request $request, string $tokenId): JsonResponse
    {
        // Prevent revoking the current session's token.
        if ($tokenId === (string) $request->user()->currentAccessToken()?->id) {
            return ApiResponse::unprocessable('Cannot revoke your current session. Use logout instead.');
        }

        $token = PersonalAccessToken::where('id', $tokenId)
            ->where('tokenable_type', get_class($request->user()))
            ->where('tokenable_id', $request->user()->getAuthIdentifier())
            ->first();

        if (! $token) {
            return ApiResponse::unprocessable('Device not found.');
        }

        $token->delete();

        return ApiResponse::success(null, 'Device revoked successfully.');
    }

    /**
     * Update the user's profile (name and email). Resets email_verified_at if email changes.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            // ignore() value is the auth guard's own user id, not raw request input; Rule::unique always parameter-binds it, so no injection is possible.
            'email' => ['sometimes', 'required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($request->user()->id)], // nosemgrep: php.laravel.security.laravel-unsafe-validator.laravel-unsafe-validator
        ]);

        $user = $request->user();

        if (isset($validated['name'])) {
            $user->name = $validated['name'];
        }

        if (isset($validated['email'])) {
            $user->email_verified_at = null; // Reset verification on email change.
        }

        $user->fill($validated)->save();

        return ApiResponse::success([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => optional($user->email_verified_at)->toIso8601String(),
        ]);
    }

    /**
     * Change the user's email address. Validates current password and sends a verification code to the new email.
     */
    public function changeEmail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => 'required|string',
        ]);

        $user = $request->user();

        // Verify current password.
        if (! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['The provided password is incorrect.'],
            ]);
        }

        $newEmail = $validated['email'];

        // Update user's email and reset verification status.
        $user->email = $newEmail;
        $user->email_verified_at = null;
        $user->save();

        // Send a 6-digit verification code to the new email address.
        // ASVS V11.5.1: Increase code entropy to 6 digits
        $code = (string) str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        Cache::put("email_verification_code_{$newEmail}", $code, now()->addMinutes(10));

        // Store temp registration data so the code can be verified.
        $tempDataKey = "temp_registration_data_{$newEmail}";
        Cache::put($tempDataKey, [
            'email' => $newEmail,
            'consent' => true,
            'created_at' => now(),
        ], now()->addMinutes(30));

        $this->sendVerificationCodeEmail($newEmail, $code);

        return ApiResponse::success(null, 'A verification code has been sent to your new email address.');
    }

    /**
     * Send a 6-digit verification code email. Shared helper used by sendVerificationCode and changeEmail.
     */
    private function sendVerificationCodeEmail(string $email, string $code): void
    {
        try {
            Mail::send('emails.verification-code', [
                'user' => (object) ['email' => $email, 'name' => 'User'],
                'code' => $code,
            ], function ($message) use ($email) {
                $message->to($email)
                    ->subject('Verify Your Email - SaazAcademy');
            });
        } catch (\Exception $e) {
            // Log error but don't throw — the code is still stored in cache.
            Log::error('Failed to send verification email: '.$e->getMessage());
        }
    }
}
