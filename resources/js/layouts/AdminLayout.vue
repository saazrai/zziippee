<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/shadcn/ui/avatar';
import { Button } from '@/components/shadcn/ui/button';
import { useTheme } from '@/composables/useTheme';
import { useSidebarStore } from '@/stores/sidebarStore.js';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, provide, ref, watch } from 'vue';
import { route } from 'ziggy-js';

import FlashMessage from '@/components/FlashMessage.vue';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/shadcn/ui/collapsible';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/shadcn/ui/dropdown-menu';
import Toaster from '@/components/shadcn/ui/toast/Toaster.vue';
import {
    BookOpen,
    Brain,
    Building2,
    ChevronDown,
    ChevronLeft,
    ClipboardCheck,
    Cpu,
    CreditCard,
    DollarSign,
    FileText,
    GitCompare,
    GraduationCap,
    Home,
    Layers,
    LayoutDashboard,
    ListChecks,
    LogOut,
    Moon,
    NotebookText,
    Receipt,
    RefreshCw,
    Settings,
    Shapes,
    Shield,
    Sun,
    Upload,
    User,
    Users,
} from 'lucide-vue-next';

// No props needed for the layout

const page = usePage();
const sidebarStore = useSidebarStore();

// Helper function to safely generate routes
const safeRoute = (routeName, params = {}) => {
    try {
        return route(routeName, params);
    } catch {
        // Route not found
        return '#';
    }
};

// Refs for scroll preservation
const sidebarRef = ref(null);

// Theme management
const { toggleTheme, initializeTheme } = useTheme();

// Reactive dark state — driven by data-admin-theme, not the .dark class
const isDark = ref(document.documentElement.getAttribute('data-admin-theme') === 'dark');

// Watch for DOM changes (data-admin-theme attribute drives admin dark state)
const observeThemeChanges = () => {
    const observer = new MutationObserver(() => {
        isDark.value = document.documentElement.getAttribute('data-admin-theme') === 'dark';
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class', 'data-admin-theme'],
    });

    return observer;
};

// Provide dark mode state to child components
provide('isDark', isDark);

