<template>
    <div
        v-if="showBanner"
        class="fixed inset-x-0 bottom-0 z-50 border-t border-gray-200 bg-white/95 backdrop-blur-sm dark:border-gray-800 dark:bg-gray-950/95"
    >
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                We use cookies to enhance your experience, analyze site traffic, and provide personalized content.
                <Link :href="route('cookies')" class="font-medium text-brand-600 hover:underline dark:text-brand-400">Learn more</Link>
            </p>
            <div class="flex shrink-0 items-center gap-2">
                <button
                    @click="rejectAllCookies"
                    class="inline-flex min-h-10 items-center rounded-full px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    Only Essential
                </button>
                <button
                    @click="openCustomizeModal"
                    class="inline-flex min-h-10 items-center rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                >
                    Customize
                </button>
                <button
                    @click="acceptAllCookies"
                    class="inline-flex min-h-10 items-center rounded-full bg-brand-600 px-5 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-700"
                >
                    Accept All
                </button>
            </div>
        </div>
    </div>

    <!-- Cookie Customization Modal -->
    <div v-if="showCustomizeModal" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black p-4" @click.self="closeModal">
        <div class="relative z-50 flex max-h-[90vh] w-full max-w-2xl flex-col rounded-2xl bg-white shadow-xl dark:bg-gray-800">
            <div class="sticky top-0 z-10 rounded-t-2xl border-b border-gray-200 bg-white px-6 pt-6 pb-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Cookie Preferences</h2>
                    <button @click="closeModal" class="text-2xl text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300">
                        ×
                    </button>
                </div>
            </div>
            <div class="overflow-y-auto px-6 pb-6">
                <p class="my-6 text-gray-600 dark:text-gray-300">
                    Choose which types of cookies you want to allow. Essential cookies are required for the site to function properly.
                </p>

                <div class="space-y-4">
                    <!-- Essential Cookies -->
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="font-semibold text-blue-600 dark:text-blue-400">Essential Cookies</h3>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Always Active</span>
                        </div>
                        <p class="mb-2 text-sm text-gray-600 dark:text-gray-300">
                            These cookies are necessary for the website to function and cannot be switched off.
                        </p>
                        <ul class="list-inside list-disc text-xs text-gray-500 dark:text-gray-400">
                            <li>Session management and authentication</li>
                            <li>Security and fraud prevention</li>
                            <li>Basic site functionality</li>
                        </ul>
                    </div>

                    <!-- Performance Cookies -->
                    <div class="rounded-2xl border border-gray-200 p-4 dark:border-gray-700">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="font-semibold text-green-600 dark:text-green-400">Performance Cookies</h3>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" v-model="preferences.performance" class="peer sr-only" />
                                <div
                                    class="peer h-6 w-12 rounded-full bg-gray-200 peer-checked:bg-green-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white dark:bg-gray-700 dark:peer-checked:bg-green-500 dark:after:bg-gray-300"
                                ></div>
                            </label>
                        </div>
                        <p class="mb-2 text-sm text-gray-600 dark:text-gray-300">
                            Help us understand how visitors interact with our website through anonymous analytics.
                        </p>
                        <ul class="list-inside list-disc text-xs text-gray-500 dark:text-gray-400">
                            <li>Google Analytics for usage statistics</li>
                            <li>Page performance monitoring</li>
                            <li>User journey analysis</li>
                        </ul>
                    </div>

                    <!-- Functional Cookies -->
                    <div class="rounded-2xl border border-gray-200 p-4 dark:border-gray-700">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="font-semibold text-purple-600 dark:text-purple-400">Functional Cookies</h3>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" v-model="preferences.functional" class="peer sr-only" />
                                <div
                                    class="peer h-6 w-12 rounded-full bg-gray-200 peer-checked:bg-purple-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white dark:bg-gray-700 dark:peer-checked:bg-purple-500 dark:after:bg-gray-300"
                                ></div>
                            </label>
                        </div>
                        <p class="mb-2 text-sm text-gray-600 dark:text-gray-300">Enable enhanced functionality and personalization features.</p>
                        <ul class="list-inside list-disc text-xs text-gray-500 dark:text-gray-400">
                            <li>Language and region preferences</li>
                            <li>Video player settings</li>
                            <li>Theme and display preferences</li>
                        </ul>
                    </div>

                    <!-- Marketing Cookies -->
                    <div class="rounded-2xl border border-gray-200 p-4 dark:border-gray-700">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="font-semibold text-orange-600 dark:text-orange-400">Marketing Cookies</h3>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" v-model="preferences.marketing" class="peer sr-only" />
                                <div
                                    class="peer h-6 w-12 rounded-full bg-gray-200 peer-checked:bg-orange-600 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white dark:bg-gray-700 dark:peer-checked:bg-orange-500 dark:after:bg-gray-300"
                                ></div>
                            </label>
                        </div>
                        <p class="mb-2 text-sm text-gray-600 dark:text-gray-300">
                            Allow us to show you relevant advertising and track campaign effectiveness.
                        </p>
                        <ul class="list-inside list-disc text-xs text-gray-500 dark:text-gray-400">
                            <li>Personalized course recommendations</li>
                            <li>Remarketing campaigns</li>
                            <li>Social media integration</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6 flex gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <button
                        @click="saveCustomPreferences"
                        class="flex-1 rounded-lg bg-brand-600 px-6 py-2 text-white transition-colors hover:bg-brand-700"
                    >
                        Save Preferences
                    </button>
                    <button
                        @click="acceptAllCookies"
                        class="rounded-lg border border-gray-300 px-6 py-2 text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Accept All
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { route } from 'ziggy-js';

