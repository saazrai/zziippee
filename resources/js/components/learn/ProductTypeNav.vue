<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useTheme } from '@/composables/useTheme';
import {
    AcademicCapIcon,
    BeakerIcon,
    BookOpenIcon,
    ClipboardDocumentListIcon,
    DocumentTextIcon,
    HomeIcon,
    PlayCircleIcon,
    RectangleGroupIcon,
    SparklesIcon,
    Squares2X2Icon,
} from '@heroicons/vue/24/outline';

interface ProductType {
    id: number;
    name: string;
    slug: string;
    route: string | null;
}

const props = defineProps<{
    product: { slug: string; types: ProductType[] };
}>();

const { isDark } = useTheme();
const page = usePage();

const typeIconMap: Record<string, any> = {
    'study-notes': DocumentTextIcon,
    'lesson': BookOpenIcon,
    'practice-quiz': ClipboardDocumentListIcon,
    'exam': BeakerIcon,
    'flashcards': AcademicCapIcon,
    'videos': PlayCircleIcon,
    'resources': RectangleGroupIcon,
    'activities': SparklesIcon,
};

function iconForType(slug: string) {
    return typeIconMap[slug] ?? RectangleGroupIcon;
}

const currentPath = computed(() => ((page.url as string) || '').split('?')[0]);

function isActivePath(href: string): boolean {
    try {
        const target = new URL(href, 'http://localhost').pathname;
        return currentPath.value === target || currentPath.value.startsWith(target + '/');
    } catch {
        return false;
    }
}

const courseHomeUrl = computed(() => route('learn.product', props.product.slug));
const isCourseHome = computed(() => {
    try {
        return currentPath.value === new URL(courseHomeUrl.value, 'http://localhost').pathname;
    } catch {
        return false;
    }
});

function isActiveType(productType: ProductType): boolean {
    if (!productType.route) return false;
    try {
        return isActivePath(route(productType.route, props.product.slug));
    } catch {
        return false;
    }
}

function desktopItemClass(active: boolean): string[] {
    return [
        'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition-all',
        active
            ? (isDark.value
                ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/40'
                : 'bg-indigo-50 text-indigo-700 border border-indigo-200')
            : (isDark.value
                ? 'text-gray-300 hover:bg-gray-700/60 border border-transparent'
                : 'text-gray-700 hover:bg-gray-100 border border-transparent'),
    ];
}

function desktopIconClass(active: boolean): string {
    return active
        ? (isDark.value ? 'text-indigo-400' : 'text-indigo-500')
        : (isDark.value ? 'text-gray-400' : 'text-gray-500');
}

function mobileItemClass(active: boolean): string[] {
    return [
        'flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 transition-all',
        active
            ? 'bg-indigo-600 text-white'
            : (isDark.value ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'),
    ];
}
</script>

<template>
    <!-- Desktop: Left product navigation -->
    <aside
        :class="[
            'hidden lg:flex flex-col w-56 shrink-0 rounded-2xl border p-3 self-start sticky top-6',
            isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
        ]"
    >
        <nav class="space-y-0.5">
            <Link :href="route('dashboard')" :class="desktopItemClass(false)">
                <Squares2X2Icon class="w-4 h-4 shrink-0" :class="desktopIconClass(false)" />
                My Dashboard
            </Link>
            <Link :href="courseHomeUrl" :class="desktopItemClass(isCourseHome)">
                <HomeIcon class="w-4 h-4 shrink-0" :class="desktopIconClass(isCourseHome)" />
                Course Home
            </Link>
        </nav>

        <p :class="['px-2 mt-4 mb-2 text-[11px] font-semibold uppercase tracking-wide', isDark ? 'text-gray-500' : 'text-gray-400']">
            Study modes
        </p>

        <nav class="space-y-0.5">
            <template v-for="t in product.types" :key="t.id">
                <!-- Active / navigable type -->
                <Link
                    v-if="t.route"
                    :href="route(t.route, product.slug)"
                    :class="desktopItemClass(isActiveType(t))"
                >
                    <component
                        :is="iconForType(t.slug)"
                        class="w-4 h-4 shrink-0"
                        :class="desktopIconClass(isActiveType(t))"
                    />
                    {{ t.name }}
                </Link>

                <!-- Disabled / coming-soon type -->
                <div
                    v-else
                    :class="[
                        'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm border border-transparent opacity-50 cursor-not-allowed select-none',
                        isDark ? 'text-gray-500' : 'text-gray-400',
                    ]"
                >
                    <component :is="iconForType(t.slug)" class="w-4 h-4 shrink-0" />
                    <span class="flex-1">{{ t.name }}</span>
                    <span :class="['text-[10px] font-medium px-1.5 py-0.5 rounded', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']">
                        Soon
                    </span>
                </div>
            </template>
        </nav>
    </aside>

    <!-- Mobile: Horizontal type strip -->
    <div
        :class="[
            'lg:hidden w-full rounded-xl border p-2 mb-0',
            isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
        ]"
    >
        <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
            <Link :href="courseHomeUrl" :class="mobileItemClass(isCourseHome)">
                <HomeIcon class="w-3.5 h-3.5 shrink-0" />
                Course Home
            </Link>
            <template v-for="t in product.types" :key="t.id">
                <Link
                    v-if="t.route"
                    :href="route(t.route, product.slug)"
                    :class="mobileItemClass(isActiveType(t))"
                >
                    <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                    {{ t.name }}
                </Link>
                <span
                    v-else
                    :class="['flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 opacity-40 cursor-not-allowed', isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                >
                    <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                    {{ t.name }}
                </span>
            </template>
        </div>
    </div>
</template>
