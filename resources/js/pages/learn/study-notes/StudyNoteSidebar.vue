<template>
    <div :class="[
        $attrs.class, 
        'flex-1 overflow-y-auto',
        isDarkMode ? 'bg-gray-950' : 'bg-gray-50'
    ]" v-bind="$attrs">
        <!-- Sidebar Header with Overall Progress -->
        <div :class="[
            'p-4 border-b',
            isDarkMode ? 'border-gray-800 bg-gray-950' : 'border-gray-200 bg-white'
        ]">
            <h2 :class="[
                'text-lg font-bold mb-3',
                isDarkMode ? 'text-white' : 'text-gray-900'
            ]">Course Navigation</h2>
            <div class="space-y-2">
                <span class="text-sm text-gray-400">Overall Progress</span>
                <div class="h-2 rounded-full overflow-hidden bg-gray-800">
                    <div 
                        class="h-full bg-gray-700 transition-all duration-300"
                        :style="{ width: `${calculateOverallProgress()}%` }"
                    ></div>
                </div>
                <span class="text-base font-semibold text-green-500">{{ calculateOverallProgress() }}%</span>
            </div>
        </div>

        <!-- Navigation Tree -->
        <div :class="[
            'navigation-tree p-4 space-y-3',
            isDarkMode ? 'bg-gray-950' : 'bg-gray-50'
        ]">
            <!-- Domain Groups -->
            <div v-for="domain in course.domains" :key="domain.id" class="mb-2">
                <button 
                    @click="toggleDomainManual(domain.id)"
                    :class="[
                        'w-full text-left p-3 rounded-lg transition-colors',
                        isDomainExpanded(domain.id) 
                            ? (isDarkMode ? 'bg-blue-900/20' : 'bg-blue-50')
                            : (isDarkMode ? 'hover:bg-gray-700' : 'hover:bg-gray-50')
                    ]"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg 
                                class="w-4 h-4 transition-transform" 
                                :class="{ 'rotate-90': isDomainExpanded(domain.id) }"
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 24 24"
                            >
                                <path 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    stroke-width="2" 
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                            <span :class="['font-medium', isDarkMode ? 'text-white' : 'text-gray-900']">
                                Domain {{ domain.number }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="['text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                {{ domain.lessons?.length || 0 }} lessons
                            </span>
                            <div :class="['w-16 rounded-full h-1.5', isDarkMode ? 'bg-gray-600' : 'bg-gray-200']">
                                <div 
                                    class="bg-green-500 h-1.5 rounded-full transition-all duration-300"
                                    :style="{ width: `${getDomainProgress(domain)}%` }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <div :class="['mt-1 ml-6 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                        {{ domain.name }}
                    </div>
                </button>
                
                <!-- Debug: Show message if no lessons for Domain 1 -->
                <div v-if="domain.id === 1 && (!domain.lessons || domain.lessons.length === 0)" class="mt-2 px-4 py-2 text-xs text-red-500">
                    Debug: Domain 1 has no lessons. Lessons array: {{ domain.lessons }}
                </div>
                
                <div v-show="isDomainExpanded(domain.id)" v-if="domain.lessons?.length" class="ml-3 mt-1">
                    <!-- Lessons under Domain -->
                    <div v-for="lesson in domain.lessons" :key="lesson.id" class="mb-1">
                        <button 
                            @click="toggleLessonManual(lesson.id)"
                            :class="[
                                'lesson-toggle w-full flex items-center gap-2 px-3 py-2.5 rounded-lg transition-all duration-200',
                                isLessonExpanded(lesson.id)
                                    ? (isDarkMode 
                                        ? 'bg-gray-800/50 text-white' 
                                        : 'bg-gray-100 text-gray-900')
                                    : (isDarkMode 
                                        ? 'hover:bg-gray-800/30 text-gray-400 hover:text-gray-200' 
                                        : 'hover:bg-gray-50 text-gray-600 hover:text-gray-800')
                            ]"
                        >
                            <svg 
                                class="chevron w-3 h-3 transition-transform duration-200" 
                                :class="{ 'rotate-90': isLessonExpanded(lesson.id) }"
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 12 12"
                            >
                                <path 
                                    d="M4 3 L8 6 L4 9" 
                                    stroke-width="1.5" 
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <span class="flex-1 text-left">
                                <span class="font-bold text-sm">L{{ lesson.number || lesson.order || lesson.lesson_number }}</span>
                            </span>
                            <span class="text-xs font-medium text-green-500">{{ getLessonProgress(lesson) }}%</span>
                        </button>
                        
                        <!-- Topics under Lesson -->
                        <div v-show="isLessonExpanded(lesson.id)" v-if="lesson.topics?.length" class="ml-3 mt-1">
                            <a
                                v-for="topic in lesson.topics"
                                :key="topic.id"
                                :href="getTopicUrl(topic)"
                                :class="[
                                    'topic-item flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200',
                                    isCurrentTopic(topic.id)
                                        ? (isDarkMode 
                                            ? 'bg-blue-600 text-white shadow-md' 
                                            : 'bg-blue-500 text-white shadow-md')
                                        : (isDarkMode 
                                            ? 'hover:bg-gray-700 text-gray-300 hover:text-white' 
                                            : 'hover:bg-gray-100 text-gray-700 hover:text-gray-900')
                                ]"
                            >
                                <span class="topic-status">
                                    <svg v-if="isTopicCompleted(topic.id)" class="w-4 h-4" viewBox="0 0 14 14">
                                        <circle cx="7" cy="7" r="6" fill="#10b981" />
                                        <path d="M4 7 L6 9 L10 5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                                    </svg>
                                    <svg v-else-if="isCurrentTopic(topic.id)" class="w-4 h-4" viewBox="0 0 14 14">
                                        <circle cx="7" cy="7" r="6" fill="#3b82f6" />
                                        <circle cx="7" cy="7" r="3" fill="white" />
                                    </svg>
                                    <svg v-else class="w-4 h-4" viewBox="0 0 14 14">
                                        <circle cx="7" cy="7" r="6" fill="none" :stroke="isDarkMode ? '#6b7280' : '#9ca3af'" stroke-width="1" />
                                    </svg>
                                </span>
                                <span class="flex-1 text-sm">{{ topic.name }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dark Mode Toggle at bottom -->
    <div :class="[
        'border-t p-4 mt-auto space-y-2',
        isDarkMode ? 'border-gray-700' : 'border-gray-200'
    ]">
        <button
            @click="$emit('toggle-dark-mode')"
            :class="[
                'w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-md transition-all duration-200',
                isDarkMode 
                    ? 'bg-gray-700 text-gray-100 hover:bg-gray-600' 
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]"
        >
            <span>{{ isDarkMode ? 'Light Mode' : 'Dark Mode' }}</span>
            <svg 
                v-if="!isDarkMode" 
                class="w-5 h-5" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <svg 
                v-else 
                class="w-5 h-5" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </button>
        
        <!-- VS Code Theme Toggle (only show in dark mode) -->
        <button
            v-if="isDarkMode"
            @click="$emit('toggle-vscode-theme')"
            :class="[
                'w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-md transition-all duration-200',
                'bg-gray-700 text-gray-100 hover:bg-gray-600'
            ]"
        >
            <span>VS Code Theme</span>
            <svg 
                class="w-5 h-5" 
                fill="currentColor" 
                viewBox="0 0 24 24"
            >
                <path d="M17.5 0h-9L7 1.5V6H2.5L1 7.5v15.07L2.5 24h12.07L16 22.57V18h4.7l1.3-1.43V4.5L17.5 0zm0 2.12l2.38 2.38v10.3l-2.38 2.7V2.12zm-5 9.38v-1H7.5v1h5zm0-2.5v-1H7.5v1h5zm0-2.5v-1H7.5v1h5z"/>
            </svg>
        </button>
    </div>
