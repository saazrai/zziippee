<template>
    <StudyLayout
        :course="course"
        :product="product"
        :page-title="currentStudyNote?.title || 'Study Note'"
        :page-description="currentStudyNote ? `${currentStudyNote.level} • ${currentStudyNote.topic?.domain?.name || 'General'}` : 'Loading...'"
        :back-url="`/learn/${product.slug}/study-notes`"
        back-text="Back to Study Notes"
        :current-topic-id="currentTopicId"
        :blocks="allBlocksForSidebar"
        :activeBlockId="activeBlockId"
        :showNavigation="true"
        :showBlocksSidebar="true"
        :currentDifficulty="currentDifficulty"
        :placementTestTaken="placementTestTaken"
        :showDifficultySelector="true"
        :is-focus-mode="isFocusMode"
        @difficulty-change="handleDifficultyChange"
        @scroll-to-block="handleScrollToBlock"
    >
        <template #header-status v-if="currentStudyNote">
            <!-- Progress indicator -->
            <div class="progress-indicator-badge">
                <div class="flex items-center gap-2">
                    <div class="progress-dot"></div>
                    <span class="progress-text">{{ topicProgress }}% Complete</span>
                </div>
            </div>
        </template>

        <template #header-actions v-if="currentStudyNote">
            <!-- Study controls -->
            <div class="flex items-center gap-3">
                <!-- Focus mode toggle -->
                <button @click="toggleFocusMode" :class="['action-button secondary', { active: isFocusMode }]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    {{ isFocusMode ? 'Exit Focus' : 'Focus Mode' }}
                </button>
            </div>
        </template>

        <!-- Topic Introduction Section -->
        <div v-if="topic && (topic.exam_refs || topic.objectives)" class="topic-introduction mb-8">
            <!-- Topic Header -->
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h2 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white">
                        {{ topic.name }}
                    </h2>
                    <div class="flex items-center gap-3 text-sm">
                        <span class="font-medium text-gray-600 dark:text-gray-400"> Topic Code: {{ topic.code }} </span>
                        <span class="text-gray-300 dark:text-gray-600">•</span>
                        <span class="text-gray-600 dark:text-gray-400">
                            {{ topic.domain?.name || 'General' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Exam References -->
            <div v-if="topic.exam_refs" class="mb-6">
                <h3 class="mb-3 text-lg font-semibold text-blue-800 dark:text-blue-300">
                    <svg class="mr-2 inline-block h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                        <path
                            fill-rule="evenodd"
                            d="M4 5a2 2 0 012-2 1 1 0 000 2H4v10a2 2 0 002 2h8a2 2 0 002-2V5h-2a1 1 0 100-2 2 2 0 012 2v10a4 4 0 01-4 4H6a4 4 0 01-4-4V5z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    Exam References
                </h3>
                <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 dark:border-blue-900/60 dark:bg-blue-950/50">
                    <div v-if="parsedExamRefs" class="flex items-start gap-3">
                        <span class="rounded-lg bg-blue-100 px-3 py-1 text-sm font-medium text-blue-800 dark:bg-blue-900/70 dark:text-blue-200">
                            Domain {{ parsedExamRefs.domain }} - Section {{ parsedExamRefs.section }}
                        </span>
                        <p class="flex-1 text-sm leading-relaxed text-blue-900 dark:text-blue-200">
                            {{ parsedExamRefs.name }}
                        </p>
                    </div>
                    <p v-else class="text-sm leading-relaxed text-blue-900 dark:text-blue-200">
                        {{ topic.exam_refs }}
                    </p>
                </div>
            </div>

            <!-- Learn objectives -->
            <div v-if="topic.objectives">
                <h3 class="mb-3 text-lg font-semibold text-emerald-800 dark:text-emerald-300">
                    <svg class="mr-2 inline-block h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    Learn objectives
                </h3>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/50">
                    <div
                        v-html="parseObjectives(topic.objectives)"
                        :class="[
                            'prose prose-sm max-w-none text-emerald-900 dark:text-emerald-100',
                            isDarkMode ? 'prose-invert' : '',
                            'prose-li:marker:text-emerald-600 dark:prose-li:marker:text-emerald-400 prose-li:my-1',
                        ]"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="study-flow-container">
            <!-- Loading State -->
            <div v-if="loading" class="flex items-center justify-center py-12">
                <div class="text-center">
                    <div class="mx-auto h-16 w-16 animate-spin rounded-full border-b-2 border-blue-600"></div>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">Loading study content...</p>
                </div>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="py-12 text-center">
                <div class="mb-6 inline-flex items-center justify-center">
                    <div :class="['rounded-full p-6', isDarkMode ? 'bg-red-900/30' : 'bg-red-100']">
                        <svg class="h-16 w-16 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                            />
                        </svg>
                    </div>
                </div>
                <h3 :class="['mb-2 text-xl font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Failed to Load Study Content</h3>
                <p :class="['mb-6 text-base', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                    {{ error }}
                </p>
                <button @click="reloadContent" class="primary-button">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                        />
                    </svg>
                    Retry
                </button>
            </div>

            <!-- Study Content -->
            <div v-else-if="visibleBlocks && visibleBlocks.length > 0" class="study-content">
                <!-- Progressive Block Display - All Accessible Blocks -->
                <div class="progressive-blocks-container">
                    <!-- All Blocks Display -->
                    <div class="blocks-list">
                        <div v-for="block in getAccessibleBlocks()" :key="block.id" class="block-wrapper mb-6">
                            <!-- Match admin workspace: one bordered article per block (read-only; no edit/generate). -->
                            <article
                                :id="`block-${block.id}`"
                                class="p-6 text-gray-800 dark:text-gray-100"
                                :class="{
                                    'opacity-50': block.isLocked,
                                    'pointer-events-none': block.isLocked,
                                }"
                                :style="{ opacity: block.opacity || 1 }"
                            >
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                            Section {{ getSidebarBlockNumber(block.id) }}
                                        </span>
                                        <span class="block-type-badge text-xs" :class="block.type">
                                            {{ getBlockTypeLabel(block.type) }}
                                        </span>
                                        <span v-if="block.is_completed || readBlocks.has(block.id)" class="text-green-600 dark:text-green-400">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div v-if="block.isLocked" class="block-status-notice locked mb-4">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    <span>Complete the previous quiz to unlock this content</span>
                                </div>

                                <!-- Quiz -->
                                <div v-if="block.type === 'quiz'" class="quiz-block">
                                    <div v-if="block.title" class="quiz-header">
                                        <h2 class="block-title text-lg font-semibold text-gray-900 dark:text-gray-100">{{ block.title }}</h2>
                                    </div>

                                    <div v-if="block.content?.instructions" class="quiz-instructions">
                                        {{ block.content.instructions }}
                                    </div>

                                    <div
                                        v-if="(block.is_completed || readBlocks.has(block.id)) && block.content?.markdown"
                                        class="sn-study-prose markdown-content block-prose-content prose prose-base mb-4 max-w-none"
                                        :class="effectiveDarkMode ? 'prose-invert' : ''"
                                        v-html="renderMarkdown(block.content.markdown)"
                                    />

                                    <div
                                        v-if="(block.content?.questions && block.content.questions.length > 0) || block.content?.question"
                                        class="quiz-question"
                                    >
                                        <QuizBlockComponent
                                            :block="block"
                                            :block-id="block.id"
                                            :checkpoint-number="getSidebarBlockNumber(block.id)"
                                            :is-dark-mode="effectiveDarkMode"
                                            :product-slug="product?.slug"
                                            @quiz-started="handleQuizStarted"
                                            @quiz-completed="handleQuizCompleted"
                                            @quiz-error="handleQuizError"
                                        />
                                    </div>

                                    <div v-else class="quiz-completed">
                                        <p class="text-gray-600 dark:text-gray-400">This quiz block has no questions configured.</p>
                                        <button type="button" @click="() => markBlockAsCompleted(block)" class="primary-button mt-4">
                                            Mark as Complete
                                        </button>
                                    </div>
                                </div>

                                <!-- Exam objectives (synthetic block from topic metadata) -->
                                <div v-else-if="block.type === 'exam_objectives'" class="space-y-4">
                                    <h3 v-if="block.title" class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ block.title }}</h3>
                                    <div
                                        v-if="block.content?.exam_refs"
                                        class="rounded-lg border border-blue-100 bg-blue-50 p-4 text-sm text-blue-900 dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-200"
                                    >
                                        <p class="mb-1 font-semibold text-blue-800 dark:text-blue-300">Exam references</p>
                                        <p class="whitespace-pre-wrap">
                                            {{
                                                typeof block.content.exam_refs === 'string'
                                                    ? block.content.exam_refs
                                                    : JSON.stringify(block.content.exam_refs)
                                            }}
                                        </p>
                                    </div>
                                    <div
                                        v-if="block.content?.objectives"
                                        class="rounded-lg border border-emerald-100 bg-emerald-50 p-4 text-sm dark:border-emerald-900/60 dark:bg-emerald-950/50"
                                    >
                                        <p class="mb-2 font-semibold text-emerald-800 dark:text-emerald-300">Learn objectives</p>
                                        <div
                                            class="sn-study-prose prose prose-sm max-w-none text-emerald-900 dark:text-emerald-100"
                                            :class="effectiveDarkMode ? 'prose-invert' : ''"
                                            v-html="
                                                parseObjectives(
                                                    typeof block.content.objectives === 'string'
                                                        ? block.content.objectives
                                                        : String(block.content.objectives ?? ''),
                                                )
                                            "
                                        />
                                    </div>
                                </div>

                                <!-- Read-only body: same order as admin workspace (image → structured → markdown → raw). -->
                                <template v-else>
                                    <h3 v-if="block.title" class="mb-3 text-lg font-semibold text-gray-900 dark:text-gray-100">{{ block.title }}</h3>
                                    <div v-if="block.type === 'case_study'" class="case-study-header mb-3">
                                        <span class="case-study-badge">Case Study</span>
                                    </div>

                                    <figure v-if="block.type === 'image' && imageBlockSrcForBlock(block)" class="space-y-2">
                                        <img
                                            :src="imageBlockSrcForBlock(block)"
                                            :alt="imageBlockContent(block)?.alt || ''"
                                            class="mx-auto max-h-96 rounded"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                        <figcaption
                                            v-if="imageBlockContent(block)?.caption"
                                            class="text-center text-xs text-gray-500 dark:text-gray-400"
                                        >
                                            {{ imageBlockContent(block).caption }}
                                        </figcaption>
                                    </figure>
                                    <StudyNoteBlockRenderer
                                        v-else-if="getStructuredContent(block.content)"
                                        :content="getStructuredContent(block.content)"
                                        :is-dark-mode="effectiveDarkMode"
                                    />
                                    <div
                                        v-else-if="renderMarkdown(block.content?.markdown || block.content)"
                                        class="sn-study-prose prose prose-base dark:prose-invert max-w-none text-gray-800 dark:text-gray-100 [&_a]:underline"
                                        v-html="renderMarkdown(block.content?.markdown || block.content)"
                                    />
                                    <pre
                                        v-else
                                        class="overflow-x-auto rounded-md border border-gray-200 bg-gray-50 p-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                                        >{{ stringifyContent(block.content) }}</pre
                                    >
                                </template>

                                <div
                                    v-if="block.type !== 'quiz' && !block.is_completed && !readBlocks.has(block.id)"
                                    class="block-end-marker"
                                    :data-block-id="block.id"
                                    style="margin-top: 40px"
                                >
                                    <div class="py-8 text-center">
                                        <div class="inline-flex flex-col items-center gap-4">
                                            <div class="text-sm text-gray-400 dark:text-gray-500">End of section</div>
                                            <button type="button" @click="() => markBlockAsCompleted(block)" class="primary-button">
                                                Mark as Complete & Continue
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- Progress Overview -->
                <div class="progress-overview">
                    <h3 class="progress-title">Topic Progress</h3>
                    <div class="progress-bar">
                        <div class="progress-fill" :style="{ width: `${topicProgress}%` }"></div>
                    </div>
                    <div class="progress-stats">
                        <span>{{ getCompletedInteractiveCount() }} of {{ getInteractiveBlockCount() }} blocks completed</span>
                        <span>{{ completedCheckpoints.size }} checkpoints passed</span>
                    </div>
                </div>
            </div>

            <!-- No Content State -->
            <div v-else class="py-12 text-center">
                <!-- Check if this is because everything is completed -->
                <div v-if="allLevelsCompleted" class="mastery-complete">
                    <svg class="text-gold-500 mx-auto mb-4 h-20 w-20" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                        />
                    </svg>
                    <h2 class="mb-4 text-3xl font-bold">Topic Mastery Achieved!</h2>
                    <p class="mb-8 text-lg text-gray-600 dark:text-gray-400">You've completed all levels for this topic. Incredible work!</p>

                    <div class="mastery-stats">
                        <div class="stat-card">
                            <span class="stat-value">{{ getTotalBlocksCompleted() }}</span>
                            <span class="stat-label">Blocks Completed</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value">{{ getLevelsCompleted() }}</span>
                            <span class="stat-label">Levels Mastered</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value">{{ getTimeSpent() }}</span>
                            <span class="stat-label">Time Invested</span>
                        </div>
                    </div>

                    <div class="mastery-actions">
                        <Link :href="`#block-${visibleBlocks[0]?.id}`" class="primary-button large" @click.prevent="scrollToFirstBlock">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                />
                            </svg>
                            Review Content
                        </Link>

                        <Link
                            v-if="props.nextNote"
                            :href="
                                route('learn.study-notes.slug', {
                                    product: props.product?.slug,
                                    topicSlug: props.nextNote.slug,
                                })
                            "
                            class="secondary-button large"
                        >
                            Next Topic →
                        </Link>

                        <button @click="viewCertificate" class="text-button">View Achievement Certificate</button>
                    </div>
                </div>

                <!-- Regular no content message -->
                <div v-else>
                    <p :class="['text-lg', isDarkMode ? 'text-gray-400' : 'text-gray-600']">No study content available for this topic.</p>
                </div>
            </div>
        </div>
    </StudyLayout>
