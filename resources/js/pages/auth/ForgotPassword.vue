<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import InputLabel from '@/components/InputLabel.vue';
import TextInput from '@/components/TextInput.vue';
import Layout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};

defineOptions({ layout: Layout });
</script>

<template>
    <Head title="Forgot password" />
    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-lg dark:bg-gray-800">
            <h2 class="text-center text-2xl font-bold text-gray-900 dark:text-white">Forgot your password?</h2>
            <p class="mb-6 text-center text-sm text-gray-500 dark:text-gray-400">
                No problem. Enter your email and we'll send you a password reset link.
            </p>

            <div v-if="status" class="mb-6 text-center text-sm font-medium text-green-600 dark:text-green-400">
                {{ status }}
            </div>

            <form @submit.prevent="submit">
                <div class="mb-6">
                    <InputLabel for="email" value="Email" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        v-model="form.email"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="you@example.com"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-medium text-white shadow-xs transition-colors duration-200 hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-brand-500 dark:hover:bg-brand-600"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    <svg
                        v-if="form.processing"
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
                    {{ form.processing ? 'Sending...' : 'Email password reset link' }}
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-600 dark:text-gray-400">Remember your password?</span>
                <Link :href="route('login')" class="ml-1 text-blue-600 hover:underline dark:text-blue-400"> Log in </Link>
            </div>
        </div>
    </div>
</template>