// Toggle between light and dark admin themes
const directThemeToggle = (event) => {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const scrollY = window.scrollY;
    const html = document.documentElement;
    const current = html.getAttribute('data-admin-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';

    html.setAttribute('data-admin-theme', next);
    localStorage.setItem('adminTheme', next);

    // Sync .dark class for ShadCN components
    if (next === 'dark') {
        html.classList.add('dark');
        html.setAttribute('data-theme', 'dark');
    } else {
        html.classList.remove('dark');
        html.setAttribute('data-theme', 'light');
    }

    // Sync composable state
    try {
        toggleTheme(true);
    } catch (e) {
        console.error('Theme sync failed:', e);
    }

    requestAnimationFrame(() => {
        window.scrollTo(0, scrollY);
    });
};

// Menu structure with icons
const menuItems = computed(() => [
    {
        title: 'Overview',
        key: 'overview',
        items: [
            { title: 'Dashboard', href: safeRoute('admin.dashboard'), icon: Home },
            { title: 'Member home', href: safeRoute('dashboard'), icon: LayoutDashboard },
            // { title: 'Live Monitor', href: safeRoute('admin.monitoring.live'), icon: Activity },
            // { title: 'Analytics', href: safeRoute('admin.analytics.dashboard'), icon: BarChart3 },
        ],
    },
    {
        title: 'Course Inventory',
        key: 'inventory',
        items: [
            { title: 'Dashboard', href: safeRoute('admin.inventory.dashboard'), icon: LayoutDashboard },
            { title: 'Courses', href: safeRoute('admin.inventory.courses.index'), icon: BookOpen },
            { title: 'Agents', href: safeRoute('admin.inventory.agents.index'), icon: Cpu },
        ],
    },
    {
        title: 'Data Sync',
        key: 'data-sync',
        items: [
            { title: 'Master Data', href: safeRoute('admin.sync.masters.index'), icon: RefreshCw },
            { title: 'Course Content', href: safeRoute('admin.sync.courses.index'), icon: GitCompare },
        ],
    },
    {
        title: 'User Management',
        key: 'users',
        items: [
            { title: 'Users', href: safeRoute('admin.users.index'), icon: Users },
            { title: 'Permissions', href: safeRoute('admin.permissions.index'), icon: Shield },
            // { title: 'User Roles', href: safeRoute('admin.user-roles.index'), icon: UserCheck },
        ],
    },
    {
        title: 'Certification Catalog',
        key: 'catalog',
        items: [
            { title: 'Vendors', href: safeRoute('admin.catalog.vendors.index'), icon: Building2 },
            { title: 'Courses', href: safeRoute('admin.catalog.courses.index'), icon: GraduationCap },
            { title: 'Concepts', href: safeRoute('admin.catalog.concepts.index'), icon: Layers },
        ],
    },
    {
        title: 'Learn Content',
        key: 'learn-content',
        subcategories: [
            {
                title: 'Content',
                key: 'content',
                items: [
                    { title: 'Study Notes', href: safeRoute('admin.content.study-notes.index'), icon: NotebookText },
                    { title: 'All Questions', href: safeRoute('admin.content.questions.index'), icon: Shapes },
                    { title: 'Import Questions', href: safeRoute('admin.content.questions.import'), icon: Upload },
                ],
            },
            {
                title: 'Assessment',
                key: 'assessment',
                items: [
                    { title: 'PBQs', href: safeRoute('admin.catalog.pbqs.index'), icon: Shapes },
                    { title: 'Exam Types', href: safeRoute('admin.exam-types.index'), icon: ClipboardCheck },
                    { title: 'Exam Settings', href: safeRoute('admin.exam-settings.index'), icon: ListChecks },
                ],
            },
            {
                title: 'Settings',
                key: 'settings',
                items: [
                    { title: 'Question Types', href: safeRoute('admin.master.question-types.index'), icon: Shapes },
                    { title: 'Question Levels', href: safeRoute('admin.master.question-levels.index'), icon: Brain },
                    { title: 'Bloom Levels', href: safeRoute('admin.master.blooms.index'), icon: Brain },
                    { title: 'Difficulty Levels', href: safeRoute('admin.master.difficulty-levels.index'), icon: Brain },
                ],
            },
        ],
    },
    {
        title: 'Products & Orders',
        key: 'products-orders',
        items: [
            { title: 'Products', href: safeRoute('admin.products.index'), icon: Building2 },
            { title: 'Product Types', href: safeRoute('admin.master.product-types.index'), icon: Building2 },
            { title: 'Orders', href: safeRoute('admin.orders.index'), icon: DollarSign },
            { title: 'Enrollments', href: safeRoute('admin.enrollments.index'), icon: Users },
            { title: 'Transactions', href: safeRoute('admin.payment-transactions.index'), icon: Receipt },
            { title: 'Payment Gateways', href: safeRoute('admin.payment-gateways.index'), icon: CreditCard },
        ],
    },
    {
        title: 'System',
        key: 'system',
        items: [
            { title: 'AI Providers', href: safeRoute('admin.master.ai-providers.index'), icon: Settings },
            { title: 'Audit Logs', href: safeRoute('admin.audits.index'), icon: Shield },
            { title: 'System Logs', href: safeRoute('admin.system.logs.index'), icon: FileText },
            // { title: 'System Settings', href: safeRoute('admin.settings.index'), icon: Cog },
        ],
    },
]);

const getGroupItems = (group) => {
    if (Array.isArray(group.items)) {
        return group.items;
    }

    if (Array.isArray(group.subcategories)) {
        return group.subcategories.flatMap((subcategory) => subcategory.items ?? []);
    }

    return [];
};

// Enhanced active checking to support nested routes
const isActiveItem = (href) => {
    if (!href || href === '#') return false;
    let hrefPath = href;
    try {
        hrefPath = new URL(href).pathname;
    } catch {
        /* already relative */
    }
    let currentPath = page.url;
    try {
        currentPath = new URL(page.url).pathname;
    } catch {
        /* already relative */
    }
    currentPath = currentPath.split('?')[0];
    return currentPath === hrefPath || (hrefPath !== '/admin/dashboard' && currentPath.startsWith(hrefPath));
};

// Determine which group should be open based on current URL
const getActiveGroup = () => {
    for (const group of menuItems.value) {
        for (const item of getGroupItems(group)) {
            if (isActiveItem(item.href)) {
                return group.key;
            }
        }
    }
    return null;
};

// Store-based methods
const isGroupOpen = (groupKey) => {
    return sidebarStore.isGroupOpen(groupKey);
};

const handleGroupUpdate = (groupKey) => {
    sidebarStore.toggleGroup(groupKey);
};

// Restore scroll position from store
const restoreScrollPosition = () => {
    nextTick(() => {
        const sidebarElement = sidebarRef.value;
        if (sidebarElement && sidebarStore.scrollPosition > 0) {
            sidebarElement.scrollTop = sidebarStore.scrollPosition;
        }
    });
};

// Enhanced navigation handler with store
const handleNavigation = (href) => {
    // Save current scroll position before navigation
    const sidebarElement = sidebarRef.value;
    if (sidebarElement) {
        sidebarStore.updateScrollPosition(sidebarElement.scrollTop);
    }

    // Set navigation state for smooth transitions
    sidebarStore.setNavigating(true);

    // Use Inertia for smooth navigation
    router.visit(href, {
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            sidebarStore.setNavigating(false);
            // Restore scroll position after navigation
            nextTick(() => {
                restoreScrollPosition();
            });
        },
    });
};