</template>

<script setup>
import StudyLayout from '@/layouts/StudyLayout.vue';
import { showToast } from '@/utils/dialogService';
import { renderStudyNoteMarkdown } from '@/utils/studyNoteMarkdown';
import DOMPurify from 'dompurify';
import { computed, inject, nextTick, onMounted, ref, watch } from 'vue';
// import ExamObjectivesBlock from '@/components/learn/ExamObjectivesBlock.vue'
// import MilestoneTransition from '@/components/learn/MilestoneTransition.vue'
import QuizBlockComponent from '@/components/learn/QuizBlockComponent.vue';
import StudyNoteBlockRenderer from '@/components/learn/StudyNoteBlockRenderer.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { route } from 'ziggy-js';

const { props: pageProps } = usePage();

/**
 * Normalize block content from API/DB: JSON columns may arrive as objects or JSON strings.
 * Some pipelines store { "markdown": "..." } as a string inside `content`.
 */
const extractMarkdownString = (raw) => {
    if (raw == null) return '';

    let current = raw;
    for (let depth = 0; depth < 4; depth++) {
        if (typeof current === 'string') {
            const trimmed = current.trim();
            if (trimmed.startsWith('{') && /"markdown"\s*:/.test(trimmed)) {
                try {
                    current = JSON.parse(current);
                    continue;
                } catch {
                    return current;
                }
            }
            return current;
        }
        if (typeof current === 'object') {
            if (typeof current.markdown === 'string') {
                return current.markdown;
            }
            if (typeof current.body === 'string') {
                return current.body;
            }
            if (typeof current.text === 'string') {
                return current.text;
            }
            return '';
        }
        return '';
    }
    return typeof current === 'string' ? current : '';
};

// Props
const props = defineProps({
    studyNote: Object,
    blocks: {
        type: Array,
        default: () => [],
    },
    totalCheckpoints: {
        type: Number,
        default: 0,
    },
    completedCheckpoints: {
        type: Number,
        default: 0,
    },
    course: Object,
    product: Object,
    topic: Object,
    previousNote: Object,
    nextNote: Object,
    needsGeneration: {
        type: Boolean,
        default: false,
    },
    studyDuration: {
        type: Number,
        default: 0,
    },
    knowledgeCheckEnabled: {
        type: Boolean,
        default: false,
    },
    activeKnowledgeCheck: {
        type: Object,
        default: null,
    },
    timerConfig: {
        type: Object,
        default: () => ({ required_time: 5 }),
    },
    kcHistory: {
        type: Array,
        default: () => [],
    },
    hasPreviousAttempts: {
        type: Boolean,
        default: false,
    },
    knowledgeCheck: {
        type: Object,
        default: null,
    },
    courseId: [String, Number],
    difficultySettings: {
        type: Object,
        default: null,
    },
    completedBlocks: {
        type: Array,
        default: () => [],
    },
});

// Refs
const isDarkMode = inject('isDarkMode', ref(false));
/** Match admin workspace / StudyNoteBlockRenderer dark styling when inject is unset. */
const effectiveDarkMode = computed(() => {
    if (Boolean(isDarkMode?.value)) return true;
    if (typeof document !== 'undefined') {
        return document.documentElement.classList.contains('dark');
    }
    return false;
});
const isFocusMode = ref(false);
const toggleFocusMode = () => {
    isFocusMode.value = !isFocusMode.value;
};
const loading = ref(true);
const error = ref(null);
const scrollY = ref(0);

// Difficulty level state - initialize from props (beginner matches default DB block tags when no placement/settings)
const currentDifficulty = ref('beginner');
const placementTestTaken = ref(false);

// Level completion stats
const levelCompletionStats = ref({});

// Study data from props
const currentStudyNote = computed(() => props.studyNote);
const currentTopicId = computed(() => {
    // Try to get topic ID from multiple sources
    if (props.topic?.id) return props.topic.id;
    if (props.studyNote?.topic_id) return props.studyNote.topic_id;
    if (props.studyNote?.topic?.id) return props.studyNote.topic.id;
    return null;
});
const allBlocks = ref([]);
const activeBlockIndex = ref(0);
const activeBlockId = ref(null);
const readBlocks = ref(new Set());
const completedCheckpoints = ref(new Set());
const blockStartTimes = ref({});

const normalizeDifficultyLevels = (raw) => {
    if (raw == null) return [];
    if (Array.isArray(raw)) return raw.filter(Boolean);
    if (typeof raw === 'string') {
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed.filter(Boolean) : [];
        } catch {
            return [];
        }
    }
    return [];
};

// Check if a filtered block should be shown based on checkpoint completion
const shouldShowBlockFiltered = (block, index, filteredBlocks) => {
    // For the filtered list, we work with the already filtered blocks
    const blocksBefore = filteredBlocks.slice(0, index);

    // If this is the first block, it's always unlocked
    if (blocksBefore.length === 0) return true;

    // Find the last quiz block before this one
    const lastQuizBefore = blocksBefore.filter((b) => b.type === 'quiz').pop(); // Get the last quiz

    // If there's a quiz before this block, it must be completed
    if (lastQuizBefore) {
        return completedCheckpoints.value.has(lastQuizBefore.id);
    }

    // If no quiz before, block is unlocked
    return true;
};

// This function is no longer needed since exam objectives are now part of allBlocks
// Kept for reference only
const createExamObjectivesBlock = () => {
    if (!props.topic?.exam_refs && !props.topic?.objectives) return null;

    return {
        id: 'exam-objectives',
        type: 'exam_objectives',
        title: 'Exam references & learn objectives',
        content: {
            exam_refs: props.topic.exam_refs,
            objectives: props.topic.objectives,
        },
        sort_order: -1, // Ensure it's first
        is_required: true,
        difficulty_levels: ['beginner', 'intermediate', 'advanced'],
        isRecommended: true,
        isLocked: false,
        isDisabled: false,
        opacity: 1,
        interactive: true,
        is_completed: readBlocks.value.has('exam-objectives'),
    };
};

// All blocks for sidebar display with proper status mapping
const allBlocksForSidebar = computed(() => {
    if (!allBlocks.value || allBlocks.value.length === 0) {
        return [];
    }

    // Map all blocks with their current status
    return allBlocks.value.map((block, index) => {
        const isCompleted = readBlocks.value.has(block.id) || completedCheckpoints.value.has(block.id);

        // Check if block should be locked based on previous quiz completion
        const isLocked = !shouldShowBlockFiltered(block, index, allBlocks.value);

        return {
            ...block,
            is_completed: isCompleted,
            isLocked: isLocked,
            isDisabled: false,
            interactive: !isLocked,
            opacity: 1,
        };
    });
});