// Props
const props = defineProps({
    user: {
        type: Object,
        default: null,
    },
});

// Reactive state
const showBanner = ref(false);
const showCustomizeModal = ref(false);

const preferences = ref({
    essential: true,
    performance: false,
    functional: false,
    marketing: false,
});

// Watch for changes and sync with localStorage
watch(
    preferences,
    (newPrefs) => {
        const consentData = {
            ...newPrefs,
            timestamp: new Date().toISOString(),
            version: '2.1',
        };
        localStorage.setItem('cookie_consent', JSON.stringify(consentData));
    },
    { deep: true },
);

// Generate or get session ID for anonymous users
const getOrCreateSessionId = () => {
    let sessionId = localStorage.getItem('anonymous_session_id');
    if (!sessionId) {
        sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('anonymous_session_id', sessionId);
    }
    return sessionId;
};

// Check if consent has been given - NON-BLOCKING
onMounted(async () => {
    // For authenticated users, check database first
    if (props.user && props.user.id) {
        try {
            const response = await fetch(`/legal/privacy/cookie-consent-status`, {
                method: 'GET',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                credentials: 'include',
            });

            if (response.ok) {
                const consentStatus = await response.json();

                // If user has valid consent in database, don't show banner
                if (consentStatus.consent_given) {
                    preferences.value = {
                        essential: consentStatus.categories.strictly_necessary,
                        performance: consentStatus.categories.analytics || false,
                        functional: consentStatus.categories.functional || false,
                        marketing: consentStatus.categories.marketing || false,
                    };

                    // Sync with localStorage
                    const consentData = {
                        ...preferences.value,
                        timestamp: consentStatus.consent_date,
                        version: '2.1',
                    };
                    localStorage.setItem('cookie_consent', JSON.stringify(consentData));

                    // Load appropriate scripts
                    loadCookieScripts(preferences.value);
                    return; // Don't show banner
                } else {
                    // User hasn't given cookie consent - show banner (non-blocking)
                    showBanner.value = true;
                    return;
                }
            } else {
                // Error fetching status - show banner as fallback
                showBanner.value = true;
            }
        } catch (error) {
            console.error('Cookie consent check error:', error);
            // Don't show banner on error - user can access app
        }
    }

    // For non-authenticated users or users needing consent, check localStorage
    const consent = localStorage.getItem('cookie_consent');

    if (!consent) {
        showBanner.value = true;
    } else {
        const savedPreferences = JSON.parse(consent);

        // Check if consent is expired (older than 2 years)
        const consentDate = new Date(savedPreferences.timestamp);
        const twoYearsAgo = new Date();
        twoYearsAgo.setFullYear(twoYearsAgo.getFullYear() - 2);

        if (consentDate < twoYearsAgo) {
            // Consent expired, show banner
            showBanner.value = true;
            localStorage.removeItem('cookie_consent');
        } else {
            // Valid consent, load preferences and scripts
            preferences.value = { ...preferences.value, ...savedPreferences };
            loadCookieScripts(preferences.value);
        }
    }
});

