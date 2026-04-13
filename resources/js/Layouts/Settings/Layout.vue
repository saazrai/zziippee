<script setup lang="ts">
import { type NavItem, type User } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Badge } from '@/Components/shadcn/ui/badge';
import { useScrollPosition } from '@/Composables/useScrollPosition';

// Initialize scroll position preservation
useScrollPosition();

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: '/settings/profile',
        icon: '👤',
        description: 'Personal information',
    },
    {
        title: 'Password',
        href: '/settings/password',
        icon: '🔐',
        description: 'Security settings',
    },
    {
        title: 'Appearance',
        href: '/settings/appearance',
        icon: '🎨',
        description: 'Theme preferences',
    },
];

const page = usePage();
const showMobileMenu = ref(false);
const user = page.props.auth?.user as User | undefined;

const settingsNavActiveClass =
    'border border-gray-200 bg-gray-100 font-medium text-gray-900 dark:border-gray-600 dark:bg-gray-700/50 dark:text-white';

const currentPath = computed(() => {
    let u = (page.url || '').split('?')[0] || '';
    if (u.length > 1 && u.endsWith('/')) {
        u = u.slice(0, -1);
    }
    return u;
});

function isSettingsNavActive(href: string): boolean {
    return currentPath.value === href;
}

const userInitials = computed(() => {
    if (!user?.name) {
        return '';
    }
    const names = user.name.split(' ');
    return names.map((n) => n.charAt(0).toUpperCase()).join('').slice(0, 2);
});

const emailStatus = computed(() => {
    if (!user) {
        return { text: '', variant: 'secondary' as const, color: 'amber' as const };
    }
    if (user.email_verified_at) {
        return { text: 'Verified', variant: 'default' as const, color: 'green' as const };
    }
    return { text: 'Unverified', variant: 'secondary' as const, color: 'amber' as const };
});
</script>

<template>
    <!-- Mobile: settings section nav (same role as learn secondary actions) -->
    <div
        v-if="showMobileMenu"
        class="fixed inset-0 z-50 lg:hidden"
        @click="showMobileMenu = false"
    >
        <div class="fixed inset-0 bg-black/25 backdrop-blur-sm transition-opacity duration-300"></div>
        <div
            class="fixed inset-y-0 left-0 w-64 border-r border-gray-200 bg-white shadow-xl transition-transform duration-300 dark:border-gray-700 dark:bg-gray-800"
            @click.stop
        >
            <div class="p-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Settings</h2>
                <nav class="space-y-1">
                    <Link
                        v-for="item in sidebarNavItems"
                        :key="item.href"
                        :href="item.href"
                        preserve-scroll
                        class="flex items-center space-x-3 rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200"
                        :class="[
                            isSettingsNavActive(item.href)
                                ? settingsNavActiveClass
                                : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:shadow-sm dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                        ]"
                        :aria-current="isSettingsNavActive(item.href) ? 'page' : undefined"
                        @click="showMobileMenu = false"
                    >
                        <span class="text-lg">{{ item.icon }}</span>
                        <div>
                            <div class="text-sm font-medium">{{ item.title }}</div>
                            <div
                                class="text-xs"
                                :class="
                                    isSettingsNavActive(item.href)
                                        ? 'text-gray-600 dark:text-gray-400'
                                        : 'text-gray-500 dark:text-gray-500'
                                "
                            >
                                {{ item.description }}
                            </div>
                        </div>
                    </Link>
                </nav>
            </div>
        </div>
    </div>

    <div class="min-h-full">
            <div v-if="user" class="relative mb-8">
                <button
                    type="button"
                    class="absolute right-4 top-4 z-10 inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-sm font-medium text-gray-900 shadow-sm transition-colors hover:bg-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 lg:hidden"
                    @click="showMobileMenu = true"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                    Sections
                </button>
                <div
                    class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="px-6 py-8 sm:px-8">
                        <div class="flex flex-col space-y-4 sm:flex-row sm:items-center sm:space-x-6 sm:space-y-0">
                            <div class="relative">
                                <div
                                    class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 text-2xl font-bold text-white shadow-lg"
                                >
                                    {{ userInitials }}
                                </div>
                                <div
                                    class="absolute -bottom-2 -right-2 h-6 w-6 rounded-full border-2 border-white bg-green-500 shadow-sm dark:border-gray-800"
                                ></div>
                            </div>
                            <div class="min-w-0 flex-1 pr-14 sm:pr-0">
                                <h1 class="truncate text-2xl font-bold text-gray-900 dark:text-white">
                                    {{ user.name }}
                                </h1>
                                <div
                                    class="mt-2 flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-x-4 sm:space-y-0"
                                >
                                    <p class="text-gray-600 dark:text-gray-300">{{ user.email }}</p>
                                    <Badge
                                        :variant="emailStatus.variant"
                                        :class="[
                                            'w-fit border-0 px-2 py-1 text-xs',
                                            emailStatus.color === 'green'
                                                ? 'bg-green-500/20 text-green-300'
                                                : 'bg-amber-500/20 text-amber-200',
                                        ]"
                                    >
                                        <span
                                            class="mr-1.5 inline-block h-1.5 w-1.5 rounded-full"
                                            :class="
                                                emailStatus.color === 'green' ? 'bg-green-400' : 'bg-amber-400'
                                            "
                                        ></span>
                                        {{ emailStatus.text }}
                                    </Badge>
                                </div>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Member since
                                    {{
                                        new Date(user.created_at).toLocaleDateString('en-US', {
                                            month: 'long',
                                            year: 'numeric',
                                        })
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:grid lg:grid-cols-12 lg:gap-x-8">
                <aside class="hidden lg:col-span-4 lg:block xl:col-span-3">
                    <div
                        class="space-y-1 rounded-lg border border-gray-200 bg-white p-1 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:sticky lg:top-6"
                    >
                        <Link
                            v-for="item in sidebarNavItems"
                            :key="item.href"
                            :href="item.href"
                            preserve-scroll
                            class="group flex items-center space-x-3 rounded-md px-4 py-3 text-sm font-medium transition-all duration-200"
                            :class="[
                                isSettingsNavActive(item.href)
                                    ? settingsNavActiveClass
                                    : 'border border-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:shadow-sm dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
                            ]"
                            :aria-current="isSettingsNavActive(item.href) ? 'page' : undefined"
                        >
                            <span
                                class="text-xl transition-transform duration-200 group-hover:scale-110"
                                :class="isSettingsNavActive(item.href) ? 'scale-110' : ''"
                            >
                                {{ item.icon }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="font-medium leading-tight">{{ item.title }}</div>
                                <div
                                    class="text-xs leading-tight transition-colors duration-200"
                                    :class="
                                        isSettingsNavActive(item.href)
                                            ? 'text-gray-600 dark:text-gray-400'
                                            : 'text-gray-500 dark:text-gray-500'
                                    "
                                >
                                    {{ item.description }}
                                </div>
                            </div>
                        </Link>
                    </div>
                </aside>

                <div class="min-w-0 lg:col-span-8 xl:col-span-9">
                    <slot />
                </div>
            </div>
    </div>
</template>