const visibleBlocks = computed(() => {
    if (!allBlocks.value.length) return [];

    // Force reactivity by accessing the size
    const readBlocksSize = readBlocks.value.size;

    // Get set of completed block IDs for faster lookup
    const completedBlockIds = new Set(props.completedBlocks || []);

    // Map all blocks with progressive quiz-based unlocking
    const mappedBlocks = allBlocks.value.map((block, index) => {
        const isUnlocked = shouldShowBlockFiltered(block, index, allBlocks.value);

        // Check if this specific block was already completed
        const isAlreadyCompleted = completedBlockIds.has(block.id) || completedCheckpoints.value.has(block.id) || readBlocks.value.has(block.id);

        return {
            ...block,
            isRecommended: true,
            isLocked: !isUnlocked && !isAlreadyCompleted, // Don't lock if already completed
            isDisabled: false,
            opacity: isUnlocked || isAlreadyCompleted ? 1 : 0.5,
            interactive: isUnlocked || isAlreadyCompleted,
            is_completed: isAlreadyCompleted,
        };
    });

    return mappedBlocks;
});

// Quiz state
const currentQuizQuestionIndex = ref(0);
const selectedOptions = ref([]);
const showResults = ref(false);

// Computed
const currentBlock = computed(() => {
    const block = visibleBlocks.value[activeBlockIndex.value];
    // Update activeBlockId whenever current block changes
    if (block && block.id !== activeBlockId.value) {
        activeBlockId.value = block.id;
    }
    return block;
});

// Check if current answer is correct - based on backend response
const isAnswerCorrect = computed(() => {
    if (!currentBlock.value || currentBlock.value.type !== 'quiz') return false;

    // Get the completion data from the current block
    const completion = allBlocks.value.find((b) => b.id === currentBlock.value.id)?.completion_data;

    return completion?.is_correct || false;
});

// Update activeBlockId when currentBlock changes
watch(
    currentBlock,
    (newBlock) => {
        const newId = newBlock?.id || null;
        activeBlockId.value = newId;
    },
    { immediate: true },
);

// Also watch activeBlockIndex to ensure sync
watch(
    activeBlockIndex,
    (newIndex) => {
        const block = visibleBlocks.value[newIndex];
        if (block && block.id !== activeBlockId.value) {
            activeBlockId.value = block.id;
        }
    },
    { immediate: true },
);

// Ensure we're always showing a valid block
watch(
    visibleBlocks,
    (newBlocks) => {
        if (newBlocks.length > 0) {
            // If current block index is invalid, reset to first block
            if (activeBlockIndex.value >= newBlocks.length || activeBlockIndex.value < 0) {
                activeBlockIndex.value = 0;
            }
            // If we're on the study note for the first time (no active block), start at first block
            if (activeBlockId.value === null) {
                activeBlockIndex.value = 0;
            }

            // Ensure activeBlockId is synced with activeBlockIndex
            const currentBlock = newBlocks[activeBlockIndex.value];
            if (currentBlock && currentBlock.id !== activeBlockId.value) {
                activeBlockId.value = currentBlock.id;
            }
        }
    },
    { immediate: true },
);

// Extract quiz questions from the current block's content
const currentQuizQuestions = computed(() => {
    if (!currentBlock.value || currentBlock.value.type !== 'quiz') return [];

    // Handle quiz content that might be in content.questions array
    if (currentBlock.value.content?.questions && Array.isArray(currentBlock.value.content.questions)) {
        return currentBlock.value.content.questions;
    }

    // Handle single question in content directly
    if (currentBlock.value.content?.question || currentBlock.value.content?.content) {
        return [currentBlock.value.content];
    }

    // Handle quiz content that might be parsed from markdown
    if (currentBlock.value.content?.markdown) {
        // Extract questions from markdown if they exist
        // This is a simplified approach - adjust based on your actual markdown structure
        try {
            const lines = currentBlock.value.content.markdown.split('\n');
            const questions = [];
            let currentQuestion = null;

            for (const line of lines) {
                if (line.startsWith('**Question')) {
                    if (currentQuestion) questions.push(currentQuestion);
                    currentQuestion = {
                        content: line.replace(/\*\*Question \d+:\*\*/, '').trim(),
                        question: line.replace(/\*\*Question \d+:\*\*/, '').trim(),
                        options: [],
                        question_type_id: 1,
                    };
                } else if (line.match(/^[A-D]\)/)) {
                    if (currentQuestion) {
                        currentQuestion.options.push(line.substring(3).trim());
                    }
                }
            }
            if (currentQuestion) questions.push(currentQuestion);
            return questions;
        } catch (e) {
            // Error parsing quiz questions
            return [];
        }
    }

    return [];
});

const currentQuizQuestion = computed(() => {
    const questions = currentQuizQuestions.value;
    if (!questions || questions.length === 0) return null;
    return questions[currentQuizQuestionIndex.value];
});

const topicProgress = computed(() => {
    if (!visibleBlocks.value.length) return 0;

    // Count interactive blocks for user's current difficulty level
    const interactiveBlocks = visibleBlocks.value.filter((b) => b.interactive);
    if (interactiveBlocks.length === 0) return 0;

    const completedCount = interactiveBlocks.filter((b) => {
        if (b.type === 'quiz') {
            return completedCheckpoints.value.has(b.id);
        }
        return readBlocks.value.has(b.id);
    }).length;

    return Math.round((completedCount / interactiveBlocks.length) * 100);
});

const canNavigatePrevious = computed(() => {
    if (activeBlockIndex.value <= 0) return false;

    // Check if previous block exists (allow navigation even if not interactive)
    const prevBlock = visibleBlocks.value[activeBlockIndex.value - 1];
    return prevBlock !== undefined;
});

const canNavigateNext = computed(() => {
    const isLastBlock = activeBlockIndex.value >= visibleBlocks.value.length - 1;
    if (isLastBlock) {
        // Last block
        return false;
    }

    const currentBlock = visibleBlocks.value[activeBlockIndex.value];
    const nextBlock = visibleBlocks.value[activeBlockIndex.value + 1];

    // Evaluate navigation

    // Check if there's a next block
    if (!nextBlock) {
        // No next block
        return false;
    }

    // For quiz blocks, must complete before moving forward
    if (currentBlock && currentBlock.type === 'quiz') {
        // Check if quiz has been answered and results shown
        if (!showResults.value || !isAnswerCorrect.value) {
            // Quiz not completed or incorrect
            return false;
        }
    }

    // Allow navigation to any block (even if not interactive)
    // Navigation allowed
    return true;
});

// Methods
const handleDifficultyChange = async (newDifficulty) => {
    currentDifficulty.value = newDifficulty;

    // Save preference to backend using Inertia partial reload
    router.post(
        route('learn.difficulty.update', { product: props.product?.slug }),
        {
            topic_id: props.topic?.id || props.studyNote?.topic_id,
            lesson_id: props.topic?.lesson_id || props.studyNote?.topic?.lesson_id,
            domain_id: props.topic?.domain_id || props.studyNote?.topic?.domain_id,
            difficulty: newDifficulty,
        },
        {
            only: ['difficultySettings'], // Only reload difficulty settings
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                // Don't show toast notification when changing difficulty
                // The UI already updates to reflect the change
            },
            onError: (errors) => {
                showToast('error', 'Failed to save preference');
                showToast('error', 'Failed to save preference');
            },
        },
    );
};

// Scroll to first block
const scrollToFirstBlock = () => {
    if (visibleBlocks.value.length > 0) {
        const firstBlock = visibleBlocks.value[0];
        const firstBlockElement = document.getElementById(`block-${firstBlock.id}`);
        if (firstBlockElement) {
            firstBlockElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            // Add small offset to show the block header
            setTimeout(() => window.scrollBy(0, -100), 500);
        }
    }
};

// Handle scroll to block from sidebar click
const handleScrollToBlock = (blockId) => {
    const blockElement = document.getElementById(`block-${blockId}`);
    if (blockElement) {
        blockElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // Add small offset to show the block header
        setTimeout(() => window.scrollBy(0, -100), 500);

        // Update active block to match clicked block
        const index = visibleBlocks.value.findIndex((b) => String(b.id) === String(blockId));
        if (index >= 0) {
            activeBlockIndex.value = index;
            activeBlockId.value = blockId;
        }
    }
};

const initializeFromProps = () => {
    try {
        loading.value = true;
        error.value = null;

        // Initialize from props
        if (props.studyNote) {
            // Start with exam objectives block if it exists
            const blocks = [];

            if (props.topic?.exam_refs || props.topic?.objectives) {
                blocks.push({
                    id: 'exam-objectives',
                    type: 'exam_objectives',
                    title: 'Exam references & learn objectives',
                    content: {
                        exam_refs: props.topic.exam_refs,
                        objectives: props.topic.objectives,
                        topic_name: props.topic.name,
                    },
                    sort_order: -1,
                    is_required: true,
                    difficulty_levels: ['beginner', 'intermediate', 'advanced'],
                    isRecommended: true,
                    isLocked: false,
                    isDisabled: false,
                    opacity: 1,
                    interactive: true,
                    is_completed: false,
                });
            } else {
            }

            // Add all other blocks
            blocks.push(...(props.blocks || []));

            allBlocks.value = blocks;

            // Initialize completed blocks from props
            if (props.completedBlocks && props.completedBlocks.length > 0) {
                // Create new Sets to ensure reactivity
                const newReadBlocks = new Set(readBlocks.value);
                const newCompletedCheckpoints = new Set(completedCheckpoints.value);

                props.completedBlocks.forEach((blockId) => {
                    newReadBlocks.add(blockId);
                    const block = allBlocks.value.find((b) => b.id === blockId);
                    if (block && block.type === 'quiz') {
                        newCompletedCheckpoints.add(blockId);
                    }
                });

                readBlocks.value = newReadBlocks;
                completedCheckpoints.value = newCompletedCheckpoints;
            }

            // Always start at the first block (index 0)
            activeBlockIndex.value = 0;

            // After blocks are loaded, ensure we scroll to the first block
            nextTick(() => {
                if (visibleBlocks.value.length > 0) {
                    activeBlockIndex.value = 0;
                    // Set the initial activeBlockId
                    const firstBlock = visibleBlocks.value[0];
                    if (firstBlock) {
                        activeBlockId.value = firstBlock.id;
                    }
                    scrollToCurrentBlock();
                }
            });

            loading.value = false;
        } else {
            loading.value = false;
        }
    } catch (err) {
        console.error('❌ Error in initializeFromProps:', err);
        error.value = err.message;
        loading.value = false;
    }
};

const renderMarkdown = (content) => {
    const markdown = extractMarkdownString(content);
    if (!markdown) return '';
    return renderStudyNoteMarkdown(markdown);
};

const safeImageSrc = (src) => {
    if (typeof src !== 'string' || !src.trim()) return '';
    try {
        const url = new URL(src.trim(), typeof window !== 'undefined' ? window.location.origin : undefined);
        if (!['http:', 'https:'].includes(url.protocol)) return '';
        if (typeof window !== 'undefined' && url.pathname.startsWith('/images/study-notes/')) {
            return new URL(`${url.pathname}${url.search}${url.hash}`, window.location.origin).toString();
        }
        return url.toString();
    } catch {
        return '';
    }
};

