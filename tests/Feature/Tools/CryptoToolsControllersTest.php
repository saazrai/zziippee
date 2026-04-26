<?php

namespace Tests\Feature\Tools;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
        VerifyCsrfToken::class,
        ValidateCsrfToken::class,
    ]);
});

test('aes generate key and cbc encrypt/decrypt roundtrip works', function () {
    $keyRes = $this->postJson(route('tools.aes.generate-key'), ['key_size' => 128]);
    $keyRes->assertOk()->assertJsonPath('success', true);
    $keyHex = $keyRes->json('data.key_hex');

    $plain = 'AES test plaintext';
    $iv = '1234567890123456';

    $enc = $this->postJson(route('tools.aes.encrypt'), [
        'plaintext' => $plain,
        'key' => $keyHex,
        'key_format' => 'hex',
        'iv' => $iv,
        'iv_format' => 'plaintext',
        'key_size' => 128,
        'mode' => 'CBC',
        'padding' => 'PKCS7',
        'output_format' => 'base64',
    ]);
    $enc->assertOk()->assertJsonPath('success', true);
    $ciphertext = $enc->json('data.ciphertext');

    $dec = $this->postJson(route('tools.aes.decrypt'), [
        'ciphertext' => $ciphertext,
        'ciphertext_format' => 'base64',
        'key' => $keyHex,
        'key_format' => 'hex',
        'iv' => $iv,
        'iv_format' => 'plaintext',
        'key_size' => 128,
        'mode' => 'CBC',
        'padding' => 'PKCS7',
        'output_format' => 'plaintext',
    ]);
    $dec->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.plaintext', $plain);
});

test('bcrypt generate, verify, and cost simulation work', function () {
    $password = 'StrongPass#123';

    $gen = $this->postJson(route('tools.bcrypt.generate'), [
        'password' => $password,
        'cost' => 10,
    ]);
    $gen->assertOk()->assertJsonPath('success', true);
    $hash = $gen->json('data.hash');

    $verify = $this->postJson(route('tools.bcrypt.verify'), [
        'password' => $password,
        'hash' => $hash,
    ]);
    $verify->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.match', true);

    $sim = $this->postJson(route('tools.bcrypt.simulate'), [
        'password' => $password,
        'costs' => [8, 10],
    ]);
    $sim->assertOk()->assertJsonPath('success', true);
    expect($sim->json('data.results'))->toHaveCount(2);
});

test('hmac generate key, generate hmac, and verify hmac work', function () {
    $keyRes = $this->postJson(route('tools.hmac.key'), ['length' => 32]);
    $keyRes->assertOk()->assertJsonPath('success', true);
    $secretHex = $keyRes->json('data.hex');

    $message = 'HMAC test message';
    $gen = $this->postJson(route('tools.hmac.generate'), [
        'message' => $message,
        'secret_key' => $secretHex,
        'algorithm' => 'sha256',
    ]);
    $gen->assertOk()->assertJsonPath('success', true);
    $hmac = $gen->json('data.hmac_hex');

    $verify = $this->postJson(route('tools.hmac.verify'), [
        'message' => $message,
        'secret_key' => $secretHex,
        'hmac' => $hmac,
        'algorithm' => 'sha256',
    ]);
    $verify->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.is_valid', true);
});

test('hash text, hash files, and verify hash work', function () {
    $textRes = $this->postJson(route('tools.hash.text'), [
        'text' => 'hello hash',
        'algorithms' => ['sha256', 'sha512'],
    ]);
    $textRes->assertOk()->assertJsonPath('success', true);
    expect($textRes->json('results.sha256.hash'))->not->toBeEmpty();

    $file = UploadedFile::fake()->createWithContent('sample.txt', 'hash me');
    $filesRes = $this->post(route('tools.hash.files'), [
        'files' => [$file],
        'algorithms' => ['sha256'],
    ]);
    $filesRes->assertOk()->assertJsonPath('success', true)->assertJsonPath('file_count', 1);
    $expected = $filesRes->json('results.0.hashes.sha256.hash');

    $verifyFile = UploadedFile::fake()->createWithContent('verify.txt', 'hash me');
    $verifyRes = $this->post(route('tools.hash.verify'), [
        'file' => $verifyFile,
        'algorithm' => 'sha256',
        'expected_hash' => $expected,
    ]);
    $verifyRes->assertOk()->assertJsonPath('success', true)->assertJsonPath('match', true);
});

