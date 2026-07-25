<script setup lang="ts">
import CookieConsentBanner from '@/components/CookieConsentBanner.vue';
import Dropdown from '@/components/Dropdown.vue';
import NavigationLoader from '@/components/NavigationLoader.vue';
import { useTheme } from '@/composables/useTheme';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, provide, ref, watch, watchEffect } from 'vue';
import { route } from 'ziggy-js';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isDashboardActive = computed(() => route().current('dashboard'));
const isLearnHubActive = computed(() => route().current('library.index') || (page.url?.startsWith('/library/') ?? false));
const showMobileMenu = ref(false);
const isMobile = ref(false);
const showTools = ref(false);

// Full-bleed marketing pages render edge-to-edge (no max-width / gutter container).
const isFullBleed = computed(() => route().current('home') || route().current('catalog.index') || route().current('catalog.show'));

// Theme management
const { toggleTheme, initializeTheme } = useTheme();

// Create a reactive dark mode state based on DOM
const isDark = ref(document.documentElement.classList.contains('dark'));

// Watch for DOM changes
const observeThemeChanges = () => {
    const observer = new MutationObserver(() => {
        isDark.value = document.documentElement.classList.contains('dark');
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    });

    return observer;
};

// Provide dark mode state to child components
provide('isDark', isDark);

// Direct theme toggle that always works
const directThemeToggle = (event?: Event) => {
    // Prevent default behavior and stop propagation
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    // Save current scroll position
    const scrollY = window.scrollY;

    const html = document.documentElement;
    const currentIsDark = html.classList.contains('dark');

    if (currentIsDark) {
        html.classList.remove('dark');
        html.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
    }

    // Try to sync with the composable
    try {
        toggleTheme();
    } catch (e) {
        console.error('Theme sync failed:', e);
    }

    // Restore scroll position
    requestAnimationFrame(() => {
        window.scrollTo(0, scrollY);
    });
};

const toggleMobileMenu = () => {
    showMobileMenu.value = !showMobileMenu.value;
};

const updateScreen = () => {
    isMobile.value = window.innerWidth < 1024;
};

let themeObserver: MutationObserver | null = null;

onMounted(async () => {
    updateScreen();
    window.addEventListener('resize', updateScreen);

    // Initialize theme
    await initializeTheme();

    // Start observing theme changes
    themeObserver = observeThemeChanges();

    // Update initial state
    isDark.value = document.documentElement.classList.contains('dark');
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateScreen);
    if (themeObserver) {
        themeObserver.disconnect();
    }
});

// Watch for user changes (login/logout)
watch(user, (newUser, oldUser) => {
    // No complex WebSocket handling needed
    if (newUser && !oldUser) {
        console.log('User logged in');
    } else if (!newUser && oldUser) {
        console.log('User logged out');
    }
});

watchEffect(() => {
    if (showMobileMenu.value && isMobile.value) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
});

// Close any open menus when navigating between pages.
watch(
    () => page.url,
    () => {
        showMobileMenu.value = false;
        showTools.value = false;
    },
);
</script>

