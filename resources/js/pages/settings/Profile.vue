<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import { useCountries } from '@/composables/useCountries';
import MainLayout from '@/layouts/MainLayout.vue';
import SettingsLayout from '@/layouts/Settings/Layout.vue';
import { type User } from '@/types';

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
}

defineProps<Props>();

const page = usePage();
const user = page.props.auth.user as User;

// Using Tailwind dark mode classes instead of conditional rendering
const showDeleteAccount = ref(false);

const { COUNTRY_CODES, displayName } = useCountries();

const form = useForm({
    name: user.name,
    email: user.email,
    country_code: user.country_code ?? '',
});

const submit = () => {
    form.patch(route('settings.profile.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <MainLayout pageTitle="Account settings">
        <Head title="Profile settings" />

        <SettingsLayout>
            <!-- Edit Profile Section -->
            <div class="space-y-8">
                <div>
                    <form
                        @submit.prevent="submit"
                        class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="space-y-6 p-6 sm:p-8">
                            <!-- Name Field -->
                            <div class="space-y-2">
                                <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300"> Full Name </Label>
                                <Input
                                    id="name"
                                    class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/25 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder:text-gray-500"
                                    v-model="form.name"
                                    required
                                    autocomplete="name"
                                    placeholder="Enter your full name"
                                />
                                <InputError class="text-sm" :message="form.errors.name" />
                            </div>

                            <!-- Email Field -->
                            <div class="space-y-2">
                                <Label for="email" class="text-sm font-medium text-gray-700 dark:text-gray-300"> Email Address </Label>
                                <Input
                                    id="email"
                                    type="email"
                                    class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/25 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder:text-gray-500"
                                    v-model="form.email"
                                    required
                                    autocomplete="username"
                                    placeholder="Enter your email address"
                                />
                                <InputError class="text-sm" :message="form.errors.email" />
                            </div>

                            <!-- Country Field -->
                            <div class="space-y-2">
                                <Label for="country_code" class="text-sm font-medium text-gray-700 dark:text-gray-300"> Country </Label>
                                <Select v-model="form.country_code">
                                    <SelectTrigger
                                        id="country_code"
                                        class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-gray-900 transition-all duration-200 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/25 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder:text-gray-500"
                                    >
                                        <SelectValue placeholder="Select a country" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="">Prefer not to say</SelectItem>
                                        <template v-for="code in COUNTRY_CODES" :key="code">
                                            <SelectItem :value="code">
                                                {{ displayName(code) }}
                                            </SelectItem>
                                        </template>
                                    </SelectContent>
                                </Select>
                                <InputError class="text-sm" :message="form.errors.country_code" />
                            </div>

                            <!-- Email Verification Notice -->
                            <div v-if="mustVerifyEmail && !user.email_verified_at" class="rounded-xl border border-amber-500/40 bg-amber-950/30 p-4">
                                <div class="flex items-start space-x-3">
                                    <div class="mt-0.5 flex-shrink-0">
                                        <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-amber-200">Email Verification Required</h4>
                                        <p class="mt-1 text-sm text-amber-200/90">
                                            Your email address is unverified.
                                            <Link
                                                :href="route('verification.send')"
                                                method="post"
                                                as="button"
                                                class="font-medium underline transition-all duration-200 hover:no-underline"
                                            >
                                                Click here to resend the verification email.
                                            </Link>
                                        </p>

                                        <div v-if="status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-400">
                                            ✓ A new verification link has been sent to your email address.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 sm:px-8 dark:border-gray-700 dark:bg-gray-900/60">
                            <div class="flex flex-col space-y-3 sm:flex-row sm:items-center sm:justify-between sm:space-y-0">
                                <Transition
                                    enter-active-class="transition-all duration-300 ease-out"
                                    enter-from-class="opacity-0 transform scale-95"
                                    enter-to-class="opacity-1 transform scale-100"
                                    leave-active-class="transition-all duration-200 ease-in"
                                    leave-from-class="opacity-1 transform scale-100"
                                    leave-to-class="opacity-0 transform scale-95"
                                >
                                    <div v-show="form.recentlySuccessful" class="flex items-center text-sm text-green-600 dark:text-green-400">
                                        <svg class="mr-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        Profile updated successfully
                                    </div>
                                </Transition>

                                <Button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="w-full rounded-xl bg-brand-600 px-6 py-2.5 font-medium text-white shadow-sm transition-all duration-200 hover:bg-brand-700 hover:shadow-md disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto dark:bg-brand-500 dark:hover:bg-brand-600"
                                >
                                    <span v-if="form.processing" class="flex items-center">
                                        <svg class="mr-2 -ml-1 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path
                                                class="opacity-75"
                                                fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                            ></path>
                                        </svg>
                                        Saving...
                                    </span>
                                    <span v-else>Save Changes</span>
                                </Button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Danger Zone -->
                <div class="border-t border-gray-200 pt-8 dark:border-gray-700">
                    <h2 class="mb-2 text-xl font-semibold text-red-600 dark:text-red-400">Danger Zone</h2>
                    <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">Irreversible and destructive actions.</p>

                    <div class="overflow-hidden rounded-3xl border border-red-500/40 bg-red-950/40">
                        <div class="p-6 sm:p-8">
                            <div class="flex flex-col space-y-4 sm:flex-row sm:items-center sm:justify-between sm:space-y-0">
                                <div class="flex-1">
                                    <h3 class="text-base font-semibold text-red-200">Delete Account</h3>
                                    <p class="mt-1 text-sm text-red-300/90">
                                        Permanently delete your account and all associated data. This action cannot be undone.
                                    </p>
                                </div>
                                <Button
                                    @click="showDeleteAccount = true"
                                    variant="destructive"
                                    class="w-full rounded-xl bg-red-600 px-6 py-2.5 font-medium text-white shadow-sm transition-all duration-200 hover:bg-red-700 hover:shadow-md sm:w-auto"
                                >
                                    Delete Account
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete User Modal -->
            <DeleteUser v-if="showDeleteAccount" @close="showDeleteAccount = false" />
        </SettingsLayout>
    </MainLayout>
</template>
