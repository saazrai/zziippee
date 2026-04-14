<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import LearnLayout from '@/Layouts/LearnLayout.vue';
import { useTheme } from '@/Composables/useTheme';
import {
    BookOpenIcon,
    DocumentTextIcon,
    PlayCircleIcon,
    AcademicCapIcon,
    ClipboardDocumentListIcon,
    BeakerIcon,
    RectangleGroupIcon,
    SparklesIcon,
    ArrowRightIcon,
} from '@heroicons/vue/24/outline';

interface ProductType {
    id: number;
    name: string;
    slug: string;
    route: string | null;
}

interface Props {
    course: {
        id: number;
        name: string;
        code?: string;
        domains: Array<{
            id: number;
            number: number;
            name: string;
            slug: string;
            lessons: Array<{ id: number; name: string; slug: string }>;
        }>;
    };
    product: {
        id: number;
        name: string;
        slug: string;
        description?: string;
        short_description?: string;
        types: ProductType[];
    };
    progress: {
        completed_lessons: number;
        total_lessons: number;
    };
    stats: {
        totalDomains: number;
        totalStudyNotes: number;
        totalFlashcards: number;
        totalVideos: number;
    };
}

const props = defineProps<Props>();
const { isDark } = useTheme();
const isDarkMode = isDark;
const page = usePage();

// Map product type slug → icon component
const typeIconMap: Record<string, any> = {
    'study-notes': DocumentTextIcon,
    'lesson':      BookOpenIcon,
    'domain':      ClipboardDocumentListIcon,
    'exam':        BeakerIcon,
    'flashcards':  AcademicCapIcon,
    'videos':      PlayCircleIcon,
    'resources':   RectangleGroupIcon,
    'activities':  SparklesIcon,
};

function iconForType(slug: string) {
    return typeIconMap[slug] ?? RectangleGroupIcon;
}

function isActiveType(productType: ProductType): boolean {
    if (!productType.route) return false;
    const url = page.url || '';
    // matches /learn/{product}/lessons etc.
    const segment = productType.route.split('.').pop();
    return url.includes(`/${segment}`);
}

const completionPct = computed(() => {
    if (!props.progress.total_lessons) return 0;
    return Math.round((props.progress.completed_lessons / props.progress.total_lessons) * 100);
});
</script>

