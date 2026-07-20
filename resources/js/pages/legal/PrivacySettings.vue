<template>
    <Head>
        <title>Privacy Settings | SecureStart™</title>
        <meta name="description" content="Manage your privacy preferences and data settings for SecureStart™." />
    </Head>

    <div :class="['transition-colors duration-300', isDark ? 'bg-gray-900' : 'bg-gray-50']">
        <!-- Hero Section - Apple Style -->
        <div
            :class="[
                'relative mx-6 mt-6 overflow-hidden rounded-3xl py-16 transition-all duration-300',
                isDark ? 'bg-gradient-to-br from-gray-800 via-slate-700 to-gray-800' : 'bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700',
            ]"
        >
            <!-- Glassmorphism overlay -->
            <div class="absolute inset-0 bg-white/10 backdrop-blur-xl"></div>

            <div class="relative mx-auto max-w-4xl px-8 text-center">
                <h1
                    :class="[
                        'mb-4 text-4xl font-bold transition-colors duration-300 md:text-5xl',
                        'leading-tight tracking-tight',
                        'text-white drop-shadow-lg',
                    ]"
                >
                    Privacy Settings
                </h1>
                <p :class="['mx-auto max-w-2xl text-xl transition-colors duration-300 md:text-2xl', 'font-medium text-white/90 drop-shadow-md']">
                    Manage your privacy preferences and data settings
                </p>
            </div>
        </div>

        <!-- Content -->
        <div class="mx-auto max-w-4xl px-6 py-12">
            <!-- Privacy Preferences -->
            <div
                :class="[
                    'mb-8 rounded-3xl border p-8 backdrop-blur-xl transition-all duration-300 hover:shadow-2xl',
                    isDark ? 'border-gray-700/50 bg-gray-800/50 shadow-2xl' : 'border-gray-200/30 bg-white/80 shadow-xl',
                ]"
            >
                <h2 :class="['mb-8 text-3xl font-bold tracking-tight', isDark ? 'text-white' : 'text-gray-900']">Privacy Preferences</h2>

                <form @submit.prevent="updatePrivacySettings" class="space-y-8">
                    <!-- Marketing Consent -->
                    <div
                        :class="[
                            'flex items-start space-x-6 rounded-2xl border p-6 transition-all duration-300',
                            isDark
                                ? 'border-gray-600/50 bg-gray-700/30 hover:bg-gray-700/50'
                                : 'border-gray-200/50 bg-gray-50/80 hover:bg-gray-100/80',
                        ]"
                    >
                        <div class="mt-1 flex h-6 items-center">
                            <input
                                id="marketing_consent"
                                v-model="form.marketing_consent"
                                type="checkbox"
                                :class="[
                                    'h-5 w-5 rounded-lg border-2 transition-all duration-200 focus:ring-2 focus:ring-blue-500',
                                    isDark
                                        ? 'border-gray-500 bg-gray-600 text-blue-500 focus:bg-gray-500'
                                        : 'border-gray-300 bg-white text-blue-600 focus:bg-blue-50',
                                ]"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="marketing_consent"
                                :class="['block cursor-pointer text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']"
                            >
                                Marketing Communications
                            </label>
                            <p :class="['mt-2 text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                Receive updates about new features, security insights, and educational content.
                            </p>
                        </div>
                    </div>

                    <!-- Analytics Consent -->
                    <div
                        :class="[
                            'flex items-start space-x-6 rounded-2xl border p-6 transition-all duration-300',
                            isDark
                                ? 'border-gray-600/50 bg-gray-700/30 hover:bg-gray-700/50'
                                : 'border-gray-200/50 bg-gray-50/80 hover:bg-gray-100/80',
                        ]"
                    >
                        <div class="mt-1 flex h-6 items-center">
                            <input
                                id="analytics_consent"
                                v-model="form.analytics_consent"
                                type="checkbox"
                                :class="[
                                    'h-5 w-5 rounded-lg border-2 transition-all duration-200 focus:ring-2 focus:ring-blue-500',
                                    isDark
                                        ? 'border-gray-500 bg-gray-600 text-blue-500 focus:bg-gray-500'
                                        : 'border-gray-300 bg-white text-blue-600 focus:bg-blue-50',
                                ]"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="analytics_consent"
                                :class="['block cursor-pointer text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']"
                            >
                                Analytics & Performance
                            </label>
                            <p :class="['mt-2 text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                Help us improve the platform by sharing anonymous usage data and performance metrics.
                            </p>
                        </div>
                    </div>

                    <!-- Third Party Consent -->
                    <div
                        :class="[
                            'flex items-start space-x-6 rounded-2xl border p-6 transition-all duration-300',
                            isDark
                                ? 'border-gray-600/50 bg-gray-700/30 hover:bg-gray-700/50'
                                : 'border-gray-200/50 bg-gray-50/80 hover:bg-gray-100/80',
                        ]"
                    >
                        <div class="mt-1 flex h-6 items-center">
                            <input
                                id="third_party_consent"
                                v-model="form.third_party_consent"
                                type="checkbox"
                                :class="[
                                    'h-5 w-5 rounded-lg border-2 transition-all duration-200 focus:ring-2 focus:ring-blue-500',
                                    isDark
                                        ? 'border-gray-500 bg-gray-600 text-blue-500 focus:bg-gray-500'
                                        : 'border-gray-300 bg-white text-blue-600 focus:bg-blue-50',
                                ]"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="third_party_consent"
                                :class="['block cursor-pointer text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']"
                            >
                                Third-Party Integrations
                            </label>
                            <p :class="['mt-2 text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                Allow integration with third-party services for enhanced functionality and social features.
                            </p>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="pt-6">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            :class="[
                                'rounded-2xl px-8 py-4 text-lg font-semibold transition-all duration-300',
                                'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800',
                                'text-white shadow-lg hover:shadow-xl',
                                'disabled:cursor-not-allowed disabled:opacity-50',
                                'focus:ring-2 focus:ring-blue-500 focus:ring-offset-2',
                                'transform hover:scale-[1.02] active:scale-[0.98]',
                            ]"
                        >
                            <span v-if="form.processing">Saving...</span>
                            <span v-else>Save Preferences</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Data Management -->
            <div
                :class="[
                    'mb-8 rounded-3xl border p-8 backdrop-blur-xl transition-all duration-300 hover:shadow-2xl',
                    isDark ? 'border-gray-700/50 bg-gray-800/50 shadow-2xl' : 'border-gray-200/30 bg-white/80 shadow-xl',
                ]"
            >
                <h2 :class="['mb-8 text-3xl font-bold tracking-tight', isDark ? 'text-white' : 'text-gray-900']">Data Management</h2>

                <div class="space-y-6">
                    <!-- Data Export -->
                    <div
                        :class="[
                            'flex items-center justify-between rounded-2xl border p-6 transition-all duration-300',
                            isDark
                                ? 'border-green-600/50 bg-green-900/20 hover:bg-green-900/30'
                                : 'border-green-200/70 bg-green-50/80 hover:bg-green-100/80',
                        ]"
                    >
                        <div class="flex-1">
                            <h3 :class="['mb-2 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Export Your Data</h3>
                            <p :class="['text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                Download a copy of all your personal data and assessment results.
                            </p>
                        </div>
                        <button
                            @click="exportData"
                            :disabled="exportProcessing"
                            :class="[
                                'ml-6 rounded-xl px-6 py-3 font-semibold transition-all duration-300',
                                'bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800',
                                'text-white shadow-lg hover:shadow-xl',
                                'disabled:cursor-not-allowed disabled:opacity-50',
                                'transform hover:scale-[1.02] active:scale-[0.98]',
                            ]"
                        >
                            <span v-if="exportProcessing">Exporting...</span>
                            <span v-else>Export Data</span>
                        </button>
                    </div>

                    <!-- Data Deletion -->
                    <div
                        :class="[
                            'flex items-center justify-between rounded-2xl border p-6 transition-all duration-300',
                            isDark ? 'border-red-600/50 bg-red-900/20 hover:bg-red-900/30' : 'border-red-200/70 bg-red-50/80 hover:bg-red-100/80',
                        ]"
                    >
                        <div class="flex-1">
                            <h3 :class="['mb-2 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Delete Account</h3>
                            <p :class="['text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                Permanently delete your account and all associated data.
                            </p>
                        </div>
                        <button
                            @click="showDeleteConfirmation = true"
                            :class="[
                                'ml-6 rounded-xl px-6 py-3 font-semibold transition-all duration-300',
                                'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800',
                                'text-white shadow-lg hover:shadow-xl',
                                'transform hover:scale-[1.02] active:scale-[0.98]',
                            ]"
                        >
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>

            <!-- Consent History -->
            <div
                v-if="consents && consents.length > 0"
                :class="[
                    'rounded-3xl border p-8 backdrop-blur-xl transition-all duration-300 hover:shadow-2xl',
                    isDark ? 'border-gray-700/50 bg-gray-800/50 shadow-2xl' : 'border-gray-200/30 bg-white/80 shadow-xl',
                ]"
            >
                <h2 :class="['mb-8 text-3xl font-bold tracking-tight', isDark ? 'text-white' : 'text-gray-900']">Consent History</h2>

                <div class="space-y-4">
                    <div
                        v-for="consent in consents"
                        :key="consent.id"
                        :class="[
                            'rounded-2xl border p-6 transition-all duration-300',
                            isDark
                                ? 'border-gray-600/50 bg-gray-700/30 hover:bg-gray-700/50'
                                : 'border-gray-200/50 bg-gray-50/80 hover:bg-gray-100/80',
                        ]"
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 :class="['mb-2 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                                    {{ consent.regulation }} - Version {{ consent.consent_version }}
                                </h3>
                                <p :class="['text-sm leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                                    Consent given: {{ formatDate(consent.consent_given_at) }}
                                </p>
                                <p v-if="consent.consent_preferences" :class="['mt-2 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    Cookies: Essential {{ consent.consent_preferences.essential ? 'Yes' : 'No' }}, Analytics
                                    {{ consent.consent_preferences.analytics ? 'Yes' : 'No' }}, Marketing
                                    {{ consent.consent_preferences.marketing ? 'Yes' : 'No' }}
                                </p>
                            </div>
                            <span
                                :class="[
                                    'ml-4 rounded-full px-3 py-1 text-sm font-medium',
                                    consent.is_consent_given
                                        ? isDark
                                            ? 'border border-green-600/50 bg-green-900/30 text-green-300'
                                            : 'border border-green-300 bg-green-100 text-green-800'
                                        : isDark
                                          ? 'border border-red-600/50 bg-red-900/30 text-red-300'
                                          : 'border border-red-300 bg-red-100 text-red-800',
                                ]"
                            >
                                {{ consent.is_consent_given ? 'Active' : 'Withdrawn' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteConfirmation" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
        <div
            :class="[
                'w-full max-w-md rounded-3xl border p-8 shadow-2xl backdrop-blur-xl transition-all duration-300',
                isDark ? 'border-gray-700/50 bg-gray-800/90' : 'border-gray-200/30 bg-white/90',
            ]"
        >
            <h3 :class="['mb-4 text-center text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Confirm Account Deletion</h3>
            <p :class="['mb-8 text-center leading-relaxed', isDark ? 'text-gray-300' : 'text-gray-600']">
                This action cannot be undone. All your data will be permanently deleted.
            </p>
            <div class="flex justify-center space-x-4">
                <button
                    @click="showDeleteConfirmation = false"
                    :class="[
                        'rounded-xl px-6 py-3 font-semibold transition-all duration-300',
                        'transform hover:scale-[1.02] active:scale-[0.98]',
                        isDark
                            ? 'border border-gray-600 bg-gray-700 text-white hover:bg-gray-600'
                            : 'border border-gray-300 bg-gray-100 text-gray-800 hover:bg-gray-200',
                    ]"
                >
                    Cancel
                </button>
                <button
                    @click="deleteAccount"
                    :disabled="deleteProcessing"
                    :class="[
                        'rounded-xl px-6 py-3 font-semibold transition-all duration-300',
                        'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800',
                        'text-white shadow-lg hover:shadow-xl disabled:opacity-50',
                        'transform hover:scale-[1.02] active:scale-[0.98]',
                    ]"
                >
                    <span v-if="deleteProcessing">Deleting...</span>
                    <span v-else>Delete Account</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { inject, onMounted, ref } from 'vue';

