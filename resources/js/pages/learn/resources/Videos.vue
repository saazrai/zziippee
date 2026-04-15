<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import LearnLayout from '@/layouts/LearnLayout.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import TextInput from '@/components/TextInput.vue';
import { useTheme } from '@/composables/useTheme';
import { PlayIcon, ClockIcon, AcademicCapIcon, FunnelIcon } from '@heroicons/vue/24/outline';
import { PlayIcon as PlayIconSolid } from '@heroicons/vue/24/solid';

interface Video {
    id: number;
    title: string;
    url: string;
    duration: number;
    thumbnail?: string;
    is_preview: boolean;
    lesson: {
        id: number;
        name: string;
        topics: Array<{
            id: number;
            name: string;
        }>;
    };
}

interface Props {
    course: Record<string, unknown>;
    product: {
        id: number;
        name: string;
        slug: string;
    };
    videos: {
        data: Video[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    topics: Array<{
        id: number;
        name: string;
    }>;
    filters: {
        search?: string;
        topic_id?: number;
        duration?: string;
    };
}

const props = defineProps<Props>();
const { isDark } = useTheme();
const isDarkMode = isDark;

const localFilters = ref({
    search: props.filters.search || '',
    topic_id: props.filters.topic_id || null,
    duration: props.filters.duration || ''
});

const showFilters = ref(false);

const formatDuration = (seconds: number): string => {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;

    if (hours > 0) {
        return `${hours}h ${minutes}m`;
    } else if (minutes > 0) {
        return `${minutes}m ${secs}s`;
    }
    return `${secs}s`;
};

const selectedTopic = computed(() => {
    return props.topics.find(t => t.id === localFilters.value.topic_id);
});

const applyFilters = () => {
    router.get(route('learn.resources.videos', props.product.slug), {
        search: localFilters.value.search || undefined,
        topic_id: localFilters.value.topic_id || undefined,
        duration: localFilters.value.duration || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    localFilters.value = {
        search: '',
        topic_id: null,
        duration: ''
    };
    applyFilters();
};

const playVideo = (video: Video) => {
    // TODO: Implement video player modal or navigation
    console.log('Playing video:', video);
};

const goToPage = (page: number) => {
    router.get(route('learn.resources.videos', props.product.slug), {
        ...props.filters,
        page,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <LearnLayout
        :course="course"
        :product="product"
        :page-title="`Videos — ${product.name}`"
        :back-url="route('learn.resources.index', product.slug)"
        back-text="Back to resources"
        :show-blocks-sidebar="false"
        content-class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8"
    >
        <Head :title="`Video Resources - ${product.name}`" />

        <div class="min-h-screen" :class="isDarkMode ? 'bg-gray-900' : 'bg-gray-50'">
            <div>
                <!-- Header -->
                <div class="mb-8">
                    <nav class="flex mb-4" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-4">
                            <li>
                                <Link 
                                    :href="route('library.index')" 
                                    :class="[
                                        'text-sm font-medium hover:text-indigo-600',
                                        isDarkMode ? 'text-gray-400' : 'text-gray-500'
                                    ]"
                                >
                                    Library
                                </Link>
                            </li>
                            <li class="flex items-center">
                                <span class="mx-2" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">/</span>
                                <Link 
                                    :href="route('learn.resources.index', { product: product.slug })" 
                                    :class="[
                                        'text-sm font-medium hover:text-indigo-600',
                                        isDarkMode ? 'text-gray-400' : 'text-gray-500'
                                    ]"
                                >
                                    Resources
                                </Link>
                            </li>
                            <li class="flex items-center">
                                <span class="mx-2" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">/</span>
                                <span class="text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">
                                    Videos
                                </span>
                            </li>
                        </ol>
                    </nav>

                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                Video Resources
                            </h1>
                            <p class="mt-1 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                {{ videos.total }} videos available
                            </p>
                        </div>
                        <button
                            @click="showFilters = !showFilters"
                            class="flex items-center gap-2 px-4 py-2 rounded-2xl border transition-colors"
                            :class="[
                                isDarkMode 
                                    ? 'bg-gray-800 border-gray-700 text-gray-300 hover:bg-gray-700' 
                                    : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'
                            ]"
                        >
                            <FunnelIcon class="h-5 w-5" />
                            Filters
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div v-if="showFilters" class="mb-6 p-6 rounded-2xl" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-2" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">
                                Search
                            </label>
                            <TextInput
                                v-model="localFilters.search"
                                type="text"
                                placeholder="Search videos..."
                                @keyup.enter="applyFilters"
                                :class="isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : ''"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">
                                Topic
                            </label>
                            <select
                                v-model="localFilters.topic_id"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : ''"
                            >
                                <option :value="null">All Topics</option>
                                <option v-for="topic in topics" :key="topic.id" :value="topic.id">
                                    {{ topic.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">
                                Duration
                            </label>
                            <select
                                v-model="localFilters.duration"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : ''"
                            >
                                <option value="">Any Duration</option>
                                <option value="short">Short (&lt; 10 min)</option>
                                <option value="medium">Medium (10-30 min)</option>
                                <option value="long">Long (&gt; 30 min)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <SecondaryButton @click="clearFilters">
                            Clear
                        </SecondaryButton>
                        <PrimaryButton @click="applyFilters">
                            Apply Filters
                        </PrimaryButton>
                    </div>
                </div>

                <!-- Active Filters -->
                <div v-if="filters.search || filters.topic_id || filters.duration" class="mb-6 flex flex-wrap gap-2">
                    <span v-if="filters.search" class="px-3 py-1 rounded-full text-sm flex items-center gap-1" :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'">
                        Search: {{ filters.search }}
                        <button @click="localFilters.search = ''; applyFilters()" class="ml-1 hover:text-red-500">×</button>
                    </span>
                    <span v-if="selectedTopic" class="px-3 py-1 rounded-full text-sm flex items-center gap-1" :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'">
                        Topic: {{ selectedTopic.name }}
                        <button @click="localFilters.topic_id = null; applyFilters()" class="ml-1 hover:text-red-500">×</button>
                    </span>
                    <span v-if="filters.duration" class="px-3 py-1 rounded-full text-sm flex items-center gap-1" :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'">
                        Duration: {{ filters.duration }}
                        <button @click="localFilters.duration = ''; applyFilters()" class="ml-1 hover:text-red-500">×</button>
                    </span>
                </div>

                <!-- Videos Grid -->
                <div v-if="videos.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="video in videos.data"
                        :key="video.id"
                        class="rounded-2xl overflow-hidden shadow-lg transition-transform hover:scale-105 cursor-pointer"
                        :class="isDarkMode ? 'bg-gray-800' : 'bg-white'"
                        @click="playVideo(video)"
                    >
                        <!-- Thumbnail -->
                        <div class="relative aspect-video bg-gradient-to-br from-indigo-500 to-purple-600">
                            <img
                                v-if="video.thumbnail"
                                :src="video.thumbnail"
                                :alt="video.title"
                                class="w-full h-full object-cover"
                            >
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <PlayIconSolid class="h-16 w-16 text-white opacity-80" />
                            </div>
                            
                            <!-- Duration Badge -->
                            <div class="absolute bottom-2 right-2 px-2 py-1 rounded-md text-xs font-medium bg-black bg-opacity-75 text-white">
                                {{ formatDuration(video.duration) }}
                            </div>

                            <!-- Preview Badge -->
                            <div v-if="video.is_preview" class="absolute top-2 left-2 px-2 py-1 rounded-md text-xs font-medium bg-green-600 text-white">
                                Free Preview
                            </div>

                            <!-- Play Button Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity bg-black bg-opacity-50">
                                <PlayIcon class="h-16 w-16 text-white" />
                            </div>
                        </div>

                        <!-- Video Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-2 line-clamp-2" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                {{ video.title }}
                            </h3>
                            <p class="text-sm mb-3" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                {{ video.lesson.name }}
                            </p>
                            <div class="flex flex-wrap gap-1">
                                <span
                                    v-for="topic in video.lesson.topics"
                                    :key="topic.id"
                                    class="px-2 py-1 text-xs rounded-full"
                                    :class="isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'"
                                >
                                    {{ topic.name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12">
                    <PlayIcon class="mx-auto h-12 w-12 mb-4" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'" />
                    <h3 class="text-lg font-medium mb-1" :class="isDarkMode ? 'text-gray-300' : 'text-gray-900'">
                        No videos found
                    </h3>
                    <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                        Try adjusting your filters or search terms
                    </p>
                </div>

                <!-- Pagination -->
                <div v-if="videos.last_page > 1" class="mt-8 flex justify-center">
                    <nav class="flex gap-1">
                        <button
                            v-for="page in videos.last_page"
                            :key="page"
                            @click="goToPage(page)"
                            class="px-3 py-1 rounded-md text-sm font-medium transition-colors"
                            :class="[
                                page === videos.current_page
                                    ? 'bg-indigo-600 text-white'
                                    : isDarkMode
                                        ? 'bg-gray-800 text-gray-300 hover:bg-gray-700'
                                        : 'bg-white text-gray-700 hover:bg-gray-100'
                            ]"
                        >
                            {{ page }}
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>