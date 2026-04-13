<script setup lang="ts">
import { ref, computed, provide, onMounted, onBeforeUnmount } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import {
    ChevronLeft,
    ChevronRight,
    ChevronDown,
    ChevronUp,
    Sun,
    Moon,
    Menu,
    X,
    CheckCircle2,
    Lock,
} from 'lucide-vue-next'
import NavigationLoader from '@/Components/NavigationLoader.vue'
import { useTheme } from '@/Composables/useTheme'

// ── Props ────────────────────────────────────────────────────────────────────

const props = defineProps({
    course: Object,
    product: Object,
    pageTitle: String,
    pageDescription: String,
    backUrl: String,
    backText: {
        type: String,
        default: 'Back',
    },
    currentTopicId: [String, Number],
    blocks: {
        type: Array,
        default: () => [],
    },
    activeBlockId: [String, Number],
    showNavigation: {
        type: Boolean,
        default: true,
    },
    showBlocksSidebar: {
        type: Boolean,
        default: true,
    },
    currentDifficulty: String,
    placementTestTaken: Boolean,
    showDifficultySelector: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['difficulty-change', 'scroll-to-block'])

// ── Theme ────────────────────────────────────────────────────────────────────

const { toggleTheme } = useTheme()

// Reactive isDark reading directly from the DOM class — same pattern as AppLayout
const isDark = ref(document.documentElement.classList.contains('dark'))

let themeObserver: MutationObserver | null = null

const startThemeObserver = () => {
    themeObserver = new MutationObserver(() => {
        isDark.value = document.documentElement.classList.contains('dark')
    })
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    })
}

// ── Focus / sidebar state ────────────────────────────────────────────────────

const isFocusMode = ref(false)
const navCollapsed = ref(false)
const blocksSidebarCollapsed = ref(false)
const mobileNavOpen = ref(false)
const isMobile = ref(false)

const expandedDomains = ref<number[]>([])
/** Lesson ids under an expanded domain */
const expandedLessons = ref<number[]>([])

const toggleFocusMode = () => {
    isFocusMode.value = !isFocusMode.value
    if (isFocusMode.value) mobileNavOpen.value = false
}

// ── Provide to children ──────────────────────────────────────────────────────

// Provide both names — Show.vue currently reads `isDarkMode`
provide('isDark', isDark)
provide('isDarkMode', isDark)
provide('isFocusMode', isFocusMode)
provide('toggleFocusMode', toggleFocusMode)

// ── Left nav helpers ─────────────────────────────────────────────────────────

const currentTopicIdNum = computed(() => {
    if (!props.currentTopicId) return null
    return typeof props.currentTopicId === 'string'
        ? parseInt(props.currentTopicId, 10)
        : props.currentTopicId
})

/** Outline: domain code / L1 / topic order number (1, 2, …) — no study-note rows in nav */
const courseStructure = computed(() => {
    if (!props.course?.domains) return []
    return props.course.domains.map((domain: any) => ({
        id: domain.id,
        code:
            domain.code != null && String(domain.code).length > 0
                ? String(domain.code)
                : domain.number != null && String(domain.number).length > 0
                    ? String(domain.number)
                    : `D${domain.id}`,
        name: domain.name,
        lessons: (domain.lessons || []).map((lesson: any, index: number) => ({
            id: lesson.id,
            code: `L${index + 1}`,
            name: lesson.name,
            topics: (lesson.topics || []).map((topic: any, topicIndex: number) => ({
                id: topic.id,
                slug: topic.slug,
                code: String(topicIndex + 1),
                name: topic.name,
                study_notes: topic.study_notes ?? [],
                is_active: topic.id === currentTopicIdNum.value,
                is_completed: !!(
                    topic.is_completed ||
                    topic.completed ||
                    (topic.progress && topic.progress >= 100) ||
                    (topic.user_progress && topic.user_progress.completed)
                ),
            })),
        })),
    }))
})

const domainHasContent = (domainId: number) => {
    const d = courseStructure.value.find((x) => x.id === domainId)
    return !!(d?.lessons?.length)
}

