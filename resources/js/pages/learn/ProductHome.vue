<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import LearnLayout from '@/layouts/LearnLayout.vue';
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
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

const completionPct = computed(() => {
    if (!props.progress.total_lessons) return 0;
    return Math.round((props.progress.completed_lessons / props.progress.total_lessons) * 100);
});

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

const typeTaglineMap: Record<string, string> = {
    'study-notes': 'The condensed body of knowledge, topic by topic',
    'lesson': 'Structured lessons that build domain by domain',
    'practice-quiz': 'Per-objective drills with instant feedback',
    'exam': 'Full-length, timed exam simulations',
    'flashcards': 'Rapid-recall drills for key terms',
    'videos': 'Expert walkthroughs of hard concepts',
    'resources': 'References, downloads and tools',
    'activities': 'Hands-on labs and exercises',
};

function iconForType(slug: string) {
    return typeIconMap[slug] ?? RectangleGroupIcon;
}

function taglineForType(slug: string) {
    return typeTaglineMap[slug] ?? 'Explore this study mode';
}

const primaryType = computed(() => props.product.types.find((t) => t.route) ?? null);

const statItems = computed(() =>
    [
        { value: props.stats.totalDomains, label: props.stats.totalDomains === 1 ? 'domain' : 'domains' },
        { value: props.stats.totalStudyNotes, label: 'study notes' },
        { value: props.stats.totalFlashcards, label: 'flashcards' },
        { value: props.stats.totalVideos, label: 'videos' },
    ].filter((s) => s.value > 0),
);

function pad(n: number): string {
    return String(n).padStart(2, '0');
}
</script>

