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
    <div class="min-h-screen bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 flex items-center justify-center p-6">
        <div class="max-w-2xl w-full">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">Privacy Policy & Terms of Service</h1>
                <p class="text-white/90 text-lg">Version {{ policyVersion }}</p>
            </div>

            <!-- Consent Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <!-- Privacy Policy Section -->
                <div class="p-8 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Privacy Policy Summary</h2>
                    <div class="prose prose-blue max-w-none">
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>We collect only the data necessary to provide our services</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Your personal information is stored securely and never sold</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>You have full control over your data and can request deletion anytime</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>We use industry-standard encryption to protect your information</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>Cookie consent is optional and can be changed in settings</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-6 text-center">
                        <a :href="route('privacy.policy')" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:text-blue-700 font-semibold underline">
                            Read full Privacy Policy
                        </a>
                    </div>
                </div>

                <!-- Terms of Service Section -->
                <div class="p-8 bg-gradient-to-r from-purple-50 to-indigo-50 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Terms of Service Summary</h2>
                    <div class="prose prose-purple max-w-none">
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>By using our service, you agree to use it only for lawful purposes</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>You are responsible for maintaining the security of your account</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>We reserve the right to suspend accounts that violate our policies</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-green-500 mr-2">✓</span>
                                <span>All content you create remains your property</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-6 text-center">
                        <a :href="route('terms')" target="_blank" rel="noopener noreferrer" class="text-purple-600 hover:text-purple-700 font-semibold underline">
                            Read full Terms of Service
                        </a>
                    </div>
                </div>

                <!-- Consent Form -->
                <div class="p-8 bg-white">
                    <div class="mb-6">
                        <label class="flex items-start space-x-4 p-4 rounded-2xl border-2 border-gray-200 hover:border-blue-300 transition-all cursor-pointer">
                            <input
                                type="checkbox"
                                v-model="policyAccepted"
                                class="w-6 h-6 rounded-lg border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500 mt-1"
                            />
                            <div class="flex-1">
                                <p class="text-gray-900 font-semibold">
                                    I have read and agree to the
                                    <a :href="route('privacy.policy')" target="_blank" class="text-blue-600 hover:underline">Privacy Policy</a>
                                    and
                                    <a :href="route('terms')" target="_blank" class="text-blue-600 hover:underline">Terms of Service</a>
                                    (Version {{ policyVersion }})
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    By accepting, you consent to the processing of your personal data as described in our Privacy Policy.
                                </p>
                            </div>
                        </label>
                    </div>

                    <div v-if="form.errors.consent_given" class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-red-600 text-sm">{{ form.errors.consent_given }}</p>
                    </div>

                    <button
                        @click="submit"
                        :disabled="!policyAccepted || form.processing"
                        class="w-full py-4 px-6 rounded-2xl font-semibold text-lg transition-all duration-300"
                        :class="[
                            policyAccepted && !form.processing
                                ? 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white shadow-lg hover:shadow-xl transform hover:scale-[1.02]'
                                : 'bg-gray-200 text-gray-400 cursor-not-allowed'
                        ]"
                    >
                        <span v-if="form.processing">Accepting...</span>
                        <span v-else>Accept & Continue</span>
                    </button>

                    <p class="text-center text-sm text-gray-500 mt-4">
                        If you have questions, contact us at
                        <a :href="'mailto:' + contactEmail" class="text-blue-600 hover:underline">{{ contactEmail }}</a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-6 text-white/80 text-sm">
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