const getDomainCompletion = (domain: { lessons: { topics: { is_completed: boolean }[] }[] }) => {
    let total = 0
    let done = 0
    domain.lessons?.forEach((l) => {
        l.topics?.forEach((t) => {
            total++
            if (t.is_completed) done++
        })
    })
    return total ? Math.round((done / total) * 100) : 0
}

const getLessonCompletion = (lesson: { topics: { is_completed: boolean }[] }) => {
    if (!lesson.topics?.length) return 0
    const c = lesson.topics.filter((t) => t.is_completed).length
    return Math.round((c / lesson.topics.length) * 100)
}

const toggleDomain = (id: number) => {
    const idx = expandedDomains.value.indexOf(id)
    if (idx === -1) expandedDomains.value.push(id)
    else expandedDomains.value.splice(idx, 1)
}

const toggleLesson = (domainId: number, lessonId: number) => {
    if (!expandedDomains.value.includes(domainId)) {
        expandedDomains.value.push(domainId)
    }
    const idx = expandedLessons.value.indexOf(lessonId)
    if (idx === -1) expandedLessons.value.push(lessonId)
    else expandedLessons.value.splice(idx, 1)
}

// Auto-expand domain → lesson for the active topic
const autoExpand = () => {
    if (!courseStructure.value.length || !currentTopicIdNum.value) return
    for (const domain of courseStructure.value) {
        for (const lesson of domain.lessons) {
            for (const topic of lesson.topics) {
                if (topic.id === currentTopicIdNum.value) {
                    if (!expandedDomains.value.includes(domain.id)) expandedDomains.value.push(domain.id)
                    if (!expandedLessons.value.includes(lesson.id)) expandedLessons.value.push(lesson.id)
                    return
                }
            }
        }
    }
}

// learn.study-notes.slug uses topic slug in the path ({topicSlug})
const topicUrl = (topic: any): string | null => {
    if (!props.product?.slug || topic?.id == null) return null
    if (typeof route !== 'undefined') {
        try {
            return route('learn.study-notes.slug', {
                product: props.product.slug,
                topicSlug: topic.slug,
            }) as string
        } catch {
            /* Ziggy not ready */
        }
    }
    return `/learn/${props.product.slug}/study-notes/${topic.slug}`
}

const navigateToTopic = (topic: any) => {
    const url = topicUrl(topic)
    if (url) router.visit(url)
}

// ── Right sidebar (blocks) helpers ───────────────────────────────────────────

const blockTypeLabel = (type: string) => {
    const map: Record<string, string> = {
        content: 'Content',
        quiz: 'Quiz',
        knowledge_checkpoint: 'Knowledge Check',
        case_study: 'Case Study',
        video: 'Video',
    }
    return map[type] ?? type
}

const blockTypeIcon = (type: string) => {
    // Returns a small emoji/indicator string — lucide icons used directly in template
    const map: Record<string, string> = {
        content: '📄',
        quiz: '✏️',
        knowledge_checkpoint: '🎯',
        case_study: '💼',
        video: '▶️',
    }
    return map[type] ?? '•'
}

// ── Mobile / resize ───────────────────────────────────────────────────────────

const updateIsMobile = () => {
    isMobile.value = window.innerWidth < 1024
    if (!isMobile.value) mobileNavOpen.value = false
}

// ── Lifecycle ────────────────────────────────────────────────────────────────

onMounted(() => {
    startThemeObserver()
    updateIsMobile()
    window.addEventListener('resize', updateIsMobile)
    autoExpand()
})

onBeforeUnmount(() => {
    themeObserver?.disconnect()
    window.removeEventListener('resize', updateIsMobile)
})
</script>

