<script setup>
import NavigationLoader from '@/components/NavigationLoader.vue';
import { useTheme } from '@/composables/useTheme';
import { Link, router, usePage } from '@inertiajs/vue3';
import { CheckCircle2, ChevronDown, ChevronLeft, ChevronRight, HelpCircle, Lock, Menu, Moon, Search, Sun, X } from 'lucide-vue-next';
import { computed, nextTick, onBeforeUnmount, onMounted, provide, ref, watch } from 'vue';
import { route } from 'ziggy-js';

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
    topicName: String,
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
    currentStage: Object,
    availableStages: {
        type: Array,
        default: () => [],
    },
    isFocusMode: {
        type: Boolean,
        default: false,
    },
    topicRouteName: {
        type: String,
        default: 'learn.study-notes.slug',
    },
    indexRouteName: {
        type: String,
        default: 'learn.study-notes.index',
    },
    routeParamKey: {
        type: String,
        default: 'product',
    },
    routeParamValue: {
        type: String,
        default: '',
    },
    routeExtraParams: {
        type: Object,
        default: () => ({}),
    },
    onTopicNavigate: {
        type: Function,
        default: null,
    },
    /** When false, hides the “N/M completed” row above the block list (e.g. admin workspace). */
    showBlocksProgressHeader: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['difficulty-change', 'scroll-to-block', 'complete-and-navigate', 'stageChanged']);

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isMobile = ref(false);
const mobileMenuOpen = ref(false);
const sidebarCollapsed = ref(!!props.currentTopicId);
const searchQuery = ref('');
const showCompleted = ref(true);
const expandedDomains = ref([]);
const expandedLessons = ref([]);
// Theme management
const { isDark: isDarkMode, toggleTheme, initializeTheme } = useTheme();

// Provide dark mode and focus mode state to child components
provide('isDarkMode', isDarkMode);

// Convert currentTopicId to number for comparison
const currentTopicIdNumber = computed(() => {
    if (!props.currentTopicId) return null;
    return typeof props.currentTopicId === 'string' ? parseInt(props.currentTopicId, 10) : props.currentTopicId;
});

// Domain → lessons → topics (outline only; no per–study-note rows in the nav)
const courseStructure = computed(() => {
    if (!props.course?.domains) return [];

    return props.course.domains.map((domain) => ({
        id: domain.id,
        code:
            domain.code != null && String(domain.code).length > 0
                ? String(domain.code)
                : domain.number != null && String(domain.number).length > 0
                  ? String(domain.number)
                  : `D${domain.id}`,
        name: domain.name,
        lessons: (domain.lessons || []).map((lesson, index) => ({
            id: lesson.id,
            code: `L${index + 1}`,
            name: lesson.name,
            topics: (lesson.topics || []).map((topic, topicIndex) => ({
                id: topic.id,
                slug: topic.slug,
                code: String(topicIndex + 1),
                name: topic.name,
                study_notes: topic.study_notes || [],
                // Topic route is always navigable; academy-style row still shows completion from topic flags
                has_study_note: true,
                is_completed: !!(
                    topic.is_completed ||
                    topic.completed ||
                    (topic.progress && topic.progress >= 100) ||
                    (topic.user_progress && topic.user_progress.completed)
                ),
                is_active: topic.id === currentTopicIdNumber.value,
            })),
        })),
    }));
});

// Blocks for right sidebar
const blocksForSidebar = computed(() => {
    if (!props.blocks || !Array.isArray(props.blocks)) return [];

    return props.blocks.map((block, index) => ({
        ...block,
        number: block.type === 'quiz' ? getQuizNumber(props.blocks, index) : null,
    }));
});

// Filter domains based on search and completion status
const filteredDomains = computed(() => {
    let domains = courseStructure.value;

    if (!showCompleted.value) {
        domains = domains
            .map((domain) => {
                const lessons = domain.lessons
                    .map((lesson) => {
                        const filteredTopics = lesson.topics.filter((topic) => !topic.is_completed);
                        if (!filteredTopics.length) return null;
                        return { ...lesson, topics: filteredTopics };
                    })
                    .filter(Boolean);
                if (!lessons.length) return null;
                return { ...domain, lessons };
            })
            .filter(Boolean);
    }

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        domains = domains
            .map((domain) => {
                const filteredLessons = domain.lessons
                    .map((lesson) => {
                        const lessonMatch = lesson.name.toLowerCase().includes(query);
                        const filteredTopics = lesson.topics
                            .map((topic) => {
                                const topicMatch = topic.name.toLowerCase().includes(query);
                                const matchingNotes = (topic.study_notes || []).filter((n) => (n.title || '').toLowerCase().includes(query));
                                if (topicMatch) return topic;
                                if (matchingNotes.length) return { ...topic, study_notes: matchingNotes };
                                return null;
                            })
                            .filter(Boolean);

                        if (lessonMatch) return lesson;
                        if (filteredTopics.length) {
                            return {
                                ...lesson,
                                topics: filteredTopics,
                            };
                        }
                        return null;
                    })
                    .filter(Boolean);

                if (domain.name.toLowerCase().includes(query) || filteredLessons.length) {
                    return {
                        ...domain,
                        lessons: filteredLessons.length ? filteredLessons : domain.lessons,
                    };
                }
                return null;
            })
            .filter(Boolean);
    }

    return domains;
});

