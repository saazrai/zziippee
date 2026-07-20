<script setup lang="ts">
import { ArrowRightOnRectangleIcon, BookOpenIcon, RectangleStackIcon, Squares2X2Icon, UserCircleIcon } from '@heroicons/vue/24/outline';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';

defineEmits<{ close: [] }>();

const page = usePage();

const dashboardActive = computed(() => route().current('dashboard'));

const learnActive = computed(() => {
    const url = page.url || '';
    return url === '/learn' || url.startsWith('/learn/');
});

const certificationsActive = computed(() => (page.url || '').startsWith('/certifications'));

const settingsActive = computed(() => (page.url || '').startsWith('/settings'));

/** Subtle selected state */
const navActiveClass = 'border border-gray-200 bg-gray-100 font-medium text-gray-900 dark:border-gray-600 dark:bg-gray-700/50 dark:text-white';
</script>

<template>
    <aside
        class="theme-transition my-3 ms-3 h-screen w-64 shrink-0 overflow-y-auto rounded-2xl border border-gray-200 bg-white shadow-xl dark:border-gray-700 dark:bg-gray-800"
    >
        <div class="mb-8 p-4 pb-0">
            <Link
                :href="route('home')"
                class="flex items-center gap-2 font-semibold text-gray-900 hover:text-gray-700 dark:text-white dark:hover:text-white/90"
                @click="$emit('close')"
            >
                <span class="text-lg tracking-tight">zziippee</span>
            </Link>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Learn</p>
        </div>

        <nav class="space-y-1 px-4" aria-label="Learn navigation">
            <Link
                :href="route('dashboard')"
                preserve-scroll
                :class="[
                    'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                    dashboardActive
                        ? navActiveClass
                        : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                ]"
                @click="$emit('close')"
            >
                <Squares2X2Icon
                    class="h-5 w-5 shrink-0"
                    :class="dashboardActive ? 'text-gray-700 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400'"
                />
                Dashboard
            </Link>

            <Link
                :href="route('library.index')"
                preserve-scroll
                :class="[
                    'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                    learnActive
                        ? navActiveClass
                        : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                ]"
                @click="$emit('close')"
            >
                <BookOpenIcon
                    class="h-5 w-5 shrink-0"
                    :class="learnActive ? 'text-gray-700 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400'"
                />
                My library
            </Link>

            <Link
                :href="route('certifications.index')"
                preserve-scroll
                :class="[
                    'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                    certificationsActive
                        ? navActiveClass
                        : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                ]"
                @click="$emit('close')"
            >
                <RectangleStackIcon
                    class="h-5 w-5 shrink-0"
                    :class="certificationsActive ? 'text-gray-700 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400'"
                />
                Certifications
            </Link>
        </nav>

        <hr class="mx-4 my-6 h-px border-0 bg-gray-200 dark:bg-gray-700" />

        <nav class="space-y-1 px-4 pb-4" aria-label="Account">
            <Link
                :href="route('settings.profile')"
                :preserve-scroll="settingsActive"
                :aria-current="settingsActive ? 'page' : undefined"
                :class="[
                    'flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                    settingsActive
                        ? navActiveClass
                        : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                ]"
                @click="$emit('close')"
            >
                <UserCircleIcon
                    class="h-5 w-5 shrink-0"
                    :class="settingsActive ? 'text-gray-700 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400'"
                />
                Account settings
            </Link>
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-left text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white"
                @click="$emit('close')"
            >
                <ArrowRightOnRectangleIcon class="h-5 w-5 shrink-0 text-gray-500 dark:text-gray-400" />
                Log out
            </Link>
        </nav>
    </aside>
</template>
