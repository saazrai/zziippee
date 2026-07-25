<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import InputLabel from '@/components/InputLabel.vue';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import TextInput from '@/components/TextInput.vue';
import { useCountries } from '@/composables/useCountries';
import Layout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { route } from 'ziggy-js';

defineOptions({
    layout: Layout,
});

const step = ref(1); // 1: Email + Consent, 2: Email verification, 3: Name + Password
const formStartTime = ref(Math.floor(Date.now() / 1000)); // Track when form was loaded

// Step 1: Email and consent
const emailForm = useForm({
    email: '',
    consent: false,
    _form_start_time: formStartTime.value,
});

// Step 2: Verification code
const verificationForm = useForm({
    verification_code: '',
    _form_start_time: formStartTime.value,
});

// Step 3: Complete registration
const { COUNTRY_CODES, displayName } = useCountries();

const registrationForm = useForm({
    name: '',
    password: '',
    password_confirmation: '',
    country_code: '',
    _form_start_time: formStartTime.value,
});

const submitEmail = () => {
    if (!emailForm.consent) {
        emailForm.setError('consent', 'You must agree to the Privacy Policy and Terms of Service.');
        return;
    }

    emailForm.post(route('email.send.verification'), {
        onSuccess: () => {
            // Move to verification step
            step.value = 2;
        },
    });
};

const verifyEmail = () => {
    // Include email from step 1
    verificationForm
        .transform((data) => ({
            ...data,
            email: emailForm.email,
        }))
        .post(route('email.verify.code'), {
            onSuccess: () => {
                // Move to final registration step
                step.value = 3;
            },
        });
};

const completeRegistration = () => {
    // Include email from step 1 and country_code
    registrationForm
        .transform((data) => ({
            ...data,
            email: emailForm.email,
            consent: emailForm.consent,
            country_code: data.country_code || null,
        }))
        .post(route('register'), {
            onSuccess: () => {
                // Registration complete - redirect handled by backend
            },
            onFinish: () => registrationForm.reset('password', 'password_confirmation', 'country_code'),
        });
};

const resendCode = () => {
    // For step 2, we need to send email in the request since we're not authenticated
    emailForm
        .transform((data) => ({
            email: data.email,
        }))
        .post(route('email.verification.resend'), {
            preserveScroll: true,
        });
};

const registerWithGoogle = () => {
    window.location.href = route('auth.social.redirect', { provider: 'google' });
};

const goBackToStep = (targetStep) => {
    step.value = targetStep;
};
</script>