// Listen for scroll events to save position
const handleSidebarScroll = () => {
    const sidebarElement = sidebarRef.value;
    if (sidebarElement) {
        sidebarStore.updateScrollPosition(sidebarElement.scrollTop);
    }
};

// Watch for URL changes to ensure active group is open
watch(
    () => page.url,
    () => {
        const activeGroup = getActiveGroup();
        if (activeGroup) {
            sidebarStore.ensureActiveGroupOpen(activeGroup);
        }
    },
    { immediate: true },
);

let themeObserver = null;

onMounted(async () => {
    // Disable activity tracking on admin pages to prevent conflicts
    window.activityTrackerAutoInit = false;

    // Initialize theme
    await initializeTheme();

    // Start observing theme changes
    themeObserver = observeThemeChanges();

    // Update initial state
    isDark.value = document.documentElement.classList.contains('dark');

    // Initialize store from localStorage
    sidebarStore.initializeFromStorage();

    // Ensure active group is open
    const activeGroup = getActiveGroup();
    if (activeGroup) {
        sidebarStore.ensureActiveGroupOpen(activeGroup);
    }

    // Restore scroll position
    restoreScrollPosition();

    // Add scroll listener
    if (sidebarRef.value) {
        sidebarRef.value.addEventListener('scroll', handleSidebarScroll);
    }
});

onBeforeUnmount(() => {
    // Cleanup theme observer
    if (themeObserver) {
        themeObserver.disconnect();
    }

    // Save current scroll position before component unmounts
    const sidebarElement = sidebarRef.value;
    if (sidebarElement) {
        sidebarStore.updateScrollPosition(sidebarElement.scrollTop);
    }

    // Clean up scroll listener
    if (sidebarRef.value) {
        sidebarRef.value.removeEventListener('scroll', handleSidebarScroll);
    }
});
</script>