// Accept all cookies
function acceptAllCookies() {
    const allAccepted = {
        essential: true,
        performance: true,
        functional: true,
        marketing: true,
    };

    saveConsentPreferences(allAccepted);
    hideBanner();
    loadCookieScripts(allAccepted);
}

// Reject all non-essential cookies
function rejectAllCookies() {
    const essentialOnly = {
        essential: true,
        performance: false,
        functional: false,
        marketing: false,
    };

    saveConsentPreferences(essentialOnly);
    hideBanner();
    removeNonEssentialCookies();
}

// Open customize modal
function openCustomizeModal() {
    showCustomizeModal.value = true;
    showBanner.value = false;
}

// Close modal
function closeModal() {
    showCustomizeModal.value = false;
    showBanner.value = true;
}

// Save custom preferences
function saveCustomPreferences() {
    saveConsentPreferences(preferences.value);
    hideBanner();
    loadCookieScripts(preferences.value);
}

// Hide banner and modal
function hideBanner() {
    showBanner.value = false;
    showCustomizeModal.value = false;
}

// Save consent preferences
function saveConsentPreferences(prefs) {
    const consentData = {
        ...prefs,
        timestamp: new Date().toISOString(),
        version: '1.0',
    };

    localStorage.setItem('cookie_consent', JSON.stringify(consentData));

    // Send to backend for both authenticated and anonymous users
    const payload = {
        essential: prefs.essential || true,
        analytics: prefs.performance || false,
        functional: prefs.functional || false,
        marketing: prefs.marketing || false,
    };

    // Add session_id for anonymous users only
    // Authenticated users are identified via session/auth middleware
    if (!props.user || !props.user.id) {
        payload.session_id = getOrCreateSessionId();
    }

    // Ensure we have a CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!csrfToken) {
        console.error('CSRF token not found in meta tag');
        // Still save to localStorage even if backend fails
        return;
    }

    fetch('/legal/privacy/cookie-consent', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
        },
        credentials: 'include',
        body: JSON.stringify(payload),
    })
        .then((response) => {
            if (!response.ok) {
                console.error('Consent save failed:', response.status, response.statusText);
                // Even if backend fails, consent is saved in localStorage
            }
            return response.json();
        })
        .then((data) => {
            console.log('Consent saved:', data);
        })
        .catch((error) => {
            console.error('Error saving consent:', error);
            // Consent is still saved in localStorage, so user experience is not affected
        });
}

// Load cookie scripts based on preferences
function loadCookieScripts(prefs) {
    if (prefs.performance && !window.gtag) {
        loadGoogleAnalytics();
    }

    if (prefs.marketing) {
        loadMarketingScripts();
    }

    if (prefs.functional) {
        loadFunctionalScripts();
    }
}

// Remove non-essential cookies
function removeNonEssentialCookies() {
    const cookiesToRemove = ['_ga', '_ga_', '_gid', '_gat', '_fbp', '_fbc', 'fr'];
    cookiesToRemove.forEach((cookie) => {
        document.cookie = `${cookie}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
    });
}

// Load Google Analytics
function loadGoogleAnalytics() {
    if (window.gtag) return;

    // TODO: Enable when GA_MEASUREMENT_ID is configured
    return;

    // Get the CSP nonce from meta tag
    const nonceMeta = document.querySelector('meta[name="csp-nonce"]');
    const nonce = nonceMeta?.content || '';

    const script1 = document.createElement('script');
    script1.async = true;
    script1.src = 'https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID';
    if (nonce) script1.setAttribute('nonce', nonce);
    document.head.appendChild(script1);

    const script2 = document.createElement('script');
    if (nonce) script2.setAttribute('nonce', nonce);
    script2.innerHTML = `
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
      `;
    document.head.appendChild(script2);
}

// Load marketing scripts
function loadMarketingScripts() {}

// Load functional scripts
function loadFunctionalScripts() {}
</script>
