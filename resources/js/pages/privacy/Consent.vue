<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { route } from 'ziggy-js';

defineProps<{
    policyVersion: string;
    contactEmail: string;
}>();

const form = useForm({
    consent_given: false,
});

const policyAccepted = ref(false);

const submit = () => {
    if (!policyAccepted.value) {
        return;
    }
    form.consent_given = true;
    form.post(route('privacy.consent.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // Form will redirect automatically
        },
    });
};
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 p-6">
        <div class="w-full max-w-2xl">
            <!-- Header -->
            <div class="mb-8 text-center">
                <h1 class="mb-2 text-4xl font-bold text-white">Privacy Policy & Terms of Service</h1>
                <p class="text-lg text-white/90">Version {{ policyVersion }}</p>
            </div>

            <!-- Consent Card -->
            <div class="overflow-hidden rounded-3xl bg-white shadow-2xl">
                <!-- Privacy Policy Section -->
                <div class="border-b border-gray-200 bg-gradient-to-r from-blue-50 to-purple-50 p-8">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900">Privacy Policy Summary</h2>
                    <div class="prose prose-blue max-w-none">
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>We collect only the data necessary to provide our services</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>Your personal information is stored securely and never sold</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>You have full control over your data and can request deletion anytime</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>We use industry-standard encryption to protect your information</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>Cookie consent is optional and can be changed in settings</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-6 text-center">
                        <a
                            :href="route('privacy.policy')"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-semibold text-blue-600 underline hover:text-blue-700"
                        >
                            Read full Privacy Policy
                        </a>
                    </div>
                </div>

                <!-- Terms of Service Section -->
                <div class="border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50 p-8">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900">Terms of Service Summary</h2>
                    <div class="prose prose-purple max-w-none">
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>By using our service, you agree to use it only for lawful purposes</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>You are responsible for maintaining the security of your account</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>We reserve the right to suspend accounts that violate our policies</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-green-500">✓</span>
                                <span>All content you create remains your property</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-6 text-center">
                        <a
                            :href="route('terms')"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-semibold text-purple-600 underline hover:text-purple-700"
                        >
                            Read full Terms of Service
                        </a>
                    </div>
                </div>

                <!-- Consent Form -->
                <div class="bg-white p-8">
                    <div class="mb-6">
                        <label
                            class="flex cursor-pointer items-start space-x-4 rounded-2xl border-2 border-gray-200 p-4 transition-all hover:border-blue-300"
                        >
                            <input
                                type="checkbox"
                                v-model="policyAccepted"
                                class="mt-1 h-6 w-6 rounded-lg border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                            />
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">
                                    I have read and agree to the
                                    <a :href="route('privacy.policy')" target="_blank" class="text-blue-600 hover:underline">Privacy Policy</a>
                                    and
                                    <a :href="route('terms')" target="_blank" class="text-blue-600 hover:underline">Terms of Service</a>
                                    (Version {{ policyVersion }})
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    By accepting, you consent to the processing of your personal data as described in our Privacy Policy.
                                </p>
                            </div>
                        </label>
                    </div>

                    <div v-if="form.errors.consent_given" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4">
                        <p class="text-sm text-red-600">{{ form.errors.consent_given }}</p>
                    </div>

                    <button
                        @click="submit"
                        :disabled="!policyAccepted || form.processing"
                        class="w-full rounded-2xl px-6 py-4 text-lg font-semibold transition-all duration-300"
                        :class="[
                            policyAccepted && !form.processing
                                ? 'transform bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg hover:scale-[1.02] hover:from-blue-700 hover:to-blue-800 hover:shadow-xl'
                                : 'cursor-not-allowed bg-gray-200 text-gray-400',
                        ]"
                    >
                        <span v-if="form.processing">Accepting...</span>
                        <span v-else>Accept & Continue</span>
                    </button>

                    <p class="mt-4 text-center text-sm text-gray-500">
                        If you have questions, contact us at
                        <a :href="'mailto:' + contactEmail" class="text-blue-600 hover:underline">{{ contactEmail }}</a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-sm text-white/80">
                <p>Your privacy is important to us. We are committed to protecting your personal information.</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.prose ul {
    list-style: none;
    padding: 0;
}
.prose li {
    padding-left: 1.5rem;
    position: relative;
}
</style>