/** Same content resolution as admin `CourseWorkspace` so learner view matches author preview. */
const hasMarkdownBody = (content) => {
    if (!content || typeof content !== 'object' || Array.isArray(content)) return false;
    const md = content.markdown ?? content.body;
    return typeof md === 'string' && md.trim().length > 0;
};

const isLegacyStructuredContent = (content) => {
    if (!content || typeof content !== 'object' || Array.isArray(content)) return false;
    if (hasMarkdownBody(content)) return false;
    if (typeof content.opening === 'string' && content.opening.trim() !== '') return true;
    if (Array.isArray(content.key_points) && content.key_points.some((item) => String(item ?? '').trim() !== '')) return true;
    if (Array.isArray(content.exam_focus) && content.exam_focus.some((item) => String(item ?? '').trim() !== '')) return true;
    if (typeof content.must_know === 'string' && content.must_know.trim() !== '') return true;
    if (typeof content.formula === 'string' && content.formula.trim() !== '') return true;
    if (typeof content.mnemonic === 'string' && content.mnemonic.trim() !== '') return true;
    if (Array.isArray(content.comparison) && content.comparison.length > 0) return true;
    if (Array.isArray(content.process) && content.process.some((item) => String(item ?? '').trim() !== '')) return true;
    if (Array.isArray(content.table) && content.table.length > 0) return true;
    if (typeof content.example === 'string' && content.example.trim() !== '') return true;
    if (typeof content.cross_reference === 'string' && content.cross_reference.trim() !== '') return true;
    if (typeof content.caution === 'string' && content.caution.trim() !== '') return true;
    if (typeof content.exam_tip === 'string' && content.exam_tip.trim() !== '') return true;
    return false;
};

const getStructuredContent = (raw) => {
    if (raw && typeof raw === 'object' && !Array.isArray(raw) && isLegacyStructuredContent(raw)) {
        return raw;
    }
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (trimmed.startsWith('{')) {
            try {
                const parsed = JSON.parse(trimmed);
                if (parsed && typeof parsed === 'object' && !Array.isArray(parsed) && isLegacyStructuredContent(parsed)) {
                    return parsed;
                }
            } catch {
                return null;
            }
        }
    }
    return null;
};

const stringifyContent = (content) => {
    if (content == null) return 'No content available.';
    if (typeof content === 'string') return content;
    try {
        return JSON.stringify(content, null, 2);
    } catch {
        return String(content);
    }
};

const imageBlockContent = (block) => {
    if (!block || block.type !== 'image') return null;
    let raw = block.content;
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (trimmed.startsWith('{')) {
            try {
                raw = JSON.parse(trimmed);
            } catch {
                return null;
            }
        }
    }
    return raw && typeof raw === 'object' && !Array.isArray(raw) ? raw : null;
};

const imageBlockSrcForBlock = (block) => {
    const content = imageBlockContent(block);
    const src = content && typeof content.src === 'string' ? content.src : '';
    return safeImageSrc(src);
};

const getBlockTypeLabel = (type) => {
    const labels = {
        content: 'Content',
        text: 'Content',
        quiz: 'Knowledge Check',
        case_study: 'Case Study',
    };
    return labels[type] || type;
};

// Parse objectives into HTML list format
const parseObjectives = (objectives) => {
    if (!objectives) return '';

    // Split by newlines and filter empty lines
    const lines = objectives.split('\n').filter((line) => line.trim());

    // Check if already formatted as list items
    if (objectives.includes('<li>') || objectives.includes('</li>')) {
        return objectives;
    }

    // Convert to HTML list
    let html = '<ul class="list-disc list-inside space-y-2">';
    lines.forEach((line) => {
        // Remove any leading bullet points or numbers
        const cleanedLine = line.replace(/^[\d\-\*\.]+\s*/, '').trim();
        if (cleanedLine) {
            html += `<li>${DOMPurify.sanitize(cleanedLine, { USE_PROFILES: { html: false } })}</li>`;
        }
    });
    html += '</ul>';

    return html;
};

// Parse exam refs from JSON string
const parsedExamRefs = computed(() => {
    if (!props.topic?.exam_refs) return null;

    try {
        // Try to parse as JSON
        const parsed = JSON.parse(props.topic.exam_refs);
        return parsed;
    } catch (e) {
        // If not JSON, return null to use fallback display
        return null;
    }
});

const navigateToPreviousBlock = () => {
    if (!canNavigatePrevious.value) return;

    // Simply go to the previous block
    const prevIndex = activeBlockIndex.value - 1;

    if (prevIndex >= 0) {
        activeBlockIndex.value = prevIndex;
        resetQuizState();
        scrollToCurrentBlock();
    }
};

const navigateToNextBlock = () => {
    if (!canNavigateNext.value) return;

    const currentBlock = visibleBlocks.value[activeBlockIndex.value];

    // Mark current block as completed and track via Inertia
    if (currentBlock) {
        // Update local state
        if (!readBlocks.value.has(currentBlock.id)) {
            const newReadBlocks = new Set(readBlocks.value);
            newReadBlocks.add(currentBlock.id);
            readBlocks.value = newReadBlocks;
        }
        // Track completion via API - skip exam objectives (frontend-only)
        if (currentBlock.id !== 'exam-objectives') {
            axios
                .post(
                    route('api.study-note-blocks.track-interaction', {
                        product: props.product.slug,
                        blockId: currentBlock.id,
                    }),
                    {
                        action: 'view',
                        completion_time: Date.now() - (blockStartTimes.value[currentBlock.id] || Date.now()),
                    },
                )
                .catch(() => {});
        }

        saveProgress();
    }

    // Move to the next block
    const nextIndex = activeBlockIndex.value + 1;

    if (nextIndex < visibleBlocks.value.length) {
        activeBlockIndex.value = nextIndex;
        resetQuizState();
        scrollToCurrentBlock();

        // Track start time separately without mutating computed property
        blockStartTimes.value[visibleBlocks.value[nextIndex]?.id] = Date.now();
    }
};

const scrollToCurrentBlock = () => {
    nextTick(() => {
        // Find the block-nav-header element
        const blockNavHeader = document.querySelector('.block-nav-header');
        if (blockNavHeader) {
            // Scroll to the block-nav-header instead of the block content
            blockNavHeader.scrollIntoView({ behavior: 'smooth', block: 'start' });
            // Add a small offset to show the border clearly
            window.scrollBy(0, -20);
        }
    });
};

// Unlock and reveal next block - auto-advance after quiz
const unlockAndRevealNextBlock = () => {
    const nextBlockIndex = activeBlockIndex.value + 1;

    if (nextBlockIndex < visibleBlocks.value.length) {
        const nextBlock = visibleBlocks.value[nextBlockIndex];

        // Update the active block index to move to the next block
        activeBlockIndex.value = nextBlockIndex;

        // Track start time for the new block
        if (nextBlock) {
            blockStartTimes.value[nextBlock.id] = Date.now();
        }

        // Force a refresh of visibleBlocks by updating completion state
        // This will cause the shouldShowBlockFiltered logic to unlock the next block
        nextTick(() => {
            // Show notification
            showToast('success', 'Next section unlocked! Continue reading...', { duration: 2000 });

            // Re-setup scroll observer to include new block
            setTimeout(() => {
                setupScrollObserver();
            }, 300);

            // Scroll smoothly to the next block after a delay
            setTimeout(() => {
                const nextBlockElement = document.querySelector(`#block-${nextBlock.id}`);
                if (nextBlockElement) {
                    nextBlockElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start',
                        inline: 'nearest',
                    });
                    // Add small offset to show the block header
                    setTimeout(() => window.scrollBy(0, -100), 500);
                }
            }, 500);
        });
    }
};

const resetQuizState = () => {
    currentQuizQuestionIndex.value = 0;
    selectedOptions.value = [];
    showResults.value = false;
};

// Format question for QuizTypes components
const formatQuestionForComponent = (question) => {
    if (!question) return null;

    // Format question

    // Ensure options is an array
    const options = Array.isArray(question.options) ? question.options : [];

    // Pass through correct_options as-is (already text values from database)
    const correctOptions = question.correct_options || [];

    // Parse settings if it's a string
    let settings = question.settings || {};
    if (typeof settings === 'string') {
        try {
            settings = JSON.parse(settings);
        } catch (e) {
            // Settings parse error
            settings = {};
        }
    }

    const formatted = {
        id: question.id,
        content: question.content || question.question || 'No question text available',
        options: options,
        correct_options: correctOptions, // Pass text values directly
        feedback: question.feedback || {},
        justifications: question.justifications || [], // Pass justifications array for each option
        type: question.question_type_id || question.type || 1,
        settings: settings,
    };

    // Question formatted

    return formatted;
};

// Handle answer selection from Type1 component
const handleAnswerSelection = (answer) => {
    // Type1 emits an array, even for single selection
    selectedOptions.value = Array.isArray(answer) ? answer : [answer];
};

const submitAnswer = () => {
    if (selectedOptions.value.length === 0) return;

    // Submit to backend and let it validate
    completeQuizBlock();
};

const tryAgain = () => {
    // Reset the quiz state to allow another attempt
    showResults.value = false;
    selectedOptions.value = [];
};

const skipQuiz = () => {
    // Mark the quiz as completed even though it was incorrect
    // This allows users to continue after struggling
    showToast('info', 'Quiz skipped. You can continue to the next block.');
    completeQuizBlock();
};

const markBlockAsRead = async () => {
    if (!currentBlock.value) return;

    try {
        // Mark the block as completed
        const newReadBlocks = new Set(readBlocks.value);
        newReadBlocks.add(currentBlock.value.id);
        readBlocks.value = newReadBlocks;

        // For quiz blocks, also mark as checkpoint completed
        if (currentBlock.value.type === 'quiz') {
            const newCompletedCheckpoints = new Set(completedCheckpoints.value);
            newCompletedCheckpoints.add(currentBlock.value.id);
            completedCheckpoints.value = newCompletedCheckpoints;
        }

        // Save progress
        saveProgress();

        // Auto-navigate to next block after a short delay
        setTimeout(() => {
            if (canNavigateNext.value) {
                navigateToNextBlock();
            }
        }, 1000);
    } catch (error) {
        showToast('error', 'Failed to mark block as complete');
        showToast('error', 'Failed to mark block as complete');
    }
};