</template>

<script>
export default {
    inheritAttrs: false
}
</script>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    course: {
        type: Object,
        required: true
    },
    product: {
        type: Object,
        required: true
    },
    selectedDomainId: {
        type: [Number, String],
        default: null
    },
    selectedLessonId: {
        type: [Number, String],
        default: null
    },
    currentTopicId: {
        type: [Number, String],
        default: null
    },
    isDarkMode: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['toggle-dark-mode', 'toggle-vscode-theme']);

// Track expanded domains and lessons
const expandedDomains = ref(new Set());
const expandedLessons = ref(new Set());

// Track completed topics (mock data for now - in real app, this would come from props or API)
const completedTopics = ref(new Set());

// Check if a topic is the current one
const isCurrentTopic = (topicId) => {
    return props.currentTopicId && String(props.currentTopicId) === String(topicId);
};

// Check if a topic is completed
const isTopicCompleted = (topicId) => {
    return completedTopics.value.has(topicId);
};

// Get the URL for a topic
const getTopicUrl = (topic) => {
    // If topic has study notes, use the first one
    if (topic.studyNotes && topic.studyNotes.length > 0 && topic.studyNotes[0].id) {
        return route('learn.study-notes.slug', { 
            product: props.product.slug, 
            topicSlug: topic.slug 
        });
    }
    
    // If no study notes, use the topic-based route that will trigger AI generation
    // Build URL manually to match the route structure
    return `/learn/${props.product.slug}/study-notes/topic/${topic.id}`;
};