defineOptions({
    layout: AppLayout,
});

// Get dark mode state from AppLayout (via provide/inject)
const isDark = inject('isDark', false);

// Props
const props = defineProps({
    privacySettings: Object,
    consents: Array,
    dataCategories: Array,
});

// Form for privacy settings
const form = useForm({
    marketing_consent: false,
    analytics_consent: false,
    third_party_consent: false,
});

// State
const exportProcessing = ref(false);
const deleteProcessing = ref(false);
const showDeleteConfirmation = ref(false);

// Initialize form with existing settings
onMounted(() => {
    if (props.privacySettings) {
        form.marketing_consent = props.privacySettings.marketing_consent || false;
        form.analytics_consent = props.privacySettings.analytics_consent || false;
        form.third_party_consent = props.privacySettings.third_party_consent || false;
    }
});

// Methods
const updatePrivacySettings = () => {
    form.post(route('privacy.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route('dashboard'));
        },
    });
};

const exportData = async () => {
    exportProcessing.value = true;
    try {
        window.location.href = route('privacy.export');
    } catch (error) {
        console.error('Export failed:', error);
    } finally {
        exportProcessing.value = false;
    }
};

const deleteAccount = () => {
    deleteProcessing.value = true;
    form.delete(route('privacy.delete'), {
        onFinish: () => {
            deleteProcessing.value = false;
            showDeleteConfirmation.value = false;
        },
    });
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString();
};
</script>