<template>
    <LearnLayout>
        <Head :title="product.name" />

        <div :class="['flex gap-6', isDarkMode ? 'text-white' : 'text-gray-900']">

            <!-- Left: Product Type Navigation -->
            <aside
                :class="[
                    'hidden lg:flex flex-col w-56 shrink-0 rounded-2xl border p-3 self-start sticky top-6',
                    isDarkMode
                        ? 'bg-gray-800 border-gray-700'
                        : 'bg-white border-gray-200',
                ]"
            >
                <p :class="['px-2 mb-2 text-[11px] font-semibold uppercase tracking-wide', isDarkMode ? 'text-gray-500' : 'text-gray-400']">
                    Study modes
                </p>

                <nav class="space-y-0.5">
                    <template v-for="t in product.types" :key="t.id">
                        <!-- Active / navigable type -->
                        <Link
                            v-if="t.route"
                            :href="route(t.route, product.slug)"
                            :class="[
                                'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition-all',
                                isActiveType(t)
                                    ? (isDarkMode
                                        ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/40'
                                        : 'bg-indigo-50 text-indigo-700 border border-indigo-200')
                                    : (isDarkMode
                                        ? 'text-gray-300 hover:bg-gray-700/60 border border-transparent'
                                        : 'text-gray-700 hover:bg-gray-100 border border-transparent'),
                            ]"
                        >
                            <component
                                :is="iconForType(t.slug)"
                                class="w-4 h-4 shrink-0"
                                :class="isActiveType(t) ? (isDarkMode ? 'text-indigo-400' : 'text-indigo-500') : (isDarkMode ? 'text-gray-400' : 'text-gray-500')"
                            />
                            {{ t.name }}
                        </Link>

                        <!-- Disabled / coming-soon type -->
                        <div
                            v-else
                            :class="[
                                'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm border border-transparent opacity-50 cursor-not-allowed select-none',
                                isDarkMode ? 'text-gray-500' : 'text-gray-400',
                            ]"
                        >
                            <component :is="iconForType(t.slug)" class="w-4 h-4 shrink-0" />
                            <span class="flex-1">{{ t.name }}</span>
                            <span :class="['text-[10px] font-medium px-1.5 py-0.5 rounded', isDarkMode ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']">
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
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                ]"
            >
                <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <template v-for="t in product.types" :key="t.id">
                        <Link
                            v-if="t.route"
                            :href="route(t.route, product.slug)"
                            :class="[
                                'flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                                isActiveType(t)
                                    ? 'bg-indigo-600 text-white'
                                    : (isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'),
                            ]"
                        >
                            <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                            {{ t.name }}
                        </Link>
                        <span
                            v-else
                            :class="['flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 opacity-40 cursor-not-allowed', isDarkMode ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                        >
                            <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                            {{ t.name }}
                        </span>
                    </template>
                </div>
            </div>

            <!-- Right: Main content -->
            <div class="flex-1 min-w-0 space-y-6">

                <!-- Product header -->
                <div
                    :class="[
                        'rounded-2xl border p-6',
                        isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p :class="['text-xs font-semibold uppercase tracking-wide mb-1', isDarkMode ? 'text-indigo-400' : 'text-indigo-500']">
                                {{ course.code }}
                            </p>
                            <h1 :class="['text-2xl font-bold truncate', isDarkMode ? 'text-white' : 'text-gray-900']">
                                {{ product.name }}
                            </h1>
                            <p v-if="product.short_description || product.description" :class="['mt-1 text-sm line-clamp-2', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                {{ product.short_description || product.description }}
                            </p>
                        </div>
                        <Link
                            :href="route('learn.lessons.index', product.slug)"
                            class="shrink-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            Start learning
                            <ArrowRightIcon class="w-4 h-4" />
                        </Link>
                    </div>

                    <!-- Progress bar -->
                    <div class="mt-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <span :class="['text-xs font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                Progress
                            </span>
                            <span :class="['text-xs font-semibold', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                {{ progress.completed_lessons }} / {{ progress.total_lessons }} lessons
                            </span>
                        </div>
                        <div :class="['h-2 rounded-full overflow-hidden', isDarkMode ? 'bg-gray-700' : 'bg-gray-200']">
                            <div
                                class="h-full bg-indigo-500 rounded-full transition-all duration-500"
                                :style="{ width: completionPct + '%' }"
                            />
                        </div>
                    </div>

                    <!-- Quick stats -->
                    <div class="mt-4 flex flex-wrap gap-4 text-sm">
                        <span :class="['flex items-center gap-1', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            <ClipboardDocumentListIcon class="w-4 h-4" />
                            {{ stats.totalDomains }} domains
                        </span>
                        <span v-if="stats.totalStudyNotes" :class="['flex items-center gap-1', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            <DocumentTextIcon class="w-4 h-4" />
                            {{ stats.totalStudyNotes }} study notes
                        </span>
                        <span v-if="stats.totalFlashcards" :class="['flex items-center gap-1', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            <AcademicCapIcon class="w-4 h-4" />
                            {{ stats.totalFlashcards }} flashcards
                        </span>
                        <span v-if="stats.totalVideos" :class="['flex items-center gap-1', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            <PlayCircleIcon class="w-4 h-4" />
                            {{ stats.totalVideos }} videos
                        </span>
                    </div>
                </div>

                <!-- Course outline -->
                <div
                    :class="[
                        'rounded-2xl border',
                        isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <div :class="['px-6 py-4 border-b', isDarkMode ? 'border-gray-700' : 'border-gray-100']">
                        <h2 :class="['text-base font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">
                            Course outline
                        </h2>
                    </div>
                    <ul class="divide-y" :class="isDarkMode ? 'divide-gray-700' : 'divide-gray-100'">
                        <li
                            v-for="domain in course.domains"
                            :key="domain.id"
                            :class="['flex items-center gap-4 px-6 py-3.5', isDarkMode ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
                        >
                            <span
                                :class="[
                                    'flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold',
                                    isDarkMode ? 'bg-indigo-900/40 text-indigo-400' : 'bg-indigo-50 text-indigo-600',
                                ]"
                            >
                                {{ domain.number }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p :class="['text-sm font-medium truncate', isDarkMode ? 'text-gray-200' : 'text-gray-800']">
                                    {{ domain.name }}
                                </p>
                                <p v-if="domain.lessons?.length" :class="['text-xs mt-0.5', isDarkMode ? 'text-gray-500' : 'text-gray-400']">
                                    {{ domain.lessons.length }} {{ domain.lessons.length === 1 ? 'lesson' : 'lessons' }}
                                </p>
                            </div>
                        </li>
                        <li v-if="!course.domains.length" class="px-6 py-8 text-center">
                            <p :class="['text-sm', isDarkMode ? 'text-gray-500' : 'text-gray-400']">No domains yet.</p>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </LearnLayout>
</template>