// Domain expansion management
const isDomainExpanded = (domainId) => {
    return expandedDomains.value.has(domainId);
};

const toggleDomain = (domainId, event) => {
    if (event.target.open) {
        expandedDomains.value.add(domainId);
    } else {
        expandedDomains.value.delete(domainId);
    }
};

const toggleDomainManual = (domainId) => {
    if (expandedDomains.value.has(domainId)) {
        expandedDomains.value.delete(domainId);
    } else {
        expandedDomains.value.add(domainId);
    }
};

// Lesson expansion management
const isLessonExpanded = (lessonId) => {
    return expandedLessons.value.has(lessonId);
};

const toggleLesson = (lessonId, event) => {
    if (event.target.open) {
        expandedLessons.value.add(lessonId);
    } else {
        expandedLessons.value.delete(lessonId);
    }
};

const toggleLessonManual = (lessonId) => {
    if (expandedLessons.value.has(lessonId)) {
        expandedLessons.value.delete(lessonId);
    } else {
        expandedLessons.value.add(lessonId);
    }
};

// Progress calculation methods
const calculateOverallProgress = () => {
    // Calculate based on completed topics
    let totalTopics = 0;
    let completedCount = 0;
    
    if (props.course?.domains) {
        props.course.domains.forEach(domain => {
            domain.lessons?.forEach(lesson => {
                totalTopics += lesson.topics?.length || 0;
                lesson.topics?.forEach(topic => {
                    if (completedTopics.value.has(topic.id)) {
                        completedCount++;
                    }
                });
            });
        });
    }
    
    return totalTopics > 0 ? Math.round((completedCount / totalTopics) * 100) : 0;
};

const getDomainProgress = (domain) => {
    let totalTopics = 0;
    let completedCount = 0;
    
    domain.lessons?.forEach(lesson => {
        totalTopics += lesson.topics?.length || 0;
        lesson.topics?.forEach(topic => {
            if (completedTopics.value.has(topic.id)) {
                completedCount++;
            }
        });
    });
    
    return totalTopics > 0 ? Math.round((completedCount / totalTopics) * 100) : 0;
};