// Mark a specific block as completed (used by auto-completion and manual buttons)
const markBlockAsCompleted = async (block) => {
    if (!block) return;

    try {
        // Mark the block as completed
        const newReadBlocks = new Set(readBlocks.value);
        newReadBlocks.add(block.id);
        readBlocks.value = newReadBlocks;

        // For quiz blocks, also mark as checkpoint completed
        if (block.type === 'quiz') {
            const newCompletedCheckpoints = new Set(completedCheckpoints.value);
            newCompletedCheckpoints.add(block.id);
            completedCheckpoints.value = newCompletedCheckpoints;
        }

        // Save progress
        saveProgress();

        // Track completion for non-special blocks (exam-objectives is frontend-only)
        if (block.id !== 'exam-objectives') {
            axios
                .post(
                    route('api.study-note-blocks.track-interaction', {
                        product: props.product.slug,
                        blockId: block.id,
                    }),
                    {
                        action: 'view',
                        completion_time: 5,
                    },
                )
                .catch(() => {});
        }

        // Only auto-navigate for manual completion (not auto-completion)
        if (block.id === currentBlock.value?.id) {
            // Auto-navigate to next block after a short delay
            setTimeout(() => {
                if (canNavigateNext.value) {
                    navigateToNextBlock();
                }
            }, 1000);
        }
    } catch (error) {
        console.error('Failed to mark block as complete:', error);
        showToast('error', 'Failed to mark block as complete');
    }
};

const completeQuizBlock = async () => {
    if (!currentBlock.value) return;

    try {
        // Mark the quiz block as completed - create new Sets to trigger reactivity
        const newCompletedCheckpoints = new Set(completedCheckpoints.value);
        newCompletedCheckpoints.add(currentBlock.value.id);
        completedCheckpoints.value = newCompletedCheckpoints;

        const newReadBlocks = new Set(readBlocks.value);
        newReadBlocks.add(currentBlock.value.id);
        readBlocks.value = newReadBlocks;

        // Don't mark is_completed on the block itself as it causes the quiz to disappear
        // We track completion state in completedCheckpoints and readBlocks sets instead

        // Track the interaction with the backend via API
        if (props.product) {
            axios
                .post(
                    route('api.study-note-blocks.track-interaction', {
                        product: props.product.slug,
                        blockId: currentBlock.value.id,
                    }),
                    {
                        action: 'answer',
                        selected_options: selectedOptions.value,
                        completion_time: 10,
                        question_type: currentBlock.value.question_type_id || 1,
                    },
                )
                .then((res) => {
                    const isCorrect = res.data?.is_correct;
                    showResults.value = true;
                    if (isCorrect) {
                        showToast('success', 'Correct! Great job!');
                        setTimeout(() => {
                            unlockAndRevealNextBlock();
                        }, 1500);
                    } else {
                        showToast('error', 'Not quite right. Keep trying!');
                    }
                })
                .catch(() => {});
        }

        saveProgress();

        // Don't reset quiz state here - keep showing the answer review
        // The Next button should now be enabled since the quiz is completed

        // Force reactivity update for canNavigateNext
        nextTick(() => {
            // Quiz completed
        });
    } catch (error) {
        showToast('error', 'Failed to save quiz progress');
        showToast('error', 'Failed to save progress');
    }
};

// Show progression options after passing a checkpoint
const showProgressionOptions = async () => {
    const score = calculateQuizScore();
    const passed = score >= getPassingScore();

    if (!passed) {
        showToast('info', 'Try again to unlock the next level');
        return;
    }

    // Determine available options based on current difficulty
    const options = [];

    if (currentDifficulty.value === 'beginner') {
        options.push({
            label: 'Level Up to Intermediate',
            icon: '🚀',
            action: () => {
                handleDifficultyChange('intermediate');
                showToast('success', "Congratulations! You've advanced to Intermediate level");
            },
        });
        options.push({
            label: 'Continue as Beginner',
            icon: '➡️',
            action: () => navigateToNextBlock(),
        });
    } else if (currentDifficulty.value === 'intermediate') {
        options.push({
            label: 'Level Up to Advanced',
            icon: '🏆',
            action: () => {
                handleDifficultyChange('advanced');
                showToast('success', "Excellent! You've reached Advanced level");
            },
        });
        options.push({
            label: 'Continue as Intermediate',
            icon: '➡️',
            action: () => navigateToNextBlock(),
        });
    } else if (currentDifficulty.value === 'advanced') {
        showToast('success', '🏆 Topic Mastered! Expert-level understanding achieved!');
        // Mark topic as completed
        if (props.topic) {
            await markTopicCompleted();
        }
    }

    // TODO: Show progression modal with options
    // For now, just show the first option
    if (options.length > 0) {
        options[0].action();
    }
};

const calculateQuizScore = () => {
    // Simplified - in real implementation track all quiz answers
    return 85; // Placeholder
};

const getPassingScore = () => {
    const scores = {
        beginner: 70,
        intermediate: 80,
        advanced: 85,
    };
    return scores[currentDifficulty.value] || 80;
};

const markCurrentBlockComplete = async () => {
    const currentBlock = visibleBlocks.value[activeBlockIndex.value];

    if (currentBlock && !readBlocks.value.has(currentBlock.id)) {
        // Add to read blocks
        const newReadBlocks = new Set(readBlocks.value);
        newReadBlocks.add(currentBlock.id);
        readBlocks.value = newReadBlocks;

        axios
            .post(
                route('api.study-note-blocks.track-interaction', {
                    product: props.product.slug,
                    blockId: currentBlock.id,
                }),
                {
                    action: 'view',
                    completion_time: Date.now() - (blockStartTimes.value[currentBlock.id] || Date.now()),
                },
            )
            .then(() => {
                showToast('success', 'Topic completed!');
                nextTick(() => {});
            })
            .catch(() => {});
        saveProgress();
    }
};

const markTopicCompleted = async () => {
    // TODO: Implement topic completion tracking
    // Mark topic completed
};

const saveAndExit = () => {
    // Save current progress
    saveProgress();

    // Show confirmation
    showToast('success', 'Progress saved! Come back anytime to continue.');

    // Navigate back to study notes list after a short delay
    setTimeout(() => {
        router.visit(route('learn.study-notes.index', { product: props.product.slug }));
    }, 1500);
};

const getBloomLevelsForDifficulty = (difficulty) => {
    const mapping = {
        beginner: [1, 2],
        intermediate: [3, 4],
        advanced: [5, 6],
    };
    return mapping[difficulty] || [1, 2];
};

const handleToggleFocusMode = (enabled) => {
    isFocusMode.value = enabled;
};

// Helper functions for block counting
const getCurrentVisibleBlockNumber = () => {
    if (!visibleBlocks.value.length) return 0;

    // Since all visible blocks are now relevant to user's level, just return current index + 1
    return activeBlockIndex.value + 1;
};

const getVisibleBlockCount = () => {
    // All visible blocks are now relevant
    return visibleBlocks.value.length;
};

const getCompletedInteractiveCount = () => {
    return visibleBlocks.value.filter((b) => {
        if (b.type === 'quiz') {
            return completedCheckpoints.value.has(b.id);
        }
        return readBlocks.value.has(b.id);
    }).length;
};

const getInteractiveBlockCount = () => {
    // All visible blocks are interactive for the user's level
    return visibleBlocks.value.length;
};

// Mastery completion helpers
const allLevelsCompleted = computed(() => {
    // Check if we have no visible blocks because everything is completed
    const completedIds = new Set(props.completedBlocks || []);
    const allBlocksCompleted = allBlocks.value.every(
        (block) => completedIds.has(block.id) || completedCheckpoints.value.has(block.id) || readBlocks.value.has(block.id),
    );

    return allBlocksCompleted && allBlocks.value.length > 0;
});

const getTotalBlocksCompleted = () => {
    return props.completedBlocks?.length || 0;
};

const getLevelsCompleted = () => {
    // Count unique difficulty levels in completed blocks
    const levels = new Set();
    allBlocks.value.forEach((block) => {
        if (props.completedBlocks?.includes(block.id)) {
            normalizeDifficultyLevels(block.difficulty_levels).forEach((level) => levels.add(level));
        }
    });
    return levels.size;
};

const getTimeSpent = () => {
    // This would come from backend tracking
    return '2h 34m';
};

const viewCertificate = () => {
    // Navigate to certificate page or show modal
    showToast('info', 'Certificate feature coming soon!');
};

// Get all accessible blocks (unlocked or completed)
const getAccessibleBlocks = () => {
    return visibleBlocks.value.filter((block) => {
        // Show all blocks that are either unlocked or already completed
        return !block.isLocked || block.is_completed || readBlocks.value.has(block.id);
    });
};

// Get count of completed blocks
const getCompletedBlocksCount = () => {
    return visibleBlocks.value.filter((block) => block.is_completed || readBlocks.value.has(block.id) || completedCheckpoints.value.has(block.id))
        .length;
};

// Get the block number for content display (position in visibleBlocks)
const getBlockNumber = (blockId) => {
    const index = visibleBlocks.value.findIndex((b) => b.id === blockId);
    return index >= 0 ? index + 1 : 0;
};

// Get the block number for sidebar display (position in allBlocks)
const getSidebarBlockNumber = (blockId) => {
    const index = allBlocks.value.findIndex((b) => b.id === blockId);
    return index >= 0 ? index + 1 : 0;
};

// Handle quiz answer from QuizBlockComponent
// Handle quiz started event from QuizBlockComponent
const handleQuizStarted = (blockId) => {};