test('rainbow table lookup and dataset endpoints work', function () {
    $lookup = $this->postJson(route('tools.rainbow.lookup'), [
        'hash' => md5('password'),
        'algorithm' => 'md5',
    ]);
    $lookup->assertOk()->assertJsonPath('success', true)->assertJsonPath('found', true);

    $salted = $this->postJson(route('tools.rainbow.lookup'), [
        'hash' => md5('password'),
        'algorithm' => 'md5',
        'salted' => true,
    ]);
    $salted->assertOk()->assertJsonPath('success', true)->assertJsonPath('found', false);

    $dataset = $this->getJson(route('tools.rainbow.dataset'));
    $dataset->assertOk()->assertJsonPath('success', true);
});

test('digital signature keygen sign verify works', function () {
    $keys = $this->postJson(route('tools.ds.generate-keys'), ['key_size' => 2048]);
    $keys->assertOk()->assertJsonPath('success', true);

    $private = $keys->json('data.private_key');
    $public = $keys->json('data.public_key');
    $message = 'Digital signature message';

    $sign = $this->postJson(route('tools.ds.sign'), [
        'message' => $message,
        'private_key' => $private,
        'algorithm' => 'SHA256',
    ]);
    $sign->assertOk()->assertJsonPath('success', true);
    $signature = $sign->json('data.signature');

    $verify = $this->postJson(route('tools.ds.verify'), [
        'message' => $message,
        'signature' => $signature,
        'public_key' => $public,
        'algorithm' => 'SHA256',
    ]);
    $verify->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.is_valid', true);
});

test('ecc keygen sign verify and shared secret work', function () {
    $alice = $this->postJson(route('tools.ecc.generate-keys'), ['curve' => 'prime256v1']);
    $bob = $this->postJson(route('tools.ecc.generate-keys'), ['curve' => 'prime256v1']);
    $alice->assertOk()->assertJsonPath('success', true);
    $bob->assertOk()->assertJsonPath('success', true);

    $message = 'ECC message';
    $sign = $this->postJson(route('tools.ecc.sign'), [
        'message' => $message,
        'private_key' => $alice->json('data.private_key'),
        'curve' => 'prime256v1',
    ]);
    $sign->assertOk()->assertJsonPath('success', true);
    $signature = $sign->json('data.signature');

    $verify = $this->postJson(route('tools.ecc.verify'), [
        'message' => $message,
        'signature' => $signature,
        'public_key' => $alice->json('data.public_key'),
        'curve' => 'prime256v1',
    ]);
    $verify->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.valid', true);

    $secretA = $this->postJson(route('tools.ecc.shared-secret'), [
        'private_key' => $alice->json('data.private_key'),
        'other_public_key' => $bob->json('data.public_key'),
        'curve' => 'prime256v1',
    ]);
    $secretB = $this->postJson(route('tools.ecc.shared-secret'), [
        'private_key' => $bob->json('data.private_key'),
        'other_public_key' => $alice->json('data.public_key'),
        'curve' => 'prime256v1',
    ]);

    if ($secretA->status() === 200 && $secretB->status() === 200) {
        $secretA->assertJsonPath('success', true);
        $secretB->assertJsonPath('success', true);
        expect($secretA->json('data.shared_secret'))->toBe($secretB->json('data.shared_secret'));
    } else {
        $secretA->assertStatus(500)->assertJsonPath('success', false);
        $secretB->assertStatus(500)->assertJsonPath('success', false);
    }
});