const getQuizNumber = (blocks, index) => {
    let quizCount = 0;
    for (let i = 0; i <= index; i++) {
        if (blocks[i].type === 'quiz') {
            quizCount++;
        }
    }
    return quizCount;
};

/** JSON study-note blocks: lists + optional markdown/opening. */
const parseStructuredBlockContent = (raw) => {
    if (raw == null) return null;
    let obj = raw;
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (!trimmed.startsWith('{')) return null;
        try {
            obj = JSON.parse(trimmed);
        } catch {
            return null;
        }
    }
    if (!obj || typeof obj !== 'object' || Array.isArray(obj)) return null;
    const hasStructuredShape =
        Array.isArray(obj.key_points) ||
        Array.isArray(obj.exam_focus) ||
        typeof obj.opening === 'string' ||
        typeof obj.markdown === 'string' ||
        typeof obj.body === 'string';
    return hasStructuredShape ? obj : null;
};

const isGenericSidebarTitle = (value) => {
    if (typeof value !== 'string') return false;
    const normalized = value
        .replace(/^#{1,6}\s+/, '')
        .trim()
        .toLowerCase();
    return normalized === 'key points' || normalized === 'exam focus';
};

/** Unwrap block.content / title when API stores JSON-as-string `{ "markdown": "..." }`. */
const unwrapMarkdownForTitle = (raw) => {
    if (raw == null) return '';

    let current = raw;
    for (let depth = 0; depth < 5; depth++) {
        if (typeof current === 'string') {
            const trimmed = current.trim();
            if (trimmed.startsWith('{') && /"markdown"\s*:/.test(trimmed)) {
                try {
                    current = JSON.parse(trimmed);
                    continue;
                } catch {
                    return trimmed;
                }
            }
            return current;
        }
        if (current && typeof current === 'object') {
            if (typeof current.markdown === 'string') return current.markdown;
            if (typeof current.body === 'string') return current.body;
            if (typeof current.text === 'string') return current.text;
            return '';
        }
        return '';
    }
    return typeof current === 'string' ? current : '';
};

const getBlockTitle = (block, index) => {
    if (block.type === 'quiz') {
        return 'Knowledge Check';
    }

    const blockNumberLabel = `Block ${index + 1}`;

    const headingFromMarkdown = (str) => {
        if (typeof str !== 'string' || !str.trim()) return null;
        const hash = str.match(/^#{1,6}\s+(.+)$/m);
        if (hash) return hash[1].trim().slice(0, 55);
        const plain = str.trim().split('\n')[0];
        if (plain) return plain.slice(0, 55).trim();
        return null;
    };

    const structured = parseStructuredBlockContent(block.content);
    if (structured) {
        const sid = typeof structured.subtopic_id === 'string' ? structured.subtopic_id.trim() : '';
        if (sid) return sid.slice(0, 55);

        const kpt = typeof structured.key_points_title === 'string' ? structured.key_points_title.trim() : '';
        if (kpt && !isGenericSidebarTitle(kpt)) return kpt.slice(0, 55);

        const eft = typeof structured.exam_focus_title === 'string' ? structured.exam_focus_title.trim() : '';
        if (eft && !isGenericSidebarTitle(eft)) return eft.slice(0, 55);
    }

    const rawTitle = block.title && String(block.title).trim() ? String(block.title).trim() : '';
    if (rawTitle) {
        if (rawTitle.startsWith('{') && /"markdown"\s*:/.test(rawTitle)) {
            const fromTitle = headingFromMarkdown(unwrapMarkdownForTitle(rawTitle));
            if (fromTitle) {
                return isGenericSidebarTitle(fromTitle) ? blockNumberLabel : fromTitle;
            }
        } else {
            if (isGenericSidebarTitle(rawTitle)) return blockNumberLabel;
            return rawTitle;
        }
    }

    const md = unwrapMarkdownForTitle(block.content);
    if (md) {
        const fromContent = headingFromMarkdown(md);
        if (fromContent) {
            return isGenericSidebarTitle(fromContent) ? blockNumberLabel : fromContent;
        }
    }

    if (block.content && typeof block.content === 'object' && !Array.isArray(block.content)) {
        const sid = block.content.subtopic_id;
        if (sid && typeof sid === 'string' && sid.trim()) {
            return sid.trim().slice(0, 55);
        }
    }

    switch (block.type) {
        case 'case_study':
            return 'Case Study';
        case 'summary':
            return 'Summary';
        default:
            return blockNumberLabel;
    }
};

// Generate breadcrumbs
const breadcrumbs = computed(() => {
    const crumbs = [];

    if (props.product) {
        const indexParamValue = props.routeParamValue || props.product.slug;
        crumbs.push({
            name: 'Study Notes',
            href: indexParamValue
                ? route(props.indexRouteName, { [props.routeParamKey]: indexParamValue, ...props.routeExtraParams })
                : `/learn/${props.product?.slug}/study-notes`,
        });
    }

    if (currentTopicIdNumber.value && courseStructure.value) {
        outer: for (const domain of courseStructure.value) {
            for (const lesson of domain.lessons) {
                for (const topic of lesson.topics) {
                    if (topic.id === currentTopicIdNumber.value) {
                        crumbs.push({ name: domain.name, href: '#' });
                        crumbs.push({ name: lesson.name, href: '#' });
                        crumbs.push({ name: topic.name, href: '#' });
                        const sn = topic.study_notes?.[0];
                        if (sn?.title) {
                            crumbs.push({ name: sn.title, href: '#' });
                        }
                        break outer;
                    }
                }
            }
        }
    } else if (props.topicName) {
        crumbs.push({ name: props.topicName, href: '#' });
    }

    return crumbs;
});

// Next topic in domain → lesson → topic order
const getNextTopic = () => {
    if (!currentTopicIdNumber.value || !courseStructure.value) return null;

    let found = false;
    for (const domain of courseStructure.value) {
        for (const lesson of domain.lessons) {
            for (const topic of lesson.topics) {
                if (found && topic.has_study_note) {
                    return { domain, lesson, topic };
                }
                if (topic.id === currentTopicIdNumber.value) {
                    found = true;
                }
            }
        }
    }
    return null;
};

const getBlockTypeLabel = (type) => {
    // No labels for any block types
    return '';
};

const getCompletedBlocks = () => {
    return blocksForSidebar.value.filter((b) => b.is_completed).length;
};

const getBlocksProgress = () => {
    if (!blocksForSidebar.value.length) return 0;
    return Math.round((getCompletedBlocks() / blocksForSidebar.value.length) * 100);
};

const getDomainCompletion = (domain) => {
    let total = 0;
    let completed = 0;
    domain.lessons?.forEach((lesson) => {
        lesson.topics?.forEach((topic) => {
            total++;
            if (topic.is_completed) completed++;
        });
    });
    return total > 0 ? Math.round((completed / total) * 100) : 0;
};

const getLessonCompletion = (lesson) => {
    if (!lesson.topics?.length) return 0;
    const done = lesson.topics.filter((t) => t.is_completed).length;
    return Math.round((done / lesson.topics.length) * 100);
};

const getFilteredStats = () => {
    let totalCount = 0;
    let completedCount = 0;

    courseStructure.value.forEach((domain) => {
        domain.lessons?.forEach((lesson) => {
            lesson.topics?.forEach((topic) => {
                totalCount++;
                if (topic.is_completed) completedCount++;
            });
        });
    });

    const remaining = totalCount - completedCount;

    if (!showCompleted.value) {
        return `${remaining} active`;
    }
    return `${completedCount}/${totalCount} done`;
};

const toggleDomain = (domainId) => {
    // If sidebar is collapsed, expand it and the domain
    if (sidebarCollapsed.value) {
        sidebarCollapsed.value = false;
        // Make sure the domain is expanded when opening from collapsed state
        if (!expandedDomains.value.includes(domainId)) {
            expandedDomains.value.push(domainId);
        }
        return;
    }

    // Normal toggle behavior when sidebar is expanded (like proposal)
    const index = expandedDomains.value.indexOf(domainId);
    if (index > -1) {
        expandedDomains.value.splice(index, 1);
    } else {
        expandedDomains.value.push(domainId);
    }
};

const toggleLesson = (domainId, lessonId) => {
    if (sidebarCollapsed.value) {
        sidebarCollapsed.value = false;
        if (!expandedLessons.value.includes(lessonId)) {
            expandedLessons.value.push(lessonId);
        }
        if (courseStructure.value) {
            for (const domain of courseStructure.value) {
                const hasLesson = domain.lessons?.some((l) => l.id === lessonId);
                if (hasLesson && !expandedDomains.value.includes(domain.id)) {
                    expandedDomains.value.push(domain.id);
                    break;
                }
            }
        }
        return;
    }

    const index = expandedLessons.value.indexOf(lessonId);
    if (index > -1) {
        expandedLessons.value.splice(index, 1);
    } else {
        expandedLessons.value.push(lessonId);
    }

    if (!expandedDomains.value.includes(domainId)) {
        expandedDomains.value.push(domainId);
    }
};

const domainHasContent = (domainId) => {
    const domain = courseStructure.value.find((d) => d.id === domainId);
    return !!domain?.lessons?.length;
};

const scrollToBlock = (blockId) => {
    emit('scroll-to-block', blockId);
    mobileMenuOpen.value = false;

    nextTick(() => {
        const target = document.getElementById(`block-${blockId}`);
        if (!target) return;

        // Find the scrollable content area: the div with overflow-y-auto that
        // contains the block articles (has prose classes or block IDs)
        const contentArea =
            target.closest('[id^="block-"]')?.parentElement?.closest('[class*="overflow-y-auto"]') ||
            Array.from(document.querySelectorAll('[class*="overflow-y-auto"]')).find(
                (el) => el.scrollHeight > el.clientHeight && el.contains(target),
            );
        if (contentArea) {
            const targetRect = target.getBoundingClientRect();
            const contentRect = contentArea.getBoundingClientRect();
            contentArea.scrollTo({
                top: contentArea.scrollTop + targetRect.top - contentRect.top - 80,
                behavior: 'smooth',
            });
        }
    });
};

const clearSearch = () => {
    searchQuery.value = '';
};

const toggleCompletedFilter = () => {
    showCompleted.value = !showCompleted.value;
};

const toggleSidebarCollapse = () => {
    sidebarCollapsed.value = !sidebarCollapsed.value;
};

const selectTopic = (topicId) => {
    // If sidebar is collapsed and this is the current topic, just expand the sidebar
    if (sidebarCollapsed.value && topicId === currentTopicIdNumber.value) {
        sidebarCollapsed.value = false;
        return;
    }

    // Collapse the sidebar when a different topic is selected
    sidebarCollapsed.value = true;

    // Navigate to the topic only if it's different from the current one
    if (topicId !== currentTopicIdNumber.value) {
        const topic = findTopicById(topicId);
        if (props.onTopicNavigate) {
            props.onTopicNavigate(topicId, topic);
            return;
        }

        const routeParamValue = props.routeParamValue || props.product?.slug;
        if (routeParamValue) {
            // Find the topic slug from the course outline
            if (topic) {
                router.visit(
                    route(props.topicRouteName, {
                        [props.routeParamKey]: routeParamValue,
                        topicSlug: topic.slug,
                        ...props.routeExtraParams,
                    }),
                    {
                        preserveState: false,
                        preserveScroll: false,
                    },
                );
            }
        } else {
            window.location.href = `/learn/${props.product?.slug}/study-notes/${topicId}`;
        }
    }
};

const updateScreen = () => {
    isMobile.value = window.innerWidth < 1024;
    if (!isMobile.value) {
        mobileMenuOpen.value = false;
    }
};

const toggleDarkMode = () => {
    toggleTheme(false);
};

const handleDifficultyChange = (difficulty) => {
    emit('difficulty-change', difficulty);
};

const handleStageChange = (stage) => {
    emit('stageChanged', stage);
};

const completeAndNavigateNext = () => {
    const nextTopicInfo = getNextTopic();

    if (nextTopicInfo) {
        const { domain, lesson, topic } = nextTopicInfo;

        if (!expandedDomains.value.includes(domain.id)) {
            expandedDomains.value.push(domain.id);
        }
        if (!expandedLessons.value.includes(lesson.id)) {
            expandedLessons.value.push(lesson.id);
        }

        // Keep sidebar collapsed
        sidebarCollapsed.value = true;

        // Emit event for parent to handle navigation
        emit('complete-and-navigate', topic);
    }
};

// Expose methods for parent component
defineExpose({
    completeAndNavigateNext,
    getNextTopic,
});

// Watch for search query changes to auto-expand first result
watch(searchQuery, (newQuery) => {
    if (newQuery && filteredDomains.value.length > 0) {
        const firstDomain = filteredDomains.value[0];
        if (!expandedDomains.value.includes(firstDomain.id)) {
            expandedDomains.value.push(firstDomain.id);
        }
    }
});

// Watch activeBlockId to scroll submenu to active block
watch(
    () => props.activeBlockId,
    (newBlockId) => {
        if (newBlockId) {
            nextTick(() => {
                const blockElement = document.querySelector(`[data-submenu-block-id="${newBlockId}"]`);
                if (blockElement) {
                    blockElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    },
);

// Helper: find topic in sidebar outline by numeric id (outline includes slug for routes)
const findTopicById = (topicId) => {
    for (const domain of courseStructure.value) {
        for (const lesson of domain.lessons) {
            const topic = lesson.topics.find((t) => Number(t.id) === Number(topicId));
            if (topic) {
                return topic;
            }
        }
    }
    return null;
};

// Watch for topic changes to close mobile menu and collapse sidebar
watch(
    () => props.currentTopicId,
    (newTopicId) => {
        if (newTopicId) {
            // Close mobile menu when topic changes
            mobileMenuOpen.value = false;
            // Collapse sidebar when a topic is selected
            sidebarCollapsed.value = true;

            // Update expanded state to show only the new topic's path
            expandedDomains.value = [];
            expandedLessons.value = [];

            const newTopicIdNumber = typeof newTopicId === 'string' ? parseInt(newTopicId, 10) : newTopicId;

            for (const domain of courseStructure.value) {
                for (const lesson of domain.lessons) {
                    const topic = lesson.topics.find((t) => Number(t.id) === Number(newTopicIdNumber));
                    if (topic) {
                        expandedDomains.value = [domain.id];
                        expandedLessons.value = [lesson.id];
                        return;
                    }
                }
            }
        }
    },
);

onMounted(async () => {
    await initializeTheme();
    updateScreen();
    window.addEventListener('resize', updateScreen);

    // Ensure mobile menu is closed on mount
    if (isMobile.value) {
        mobileMenuOpen.value = false;
    }

    // Only expand the path to the current active topic
    if (currentTopicIdNumber.value) {
        // Collapse sidebar when a topic is selected (matching proposal behavior)
        sidebarCollapsed.value = true;

        expandedDomains.value = [];
        expandedLessons.value = [];

        const tid = Number(currentTopicIdNumber.value);
        const domainSources = [props.course?.domains, courseStructure.value];
        outer: for (const domains of domainSources) {
            if (!domains?.length) continue;
            for (const domain of domains) {
                for (const lesson of domain.lessons || []) {
                    if (lesson.topics?.some((t) => Number(t.id) === tid)) {
                        expandedDomains.value = [domain.id];
                        expandedLessons.value = [lesson.id];
                        break outer;
                    }
                }
            }
        }
    } else {
        if (courseStructure.value.length > 0) {
            const firstDomain = courseStructure.value[0];
            expandedDomains.value = [firstDomain.id];
            expandedLessons.value = [];
        }
    }
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateScreen);
    // Ensure mobile menu is closed when component unmounts
    mobileMenuOpen.value = false;
});
</script>

<template>
    <div
        class="flex h-screen flex-col overflow-hidden bg-gray-200 text-gray-900 dark:bg-gray-900 dark:text-gray-100"
        style="font-family: 'DM Sans', 'Helvetica Neue', sans-serif"
    >
        <!-- Navigation Loader -->
        <NavigationLoader />

        <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
            <!-- Study Header -->
            <header class="study-header z-30 shrink-0 border-b border-gray-300 bg-gray-50/80 backdrop-blur-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex h-14 items-center justify-between px-4">
                    <!-- Exit/Back Button -->
                    <Link
                        v-if="backUrl"
                        :href="backUrl"
                        class="flex items-center space-x-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100"
                    >
                        <ChevronLeft class="h-5 w-5" />
                        <span>{{ backText }}</span>
                    </Link>
                    <div v-else class="flex items-center space-x-2">
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ course?.name || 'Study Guide' }}
                        </h1>
                        <slot name="header-status" />
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center space-x-2">
                        <!-- Header actions slot -->
                        <slot name="header-actions" />

                        <!-- Theme Toggle -->
                        <button
                            @click="toggleDarkMode"
                            type="button"
                            class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                            :title="isDarkMode ? 'Switch to light mode' : 'Switch to dark mode'"
                        >
                            <Sun v-if="!isDarkMode" class="h-5 w-5" />
                            <Moon v-else class="h-5 w-5" />
                        </button>

                        <!-- Mobile Menu Toggle -->
                        <button
                            v-if="isMobile && showNavigation"
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 lg:hidden dark:text-gray-400 dark:hover:bg-gray-700"
                        >
                            <Menu v-if="!mobileMenuOpen" class="h-5 w-5" />
                            <X v-else class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </header>

            <div class="flex flex-1 overflow-hidden">
                <!-- Left Sidebar - Course Navigation -->
                <div
                    v-show="showNavigation && !isFocusMode"
                    :class="[
                        'notes-sidebar flex flex-col overflow-hidden border-r border-gray-300 bg-gray-50/60 transition-all duration-300 ease-in-out dark:border-gray-700 dark:bg-gray-800',
                        sidebarCollapsed ? 'w-16' : 'w-[360px]',
                        isMobile && !mobileMenuOpen ? '-translate-x-full' : isMobile ? 'translate-x-0' : '',
                        isMobile ? 'fixed top-14 left-0 z-50 h-[calc(100vh-3.5rem)] shadow-xl' : 'relative',
                    ]"
                >
                    <!-- Sidebar Header with Search -->
                    <div class="shrink-0 border-b border-gray-300 p-4 dark:border-gray-700">
                        <!-- Header section with fixed height -->
                        <div class="mb-3 flex h-12 items-center justify-between">
                            <div
                                class="overflow-hidden transition-all duration-300 ease-in-out"
                                :class="sidebarCollapsed ? 'w-0 opacity-0' : 'flex-1 opacity-100'"
                            >
                                <div class="flex min-h-[48px] flex-col justify-center">
                                    <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Outline</h2>
                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ getFilteredStats() }}</p>
                                </div>
                            </div>
                            <div class="flex flex-shrink-0 items-center gap-2">
                                <button
                                    v-if="!sidebarCollapsed"
                                    type="button"
                                    @click="toggleCompletedFilter"
                                    class="rounded-md p-1.5 text-gray-400 transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                                    :class="showCompleted ? '' : 'bg-gray-200 dark:bg-gray-600'"
                                    title="Toggle completed items"
                                >
                                    <CheckCircle2
                                        class="h-4 w-4"
                                        :class="showCompleted ? 'text-gray-500 dark:text-gray-400' : 'text-green-500 dark:text-green-400'"
                                    />
                                </button>
                                <button
                                    type="button"
                                    @click="isMobile ? (mobileMenuOpen = false) : toggleSidebarCollapse()"
                                    class="rounded-md p-1.5 text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700"
                                    :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                                >
                                    <X v-if="isMobile && mobileMenuOpen" class="h-5 w-5" />
                                    <ChevronLeft v-else-if="!sidebarCollapsed" class="h-5 w-5" />
                                    <ChevronRight v-else class="h-5 w-5" />
                                </button>
                            </div>
                        </div>

                        <!-- Search Box with fixed height -->
                        <div class="h-10">
                            <div
                                class="h-full overflow-hidden transition-all duration-300 ease-in-out"
                                :class="sidebarCollapsed ? 'pointer-events-none opacity-0' : 'opacity-100'"
                            >
                                <div class="relative h-full">
                                    <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 transform text-gray-500 dark:text-gray-400" />
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="Search outline…"
                                        class="h-full w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 text-sm text-gray-900 transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100"
                                        :class="{ 'pr-10': searchQuery && searchQuery.length > 0, 'pr-4': !searchQuery }"
                                        :disabled="sidebarCollapsed"
                                    />
                                    <button
                                        v-if="searchQuery && searchQuery.length > 0"
                                        @click="clearSearch"
                                        class="absolute top-1/2 right-2 -translate-y-1/2 transform rounded-full p-1 text-gray-500 transition-all duration-200 hover:scale-110 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Domain List -->
                    <div class="flex-1 overflow-y-auto">
                        <div v-for="domain in filteredDomains" :key="domain.id" class="border-b border-gray-100 dark:border-gray-700/30">
                            <!-- Domain Header -->
                            <button
                                type="button"
                                @click="toggleDomain(domain.id)"
                                :class="[
                                    'flex h-[60px] w-full items-center justify-between px-3 text-left transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50',
                                    { expandable: domainHasContent(domain.id) },
                                ]"
                            >
                                <div class="flex min-w-0 flex-1 items-center space-x-3">
                                    <div
                                        class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-gray-100 text-sm font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                    >
                                        {{ domain.code }}
                                    </div>
                                    <div
                                        class="overflow-hidden transition-all duration-300 ease-in-out"
                                        :class="sidebarCollapsed ? 'w-0 opacity-0' : 'flex-1 opacity-100'"
                                    >
                                        <div class="min-w-0 text-left">
                                            <div class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ domain.name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ getDomainCompletion(domain) }}% Complete</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out"
                                    :class="sidebarCollapsed ? 'w-0 opacity-0' : 'w-auto opacity-100'"
                                >
                                    <div v-if="!expandedDomains.includes(domain.id) && !sidebarCollapsed" class="flex items-center space-x-2">
                                        <CheckCircle2 v-if="getDomainCompletion(domain) === 100" class="h-4 w-4 text-green-500" />
                                        <span v-else class="text-xs text-gray-500 dark:text-gray-400">{{ getDomainCompletion(domain) }}%</span>
                                    </div>
                                    <ChevronDown v-if="expandedDomains.includes(domain.id) && !sidebarCollapsed" class="h-4 w-4 text-gray-400" />
                                    <ChevronRight v-else-if="domainHasContent(domain.id) && !sidebarCollapsed" class="h-4 w-4 text-gray-400" />
                                </div>
                            </button>

                            <!-- Lessons → Topics (academy row layout); study-note list only when multiple notes -->
                            <div v-show="expandedDomains.includes(domain.id)" class="bg-gray-50/60 dark:bg-gray-800/40">
                                <div v-for="lesson in domain.lessons" :key="lesson.id">
                                    <button
                                        type="button"
                                        @click="toggleLesson(domain.id, lesson.id)"
                                        class="flex h-12 w-full items-center justify-between px-4 transition-colors hover:bg-gray-100 dark:hover:bg-gray-700/50"
                                    >
                                        <div class="flex min-w-0 flex-1 items-center space-x-3">
                                            <div
                                                class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-medium text-gray-600 dark:bg-gray-800/80 dark:text-gray-400"
                                            >
                                                {{ lesson.code }}
                                            </div>
                                            <div
                                                class="overflow-hidden transition-all duration-300 ease-in-out"
                                                :class="sidebarCollapsed ? 'w-0 opacity-0' : 'flex-1 opacity-100'"
                                            >
                                                <div class="min-w-0 text-left">
                                                    <div class="truncate text-sm text-gray-900 dark:text-gray-100">{{ lesson.name }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out"
                                            :class="sidebarCollapsed ? 'w-0 opacity-0' : 'w-auto opacity-100'"
                                        >
                                            <div class="flex items-center space-x-2">
                                                <CheckCircle2 v-if="getLessonCompletion(lesson) === 100" class="h-4 w-4 text-green-500" />
                                                <span v-else class="text-xs text-gray-500 dark:text-gray-400"
                                                    >{{ getLessonCompletion(lesson) }}%</span
                                                >
                                                <ChevronDown
                                                    v-if="expandedLessons.includes(lesson.id) && !sidebarCollapsed"
                                                    class="h-4 w-4 text-gray-400"
                                                />
                                                <ChevronRight v-else-if="!sidebarCollapsed" class="h-4 w-4 text-gray-400" />
                                            </div>
                                        </div>
                                    </button>

                                    <div v-show="expandedLessons.includes(lesson.id)" class="pb-1">
                                        <button
                                            v-for="topic in lesson.topics"
                                            :key="topic.id"
                                            type="button"
                                            @click="topic.has_study_note ? selectTopic(topic.id) : null"
                                            :disabled="!topic.has_study_note"
                                            :class="[
                                                'relative flex h-10 w-full min-w-0 items-center text-left transition-colors hover:bg-gray-100 disabled:cursor-not-allowed dark:hover:bg-gray-700/40',
                                                topic.is_active ? 'bg-white dark:bg-gray-900/80' : '',
                                                !topic.has_study_note ? 'opacity-50' : 'cursor-pointer',
                                            ]"
                                        >
                                            <span v-if="topic.is_active" class="absolute top-0 left-0 h-full w-0.5 bg-blue-500" />
                                            <div class="flex min-w-0 flex-1 items-center space-x-3 px-4">
                                                <div class="flex w-8 flex-shrink-0 items-center justify-center">
                                                    <CheckCircle2 v-if="topic.is_completed" class="h-5 w-5 text-green-500" />
                                                    <div
                                                        v-else
                                                        class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full border-2 border-gray-300 px-0.5 text-[10px] leading-none font-medium text-gray-500 dark:border-gray-600 dark:text-gray-400"
                                                    >
                                                        {{ topic.code }}
                                                    </div>
                                                </div>
                                                <div
                                                    class="overflow-hidden transition-all duration-300 ease-in-out"
                                                    :class="sidebarCollapsed ? 'w-0 opacity-0' : 'flex-1 opacity-100'"
                                                >
                                                    <span class="min-w-0 flex-1 truncate text-sm text-gray-900 dark:text-gray-100">{{
                                                        topic.name
                                                    }}</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu overlay -->
                <div
                    v-if="isMobile && mobileMenuOpen && showNavigation"
                    @click="mobileMenuOpen = false"
                    class="fixed inset-0 z-40 bg-black/40 lg:hidden"
                />

                <!-- Main Content Area -->
                <div class="flex flex-1 flex-col overflow-hidden" :class="{ 'w-full': isFocusMode }">
                    <!-- Mobile Header -->
                    <div v-if="isMobile && topicName" class="border-b border-gray-300 bg-gray-50/80 px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="text-base font-medium text-gray-900 dark:text-gray-100">{{ topicName }}</h2>
                    </div>

                    <!-- Breadcrumbs -->
                    <nav v-if="breadcrumbs.length > 0" class="border-b border-gray-300 bg-gray-50/80 px-4 py-2 dark:border-gray-700 dark:bg-gray-800">
                        <ol class="flex flex-wrap items-center space-x-2 text-sm">
                            <li v-for="(crumb, index) in breadcrumbs" :key="index" class="flex items-center">
                                <Link
                                    v-if="crumb.href !== '#'"
                                    :href="crumb.href"
                                    class="text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100"
                                >
                                    {{ crumb.name }}
                                </Link>
                                <span v-else class="font-medium text-gray-900 dark:text-white">{{ crumb.name }}</span>
                                <ChevronRight v-if="index < breadcrumbs.length - 1" class="mx-2 h-4 w-4 text-gray-500 dark:text-gray-400" />
                            </li>
                        </ol>
                    </nav>

                    <!-- Content Area with Blocks Sidebar -->
                    <div class="flex flex-1 overflow-hidden">
                        <!-- Blocks Sidebar -->
                        <div
                            v-show="!isFocusMode && !isMobile && showBlocksSidebar && blocksForSidebar.length > 0"
                            class="flex w-[300px] shrink-0 flex-col overflow-hidden border-r border-gray-300 bg-gray-50/60 dark:border-gray-700 dark:bg-gray-800"
                        >
                            <!-- Fixed Header -->
                            <div
                                v-if="availableStages.length > 0 || showBlocksProgressHeader"
                                class="shrink-0 border-b border-gray-300 p-4 dark:border-gray-700"
                            >
                                <!-- Stage Selector -->
                                <div v-if="availableStages.length > 0" class="mb-4">
                                    <div class="flex items-center space-x-1">
                                        <button
                                            v-for="stage in availableStages"
                                            :key="stage.code"
                                            @click="handleStageChange(stage)"
                                            :class="[
                                                'flex-1 rounded-lg px-2 py-1.5 text-xs font-medium transition-colors',
                                                currentStage?.code === stage.code
                                                    ? 'text-white'
                                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/50 dark:hover:text-gray-100',
                                            ]"
                                            :style="currentStage?.code === stage.code ? { backgroundColor: stage.color_hex } : {}"
                                        >
                                            {{ stage.display_name }}
                                        </button>
                                    </div>
                                </div>

                                <div
                                    v-if="showBlocksProgressHeader"
                                    class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400"
                                >
                                    <span>{{ getCompletedBlocks() }}/{{ blocksForSidebar.length }} completed</span>
                                    <span>{{ getBlocksProgress() }}%</span>
                                </div>
                            </div>

                            <!-- Scrollable Blocks Area -->
                            <div class="flex-1 overflow-y-auto p-4">
                                <!-- Blocks Navigation -->
                                <div class="space-y-2">
                                    <div
                                        v-for="(block, index) in blocksForSidebar"
                                        :key="block.id"
                                        :data-submenu-block-id="block.id"
                                        @click="scrollToBlock(block.id)"
                                        class="cursor-pointer rounded-lg border border-transparent p-3 transition-colors"
                                        :class="{
                                            'border-r-2 border-blue-500 bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300':
                                                activeBlockId === block.id,
                                            'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/50 dark:hover:text-gray-100':
                                                activeBlockId !== block.id,
                                            'pointer-events-none opacity-40': block.is_accessible === false && !block.is_completed,
                                        }"
                                    >
                                        <div class="flex items-start space-x-3">
                                            <div class="mt-0.5 flex-shrink-0">
                                                <CheckCircle2 v-if="block.is_completed" class="h-4 w-4 text-green-500" />
                                                <Lock v-else-if="block.is_accessible === false" class="h-4 w-4 text-gray-500 dark:text-gray-400" />
                                                <div v-else class="h-4 w-4 rounded-full border-2 border-gray-300 dark:border-gray-600"></div>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center space-x-2">
                                                    <span class="truncate text-sm font-medium">{{ getBlockTitle(block, index) }}</span>
                                                    <HelpCircle
                                                        v-if="block.type === 'quiz'"
                                                        class="h-3.5 w-3.5 flex-shrink-0 text-gray-400 dark:text-gray-500"
                                                    />
                                                </div>
                                                <div
                                                    v-if="getBlockTypeLabel(block.type) || block.difficulty"
                                                    class="mt-1 flex items-center space-x-2"
                                                >
                                                    <span v-if="getBlockTypeLabel(block.type)" class="text-xs text-gray-400 dark:text-gray-500">{{
                                                        getBlockTypeLabel(block.type)
                                                    }}</span>
                                                    <span
                                                        v-if="block.difficulty"
                                                        class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-600 capitalize dark:bg-gray-700 dark:text-gray-300"
                                                    >
                                                        {{ block.difficulty }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="min-w-0 flex-1 overflow-y-auto bg-gray-200 p-4 md:p-6 lg:p-8 dark:bg-gray-900">
                            <div class="mx-auto max-w-5xl">
                                <slot />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&display=swap');

/* Custom Scrollbar */
.notes-sidebar::-webkit-scrollbar,
aside::-webkit-scrollbar {
    width: 6px;
}

.notes-sidebar::-webkit-scrollbar-track,
aside::-webkit-scrollbar-track {
    background-color: transparent;
}

.notes-sidebar::-webkit-scrollbar-thumb,
aside::-webkit-scrollbar-thumb {
    background-color: #d1d5db;
    border-radius: 9999px;
}

.notes-sidebar::-webkit-scrollbar-thumb:hover,
aside::-webkit-scrollbar-thumb:hover {
    background-color: #9ca3af;
}

/* Study Header */
.study-header {
    height: 56px;
    flex-shrink: 0;
}

/* Sidebar Transitions */
.notes-sidebar {
    transition:
        width 0.3s ease-in-out,
        transform 0.3s ease-in-out;
}
</style>