<template>
    <div :class="['min-h-screen transition-colors duration-300', isDark ? 'bg-gray-900' : 'bg-gray-200']">
        <!-- Navbar -->
        <nav class="fixed top-4 z-9999 w-full lg:top-6">
            <div class="container box-border max-w-[1672px]! px-6! md:px-9!">
                <div
                    :class="[
                        'relative flex w-full items-center justify-between rounded-lg border px-2 py-1.5 shadow-md transition-all duration-300 motion-reduce:transition-none lg:grid lg:grid-cols-[1fr_auto_1fr] lg:rounded-2xl lg:py-1.75 lg:pr-1.75',
                        isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
                    ]"
                >
                    <Link
                        aria-label="Homepage"
                        class="relative flex w-fit items-center gap-0.5 overflow-hidden lg:px-3"
                        :href="user ? route('dashboard') : route('home')"
                    >
                        <img
                            src="/images/logo.png"
                            alt="zziippee"
                            :class="['h-10 transition-all duration-300', isDark ? 'brightness-0 invert' : '']"
                        />
                    </Link>
                    <ul
                        :class="[
                            'col-start-2 hidden items-center gap-5 px-2 font-medium lg:flex xl:gap-6',
                            isDark ? 'text-gray-200' : 'text-brand-neutrals-700',
                        ]"
                    >
                        <li>
                            <Link
                                :href="route('catalog.index')"
                                :class="[
                                    'transition-colors duration-200 hover:text-brand-500',
                                    route().current('catalog*') ? (isDark ? 'text-brand-400' : 'text-brand-600') : '',
                                ]"
                            >
                                Browse Catalog
                            </Link>
                        </li>
                        <li class="group relative">
                            <button
                                type="button"
                                @click="showTools = !showTools"
                                :aria-expanded="showTools"
                                aria-haspopup="true"
                                class="flex items-center gap-1 transition-colors duration-200 hover:text-brand-500"
                                :class="
                                    route().current('tools.aes*') ||
                                    route().current('tools.rsa*') ||
                                    route().current('tools.ds*') ||
                                    route().current('tools.hash*') ||
                                    route().current('tools.bcrypt*') ||
                                    route().current('tools.ecc*') ||
                                    route().current('tools.pgp*') ||
                                    route().current('tools.jwt*') ||
                                    route().current('tools.rainbow*') ||
                                    route().current('tools.hmac*')
                                        ? isDark
                                            ? 'text-brand-400'
                                            : 'text-brand-600'
                                        : ''
                                "
                            >
                                Tools
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div
                                class="absolute top-full left-0 z-50 hidden w-64 rounded-lg border py-1 shadow-xl group-focus-within:block group-hover:block"
                                :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white', showTools ? '!block' : '']"
                            >
                                <div
                                    class="border-b px-4 py-2 text-xs font-semibold tracking-wider uppercase"
                                    :class="isDark ? 'border-gray-700 text-gray-400' : 'border-gray-100 text-gray-500'"
                                >
                                    Security Tools
                                </div>
                                <a
                                    :href="route('tools.aes.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.aes*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 11-8 0v4h8z"
                                        />
                                    </svg>
                                    AES Encryption Tool
                                </a>
                                <a
                                    :href="route('tools.rsa.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.rsa*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"
                                        />
                                    </svg>
                                    RSA Encryption Tool
                                </a>
                                <a
                                    :href="route('tools.ds.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.ds*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                        />
                                    </svg>
                                    Digital Signature Tool
                                </a>
                                <a
                                    :href="route('tools.hash.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.hash*')
                                            ? isDark
                                                ? 'bg-green-900/30 text-green-400'
                                                : 'bg-green-50 text-green-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Hash Generator Tool
                                </a>
                                <a
                                    :href="route('tools.bcrypt.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.bcrypt*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                                        />
                                    </svg>
                                    Bcrypt Tool
                                </a>
                                <a
                                    :href="route('tools.ecc.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.ecc*')
                                            ? isDark
                                                ? 'bg-purple-900/30 text-purple-400'
                                                : 'bg-purple-50 text-purple-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    ECC Learning Tool
                                </a>
                                <a
                                    :href="route('tools.pgp.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.pgp*')
                                            ? isDark
                                                ? 'bg-purple-900/30 text-purple-400'
                                                : 'bg-purple-50 text-purple-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                        />
                                    </svg>
                                    PGP File Encryption Tool
                                </a>
                                <a
                                    :href="route('tools.jwt.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.jwt*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M10 12a2 2 0 100-4 2 2 0 000 4zM12 14a2 2 0 100-4 2 2 0 000 4z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13.5 10.5L15.5 8.5M10.5 13.5L8.5 15.5"
                                        />
                                    </svg>
                                    JWT Tool
                                </a>
                                <a
                                    :href="route('tools.hmac.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.hmac*')
                                            ? isDark
                                                ? 'bg-brand-900/30 text-brand-400'
                                                : 'bg-brand-50 text-brand-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"
                                        />
                                    </svg>
                                    HMAC Tool
                                </a>
                                <a
                                    :href="route('tools.rainbow.index')"
                                    class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-colors"
                                    :class="
                                        route().current('tools.rainbow*')
                                            ? isDark
                                                ? 'bg-orange-900/30 text-orange-400'
                                                : 'bg-orange-50 text-orange-600'
                                            : isDark
                                              ? 'text-gray-300 hover:bg-gray-700'
                                              : 'text-gray-700 hover:bg-gray-50'
                                    "
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 3v3m6.364 1.636l-2.121 2.121M21 12h-3m-1.636 6.364l-2.121-2.121M12 21v-3m-6.364-1.636l2.121-2.121M3 12h3m1.636-6.364l2.121 2.121"
                                        />
                                    </svg>
                                    Rainbow Tool
                                </a>
                            </div>
                        </li>

                        <li v-if="user">
                            <Link
                                :href="route('dashboard')"
                                :class="[
                                    'transition-colors duration-200 hover:text-brand-500',
                                    isDashboardActive ? (isDark ? 'text-brand-400' : 'text-brand-600') : '',
                                ]"
                            >
                                Dashboard
                            </Link>
                        </li>
                        <li v-if="user">
                            <Link
                                :href="route('library.index')"
                                :class="[
                                    'transition-colors duration-200 hover:text-brand-500',
                                    isLearnHubActive ? (isDark ? 'text-brand-400' : 'text-brand-600') : '',
                                ]"
                            >
                                Learn
                            </Link>
                        </li>
                    </ul>
                    <div class="col-start-3 hidden w-full items-center justify-end gap-2 lg:flex">
                        <!-- Dark Mode Toggle -->
                        <button
                            type="button"
                            @click="directThemeToggle($event)"
                            :class="[
                                'mr-2 rounded-lg p-2 transition-all duration-300',
                                isDark ? 'bg-gray-700 text-yellow-400 hover:bg-gray-600' : 'bg-gray-200 text-gray-900 hover:bg-gray-300',
                            ]"
                            :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                            aria-label="Toggle theme"
                        >
                            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </button>
                        <div v-if="user" class="relative">
                            <Dropdown
                                align="right"
                                :contentClasses="`py-0 ${isDark ? 'bg-gray-800' : 'bg-white'} rounded-xl shadow-lg min-w-[220px] max-w-[90vw] z-50`"
                                ref="userDropdown"
                                width="auto"
                            >
                                <template #trigger>
                                    <button
                                        type="button"
                                        :class="[
                                            'inline-flex h-12 w-12 items-center justify-center rounded-xl transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2',
                                            isDark ? 'bg-gray-700 hover:bg-gray-600' : 'bg-white hover:border hover:bg-gray-100',
                                        ]"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.5"
                                            stroke="currentColor"
                                            :class="['h-8 w-8', isDark ? 'text-gray-300' : 'text-gray-700']"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15.75 9A3.75 3.75 0 1 1 8.25 9a3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a7.5 7.5 0 0 1 15 0v.75a.75.75 0 0 1-.75.75h-13.5a.75.75 0 0 1-.75-.75v-.75Z"
                                            />
                                        </svg>
                                    </button>
                                </template>
                                <template #content>
                                    <div :class="['px-6 py-4', isDark ? 'border-b border-gray-700' : 'border-b']">
                                        <div :class="['text-base font-semibold uppercase', isDark ? 'text-gray-100' : 'text-gray-900']">
                                            {{ user.name }}
                                        </div>
                                        <div :class="['text-sm whitespace-nowrap', isDark ? 'text-gray-400' : 'text-gray-600']">{{ user.email }}</div>
                                    </div>
                                    <div class="py-2">
                                        <!-- V1 Enhanced User Menu -->
                                        <!-- Admin Access (only show for admin/super-admin users) -->
                                        <Link
                                            v-if="
                                                $page.props.auth.roles &&
                                                ($page.props.auth.roles.includes('admin') ||
                                                    $page.props.auth.roles.includes('super-admin') ||
                                                    $page.props.auth.roles.includes('moderator'))
                                            "
                                            :href="route('admin.dashboard')"
                                            :class="[
                                                'block flex items-center px-6 py-3 text-base font-semibold whitespace-nowrap',
                                                isDark ? 'text-red-400 hover:bg-red-900/30' : 'text-red-600 hover:bg-red-50',
                                            ]"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="mr-2 h-5 w-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                                />
                                            </svg>
                                            Admin Panel
                                        </Link>

                                        <Link
                                            :href="route('settings.profile')"
                                            :class="[
                                                'block px-6 py-3 text-base font-semibold whitespace-nowrap',
                                                isDark ? 'text-gray-100 hover:bg-gray-700' : 'text-gray-900 hover:bg-gray-100',
                                            ]"
                                        >
                                            Profile Settings
                                        </Link>

                                        <Link
                                            :href="route('privacy.settings')"
                                            :class="[
                                                'block px-6 py-3 text-base font-semibold whitespace-nowrap',
                                                isDark ? 'text-gray-100 hover:bg-gray-700' : 'text-gray-900 hover:bg-gray-100',
                                            ]"
                                        >
                                            Privacy Settings
                                        </Link>

                                        <Link
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                            :class="[
                                                'block flex w-full items-center justify-between px-6 py-3 text-left text-base font-semibold whitespace-nowrap',
                                                isDark ? 'text-gray-100 hover:bg-gray-700' : 'text-gray-900 hover:bg-gray-100',
                                            ]"
                                        >
                                            Log Out
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="ml-2 h-5 w-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                                            </svg>
                                        </Link>
                                    </div>
                                </template>
                            </Dropdown>
                        </div>
                        <template v-else>
                            <Link
                                :href="route('login')"
                                :class="[
                                    'mr-1 inline-block rounded-full px-5 py-2 font-medium transition-colors focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none',
                                    isDark ? 'text-gray-200 hover:bg-gray-700' : 'text-gray-700 hover:bg-gray-100',
                                ]"
                            >
                                Sign In
                            </Link>
                            <Link
                                :href="route('register')"
                                class="inline-block rounded-full bg-brand-600 px-5 py-2 font-medium text-white transition-colors hover:bg-brand-700 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none"
                            >
                                Sign Up
                            </Link>
                        </template>
                    </div>
                    <!-- Mobile right-side icons -->
                    <div class="ml-auto flex items-center gap-2 lg:hidden">
                        <!-- Theme Toggle Button (visible on mobile) -->
                        <button
                            type="button"
                            @click="directThemeToggle($event)"
                            :class="[
                                'flex h-12 w-12 items-center justify-center rounded-xl transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2',
                                isDark ? 'bg-gray-700 text-yellow-400 hover:bg-gray-600' : 'bg-white text-gray-900 hover:border hover:bg-gray-100',
                            ]"
                            :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                            aria-label="Toggle theme"
                        >
                            <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </button>
                        <!-- General mobile menu button (always visible on mobile) -->
                        <button
                            @click="toggleMobileMenu"
                            :class="[
                                'flex h-12 w-12 items-center justify-center rounded-xl transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 lg:hidden',
                                isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-white text-gray-700 hover:border hover:bg-gray-100',
                            ]"
                            aria-label="Open menu"
                        >
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile scrollable menu -->
        <div
            v-if="showMobileMenu"
            :class="[
                'fixed top-24 left-0 z-9999 max-h-[calc(100dvh-6rem)] w-full overflow-y-auto px-4 py-2 shadow-lg lg:hidden',
                isDark ? 'border-b border-gray-700 bg-gray-800' : 'border-b border-gray-200 bg-white',
            ]"
        >
            <!-- Close (X) button -->
            <button
                @click="showMobileMenu = false"
                :class="['absolute top-4 right-4 focus:outline-none', isDark ? 'text-gray-400 hover:text-white' : 'text-gray-700 hover:text-black']"
                aria-label="Close menu"
            >
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- User menu items (if authenticated) -->
            <template v-if="user">
                <div :class="['my-2', isDark ? 'border-t border-gray-700' : 'border-t']"></div>
                <div class="px-2 py-2">
                    <div :class="['mb-1 text-base font-semibold uppercase', isDark ? 'text-gray-100' : 'text-gray-900']">{{ user.name }}</div>
                    <div :class="['mb-2 text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">{{ user.email }}</div>
                </div>

                <!-- Admin Access (only show for admin/super-admin users) -->
                <Link
                    v-if="$page.props.auth.roles && ($page.props.auth.roles.includes('admin') || $page.props.auth.roles.includes('super-admin'))"
                    :href="route('admin.audits.index')"
                    :class="['block flex items-center py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                >
                    Admin Panel
                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                        />
                    </svg>
                </Link>

                <Link
                    :href="route('settings.profile')"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Profile Settings</Link
                >
                <Link
                    :href="route('dashboard')"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Dashboard</Link
                >
                <Link
                    :href="route('library.index')"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Library</Link
                >
                <Link
                    :href="route('privacy.settings')"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Privacy Settings</Link
                >
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Log Out</Link
                >
            </template>
            <template v-else>
                <Link
                    :href="route('catalog.index')"
                    :class="['block py-2 font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']"
                    @click="showMobileMenu = false"
                    >Catalog</Link
                >
                <Link
                    :href="route('login')"
                    :class="[
                        'mb-2 block w-full rounded-full border px-6 py-2.5 text-center font-medium transition-colors',
                        isDark ? 'border-gray-700 text-gray-100 hover:bg-gray-700' : 'border-gray-300 text-gray-700 hover:bg-gray-50',
                    ]"
                    @click="showMobileMenu = false"
                    >Sign In</Link
                >
                <div class="relative py-2">
                    <button
                        class="block flex w-full items-center justify-between py-2 text-left font-semibold text-gray-300 hover:text-gray-200"
                        @click="showMobileMenu = false"
                    >
                        Tools
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="mt-1 ml-4 space-y-1">
                        <a :href="route('tools.jwt.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10 12a2 2 0 100-4 2 2 0 000 4zM12 14a2 2 0 100-4 2 2 0 000 4z"
                                />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 10.5L15.5 8.5M10.5 13.5L8.5 15.5" />
                            </svg>
                            JWT Tool
                        </a>
                        <a :href="route('tools.hmac.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"
                                />
                            </svg>
                            HMAC Tool
                        </a>
                        <a :href="route('tools.aes.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 11-8 0v4h8z"
                                />
                            </svg>
                            AES Encryption Tool
                        </a>
                        <a :href="route('tools.rsa.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"
                                />
                            </svg>
                            RSA Encryption Tool
                        </a>
                        <a :href="route('tools.bcrypt.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                                />
                            </svg>
                            Bcrypt Tool
                        </a>
                        <a :href="route('tools.ecc.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            ECC Learning Tool
                        </a>
                        <a :href="route('tools.pgp.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                />
                            </svg>
                            PGP File Encryption Tool
                        </a>
                        <a :href="route('tools.rainbow.index')" class="block flex items-center gap-2 py-1 text-sm text-gray-400 hover:text-gray-300">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                />
                            </svg>
                            Rainbow Tool
                        </a>
                    </div>
                </div>
                <Link
                    :href="route('register')"
                    class="block w-full rounded-full bg-brand-600 px-6 py-2.5 text-center font-medium text-white transition-colors hover:bg-brand-700"
                    @click="showMobileMenu = false"
                    >Sign Up</Link
                >
            </template>
        </div>

        <!-- Main Content -->
        <div class="min-h-[calc(100dvh-6rem)] pt-24">
            <div :class="['mx-auto flex w-full', isFullBleed ? 'max-w-none px-0' : 'max-w-[1672px] px-6 md:px-9']">
                <!-- Main Content (no sidebar in V1 Enhanced) -->
                <div class="flex-1 overflow-y-auto">
                    <main :class="isFullBleed ? '' : 'py-4 pb-24'">
                        <slot />
                    </main>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer
            :class="[
                'mt-12 py-10 transition-colors duration-300',
                isDark ? 'border-t border-gray-700 bg-gray-800' : 'border-t border-gray-200 bg-white',
            ]"
        >
            <div class="container mx-auto max-w-7xl px-6 py-12">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <!-- Company Info -->
                    <div class="col-span-1 lg:col-span-1">
                        <div class="mb-4 flex items-center">
                            <img
                                src="/images/logo.png"
                                alt="Learning"
                                :class="['h-8 transition-all duration-300', isDark ? 'brightness-0 invert' : '']"
                            />
                        </div>
                        <p :class="['mb-4 text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">Empowering Security Professionals</p>
                    </div>

                    <!-- Legal -->
                    <div class="col-span-1 lg:col-span-1">
                        <h3 :class="['mb-4 text-sm font-semibold tracking-wider uppercase', isDark ? 'text-white' : 'text-gray-900']">Legal</h3>
                        <ul class="space-y-3">
                            <li>
                                <Link
                                    :href="route('privacy.policy')"
                                    :class="['transition-colors', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-600 hover:text-gray-900']"
                                >
                                    Privacy Policy
                                </Link>
                            </li>
                            <li>
                                <Link
                                    :href="route('terms')"
                                    :class="['transition-colors', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-600 hover:text-gray-900']"
                                >
                                    Terms of Service
                                </Link>
                            </li>
                            <li>
                                <Link
                                    :href="route('cookies')"
                                    :class="['transition-colors', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-600 hover:text-gray-900']"
                                >
                                    Cookie Policy
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Section -->
                <div :class="['mt-8 pt-8', isDark ? 'border-t border-gray-700' : 'border-t border-gray-200']">
                    <div class="flex flex-col items-center justify-between md:flex-row">
                        <div :class="['mb-4 text-sm md:mb-0', isDark ? 'text-gray-400' : 'text-gray-600']">
                            © {{ new Date().getFullYear() }} zziippee. All rights reserved.
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Cookie Consent Banner -->
        <CookieConsentBanner :user="user" />

        <!-- Navigation Loader -->
        <NavigationLoader />
    </div>
</template>

<style scoped>
/* Dark mode transitions */
* {
    transition-property: background-color, border-color, color;
    transition-duration: 300ms;
    transition-timing-function: ease-in-out;
}

/* Override transition for certain interactive elements */
button,
a {
    transition-property: all;
    transition-duration: 200ms;
}

/**** Dropdown shadow fix for z-index ****/
[role='menu'] {
    z-index: 50;
}

/* Dropdown menu content style */
.py-0.bg-white.rounded-xl {
    min-width: 200px;
    white-space: nowrap;
    overflow: hidden;
}
</style>