<template>
    <Head title="Register" />

    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-lg dark:bg-gray-800">
            <!-- Step Indicator -->
            <div class="mb-6 flex justify-center">
                <div class="flex items-center space-x-4">
                    <div
                        :class="[
                            'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                            step >= 1 ? 'bg-brand-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-600 dark:text-gray-300',
                        ]"
                    >
                        1
                    </div>
                    <div :class="['h-1 w-8', step >= 2 ? 'bg-brand-600' : 'bg-gray-200 dark:bg-gray-600']"></div>
                    <div
                        :class="[
                            'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                            step >= 2 ? 'bg-brand-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-600 dark:text-gray-300',
                        ]"
                    >
                        2
                    </div>
                    <div :class="['h-1 w-8', step >= 3 ? 'bg-brand-600' : 'bg-gray-200 dark:bg-gray-600']"></div>
                    <div
                        :class="[
                            'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                            step >= 3 ? 'bg-brand-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-600 dark:text-gray-300',
                        ]"
                    >
                        3
                    </div>
                </div>
            </div>

            <!-- Step 1: Email + Consent -->
            <div v-if="step === 1">
                <h2 class="text-center text-2xl font-bold text-gray-900 dark:text-white">Create an Account</h2>
                <p class="mb-6 text-center text-sm text-gray-500 dark:text-gray-400">Enter your email to get started</p>

                <!-- Google Registration Button -->
                <div class="mb-6">
                    <button
                        type="button"
                        @click="registerWithGoogle"
                        class="inline-flex w-full items-center justify-center gap-3 rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 shadow-xs transition-colors duration-200 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                    >
                        <svg width="20" height="20" viewBox="0 0 24 24">
                            <path
                                fill="#4285F4"
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                            />
                            <path
                                fill="#34A853"
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                            />
                            <path
                                fill="#FBBC05"
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                            />
                            <path
                                fill="#EA4335"
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                            />
                        </svg>
                        Continue with Google
                    </button>
                </div>

                <!-- Divider -->
                <div class="relative mb-6">
                    <div class="absolute inset-0 flex items-center">
                        <span class="w-full border-t border-gray-300 dark:border-gray-600" />
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-gray-500 dark:bg-gray-800 dark:text-gray-400">Or continue with email</span>
                    </div>
                </div>

                <form @submit.prevent="submitEmail">
                    <div class="mb-4">
                        <InputLabel for="email" value="Email" />
                        <TextInput
                            id="email"
                            type="email"
                            class="mt-1 block w-full"
                            v-model="emailForm.email"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                        />
                        <InputError class="mt-2" :message="emailForm.errors.email" />
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" v-model="emailForm.consent" required />
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">
                                I agree to the
                                <a href="/privacy" target="_blank" class="text-blue-600 underline dark:text-blue-400">Privacy Policy</a>
                                and
                                <a href="/terms" target="_blank" class="text-blue-600 underline dark:text-blue-400">Terms of Service</a>
                            </span>
                        </label>
                        <InputError class="mt-2" :message="emailForm.errors.consent" />
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-medium text-white shadow-xs transition-colors duration-200 hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-brand-500 dark:hover:bg-brand-600"
                        :class="{ 'opacity-50': emailForm.processing }"
                        :disabled="emailForm.processing"
                    >
                        <svg
                            v-if="emailForm.processing"
                            class="mr-3 -ml-1 h-4 w-4 animate-spin text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        {{ emailForm.processing ? 'Processing...' : 'Continue' }}
                    </button>
                </form>
            </div>

            <!-- Step 2: Email Verification -->
            <div v-else-if="step === 2">
                <h2 class="text-center text-2xl font-bold text-gray-900 dark:text-white">Verify Your Email</h2>
                <p class="mb-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    We've sent a 4-digit verification code to <strong>{{ emailForm.email }}</strong>
                </p>

                <form @submit.prevent="verifyEmail">
                    <div class="mb-6">
                        <InputLabel for="verification_code" value="Verification Code" />
                        <TextInput
                            id="verification_code"
                            type="text"
                            class="mt-1 block w-full text-center text-2xl tracking-widest"
                            v-model="verificationForm.verification_code"
                            required
                            autofocus
                            maxlength="4"
                            placeholder="0000"
                        />
                        <InputError class="mt-2" :message="verificationForm.errors.verification_code" />
                    </div>

                    <button
                        type="submit"
                        class="mb-4 inline-flex w-full items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-medium text-white shadow-xs transition-colors duration-200 hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-brand-500 dark:hover:bg-brand-600"
                        :class="{ 'opacity-50': verificationForm.processing }"
                        :disabled="verificationForm.processing"
                    >
                        <svg
                            v-if="verificationForm.processing"
                            class="mr-3 -ml-1 h-4 w-4 animate-spin text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        {{ verificationForm.processing ? 'Verifying...' : 'Verify Email' }}
                    </button>

                    <button
                        type="button"
                        @click="resendCode"
                        class="mb-4 w-full text-sm text-blue-600 underline hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        Didn't receive the code? Resend
                    </button>

                    <button
                        type="button"
                        @click="goBackToStep(1)"
                        class="w-full text-sm text-gray-600 underline hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-300"
                    >
                        ← Change email address
                    </button>
                </form>
            </div>

            <!-- Step 3: Complete Registration -->
            <div v-else>
                <h2 class="text-center text-2xl font-bold text-gray-900 dark:text-white">Complete Your Account</h2>
                <p class="mb-6 text-center text-sm text-gray-500 dark:text-gray-400">Almost done! Create your password to finish setup</p>

                <form @submit.prevent="completeRegistration">
                    <div class="mb-4">
                        <InputLabel for="name" value="Full Name" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="registrationForm.name"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Your full name"
                        />
                        <InputError class="mt-2" :message="registrationForm.errors.name" />
                    </div>

                    <!-- Country Field -->
                    <div class="mb-4">
                        <InputLabel for="country_code" value="Country (optional)" />
                        <Select v-model="registrationForm.country_code">
                            <SelectTrigger id="country_code" class="mt-1 block w-full">
                                <SelectValue placeholder="Select a country" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="">Prefer not to say</SelectItem>
                                <template v-for="code in COUNTRY_CODES" :key="code">
                                    <SelectItem :value="code">{{ displayName(code) }}</SelectItem>
                                </template>
                            </SelectContent>
                        </Select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Leave blank to auto-detect your country from your IP address. You can change or clear this later in settings.
                        </p>
                        <InputError class="mt-2" :message="registrationForm.errors.country_code" />
                    </div>

                    <div class="mb-4">
                        <InputLabel for="password" value="Password" />
                        <TextInput
                            id="password"
                            type="password"
                            class="mt-1 block w-full"
                            v-model="registrationForm.password"
                            required
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2" :message="registrationForm.errors.password" />

                        <!-- Password Requirements -->
                        <div class="mt-3 rounded-lg bg-gray-50 p-3 text-sm dark:bg-gray-700">
                            <p class="mb-2 font-semibold text-gray-700 dark:text-gray-200">Password Requirements:</p>
                            <ul class="space-y-1 text-gray-600 dark:text-gray-300">
                                <li class="flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">•</span>
                                    <span>At least 12 characters long</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">•</span>
                                    <span>Must include at least 3 of the following:</span>
                                </li>
                                <li class="ml-4 flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">◦</span>
                                    <span>Uppercase letter (A-Z)</span>
                                </li>
                                <li class="ml-4 flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">◦</span>
                                    <span>Lowercase letter (a-z)</span>
                                </li>
                                <li class="ml-4 flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">◦</span>
                                    <span>Number (0-9)</span>
                                </li>
                                <li class="ml-4 flex items-start">
                                    <span class="mr-2 text-gray-400 dark:text-gray-500">◦</span>
                                    <span>Special character (!@#$%^&*)</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mb-6">
                        <InputLabel for="password_confirmation" value="Confirm Password" />
                        <TextInput
                            id="password_confirmation"
                            type="password"
                            class="mt-1 block w-full"
                            v-model="registrationForm.password_confirmation"
                            required
                            autocomplete="new-password"
                        />
                        <InputError class="mt-2" :message="registrationForm.errors.password_confirmation" />
                    </div>

                    <button
                        type="submit"
                        class="mb-4 inline-flex w-full items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-medium text-white shadow-xs transition-colors duration-200 hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-brand-500 dark:hover:bg-brand-600"
                        :class="{ 'opacity-50': registrationForm.processing }"
                        :disabled="registrationForm.processing"
                    >
                        <svg
                            v-if="registrationForm.processing"
                            class="mr-3 -ml-1 h-4 w-4 animate-spin text-white"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        {{ registrationForm.processing ? 'Creating Account...' : 'Create Account' }}
                    </button>

                    <button
                        type="button"
                        @click="goBackToStep(1)"
                        class="w-full text-sm text-gray-600 underline hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-300"
                    >
                        ← Change email address
                    </button>
                </form>
            </div>

            <!-- Already have an account -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Already have an account?
                    <Link :href="route('login')" class="text-blue-600 underline dark:text-blue-400"> Sign in </Link>
                </p>
            </div>
        </div>
    </div>
</template>