// Handle quiz completed event from QuizBlockComponent
const handleQuizCompleted = (payload) => {
    // Find the block by ID
    const block = visibleBlocks.value.find((b) => b.id === payload.blockId);
    if (!block) return;

    // Update local state immediately
    if (payload.isCorrect) {
        // Mark block as completed in local state
        const newCompletedCheckpoints = new Set(completedCheckpoints.value);
        newCompletedCheckpoints.add(payload.blockId);
        completedCheckpoints.value = newCompletedCheckpoints;

        const newReadBlocks = new Set(readBlocks.value);
        newReadBlocks.add(payload.blockId);
        readBlocks.value = newReadBlocks;

        // Scroll to next block after a delay
        setTimeout(() => {
            const blockIndex = visibleBlocks.value.findIndex((b) => b.id === payload.blockId);
            if (blockIndex >= 0 && blockIndex < visibleBlocks.value.length - 1) {
                const nextBlock = visibleBlocks.value[blockIndex + 1];
                const nextBlockElement = document.getElementById(`block-${nextBlock.id}`);
                if (nextBlockElement) {
                    nextBlockElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }, 1500);
    }

    // Update blocks if we have an updated block from the server
    if (payload.updatedBlock) {
        const blockIndex = allBlocks.value.findIndex((b) => b.id === payload.blockId);
        if (blockIndex !== -1) {
            allBlocks.value[blockIndex] = payload.updatedBlock;
        }
    }
};

// Handle quiz error event from QuizBlockComponent
const handleQuizError = (blockId, error) => {
    console.error('Quiz error:', blockId, error);
    // Error toast is already shown by QuizBlockComponent
};

const handleQuizAnswer = async (blockId, isCorrect, data) => {
    // Find the block by ID
    const block = visibleBlocks.value.find((b) => b.id === blockId);
    if (!block) return;

    // Show loading state
    showToast('info', 'Checking answer...');

    axios
        .post(
            route('api.study-note-blocks.track-interaction', {
                product: props.product.slug,
                blockId: blockId,
            }),
            {
                action: 'answer',
                selected_options: data.selected_options,
                completion_time: data.completion_time,
                question_type: data.question_type,
            },
        )
        .then((res) => {
            const isCorrect = res.data?.is_correct;
            if (isCorrect) {
                const newCompletedCheckpoints = new Set(completedCheckpoints.value);
                newCompletedCheckpoints.add(block.id);
                completedCheckpoints.value = newCompletedCheckpoints;

                const newReadBlocks = new Set(readBlocks.value);
                newReadBlocks.add(block.id);
                readBlocks.value = newReadBlocks;

                showToast('success', 'Correct! Great job!');
                setTimeout(() => {
                    const blockIndex = visibleBlocks.value.findIndex((b) => b.id === blockId);
                    if (blockIndex >= 0 && blockIndex < visibleBlocks.value.length - 1) {
                        const nextBlock = visibleBlocks.value[blockIndex + 1];
                        const nextBlockElement = document.getElementById(`block-${nextBlock.id}`);
                        if (nextBlockElement) {
                            nextBlockElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            setTimeout(() => window.scrollBy(0, -100), 500);
                        }
                    }
                }, 1500);
            } else {
                showToast('error', 'Incorrect. Please try again.');
            }
        })
        .catch(() => {});
};

// Handle quiz answer for a specific block (legacy method for Type1 component)
const handleBlockQuizAnswer = async (block, answer) => {
    // Submit the answer for this specific quiz block
    const selectedOptions = Array.isArray(answer) ? answer : [answer];

    // Show loading state
    showToast('info', 'Checking answer...');

    // Track the quiz answer via API
    axios
        .post(
            route('api.study-note-blocks.track-interaction', {
                product: props.product.slug,
                blockId: block.id,
            }),
            {
                action: 'answer',
                selected_options: selectedOptions,
                completion_time: 5,
                question_type: block.question_type_id || 1,
            },
        )
        .then((res) => {
            const isCorrect = res.data?.is_correct;
            if (isCorrect) {
                // Mark block as completed
                const newCompletedCheckpoints = new Set(completedCheckpoints.value);
                newCompletedCheckpoints.add(block.id);
                completedCheckpoints.value = newCompletedCheckpoints;

                const newReadBlocks = new Set(readBlocks.value);
                newReadBlocks.add(block.id);
                readBlocks.value = newReadBlocks;

                showToast('success', 'Correct! Great job!');

                // Scroll to next block after a delay
                setTimeout(() => {
                    const blockIndex = visibleBlocks.value.findIndex((b) => b.id === block.id);

                    if (blockIndex >= 0 && blockIndex < visibleBlocks.value.length - 1) {
                        const nextBlock = visibleBlocks.value[blockIndex + 1];
                        const nextBlockElement = document.getElementById(`block-${nextBlock.id}`);
                        if (nextBlockElement) {
                            nextBlockElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            setTimeout(() => window.scrollBy(0, -100), 500);
                        }
                    }
                }, 1500);
            } else {
                showToast('error', 'Not quite right. Try again!');
            }
        })
        .catch(() => {});
};

const reloadContent = () => {
    initializeFromProps();
};

const saveProgress = () => {
    // Save to localStorage with timestamp
    const progressData = {
        readBlocks: Array.from(readBlocks.value),
        completedCheckpoints: Array.from(completedCheckpoints.value),
        activeBlockIndex: activeBlockIndex.value,
        currentDifficulty: currentDifficulty.value,
        lastUpdated: new Date().toISOString(),
    };

    localStorage.setItem(`study_progress_${props.topic?.id}`, JSON.stringify(progressData));

    // Backend progress is tracked via the block interaction endpoints
    // No need for separate progress save calls
};

const loadProgress = () => {
    const saved = localStorage.getItem(`study_progress_${props.topic?.id}`);
    if (saved) {
        try {
            const data = JSON.parse(saved);
            // Always assign new Sets to trigger reactivity
            readBlocks.value = new Set(data.readBlocks || []);
            completedCheckpoints.value = new Set(data.completedCheckpoints || []);
            activeBlockIndex.value = data.activeBlockIndex || 0;
        } catch (err) {
            // Error loading progress
        }
    }
};

// Watch navigation state changes
watch(
    canNavigateNext,
    () => {
        // Navigation state updated
    },
    { immediate: true },
);

// Initialize difficulty settings from props
const initializeDifficultySettings = () => {
    if (!props.difficultySettings) {
        return;
    }

    const data = props.difficultySettings;
    placementTestTaken.value = !!data.placement_test_date;

    // Set current difficulty based on hierarchy: topic > lesson > domain > global
    if (data.topics?.[props.topic?.id || props.studyNote?.topic_id]) {
        currentDifficulty.value = data.topics[props.topic?.id || props.studyNote?.topic_id];
    } else if (data.lessons?.[props.topic?.lesson_id || props.studyNote?.topic?.lesson_id]) {
        currentDifficulty.value = data.lessons[props.topic?.lesson_id || props.studyNote?.topic?.lesson_id];
    } else if (data.domains?.[props.topic?.domain_id || props.studyNote?.topic?.domain_id]) {
        currentDifficulty.value = data.domains[props.topic?.domain_id || props.studyNote?.topic?.domain_id];
    } else if (data.global) {
        currentDifficulty.value = data.global;
    }
    // Else: keep default from initial ref (`beginner` until settings load)
};

// Watch for when user reaches the last block
watch(
    () => activeBlockIndex.value,
    (newIndex) => {
        const isLastBlock = newIndex === visibleBlocks.value.length - 1;
        const currentBlock = visibleBlocks.value[newIndex];

        if (isLastBlock && currentBlock) {
            // For content blocks, automatically mark as completed when viewed
            if (currentBlock.type !== 'quiz' && !readBlocks.value.has(currentBlock.id)) {
                // Auto-complete last block

                // Add to read blocks
                const newReadBlocks = new Set(readBlocks.value);
                newReadBlocks.add(currentBlock.id);
                readBlocks.value = newReadBlocks;

                if (currentBlock.id) {
                    axios
                        .post(
                            route('api.study-note-blocks.track-interaction', {
                                product: props.product.slug,
                                blockId: currentBlock.id,
                            }),
                            {
                                action: 'view',
                                completion_time: Date.now() - (blockStartTimes.value[currentBlock.id] || Date.now()),
                            },
                        )
                        .catch(() => {});
                }
                saveProgress();
            }
        }
    },
);

// Intersection Observer for auto-completion
const observerRef = ref(null);
const blockObserverRef = ref(null);
const scrollObserverRef = ref(null);

// Auto-advance timer
const autoAdvanceTimer = null;

// Setup auto-advance for content blocks - NO LONGER NEEDED with scroll-based approach
const setupAutoAdvance = () => {
    // Disabled in favor of scroll-based and manual completion
    return;
};

// Setup intersection observer for auto-completion when reaching end of block
const setupBlockObserver = () => {
    // Clean up existing observer
    if (blockObserverRef.value) {
        blockObserverRef.value.disconnect();
    }

    // Create observer for detecting when user reaches the end of a block
    blockObserverRef.value = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const blockId = entry.target.getAttribute('data-block-id');

                    // Convert blockId to string for comparison
                    const blockIdStr = String(blockId);
                    const block = visibleBlocks.value.find((b) => String(b.id) === blockIdStr);

                    if (block) {
                        // Auto-complete the block when the end marker is visible
                        if (!readBlocks.value.has(block.id) && block.type !== 'quiz') {
                            markBlockAsCompleted(block);
                        }
                    } else {
                    }
                }
            });
        },
        {
            root: null,
            rootMargin: '0px 0px -100px 0px', // Trigger when the end marker is 100px from bottom of viewport
            threshold: 0.1, // Trigger when 10% of the element is visible
        },
    );

    // Observe end markers for all blocks with a delay to ensure DOM is ready
    setTimeout(() => {
        const endMarkers = document.querySelectorAll('.block-end-marker');
        endMarkers.forEach((marker) => {
            const blockId = marker.getAttribute('data-block-id');
            if (blockId) {
                blockObserverRef.value?.observe(marker);
            }
        });
    }, 500); // Small delay to ensure DOM is fully rendered
};

// Setup scroll observer to track which block is currently in view
const setupScrollObserver = () => {
    // Clean up existing observer
    if (scrollObserverRef.value) {
        scrollObserverRef.value.disconnect();
    }

    // Create observer for detecting which block is in view
    scrollObserverRef.value = new IntersectionObserver(
        (entries) => {
            // Find all intersecting entries and pick the most visible one
            const intersectingEntries = entries.filter((entry) => entry.isIntersecting);

            if (intersectingEntries.length === 0) return;

            // Sort by intersection ratio and Y position to get the most visible block
            intersectingEntries.sort((a, b) => {
                // Prioritize blocks that are more visible
                const ratioA = a.intersectionRatio;
                const ratioB = b.intersectionRatio;

                if (Math.abs(ratioA - ratioB) > 0.1) {
                    return ratioB - ratioA; // Higher ratio first
                }

                // If ratios are similar, prioritize the one that's more towards the top
                const rectA = a.boundingClientRect;
                const rectB = b.boundingClientRect;
                return rectA.top - rectB.top; // Top-most first
            });

            const mostVisibleEntry = intersectingEntries[0];
            const blockElement = mostVisibleEntry.target;
            const blockIdStr = blockElement.id.replace('block-', '');

            const blockId = /^\d+$/.test(blockIdStr) ? parseInt(blockIdStr) : blockIdStr;

            // Update activeBlockId to sync with sidebar - compare with proper type conversion
            if (blockId !== activeBlockId.value && String(blockId) !== String(activeBlockId.value)) {
                activeBlockId.value = blockId;

                // Also update activeBlockIndex - ensure proper type comparison
                const index = visibleBlocks.value.findIndex((b) => String(b.id) === String(blockId));
                if (index >= 0) {
                    activeBlockIndex.value = index;

                    // Mark content blocks as read when they become active
                    const block = visibleBlocks.value[index];
                    if (block && block.type !== 'quiz' && !readBlocks.value.has(block.id)) {
                        // Add a small delay to ensure user actually sees the content
                        setTimeout(() => {
                            if (String(activeBlockId.value) === String(blockId)) {
                                // Still on the same block
                                const newReadBlocks = new Set(readBlocks.value);
                                newReadBlocks.add(block.id);
                                readBlocks.value = newReadBlocks;
                            }
                        }, 2000); // 2 seconds delay
                    }
                } else {
                }
            }
        },
        {
            root: null,
            rootMargin: '-10% 0px -80% 0px', // More sensitive to blocks entering the view from top
            threshold: [0, 0.1, 0.25, 0.5, 0.75, 1],
        },
    );

    // Observe all block content elements
    setTimeout(() => {
        const blocks = document.querySelectorAll('.block-content[id^="block-"]');
        blocks.forEach((block) => {
            const blockId = block.id;
            scrollObserverRef.value?.observe(block);
        });

        // Also check current scroll position and update activeBlockId immediately
        checkCurrentVisibleBlock();
    }, 500); // Delay to ensure DOM is ready
};

