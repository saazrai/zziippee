<script setup lang="ts">
import CookieConsentBanner from '@/components/CookieConsentBanner.vue';
import Dropdown from '@/components/Dropdown.vue';
import LearnSidebar from '@/components/learn/LearnSidebar.vue';
import NavigationLoader from '@/components/NavigationLoader.vue';
import { Button } from '@/components/shadcn/ui/button';
import { useTheme } from '@/composables/useTheme';
import { Link, usePage } from '@inertiajs/vue3';
import { Moon, Sun } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watchEffect } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps<{
    pageTitle?: string;
}>();

const page = usePage();
const user = page.props.auth?.user as { name?: string; email?: string } | undefined;
const pageTitle = computed(() => props.pageTitle || '');

const { toggleTheme } = useTheme();

const isDashboard = computed(() => route().current('dashboard'));

const settingsBreadcrumb = computed(() => {
    const url = page.url || '';
    if (!url.startsWith('/settings')) {
        return null;
    }
    const parent = { label: 'Settings', href: route('settings.profile') };
    if (url.startsWith('/settings/profile')) {
        return { ...parent, current: { label: 'Profile', href: route('settings.profile') } };
    }
    if (url.startsWith('/settings/password')) {
        return { ...parent, current: { label: 'Password', href: route('settings.password') } };
    }
    if (url.startsWith('/settings/appearance')) {
        return { ...parent, current: { label: 'Appearance', href: route('settings.appearance') } };
    }
    return { ...parent, current: { label: 'Settings', href: route('settings.profile') } };
});

const showingSidebar = ref(false);
const isMobile = ref(false);

const updateScreen = () => {
    isMobile.value = typeof window !== 'undefined' && window.innerWidth < 1024;
    if (!isMobile.value) {
        showingSidebar.value = false;
    }
};

onMounted(() => {
    updateScreen();
    window.addEventListener('resize', updateScreen);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateScreen);
});

watchEffect(() => {
    if (typeof document === 'undefined') {
        return;
    }
    document.body.style.overflow = showingSidebar.value && isMobile.value ? 'hidden' : '';
});
</script>

<template>
    <div class="flex min-h-screen bg-gray-200 dark:bg-gray-900">
        <NavigationLoader />

        <transition name="learn-slide">
            <LearnSidebar v-if="showingSidebar || !isMobile" class="fixed top-0 left-0 z-50 lg:static" @close="showingSidebar = false" />
        </transition>

        <div v-if="isMobile && showingSidebar" class="fixed inset-0 z-40 bg-black/50 lg:hidden" aria-hidden="true" @click="showingSidebar = false" />

        <div class="flex min-h-screen flex-1 flex-col bg-gray-200 px-2 pb-8 md:px-4 lg:px-8 dark:bg-gray-900">
            <header class="shrink-0 pt-3 lg:pt-4">
                <div
                    class="mx-auto flex h-14 max-w-7xl items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="flex min-w-0 flex-1 items-center gap-2 sm:gap-3">
                        <button
                            type="button"
                            class="inline-flex shrink-0 items-center justify-center rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden dark:text-gray-300 dark:hover:bg-gray-700"
                            aria-label="Open menu"
                            @click="showingSidebar = !showingSidebar"
                        >
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <nav
                            v-if="settingsBreadcrumb"
                            class="flex min-w-0 items-center gap-1.5 text-sm font-semibold text-gray-900 lg:text-base dark:text-white"
                            aria-label="Breadcrumb"
                        >
                            <div
                                :href="settingsBreadcrumb.href"
                                preserve-scroll
                                class="shrink-0 truncate hover:text-blue-600 dark:hover:text-blue-400"
                            >
                                {{ settingsBreadcrumb.label }}
                            </div>
                            <span class="shrink-0 text-gray-400 dark:text-gray-500" aria-hidden="true">→</span>
                            <span class="min-w-0 truncate text-gray-600 dark:text-gray-300">
                                {{ settingsBreadcrumb.current.label }}
                            </span>
                        </nav>
                        <div
                            v-else-if="isDashboard"
                            :href="route('dashboard')"
                            class="truncate py-2 text-2xl font-semibold text-gray-900 lg:text-2xl dark:text-white"
                        >
                            Dashboard
                        </div>
                        <div v-else-if="pageTitle" class="truncate py-2 text-2xl font-semibold text-gray-900 lg:text-2xl dark:text-white">
                            {{ pageTitle }}
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                        <Button
                            variant="ghost"
                            size="icon"
                            class="text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                            @click="toggleTheme(false)"
                        >
                            <Sun class="hidden h-5 w-5 dark:block dark:text-white" />
                            <Moon class="h-5 w-5 text-gray-700 dark:hidden" />
                        </Button>

                        <div v-if="user">
                            <Dropdown
                                align="right"
                                width="48"
                                :content-classes="'py-1 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700'"
                            >
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="inline-flex max-w-[12rem] items-center rounded-lg border border-transparent bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-700/80 dark:text-gray-200 dark:hover:bg-gray-700"
                                    >
                                        <span class="truncate">{{ user.name }}</span>
                                        <svg class="ms-2 h-4 w-4 shrink-0 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </button>
                                </template>
                                <template #content>
                                    <!-- Admin Access (only show for admin/super-admin/moderator users) -->
                                    <Link
                                        v-if="
                                            $page.props.auth.roles &&
                                            ($page.props.auth.roles.includes('admin') ||
                                                $page.props.auth.roles.includes('super-admin') ||
                                                $page.props.auth.roles.includes('moderator'))
                                        "
                                        :href="route('admin.dashboard')"
                                        class="block w-full px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30"
                                    >
                                        Admin Panel
                                    </Link>
                                    <Link
                                        :href="route('settings.profile')"
                                        preserve-scroll
                                        class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-gray-700"
                                    >
                                        Account settings
                                    </Link>
                                    <Link
                                        :href="route('logout')"
                                        method="post"
                                        as="button"
                                        class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-gray-700"
                                    >
                                        Log out
                                    </Link>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>
            </header>

            <main class="min-h-0 min-w-0 flex-1 py-8" @click="showingSidebar = false">
                <div class="mx-auto w-full max-w-7xl min-w-0">
                    <slot />
                </div>
            </main>
        </div>

        <CookieConsentBanner />
    </div>
</template>

<style scoped>
.learn-slide-enter-active,
.learn-slide-leave-active {
    transition: transform 0.25s ease;
}
.learn-slide-enter-from,
.learn-slide-leave-to {
    transform: translateX(-100%);
}
@media (min-width: 1024px) {
    .learn-slide-enter-from,
    .learn-slide-leave-to {
        transform: none;
    }
}
</style>