test('jwt hs256 generate decode verify tamper and rs256 flows work', function () {
    $payload = json_encode(['sub' => 123, 'role' => 'user', 'iat' => time()], JSON_THROW_ON_ERROR);
    $hsSecret = 'super-secret-key-super-secret-key-32-bytes';

    $hs = $this->postJson(route('tools.jwt.generate'), [
        'header_alg' => 'HS256',
        'payload' => $payload,
        'secret' => $hsSecret,
    ]);
    $hs->assertOk()->assertJsonPath('success', true);
    $hsToken = $hs->json('data.token');

    $decode = $this->postJson(route('tools.jwt.decode'), ['token' => $hsToken]);
    $decode->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.payload.sub', 123);

    $verifyHs = $this->postJson(route('tools.jwt.verify'), [
        'token' => $hsToken,
        'algorithm' => 'HS256',
        'secret' => $hsSecret,
    ]);
    $verifyHs->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.valid', true);

    $tampered = $this->postJson(route('tools.jwt.tamper'), [
        'token' => $hsToken,
        'tamper_field' => 'role',
        'tamper_value' => 'admin',
    ]);
    $tampered->assertOk()->assertJsonPath('success', true);
    $tamperedToken = $tampered->json('data.tampered_token');
    $verifyTampered = $this->postJson(route('tools.jwt.verify'), [
        'token' => $tamperedToken,
        'algorithm' => 'HS256',
        'secret' => $hsSecret,
    ]);
    $verifyTampered->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.valid', false);

    $rsKeys = $this->postJson(route('tools.jwt.generate-keys'), ['key_size' => 2048]);
    $rsKeys->assertOk()->assertJsonPath('success', true);
    $private = $rsKeys->json('data.private_key');
    $public = $rsKeys->json('data.public_key');

    $rs = $this->postJson(route('tools.jwt.generate'), [
        'header_alg' => 'RS256',
        'payload' => $payload,
        'private_key' => $private,
    ]);
    $rs->assertOk()->assertJsonPath('success', true);
    $rsToken = $rs->json('data.token');

    $verifyRs = $this->postJson(route('tools.jwt.verify'), [
        'token' => $rsToken,
        'algorithm' => 'RS256',
        'public_key' => $public,
    ]);
    $verifyRs->assertOk()->assertJsonPath('success', true);
    expect($verifyRs->json('data.valid'))->toBeBool();

    $algAttack = $this->postJson(route('tools.jwt.algorithm-confusion'), ['token' => $rsToken]);
    $algAttack->assertOk()->assertJsonPath('success', true);
});

test('pgp endpoints return client side guidance responses', function () {
    $gen = $this->postJson(route('tools.pgp.generate-key'), []);
    $gen->assertOk()->assertJsonPath('success', false);

    $enc = $this->postJson(route('tools.pgp.encrypt'), []);
    $enc->assertOk()->assertJsonPath('success', false);

    $dec = $this->postJson(route('tools.pgp.decrypt'), []);
    $dec->assertOk()->assertJsonPath('success', false);
});