// Helper function to manually check which block is currently most visible
const checkCurrentVisibleBlock = () => {
    const blocks = document.querySelectorAll('.block-content[id^="block-"]');

    if (blocks.length === 0) {
        return;
    }

    const viewportHeight = window.innerHeight;
    const scrollTop = window.scrollY;
    const viewportMiddle = scrollTop + viewportHeight / 2;

    let mostVisibleBlock = null;
    let maxVisibleArea = 0;
    const debugInfo = [];

    blocks.forEach((block) => {
        const rect = block.getBoundingClientRect();
        const blockTop = rect.top + scrollTop;
        const blockBottom = blockTop + rect.height;

        // Calculate how much of the block is visible in viewport
        const visibleTop = Math.max(blockTop, scrollTop);
        const visibleBottom = Math.min(blockBottom, scrollTop + viewportHeight);
        const visibleArea = Math.max(0, visibleBottom - visibleTop);

        // Prefer blocks that contain the viewport middle
        const containsMiddle = blockTop <= viewportMiddle && blockBottom >= viewportMiddle;
        const adjustedArea = containsMiddle ? visibleArea * 2 : visibleArea;

        const blockIdStr = block.id.replace('block-', '');
        const blockId = /^\d+$/.test(blockIdStr) ? parseInt(blockIdStr) : blockIdStr;

        debugInfo.push({
            blockId,
            visibleArea: Math.round(visibleArea),
            adjustedArea: Math.round(adjustedArea),
            containsMiddle,
            blockTop: Math.round(blockTop),
            blockBottom: Math.round(blockBottom),
            isActive: String(blockId) === String(activeBlockId.value),
        });

        if (adjustedArea > maxVisibleArea) {
            maxVisibleArea = adjustedArea;
            mostVisibleBlock = block;
        }
    });

    if (mostVisibleBlock) {
        const blockIdStr = mostVisibleBlock.id.replace('block-', '');
        const blockId = /^\d+$/.test(blockIdStr) ? parseInt(blockIdStr) : blockIdStr;

        if (String(blockId) !== String(activeBlockId.value)) {
            activeBlockId.value = blockId;

            const index = visibleBlocks.value.findIndex((b) => String(b.id) === String(blockId));
            if (index >= 0) {
                activeBlockIndex.value = index;
            }

            // Create visual indicator for debugging
            createDebugIndicator(`Block ${blockId} detected as active`);
        } else {
        }
    } else {
    }
};

// Helper function to create visual debug indicators
const createDebugIndicator = (message) => {
    // Remove existing indicator
    const existing = document.querySelector('.debug-block-indicator');
    if (existing) existing.remove();

    const indicator = document.createElement('div');
    indicator.className = 'debug-block-indicator';
    indicator.textContent = message;
    indicator.style.cssText = `
        position: fixed; top: 80px; left: 20px; z-index: 9999;
        background: #059669; color: white; padding: 8px 16px;
        border-radius: 6px; font-size: 12px; font-weight: 500;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: opacity 0.3s ease;
    `;
    document.body.appendChild(indicator);
    setTimeout(() => {
        indicator.style.opacity = '0';
        setTimeout(() => indicator.remove(), 300);
    }, 2000);
};

// Re-setup observer when blocks change
watch(
    visibleBlocks,
    () => {
        // Add a delay to ensure DOM updates are complete
        setTimeout(() => {
            setupBlockObserver();
            setupScrollObserver();
        }, 100);
    },
    { deep: true },
);

// Debug readBlocks changes and re-setup observers
watch(
    () => readBlocks.value.size,
    (newSize) => {
        // Re-setup block observer when blocks are marked as read
        setTimeout(() => {
            setupBlockObserver();
        }, 200);
    },
);

// Setup auto-advance when current block changes
watch(currentBlock, () => {
    setupAutoAdvance();
});

// Force sidebar to scroll to active block
const forceSidebarScroll = () => {
    if (activeBlockId.value) {
        window.dispatchEvent(
            new CustomEvent('force-sidebar-scroll', {
                detail: { blockId: activeBlockId.value },
            }),
        );
    }
};

// Debug blocks for testing
const debugBlocks = () => {};

// Initialize component data on mount
onMounted(() => {
    // Initialize difficulty settings first
    initializeDifficultySettings();

    // Then initialize the content
    initializeFromProps();

    // Setup intersection observers after DOM is ready
    nextTick(() => {
        setTimeout(() => {
            setupBlockObserver();
            setupScrollObserver();
        }, 500);
    });
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&family=Source+Serif+4:ital,opsz,wght@0,8..60,300..700;1,8..60,300..700&display=swap');

/* === PAGE SHELL === */
:deep(.study-layout-shell) {
    font-family: 'DM Sans', 'Helvetica Neue', sans-serif;
}

/* === MAIN CONTENT CARD === */
.study-flow-container {
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
}

.dark .study-flow-container {
    background: transparent;
}

/* === TOPIC INTRODUCTION CARD === */
.topic-introduction {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.dark .topic-introduction {
    background: #1f2937;
    border-color: rgba(255, 255, 255, 0.12);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
}

/* === BLOCK CARDS === */
.block-wrapper {
    transition: all 300ms;
    border-top: none;
    padding-top: 0;
    margin-top: 12px;
}

.block-wrapper article {
    background: #ffffff;
    border-radius: 14px;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.dark .block-wrapper article {
    background: #1f2937;
    border-color: rgba(255, 255, 255, 0.12);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
}

/* === BLOCK LABEL (micro-section header) === */
.block-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #9ca3af;
    padding: 20px 24px 4px 24px;
}

.dark .block-label {
    color: #6b7280;
}

/* === BLOCK TITLE TYPOGRAPHY === */
.block-title {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.625rem;
    font-weight: 600;
    color: #1f2937;
    line-height: 1.3;
    margin-bottom: 1rem;
    letter-spacing: -0.01em;
}

.dark .block-title {
    color: #f3f4f6;
}

/* === SECTION BADGES === */
.block-type-badge {
    font-family: 'DM Sans', sans-serif;
    padding: 2px 10px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    border-radius: 9999px;
    border: 1px solid;
}

.block-type-badge.content,
.block-type-badge.text {
    background-color: #eff6ff;
    color: #1d4ed8;
    border-color: #bfdbfe;
}

.dark .block-type-badge.content,
.dark .block-type-badge.text {
    background-color: #1e3a5f;
    color: #93c5fd;
    border-color: #2563eb44;
}

.block-type-badge.quiz {
    background-color: #faf5ff;
    color: #7c3aed;
    border-color: #ddd6fe;
}

.dark .block-type-badge.quiz {
    background-color: #2e1065;
    color: #c4b5fd;
    border-color: #7c3aed44;
}

.block-type-badge.case_study {
    background-color: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}

.dark .block-type-badge.case_study {
    background-color: #451a03;
    color: #fcd34d;
    border-color: #f59e0b44;
}

/* === BUTTONS === */
.primary-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1.25rem;
    background: #1f2937;
    color: #ffffff;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition:
        background 150ms,
        transform 100ms;
}

.primary-button:hover {
    background: #111827;
    transform: translateY(-1px);
}

.primary-button:active {
    transform: translateY(0);
}

.secondary-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1.25rem;
    background: #ffffff;
    color: #1f2937;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    cursor: pointer;
    transition:
        background 150ms,
        border-color 150ms;
}

.dark .secondary-button {
    background: #1f2937;
    color: #f3f4f6;
    border-color: #4b5563;
}

.secondary-button:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.text-button {
    color: #4b5563;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 500;
    background: none;
    border: none;
    cursor: pointer;
    transition: color 150ms;
    text-decoration: none;
}

.text-button:hover {
    color: #1f2937;
}

.primary-button.large,
.secondary-button.large {
    padding: 0.75rem 1.75rem;
    font-size: 0.9375rem;
}

/* === ACTION BUTTONS (header) === */
.action-button {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    color: #4b5563;
    cursor: pointer;
    transition: all 150ms;
}

.action-button:hover {
    background: #f9fafb;
    border-color: #d1d5db;
}

.action-button.active {
    background: #1f2937;
    color: #ffffff;
    border-color: #1f2937;
}

/* === PROGRESS INDICATOR (header badge) === */
.progress-indicator-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 9999px;
    padding: 0.25rem 0.875rem;
    font-family: 'DM Sans', sans-serif;
}

.dark .progress-indicator-badge {
    background: #052e16;
    border-color: #16653466;
}

.progress-dot {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    box-shadow: 0 0 6px #22c55e66;
}

.progress-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: #15803d;
}

.dark .progress-text {
    color: #4ade80;
}

/* === PROGRESS BAR (overview) === */
.progress-overview {
    margin-top: 32px;
    padding: 20px 24px;
    background: #ffffff;
    border: 1px solid #e8e5e0;
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
}

.dark .progress-overview {
    background: #1f2937;
    border-color: #374151;
}

.progress-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 0.75rem;
}

.progress-bar {
    width: 100%;
    height: 6px;
    background: #f3f4f6;
    border-radius: 9999px;
    overflow: hidden;
}

.dark .progress-bar {
    background: #374151;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 9999px;
    transition: width 500ms cubic-bezier(0.4, 0, 0.2, 1);
}

.progress-stats {
    margin-top: 0.625rem;
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: #9ca3af;
    font-family: 'DM Sans', sans-serif;
}