<template>
    <LearnLayout>
        <Head :title="product.name" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">

            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="flex-1 min-w-0 space-y-5">

                <!-- Hero card -->
                <div
                    :class="[
                        'rounded-2xl border p-6',
                        isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <p :class="['text-xs font-medium mb-2', isDark ? 'text-gray-500' : 'text-gray-400']">
                        {{ course.code }} · Certification track
                    </p>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ product.name }}
                    </h1>
                    <p
                        v-if="product.short_description || product.description"
                        :class="['mt-2 text-sm leading-relaxed', isDark ? 'text-gray-400' : 'text-gray-600']"
                    >
                        {{ product.short_description || product.description }}
                    </p>

                    <!-- Stats strip -->
                    <div v-if="statItems.length" class="mt-5 flex flex-wrap gap-x-6 gap-y-2">
                        <div v-for="s in statItems" :key="s.label" class="flex items-baseline gap-1.5">
                            <span :class="['text-lg font-bold tabular-nums', isDark ? 'text-white' : 'text-gray-900']">{{ s.value }}</span>
                            <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ s.label }}</span>
                        </div>
                    </div>

                    <!-- Progress + CTA -->
                    <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <!-- Progress bar -->
                        <div v-if="progress.total_lessons > 0" class="flex-1 sm:max-w-xs">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Progress</span>
                                <span :class="['font-medium tabular-nums', isDark ? 'text-gray-300' : 'text-gray-700']">
                                    {{ progress.completed_lessons }}/{{ progress.total_lessons }} lessons
                                </span>
                            </div>
                            <div :class="['h-2 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                <div
                                    class="h-full rounded-full transition-all duration-700"
                                    :class="isDark ? 'bg-blue-400' : 'bg-[#007AFF]'"
                                    :style="{ width: completionPct + '%' }"
                                />
                            </div>
                        </div>

                        <!-- Primary CTA -->
                        <Link
                            v-if="primaryType?.route"
                            :href="route(primaryType.route, product.slug)"
                            :class="[
                                'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors shrink-0',
                                isDark ? 'bg-blue-500 hover:bg-blue-400 text-white' : 'bg-[#007AFF] hover:bg-[#006AE0] text-white',
                            ]"
                        >
                            {{ progress.completed_lessons > 0 ? 'Continue studying' : 'Begin preparation' }}
                            <ArrowRightIcon class="h-4 w-4" />
                        </Link>
                    </div>
                </div>

                <!-- Study modes -->
                <div>
                    <h2 :class="['text-sm font-semibold mb-3 px-1', isDark ? 'text-gray-400' : 'text-gray-500']">
                        Study modes
                    </h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <template v-for="t in product.types" :key="t.id">

                            <!-- Active mode -->
                            <Link
                                v-if="t.route"
                                :href="route(t.route, product.slug)"
                                :class="[
                                    'group flex items-start gap-4 rounded-2xl border p-5 transition-colors',
                                    isDark
                                        ? 'bg-gray-800 border-gray-700 hover:border-gray-600'
                                        : 'bg-white border-gray-200 hover:border-gray-300 hover:shadow-sm',
                                ]"
                            >
                                <span
                                    :class="[
                                        'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border',
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-blue-400'
                                            : 'border-gray-100 bg-gray-50 text-[#007AFF]',
                                    ]"
                                >
                                    <component :is="iconForType(t.slug)" class="h-5 w-5" />
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p :class="['text-sm font-semibold', isDark ? 'text-white' : 'text-gray-900']">{{ t.name }}</p>
                                    <p :class="['mt-0.5 text-xs leading-relaxed', isDark ? 'text-gray-500' : 'text-gray-500']">{{ taglineForType(t.slug) }}</p>
                                </div>
                                <ArrowRightIcon
                                    :class="[
                                        'h-4 w-4 shrink-0 mt-0.5 opacity-0 -translate-x-1 transition-all duration-150 group-hover:opacity-100 group-hover:translate-x-0',
                                        isDark ? 'text-gray-400' : 'text-gray-400',
                                    ]"
                                />
                            </Link>

                            <!-- Coming soon -->
                            <div
                                v-else
                                :class="[
                                    'flex items-start gap-4 rounded-2xl border border-dashed p-5 opacity-60 select-none',
                                    isDark ? 'border-gray-700' : 'border-gray-300',
                                ]"
                            >
                                <span
                                    :class="[
                                        'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border',
                                        isDark ? 'border-gray-700 bg-gray-800 text-gray-600' : 'border-gray-200 bg-gray-50 text-gray-400',
                                    ]"
                                >
                                    <component :is="iconForType(t.slug)" class="h-5 w-5" />
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p :class="['text-sm font-semibold', isDark ? 'text-gray-400' : 'text-gray-600']">{{ t.name }}</p>
                                        <span :class="['text-[10px] px-1.5 py-0.5 rounded font-medium', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']">Soon</span>
                                    </div>
                                    <p :class="['mt-0.5 text-xs', isDark ? 'text-gray-600' : 'text-gray-400']">{{ taglineForType(t.slug) }}</p>
                                </div>
                            </div>

                        </template>
                    </div>
                </div>

                <!-- Body of Knowledge -->
                <div
                    :class="[
                        'rounded-2xl border overflow-hidden',
                        isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <div
                        :class="[
                            'flex items-center justify-between px-6 py-4 border-b',
                            isDark ? 'border-gray-700' : 'border-gray-100',
                        ]"
                    >
                        <h2 :class="['text-sm font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                            Body of Knowledge
                        </h2>
                        <span :class="['text-xs tabular-nums', isDark ? 'text-gray-500' : 'text-gray-400']">
                            {{ course.domains.length }} {{ course.domains.length === 1 ? 'domain' : 'domains' }}
                        </span>
                    </div>

                    <ol v-if="course.domains.length">
                        <li
                            v-for="domain in course.domains"
                            :key="domain.id"
                            :class="[
                                'flex items-center gap-4 px-6 py-3.5 border-b last:border-b-0',
                                isDark ? 'border-gray-700 hover:bg-gray-700/40' : 'border-gray-100 hover:bg-gray-50',
                            ]"
                        >
                            <span :class="['text-xs font-mono tabular-nums w-6 shrink-0 text-right', isDark ? 'text-gray-600' : 'text-gray-400']">
                                {{ pad(domain.number) }}
                            </span>
                            <p :class="['flex-1 text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                {{ domain.name }}
                            </p>
                            <span
                                v-if="domain.lessons?.length"
                                :class="['text-xs shrink-0 tabular-nums', isDark ? 'text-gray-500' : 'text-gray-400']"
                            >
                                {{ domain.lessons.length }} {{ domain.lessons.length === 1 ? 'lesson' : 'lessons' }}
                            </span>
                        </li>
                    </ol>
                    <p v-else :class="['px-6 py-10 text-center text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                        No domains yet.
                    </p>
                </div>

            </div>
        </div>
    </LearnLayout>
</template>