<template>
    <div class="h-screen flex flex-col overflow-hidden bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <NavigationLoader />

        <!-- ── Top Header ──────────────────────────────────────────────────── -->
        <header class="shrink-0 z-30 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <div class="flex h-14 items-center justify-between px-4 gap-3">

                <!-- Left: back / mobile menu -->
                <div class="flex items-center gap-2 min-w-0">
                    <!-- Mobile hamburger -->
                    <button
                        v-if="isMobile && showNavigation"
                        class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-gray-400 lg:hidden"
                        @click="mobileNavOpen = !mobileNavOpen"
                    >
                        <Menu v-if="!mobileNavOpen" class="w-5 h-5" />
                        <X v-else class="w-5 h-5" />
                    </button>

                    <!-- Back link -->
                    <Link
                        v-if="backUrl"
                        :href="backUrl"
                        class="flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 transition-colors shrink-0"
                    >
                        <ChevronLeft class="w-4 h-4" />
                        {{ backText }}
                    </Link>

                    <!-- Title -->
                    <div v-if="pageTitle" class="hidden sm:flex flex-col min-w-0 ml-1">
                        <span class="text-sm font-semibold truncate text-gray-900 dark:text-white">
                            {{ pageTitle }}
                        </span>
                        <span v-if="pageDescription" class="text-xs text-gray-500 dark:text-gray-400 truncate">
                            {{ pageDescription }}
                        </span>
                    </div>
                </div>

                <!-- Center: header-status slot (e.g. progress badge) -->
                <div class="flex-1 flex justify-center min-w-0">
                    <slot name="header-status" />
                </div>

                <!-- Right: header-actions + theme toggle -->
                <div class="flex items-center gap-2 shrink-0">
                    <slot name="header-actions" />

                    <button
                        class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700 transition-colors"
                        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        @click="toggleTheme(false)"
                    >
                        <Sun v-if="isDark" class="w-4 h-4" />
                        <Moon v-else class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </header>

        <!-- ── Body ────────────────────────────────────────────────────────── -->
        <div class="flex flex-1 overflow-hidden">

            <!-- ── Left Nav Sidebar ──────────────────────────────────────── -->
            <aside
                v-show="showNavigation && !isFocusMode"
                :class="[
                    'flex flex-col border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 transition-all duration-300 shrink-0 overflow-hidden',
                    navCollapsed ? 'w-14' : 'w-[360px]',
                    isMobile
                        ? 'fixed left-0 top-14 h-[calc(100vh-3.5rem)] z-20 shadow-xl'
                        : 'relative',
                    isMobile && !mobileNavOpen ? '-translate-x-full' : 'translate-x-0',
                ]"
            >
                <!-- Sidebar top bar -->
                <div class="shrink-0 flex items-center justify-between px-3 py-3 border-b border-gray-200 dark:border-gray-700">
                    <span v-if="!navCollapsed" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Outline
                    </span>
                    <button
                        class="p-1.5 rounded-md text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors ml-auto"
                        :title="navCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                        @click="isMobile ? (mobileNavOpen = false) : (navCollapsed = !navCollapsed)"
                    >
                        <X v-if="isMobile" class="w-4 h-4" />
                        <ChevronLeft v-else-if="!navCollapsed" class="w-4 h-4" />
                        <ChevronRight v-else class="w-4 h-4" />
                    </button>
                </div>

                <!-- Domain → Lesson → Topic → Study notes (`LibraryController::courseOutlineForProduct`) -->
                <nav class="flex-1 overflow-y-auto py-0">
                    <template v-if="courseStructure.length">
                        <div
                            v-for="domain in courseStructure"
                            :key="domain.id"
                            class="border-b border-gray-100 dark:border-gray-700/30 last:border-0"
                        >
                            <button
                                type="button"
                                class="w-full h-[60px] flex items-center justify-between px-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors text-left"
                                :class="{ 'cursor-default': !domainHasContent(domain.id) }"
                                @click="toggleDomain(domain.id)"
                            >
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    <span class="shrink-0 w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-sm font-semibold flex items-center justify-center">
                                        {{ domain.code }}
                                    </span>
                                    <div v-if="!navCollapsed" class="min-w-0 flex-1 text-left">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                            {{ domain.name }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ getDomainCompletion(domain) }}% Complete
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!navCollapsed" class="flex shrink-0 items-center gap-2">
                                    <template v-if="!expandedDomains.includes(domain.id)">
                                        <CheckCircle2 v-if="getDomainCompletion(domain) === 100" class="w-4 h-4 text-green-500" />
                                        <span v-else class="text-xs text-gray-500 dark:text-gray-400">{{ getDomainCompletion(domain) }}%</span>
                                    </template>
                                    <ChevronDown
                                        v-if="expandedDomains.includes(domain.id)"
                                        class="w-4 h-4 text-gray-400"
                                    />
                                    <ChevronRight
                                        v-else-if="domainHasContent(domain.id)"
                                        class="w-4 h-4 text-gray-400"
                                    />
                                </div>
                            </button>

                            <div v-show="expandedDomains.includes(domain.id)" class="bg-gray-50/60 dark:bg-gray-800/40">
                                <div v-for="lesson in domain.lessons" :key="lesson.id">
                                    <button
                                        v-if="!navCollapsed"
                                        type="button"
                                        class="w-full h-12 flex items-center justify-between px-4 text-left hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors"
                                        @click="toggleLesson(domain.id, lesson.id)"
                                    >
                                        <div class="flex min-w-0 flex-1 items-center gap-3">
                                            <span class="shrink-0 w-7 h-7 rounded-lg bg-gray-100 dark:bg-gray-800/80 text-gray-600 dark:text-gray-400 text-xs font-medium flex items-center justify-center">
                                                {{ lesson.code }}
                                            </span>
                                            <span class="min-w-0 flex-1 text-sm truncate text-gray-900 dark:text-gray-100">
                                                {{ lesson.name }}
                                            </span>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2">
                                            <CheckCircle2 v-if="getLessonCompletion(lesson) === 100" class="w-4 h-4 text-green-500" />
                                            <span v-else class="text-xs text-gray-500 dark:text-gray-400">{{ getLessonCompletion(lesson) }}%</span>
                                            <ChevronDown
                                                class="w-4 h-4 text-gray-400 transition-transform"
                                                :class="expandedLessons.includes(lesson.id) ? '' : '-rotate-90'"
                                            />
                                        </div>
                                    </button>

                                    <div
                                        v-show="expandedLessons.includes(lesson.id) && !navCollapsed"
                                        class="pb-1"
                                    >
                                        <button
                                            v-for="topic in lesson.topics"
                                            :key="topic.id"
                                            type="button"
                                            :disabled="!topicUrl(topic)"
                                            class="relative flex h-10 w-full min-w-0 items-center text-left transition-colors hover:bg-gray-100 dark:hover:bg-gray-700/40 disabled:cursor-not-allowed disabled:opacity-50"
                                            :class="topic.is_active ? 'bg-white dark:bg-gray-900/80' : ''"
                                            @click="navigateToTopic(topic)"
                                        >
                                            <span
                                                v-if="topic.is_active"
                                                class="absolute left-0 top-0 h-full w-0.5 bg-blue-500"
                                            />
                                            <div class="flex min-w-0 flex-1 items-center gap-3 px-4">
                                                <div class="flex w-8 shrink-0 items-center justify-center">
                                                    <CheckCircle2
                                                        v-if="topic.is_completed"
                                                        class="w-5 h-5 text-green-500"
                                                    />
                                                    <div
                                                        v-else
                                                        class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full border-2 border-gray-300 px-0.5 text-[10px] font-medium leading-none text-gray-500 dark:border-gray-600 dark:text-gray-400"
                                                    >
                                                        {{ topic.code }}
                                                    </div>
                                                </div>
                                                <span class="min-w-0 flex-1 truncate text-sm text-gray-900 dark:text-gray-100">
                                                    {{ topic.name }}
                                                </span>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="px-4 py-6 text-sm text-gray-400 dark:text-gray-500 text-center">
                        No outline available.
                    </div>
                </nav>
            </aside>

            <!-- Mobile nav overlay -->
            <div
                v-if="isMobile && mobileNavOpen"
                class="fixed inset-0 z-10 bg-black/40 lg:hidden"
                @click="mobileNavOpen = false"
            />

            <!-- ── Main Content ─────────────────────────────────────────── -->
            <main class="flex-1 overflow-y-auto min-w-0">
                <slot />
            </main>

            <!-- ── Right Blocks Sidebar ───────────────────────────────── -->
            <aside
                v-show="showBlocksSidebar && !isFocusMode && blocks.length > 0"
                :class="[
                    'shrink-0 flex flex-col border-l border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 transition-all duration-300 overflow-hidden',
                    blocksSidebarCollapsed ? 'w-12' : 'w-64',
                    isMobile ? 'hidden' : '',
                ]"
            >
                <!-- Right sidebar top bar -->
                <div class="shrink-0 flex items-center justify-between px-3 py-3 border-b border-gray-200 dark:border-gray-700">
                    <span v-if="!blocksSidebarCollapsed" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Study Path
                    </span>
                    <button
                        class="p-1.5 rounded-md text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors ml-auto"
                        :title="blocksSidebarCollapsed ? 'Expand' : 'Collapse'"
                        @click="blocksSidebarCollapsed = !blocksSidebarCollapsed"
                    >
                        <ChevronRight v-if="blocksSidebarCollapsed" class="w-4 h-4" />
                        <ChevronLeft v-else class="w-4 h-4" />
                    </button>
                </div>

                <!-- Difficulty badge -->
                <div v-if="!blocksSidebarCollapsed && currentDifficulty" class="shrink-0 px-3 py-2 border-b border-gray-100 dark:border-gray-700/50">
                    <span
                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium"
                        :class="{
                            'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300': currentDifficulty === 'beginner',
                            'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300': currentDifficulty === 'intermediate',
                            'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300': currentDifficulty === 'advanced',
                        }"
                    >
                        {{ currentDifficulty.charAt(0).toUpperCase() + currentDifficulty.slice(1) }}
                    </span>
                </div>

                <!-- Block list -->
                <nav class="flex-1 overflow-y-auto py-2">
                    <button
                        v-for="(block, index) in blocks"
                        :key="block.id"
                        :disabled="block.isLocked || block.isDisabled"
                        :title="blocksSidebarCollapsed ? `${index + 1}. ${block.title ?? blockTypeLabel(block.type)}` : undefined"
                        :class="[
                            'w-full flex items-center gap-2 py-2 transition-colors text-left',
                            blocksSidebarCollapsed ? 'px-3 justify-center' : 'px-3',
                            block.id === activeBlockId
                                ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border-r-2 border-blue-500'
                                : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-gray-100',
                            (block.isLocked || block.isDisabled) ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer',
                        ]"
                        @click="!(block.isLocked || block.isDisabled) && emit('scroll-to-block', block.id)"
                    >
                        <!-- Block number / status icon -->
                        <span class="shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-medium border"
                            :class="[
                                block.is_completed
                                    ? 'bg-green-100 border-green-300 text-green-700 dark:bg-green-900/40 dark:border-green-600 dark:text-green-300'
                                    : block.id === activeBlockId
                                        ? 'bg-blue-100 border-blue-300 text-blue-700 dark:bg-blue-900/40 dark:border-blue-500 dark:text-blue-300'
                                        : 'bg-gray-100 border-gray-300 text-gray-600 dark:bg-gray-700 dark:border-gray-500 dark:text-gray-400',
                            ]"
                        >
                            <CheckCircle2 v-if="block.is_completed" class="w-3.5 h-3.5" />
                            <Lock v-else-if="block.isLocked" class="w-3 h-3" />
                            <span v-else>{{ index + 1 }}</span>
                        </span>

                        <!-- Block details (expanded) -->
                        <template v-if="!blocksSidebarCollapsed">
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-medium truncate">
                                    {{ block.title ?? blockTypeLabel(block.type) }}
                                </div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ blockTypeLabel(block.type) }}
                                </div>
                            </div>
                        </template>
                    </button>
                </nav>
            </aside>
        </div>
    </div>
</template>