<template>
    <div class="theme-transition admin-shell min-h-screen">
        <!-- Flash Messages -->
        <FlashMessage />

        <!-- Toast Notifications -->
        <Toaster />

        <!-- Floating Sidebar Card -->
        <aside
            :class="[
                'admin-sidebar theme-transition fixed top-3 bottom-3 left-3 z-50 flex w-[260px] flex-col',
                { 'opacity-95': sidebarStore.isNavigating },
            ]"
        >
            <!-- Brand (pinned top) -->
            <div class="admin-brand flex flex-shrink-0 items-center gap-3 px-4 py-4">
                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-slate-800 text-white">
                    <GraduationCap class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="admin-brand-title text-sm font-bold">Admin Panel</h2>
                    <p class="admin-brand-subtitle text-xs">zziippee</p>
                </div>
            </div>

            <div class="mx-4 flex-shrink-0 border-t border-gray-100 dark:border-gray-700/50"></div>

            <!-- Scrollable menu area -->
            <div
                ref="sidebarRef"
                class="scrollbar-thin scrollbar-thumb-gray-200 scrollbar-track-transparent dark:scrollbar-thumb-gray-600 flex-1 overflow-y-auto px-3 py-3"
            >
                <div v-for="group in menuItems" :key="group.title" class="mb-2">
                    <Collapsible :open="isGroupOpen(group.key)" @update:open="() => handleGroupUpdate(group.key)">
                        <CollapsibleTrigger
                            class="collapsible-trigger admin-group-trigger flex w-full items-center justify-between px-2 py-1.5 text-xs font-semibold tracking-widest uppercase"
                        >
                            <span>{{ group.title }}</span>
                            <ChevronDown class="chevron-icon h-3 w-3" :class="{ 'rotate-180': isGroupOpen(group.key) }" />
                        </CollapsibleTrigger>
                        <CollapsibleContent class="mt-1">
                            <nav class="space-y-0.5">
                                <template v-if="Array.isArray(group.subcategories)">
                                    <div v-for="subcategory in group.subcategories" :key="`${group.key}-${subcategory.key}`" class="mb-2 last:mb-0">
                                        <p class="admin-sidebar-title px-2 py-1 text-xs font-semibold tracking-widest uppercase">
                                            {{ subcategory.title }}
                                        </p>
                                        <button
                                            v-for="item in subcategory.items"
                                            :key="`${group.key}-${subcategory.key}-${item.title}`"
                                            @click="handleNavigation(item.href)"
                                            :class="[
                                                'menu-item group admin-nav-item flex w-full items-center rounded-lg px-3 py-2 text-left text-sm font-medium',
                                                isActiveItem(item.href) ? 'admin-nav-item-active' : '',
                                            ]"
                                        >
                                            <component
                                                :is="item.icon"
                                                :class="[
                                                    'admin-nav-icon mr-3 h-4 w-4 flex-shrink-0 transition-colors duration-200',
                                                    isActiveItem(item.href) ? 'admin-nav-icon-active' : '',
                                                ]"
                                            />
                                            <span>{{ item.title }}</span>
                                        </button>
                                    </div>
                                </template>
                                <template v-else>
                                    <button
                                        v-for="item in group.items"
                                        :key="`${group.key}-${item.title}`"
                                        @click="handleNavigation(item.href)"
                                        :class="[
                                            'menu-item group admin-nav-item flex w-full items-center rounded-lg px-3 py-2 text-left text-sm font-medium',
                                            isActiveItem(item.href) ? 'admin-nav-item-active' : '',
                                        ]"
                                    >
                                        <component
                                            :is="item.icon"
                                            :class="[
                                                'admin-nav-icon mr-3 h-4 w-4 flex-shrink-0 transition-colors duration-200',
                                                isActiveItem(item.href) ? 'admin-nav-icon-active' : '',
                                            ]"
                                        />
                                        <span>{{ item.title }}</span>
                                    </button>
                                </template>
                            </nav>
                        </CollapsibleContent>
                    </Collapsible>
                </div>
            </div>

            <!-- Sidebar footer (pinned bottom) -->
            <div class="flex-shrink-0 border-t border-gray-100 px-4 py-3 dark:border-gray-700/50">
                <div class="flex items-center gap-3">
                    <Avatar class="h-8 w-8">
                        <AvatarImage :src="`https://ui-avatars.com/api/?name=${page.props.auth.user?.name}`" />
                        <AvatarFallback>{{ page.props.auth.user?.name?.charAt(0).toUpperCase() }}</AvatarFallback>
                    </Avatar>
                    <div class="min-w-0 flex-1 text-sm">
                        <p class="admin-user-name truncate font-medium">{{ page.props.auth.user?.name }}</p>
                        <p class="admin-user-role text-xs">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main area (offset by sidebar width 260px + left margin 12px + gap 12px = 284px) -->
        <div class="ml-[284px] flex min-h-screen flex-col">
            <!-- Transparent sticky header -->
            <header class="admin-topbar theme-transition sticky top-0 z-40 flex h-16 items-center justify-end px-6">
                <div class="flex items-center gap-2">
                    <!-- Dark Mode Toggle -->
                    <Button variant="ghost" size="icon" class="rounded-full" @click="directThemeToggle($event)">
                        <Sun v-if="isDark" class="h-5 w-5 text-white" />
                        <Moon v-else class="h-5 w-5 text-gray-600" />
                    </Button>

                    <!-- Back to main site -->
                    <Button variant="outline" size="sm" asChild class="rounded-full">
                        <Link href="/dashboard" :class="['flex items-center gap-2', isDark ? 'text-white' : 'text-gray-700']">
                            <ChevronLeft class="h-4 w-4" />
                            Back to Site
                        </Link>
                    </Button>

                    <!-- User menu -->
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <Button variant="ghost" size="icon" class="rounded-full">
                                <Avatar class="h-8 w-8">
                                    <AvatarImage :src="`https://ui-avatars.com/api/?name=${page.props.auth.user?.name}`" />
                                    <AvatarFallback>{{ page.props.auth.user?.name?.charAt(0).toUpperCase() }}</AvatarFallback>
                                </Avatar>
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <DropdownMenuLabel>
                                <div class="flex flex-col space-y-1">
                                    <p class="text-sm font-medium">{{ page.props.auth.user?.name }}</p>
                                    <p class="text-muted-foreground text-xs">{{ page.props.auth.user?.email }}</p>
                                </div>
                            </DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem asChild>
                                <Link :href="route('settings.profile')" class="flex items-center gap-2">
                                    <User class="h-4 w-4" />
                                    Your Profile
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem asChild>
                                <Link :href="route('admin.system.logs.index')" class="flex items-center gap-2">
                                    <Settings class="h-4 w-4" />
                                    Settings
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem asChild>
                                <Link :href="route('logout')" method="post" as="button" class="flex w-full items-center gap-2">
                                    <LogOut class="h-4 w-4" />
                                    Sign out
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </header>

            <!-- Page Content -->
            <main :class="['admin-main flex-1 px-6 pb-6', { 'opacity-95': sidebarStore.isNavigating }]">
                <slot />
            </main>
        </div>
    </div>
</template>

<style>
/* Custom scrollbar styles for dark mode */
.scrollbar-thin {
    scrollbar-width: thin;
}

.scrollbar-thin::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

/* Dark mode scrollbar */
.dark .scrollbar-thin::-webkit-scrollbar-thumb {
    background-color: #4b5563;
    border-radius: 3px;
}

.dark .scrollbar-thin::-webkit-scrollbar-track {
    background-color: #1f2937;
}

/* Light mode scrollbar */
.scrollbar-thin::-webkit-scrollbar-thumb {
    background-color: #d1d5db;
    border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-track {
    background-color: #f3f4f6;
}

/* Smooth transitions for dark mode - be more selective */
.theme-transition {
    transition-property: background-color, border-color;
    transition-duration: 150ms;
    transition-timing-function: ease-in-out;
}

/* Interactive elements only */
button,
a,
.menu-item {
    transition-property: background-color, border-color, color, transform;
    transition-duration: 200ms;
    transition-timing-function: ease-in-out;
}

/* Collapsible elements - only transition on hover/click, not theme change */
.collapsible-trigger:hover {
    transition: color 150ms ease-in-out;
}

.chevron-icon {
    transition: transform 200ms ease-in-out;
}
</style>