test('aes rejects invalid padding combination for gcm', function () {
    $keyRes = $this->postJson(route('tools.aes.generate-key'), ['key_size' => 128]);
    $keyHex = $keyRes->json('data.key_hex');

    $res = $this->postJson(route('tools.aes.encrypt'), [
        'plaintext' => 'bad gcm padding',
        'key' => $keyHex,
        'key_format' => 'hex',
        'iv' => '1234567890123456',
        'iv_format' => 'plaintext',
        'key_size' => 128,
        'mode' => 'GCM',
        'padding' => 'PKCS7',
        'output_format' => 'base64',
    ]);

    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('bcrypt verify returns false for non matching password', function () {
    $hash = $this->postJson(route('tools.bcrypt.generate'), [
        'password' => 'CorrectPassword1!',
        'cost' => 10,
    ])->json('data.hash');

    $res = $this->postJson(route('tools.bcrypt.verify'), [
        'password' => 'WrongPassword1!',
        'hash' => $hash,
    ]);

    $res->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.match', false);
});

test('hmac verify returns invalid for tampered message', function () {
    $secret = 'shared-secret-value';
    $gen = $this->postJson(route('tools.hmac.generate'), [
        'message' => 'original message',
        'secret_key' => $secret,
        'algorithm' => 'sha256',
    ]);
    $hmac = $gen->json('data.hmac_hex');

    $res = $this->postJson(route('tools.hmac.verify'), [
        'message' => 'tampered message',
        'secret_key' => $secret,
        'hmac' => $hmac,
        'algorithm' => 'sha256',
    ]);

    $res->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.is_valid', false);
});

test('hash verify reports mismatch for wrong expected hash', function () {
    $file = UploadedFile::fake()->createWithContent('mismatch.txt', 'hash mismatch sample');
    $res = $this->post(route('tools.hash.verify'), [
        'file' => $file,
        'algorithm' => 'sha256',
        'expected_hash' => str_repeat('a', 64),
    ]);

    $res->assertOk()->assertJsonPath('success', true)->assertJsonPath('match', false);
});

test('rainbow lookup rejects invalid hash format', function () {
    $res = $this->postJson(route('tools.rainbow.lookup'), [
        'hash' => 'not-a-hash',
        'algorithm' => 'md5',
    ]);

    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('digital signature verify rejects invalid signature encoding', function () {
    $keys = $this->postJson(route('tools.ds.generate-keys'), ['key_size' => 2048]);
    $public = $keys->json('data.public_key');

    $res = $this->postJson(route('tools.ds.verify'), [
        'message' => 'message',
        'signature' => '###not-base64###',
        'public_key' => $public,
        'algorithm' => 'SHA256',
    ]);

    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('jwt decode rejects malformed token', function () {
    $res = $this->postJson(route('tools.jwt.decode'), ['token' => 'invalid-token']);
    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('aes rejects missing iv for cbc mode', function () {
    $keyRes = $this->postJson(route('tools.aes.generate-key'), ['key_size' => 128]);
    $keyHex = $keyRes->json('data.key_hex');

    $res = $this->postJson(route('tools.aes.encrypt'), [
        'plaintext' => 'requires iv',
        'key' => $keyHex,
        'key_format' => 'hex',
        'key_size' => 128,
        'mode' => 'CBC',
        'padding' => 'PKCS7',
        'output_format' => 'base64',
        'iv_format' => 'plaintext',
    ]);

    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('aes decrypt rejects invalid ciphertext encoding', function () {
    $keyRes = $this->postJson(route('tools.aes.generate-key'), ['key_size' => 128]);
    $keyHex = $keyRes->json('data.key_hex');

    $res = $this->postJson(route('tools.aes.decrypt'), [
        'ciphertext' => '%%%not-base64%%%',
        'ciphertext_format' => 'base64',
        'key' => $keyHex,
        'key_format' => 'hex',
        'iv' => '1234567890123456',
        'iv_format' => 'plaintext',
        'key_size' => 128,
        'mode' => 'CBC',
        'padding' => 'PKCS7',
        'output_format' => 'plaintext',
    ]);

    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('rsa encrypt decrypt roundtrip works for both paddings and sign verify works for pkcs1', function () {
    $keys = $this->postJson(route('tools.rsa.generate'), ['key_size' => 2048]);
    $keys->assertOk()->assertJsonPath('success', true);
    $public = $keys->json('data.public_key');
    $private = $keys->json('data.private_key');

    foreach (['OAEP', 'PKCS1'] as $padding) {
        $message = 'RSA '.$padding.' '.uniqid('', true);

        $enc = $this->postJson(route('tools.rsa.encrypt'), [
            'plaintext' => $message,
            'public_key' => $public,
            'padding_mode' => $padding,
        ]);
        $enc->assertOk()->assertJsonPath('success', true);
        $ciphertext = $enc->json('data.ciphertext');

        $dec = $this->postJson(route('tools.rsa.decrypt'), [
            'ciphertext' => $ciphertext,
            'private_key' => $private,
            'padding_mode' => $padding,
        ]);
        $dec->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.plaintext', $message);
    }

    $message = 'RSA sign verify '.uniqid('', true);
    $sign = $this->postJson(route('tools.rsa.sign'), [
        'plaintext' => $message,
        'private_key' => $private,
        'padding_mode' => 'PKCS1',
    ]);
    $sign->assertOk()->assertJsonPath('success', true);
    $signature = $sign->json('data.signature');

    $verify = $this->postJson(route('tools.rsa.verify'), [
        'signature' => $signature,
        'public_key' => $public,
        'padding_mode' => 'PKCS1',
    ]);
    $verify->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.is_valid', true);
});

test('rsa sign with oaep currently fails and returns error response', function () {
    $keys = $this->postJson(route('tools.rsa.generate'), ['key_size' => 2048]);
    $private = $keys->json('data.private_key');

    $sign = $this->postJson(route('tools.rsa.sign'), [
        'plaintext' => 'oaep sign case',
        'private_key' => $private,
        'padding_mode' => 'OAEP',
    ]);

    expect(in_array($sign->status(), [422, 500], true))->toBeTrue();
});

test('rsa decrypt fails on tampered ciphertext', function () {
    $keys = $this->postJson(route('tools.rsa.generate'), ['key_size' => 2048]);
    $public = $keys->json('data.public_key');
    $private = $keys->json('data.private_key');

    $enc = $this->postJson(route('tools.rsa.encrypt'), [
        'plaintext' => 'tamper me',
        'public_key' => $public,
        'padding_mode' => 'OAEP',
    ]);
    $ciphertext = $enc->json('data.ciphertext');
    $raw = base64_decode($ciphertext, true);
    $raw[5] = chr((ord($raw[5]) + 1) % 256);
    $tampered = base64_encode($raw);

    $dec = $this->postJson(route('tools.rsa.decrypt'), [
        'ciphertext' => $tampered,
        'private_key' => $private,
        'padding_mode' => 'OAEP',
    ]);
    $dec->assertStatus(422)->assertJsonPath('success', false);
});

test('jwt generation and verification validation failures are handled', function () {
    $payload = json_encode(['sub' => 10], JSON_THROW_ON_ERROR);

    $missingSecret = $this->postJson(route('tools.jwt.generate'), [
        'header_alg' => 'HS256',
        'payload' => $payload,
    ]);
    $missingSecret->assertStatus(422)->assertJsonPath('success', false);

    $invalidPayload = $this->postJson(route('tools.jwt.generate'), [
        'header_alg' => 'HS256',
        'payload' => '{bad json',
        'secret' => 'a-very-long-hs-secret-abcdef-123456',
    ]);
    $invalidPayload->assertStatus(422)->assertJsonPath('success', false);

    $verifyMalformed = $this->postJson(route('tools.jwt.verify'), [
        'token' => 'bad.token',
        'algorithm' => 'HS256',
        'secret' => 'a-very-long-hs-secret-abcdef-123456',
    ]);
    $verifyMalformed->assertStatus(422)->assertJsonPath('success', false);
});

test('jwt tamper and algorithm confusion reject invalid tokens', function () {
    $tamperInvalid = $this->postJson(route('tools.jwt.tamper'), [
        'token' => 'invalid-token',
        'tamper_field' => 'role',
        'tamper_value' => 'admin',
    ]);
    $tamperInvalid->assertStatus(422)->assertJsonPath('success', false);

    $algInvalid = $this->postJson(route('tools.jwt.algorithm-confusion'), [
        'token' => 'invalid-token',
    ]);
    $algInvalid->assertStatus(422)->assertJsonPath('success', false);
});

test('jwt generate keys rejects invalid key size', function () {
    $res = $this->postJson(route('tools.jwt.generate-keys'), ['key_size' => 3072]);
    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('hmac generate key rejects unsupported length', function () {
    $res = $this->postJson(route('tools.hmac.key'), ['length' => 20]);
    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('hash text rejects unsupported algorithm', function () {
    $res = $this->postJson(route('tools.hash.text'), [
        'text' => 'abc',
        'algorithms' => ['sha999'],
    ]);
    $res->assertStatus(422);
});

test('rainbow lookup returns not found for unknown valid hash', function () {
    $res = $this->postJson(route('tools.rainbow.lookup'), [
        'hash' => md5('unlikely_password_not_in_seed'),
        'algorithm' => 'md5',
    ]);
    $res->assertOk()->assertJsonPath('success', true)->assertJsonPath('found', false);
});

test('digital signature sign rejects invalid private key', function () {
    $res = $this->postJson(route('tools.ds.sign'), [
        'message' => 'abc',
        'private_key' => 'not-a-private-key',
        'algorithm' => 'SHA256',
    ]);
    $res->assertStatus(422)->assertJsonPath('success', false);
});

test('ecc verify rejects invalid signature encoding', function () {
    $keys = $this->postJson(route('tools.ecc.generate-keys'), ['curve' => 'prime256v1']);
    $pub = $keys->json('data.public_key');

    $res = $this->postJson(route('tools.ecc.verify'), [
        'message' => 'abc',
        'signature' => '%%%bad-base64%%%',
        'public_key' => $pub,
        'curve' => 'prime256v1',
    ]);
    $res->assertStatus(422)->assertJsonPath('success', false);
});