const getLessonProgress = (lesson) => {
    const totalTopics = lesson.topics?.length || 0;
    let completedCount = 0;
    
    lesson.topics?.forEach(topic => {
        if (completedTopics.value.has(topic.id)) {
            completedCount++;
        }
    });
    
    return totalTopics > 0 ? Math.round((completedCount / totalTopics) * 100) : 0;
};

// Auto-expand domain and lesson containing current topic
onMounted(() => {
    // Always expand the first domain by default (like StudyFlow)
    if (props.course.domains && props.course.domains.length > 0) {
        expandedDomains.value.add(props.course.domains[0].id);
    }
    
    if (props.currentTopicId && props.course.domains) {
        for (const domain of props.course.domains) {
            if (domain.lessons) {
                for (const lesson of domain.lessons) {
                    if (lesson.topics?.some(topic => String(topic.id) === String(props.currentTopicId))) {
                        expandedDomains.value.add(domain.id);
                        expandedLessons.value.add(lesson.id);
                        break;
                    }
                }
            }
        }
    }
});

// Watch for changes in current topic
watch(() => props.currentTopicId, (newTopicId) => {
    if (newTopicId && props.course.domains) {
        for (const domain of props.course.domains) {
            if (domain.lessons) {
                for (const lesson of domain.lessons) {
                    if (lesson.topics?.some(topic => String(topic.id) === String(newTopicId))) {
                        expandedDomains.value.add(domain.id);
                        expandedLessons.value.add(lesson.id);
                        break;
                    }
                }
            }
        }
    }
});
</script>

<style scoped>
/* CSS Variables for theming */
:root {
    --surface: #1f2937; /* gray-800 */
    --border-color: #374151; /* gray-700 */
    --radius-md: 0.5rem;
    --text-primary: #f3f4f6; /* gray-100 */
}

/* Custom scrollbar styles remain the same */

/* Custom scrollbar styles */
.scrollbar-thin {
    scrollbar-width: thin;
}

.scrollbar-thumb-gray-300 {
    scrollbar-color: #d1d5db transparent;
}

.scrollbar-thumb-gray-600 {
    scrollbar-color: #4b5563 transparent;
}

.scrollbar-track-gray-100 {
    scrollbar-color: #d1d5db #f3f4f6;
}

.scrollbar-track-gray-800 {
    scrollbar-color: #4b5563 #1f2937;
}

/* For webkit browsers */
.scrollbar-thin::-webkit-scrollbar {
    width: 8px;
}

.scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
    background-color: #d1d5db;
    border-radius: 4px;
}

.scrollbar-thumb-gray-600::-webkit-scrollbar-thumb {
    background-color: #4b5563;
    border-radius: 4px;
}

.scrollbar-track-gray-100::-webkit-scrollbar-track {
    background-color: #f3f4f6;
}

.scrollbar-track-gray-800::-webkit-scrollbar-track {
    background-color: #1f2937;
}

/* StudyFlow-inspired Navigation styles */
.navigation-tree {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

/* Custom gray shades */
.bg-gray-750 {
    background-color: rgb(55, 65, 81);
}

.hover\:bg-gray-750:hover {
    background-color: rgb(55, 65, 81);
}

.bg-gray-950 {
    background-color: rgb(3, 7, 18);
}

.domain-toggle,
.lesson-toggle {
    text-align: left;
    border: none;
    background: none;
    outline: none;
    user-select: none;
}

.domain-toggle:focus-visible,
.lesson-toggle:focus-visible {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}

.chevron {
    flex-shrink: 0;
}

.topic-item {
    text-decoration: none;
    display: flex;
    user-select: none;
}

.topic-status {
    flex-shrink: 0;
}

/* Smooth transitions for expansion */
.navigation-tree [v-show] {
    transition: opacity 0.2s ease-in-out;
}

/* Progress bar animation */
.progress-fill {
    transition: width 0.5s ease-out;
}

/* Hover effects */
.topic-item:hover {
    transform: translateX(2px);
}

/* Active topic pulse effect */
.topic-item svg circle:first-child {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.8;
    }
}
</style>