/* === LAST BLOCK FOOTER === */

.dark .completion-header h2 {
    color: #f3f4f6;
}

/* === MASTERY COMPLETE === */
.mastery-complete {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
}

.mastery-complete h2 {
    font-family: 'Source Serif 4', 'Georgia', serif;
    color: #1f2937;
}

.dark .mastery-complete h2 {
    color: #f3f4f6;
}

.mastery-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: #ffffff;
    border: 1px solid #e8e5e0;
    border-radius: 12px;
    padding: 1.25rem;
    text-align: center;
}

.dark .stat-card {
    background: #1f2937;
    border-color: #374151;
}

.stat-value {
    display: block;
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.75rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
}

.dark .stat-value {
    color: #f3f4f6;
}

.stat-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.75rem;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
}

.mastery-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: center;
}

/* === BLOCK STATUS NOTICES === */
.block-status-notice {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    font-size: 0.8125rem;
    font-family: 'DM Sans', sans-serif;
    border-radius: 8px;
}

.block-status-notice.locked {
    background: #f9fafb;
    color: #6b7280;
    border: 1px solid #e5e7eb;
}

.dark .block-status-notice.locked {
    background: #111827;
    border-color: #374151;
}

/* === CASE STUDY BADGE === */
.case-study-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #fde68a;
    border-radius: 9999px;
}

.dark .case-study-badge {
    background: #451a03;
    color: #fcd34d;
    border-color: #f59e0b44;
}

/* === QUIZ BADGE === */
.quiz-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    background: #faf5ff;
    color: #7c3aed;
    border: 1px solid #ddd6fe;
    border-radius: 9999px;
}

.dark .quiz-badge {
    background: #2e1065;
    color: #c4b5fd;
    border-color: #7c3aed44;
}

/* === QUIZ INSTRUCTIONS === */
.quiz-instructions {
    padding: 1rem;
    background: #eff6ff;
    color: #1e40af;
    border-radius: 8px;
    border: 1px solid #bfdbfe;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
}

.dark .quiz-instructions {
    background: #17233b;
    color: #93c5fd;
    border-color: #2563eb44;
}

/* === NAV BUTTONS === */
.nav-button {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.875rem;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    border-radius: 6px;
    transition: all 150ms;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    color: #4b5563;
    cursor: pointer;
}

.nav-button:hover {
    background: #f9fafb;
    border-color: #d1d5db;
}

.nav-button.primary {
    background: #1f2937;
    color: #ffffff;
    border-color: #1f2937;
}

.nav-button.success {
    background: #16a34a;
    color: #ffffff;
    border-color: #16a34a;
}

/* === BLOCK NAV HEADER === */
.block-nav-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #f3f4f6;
}

.dark .block-nav-header {
    border-color: #374151;
}

/* === DIFFICULTY BADGES === */
.difficulty-badge {
    font-family: 'DM Sans', sans-serif;
    padding: 2px 10px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    border-radius: 9999px;
    border: 1px solid;
}

.difficulty-badge.beginner {
    background: #f0fdf4;
    color: #166534;
    border-color: #bbf7d0;
}

.dark .difficulty-badge.beginner {
    background: #052e16;
    color: #4ade80;
    border-color: #16653466;
}

.difficulty-badge.intermediate {
    background: #fffbeb;
    color: #92400e;
    border-color: #fde68a;
}

.dark .difficulty-badge.intermediate {
    background: #451a03;
    color: #fbbf24;
    border-color: #f59e0b44;
}

.difficulty-badge.advanced {
    background: #fef2f2;
    color: #991b1b;
    border-color: #fecaca;
}

.dark .difficulty-badge.advanced {
    background: #450a0a;
    color: #f87171;
    border-color: #dc262644;
}

/* === BLOCK COUNTER === */
.block-counter {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #6b7280;
}

/* === REVIEW MODE BADGE === */
.review-mode-badge {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.875rem;
    background: #faf5ff;
    color: #7c3aed;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    border-radius: 8px;
    border: 1px solid #ddd6fe;
}

/* === KC OVERLAY === */
.kc-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 50;
    padding: 1rem;
    backdrop-filter: blur(4px);
}

.kc-container {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    max-width: 42rem;
    width: 100%;
}

.dark .kc-container {
    background: #1f2937;
}

.kc-title {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.dark .kc-title {
    color: #f3f4f6;
}

.kc-subtitle {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-weight: 600;
}

.kc-progress-bar {
    height: 4px;
    background: #f3f4f6;
    border-radius: 9999px;
    overflow: hidden;
}

.dark .kc-progress-bar {
    background: #374151;
}

.kc-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 9999px;
    transition: width 300ms cubic-bezier(0.4, 0, 0.2, 1);
}

.kc-progress-text {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    color: #6b7280;
}

.kc-question-text {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.125rem;
    font-weight: 500;
    color: #1f2937;
    margin-bottom: 1.5rem;
    line-height: 1.5;
}

.dark .kc-question-text {
    color: #f3f4f6;
}

.kc-option {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    border-radius: 10px;
    border: 1.5px solid #e5e7eb;
    cursor: pointer;
    transition: all 150ms;
    background: #ffffff;
}

.dark .kc-option {
    background: #111827;
    border-color: #374151;
}

.kc-option:hover {
    border-color: #c7d2fe;
    background: #fafafe;
}

.dark .kc-option:hover {
    border-color: #4b5563;
}

.kc-option.selected {
    border-color: #818cf8;
    background: #eef2ff;
}

.dark .kc-option.selected {
    border-color: #6366f1;
    background: #1e1b4b44;
}

.kc-option.correct {
    border-color: #86efac;
    background: #f0fdf4;
}

.kc-option.incorrect {
    border-color: #fca5a5;
    background: #fef2f2;
}

.kc-radio,
.kc-checkbox {
    width: 1.125rem;
    height: 1.125rem;
    border: 1.5px solid #d1d5db;
    flex-shrink: 0;
    margin-top: 2px;
}

.kc-radio {
    border-radius: 9999px;
}

.kc-checkbox {
    border-radius: 4px;
}

.kc-option.selected .kc-radio,
.kc-option.selected .kc-checkbox {
    border-color: #818cf8;
    background: #818cf8;
}

.kc-option-text {
    flex: 1;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9375rem;
    color: #374151;
    line-height: 1.5;
}

.dark .kc-option-text {
    color: #d1d5db;
}

.kc-justification {
    display: block;
    margin-top: 0.375rem;
    font-size: 0.8125rem;
    color: #6b7280;
    font-style: italic;
}

.kc-results-title {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.dark .kc-results-title {
    color: #f3f4f6;
}

.kc-results-message {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9375rem;
    color: #6b7280;
    margin-bottom: 1.5rem;
}

.kc-score-value {
    display: block;
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.25rem;
    line-height: 1;
}

.dark .kc-score-value {
    color: #f3f4f6;
}

.kc-score-label {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    color: #9ca3af;
}

.kc-results-actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

/* === CONTENT AREA === */
.study-content {
    padding: 32px 0;
}

.block-prose-content {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-size: 1.0625rem;
    line-height: 1.75;
    max-width: 65ch;
    margin: 0 auto;
}

/* === TOPIC INTRODUCTION === */
.topic-introduction {
    background: #ffffff;
    border: 1px solid #e8e5e0;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
}

.dark .topic-introduction {
    background: #1f2937;
    border-color: #374151;
}

/* === MARKDOWN PROSE === */
.sn-study-prose {
    font-family: 'Source Serif 4', 'Georgia', serif;
}

.sn-study-prose :deep(h1),
.sn-study-prose :deep(h2),
.sn-study-prose :deep(h3),
.sn-study-prose :deep(h4) {
    font-family: 'Source Serif 4', 'Georgia', serif;
    font-weight: 600;
    color: #1f2937;
}

.dark .sn-study-prose :deep(h1),
.dark .sn-study-prose :deep(h2),
.dark .sn-study-prose :deep(h3),
.dark .sn-study-prose :deep(h4) {
    color: #f3f4f6;
}

.sn-study-prose :deep(p) {
    color: #374151;
    margin-top: 1em;
    margin-bottom: 1em;
}

.dark .sn-study-prose :deep(p) {
    color: #d1d5db;
}

.sn-study-prose :deep(ul),
.sn-study-prose :deep(ol) {
    color: #374151;
}

.dark .sn-study-prose :deep(ul),
.dark .sn-study-prose :deep(ol) {
    color: #d1d5db;
}

.sn-study-prose :deep(li) {
    margin-top: 0.375em;
    margin-bottom: 0.375em;
}

.sn-study-prose :deep(strong) {
    font-weight: 600;
    color: #1f2937;
}

.dark .sn-study-prose :deep(strong) {
    color: #f9fafb;
}

.sn-study-prose :deep(code) {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    background: #f3f4f6;
    color: #be185d;
    padding: 0.125em 0.375em;
    border-radius: 4px;
    font-size: 0.875em;
}

.dark .sn-study-prose :deep(code) {
    background: #374151;
    color: #f472b6;
}

.sn-study-prose :deep(pre) {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    background: #1f2937;
    color: #f3f4f6;
    padding: 1rem;
    border-radius: 8px;
    overflow-x: auto;
    font-size: 0.8125rem;
    line-height: 1.6;
}

.dark .sn-study-prose :deep(pre) {
    background: #111827;
}

.sn-study-prose :deep(blockquote) {
    border-left: 3px solid #c7d2fe;
    padding-left: 1rem;
    margin-left: 0;
    color: #6b7280;
    font-style: italic;
}

.dark .sn-study-prose :deep(blockquote) {
    border-color: #4b5563;
    color: #9ca3af;
}

.sn-study-prose :deep(table) {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1em;
    margin-bottom: 1em;
}

.sn-study-prose :deep(th) {
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
    font-size: 0.8125rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #6b7280;
    padding: 0.5rem 0.75rem;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
}

.dark .sn-study-prose :deep(th) {
    background: #374151;
    border-color: #4b5563;
    color: #d1d5db;
}

.sn-study-prose :deep(td) {
    padding: 0.5rem 0.75rem;
    border: 1px solid #e5e7eb;
    font-size: 0.9375rem;
}

.dark .sn-study-prose :deep(td) {
    border-color: #4b5563;
}

/* === RESPONSIVE === */
@media (max-width: 640px) {
    .study-content {
        padding: 16px 0;
    }

    .block-title {
        font-size: 1.375rem;
    }

    .mastery-stats {
        grid-template-columns: 1fr;
    }

    .block-nav-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .nav-button span {
        display: none;
    }
}
</style>
