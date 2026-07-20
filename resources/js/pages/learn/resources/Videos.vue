<script setup lang="ts">
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import TextInput from '@/components/TextInput.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { FunnelIcon, PlayIcon } from '@heroicons/vue/24/outline';
import { PlayIcon as PlayIconSolid } from '@heroicons/vue/24/solid';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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
    duration: props.filters.duration || '',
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
    return props.topics.find((t) => t.id === localFilters.value.topic_id);
});

const applyFilters = () => {
    router.get(
        route('learn.resources.videos', props.product.slug),
        {
            search: localFilters.value.search || undefined,
            topic_id: localFilters.value.topic_id || undefined,
            duration: localFilters.value.duration || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const clearFilters = () => {
    localFilters.value = {
        search: '',
        topic_id: null,
        duration: '',
    };
    applyFilters();
};

const playVideo = (video: Video) => {
    // TODO: Implement video player modal or navigation
    console.log('Playing video:', video);
};

const goToPage = (page: number) => {
    router.get(
        route('learn.resources.videos', props.product.slug),
        {
            ...props.filters,
            page,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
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
                    <nav class="mb-4 flex" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-4">
                            <li>
                                <Link
                                    :href="route('library.index')"
                                    :class="['text-sm font-medium hover:text-indigo-600', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                                >
                                    Library
                                </Link>
                            </li>
                            <li class="flex items-center">
                                <span class="mx-2" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">/</span>
                                <Link
                                    :href="route('learn.resources.index', { product: product.slug })"
                                    :class="['text-sm font-medium hover:text-indigo-600', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                                >
                                    Resources
                                </Link>
                            </li>
                            <li class="flex items-center">
                                <span class="mx-2" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">/</span>
                                <span class="text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Videos </span>
                            </li>
                        </ol>
                    </nav>

                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">Video Resources</h1>
                            <p class="mt-1 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">{{ videos.total }} videos available</p>
                        </div>
                        <button
                            @click="showFilters = !showFilters"
                            class="flex items-center gap-2 rounded-2xl border px-4 py-2 transition-colors"
                            :class="[
                                isDarkMode
                                    ? 'border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                    : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            <FunnelIcon class="h-5 w-5" />
                            Filters
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div v-if="showFilters" class="mb-6 rounded-2xl p-6" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Search </label>
                            <TextInput
                                v-model="localFilters.search"
                                type="text"
                                placeholder="Search videos..."
                                @keyup.enter="applyFilters"
                                :class="isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : ''"
                            />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Topic </label>
                            <select
                                v-model="localFilters.topic_id"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : ''"
                            >
                                <option :value="null">All Topics</option>
                                <option v-for="topic in topics" :key="topic.id" :value="topic.id">
                                    {{ topic.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Duration </label>
                            <select
                                v-model="localFilters.duration"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : ''"
                            >
                                <option value="">Any Duration</option>
                                <option value="short">Short (&lt; 10 min)</option>
                                <option value="medium">Medium (10-30 min)</option>
                                <option value="long">Long (&gt; 30 min)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end gap-2">
                        <SecondaryButton @click="clearFilters"> Clear </SecondaryButton>
                        <PrimaryButton @click="applyFilters"> Apply Filters </PrimaryButton>
                    </div>
                </div>

                <!-- Active Filters -->
                <div v-if="filters.search || filters.topic_id || filters.duration" class="mb-6 flex flex-wrap gap-2">
                    <span
                        v-if="filters.search"
                        class="flex items-center gap-1 rounded-full px-3 py-1 text-sm"
                        :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'"
                    >
                        Search: {{ filters.search }}
                        <button
                            @click="
                                localFilters.search = '';
                                applyFilters();
                            "
                            class="ml-1 hover:text-red-500"
                        >
                            ×
                        </button>
                    </span>
                    <span
                        v-if="selectedTopic"
                        class="flex items-center gap-1 rounded-full px-3 py-1 text-sm"
                        :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'"
                    >
                        Topic: {{ selectedTopic.name }}
                        <button
                            @click="
                                localFilters.topic_id = null;
                                applyFilters();
                            "
                            class="ml-1 hover:text-red-500"
                        >
                            ×
                        </button>
                    </span>
                    <span
                        v-if="filters.duration"
                        class="flex items-center gap-1 rounded-full px-3 py-1 text-sm"
                        :class="isDarkMode ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-700'"
                    >
                        Duration: {{ filters.duration }}
                        <button
                            @click="
                                localFilters.duration = '';
                                applyFilters();
                            "
                            class="ml-1 hover:text-red-500"
                        >
                            ×
                        </button>
                    </span>
                </div>

                <!-- Videos Grid -->
                <div v-if="videos.data.length > 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="video in videos.data"
                        :key="video.id"
                        class="cursor-pointer overflow-hidden rounded-2xl shadow-lg transition-transform hover:scale-105"
                        :class="isDarkMode ? 'bg-gray-800' : 'bg-white'"
                        @click="playVideo(video)"
                    >
                        <!-- Thumbnail -->
                        <div class="relative aspect-video bg-gradient-to-br from-indigo-500 to-purple-600">
                            <img v-if="video.thumbnail" :src="video.thumbnail" :alt="video.title" class="h-full w-full object-cover" />
                            <div v-else class="flex h-full w-full items-center justify-center">
                                <PlayIconSolid class="h-16 w-16 text-white opacity-80" />
                            </div>

                            <!-- Duration Badge -->
                            <div class="bg-opacity-75 absolute right-2 bottom-2 rounded-md bg-black px-2 py-1 text-xs font-medium text-white">
                                {{ formatDuration(video.duration) }}
                            </div>

                            <!-- Preview Badge -->
                            <div
                                v-if="video.is_preview"
                                class="absolute top-2 left-2 rounded-md bg-green-600 px-2 py-1 text-xs font-medium text-white"
                            >
                                Free Preview
                            </div>

                            <!-- Play Button Overlay -->
                            <div
                                class="bg-opacity-50 absolute inset-0 flex items-center justify-center bg-black opacity-0 transition-opacity hover:opacity-100"
                            >
                                <PlayIcon class="h-16 w-16 text-white" />
                            </div>
                        </div>

                        <!-- Video Info -->
                        <div class="p-4">
                            <h3 class="mb-2 line-clamp-2 text-lg font-semibold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                {{ video.title }}
                            </h3>
                            <p class="mb-3 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                {{ video.lesson.name }}
                            </p>
                            <div class="flex flex-wrap gap-1">
                                <span
                                    v-for="topic in video.lesson.topics"
                                    :key="topic.id"
                                    class="rounded-full px-2 py-1 text-xs"
                                    :class="isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'"
                                >
                                    {{ topic.name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="py-12 text-center">
                    <PlayIcon class="mx-auto mb-4 h-12 w-12" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'" />
                    <h3 class="mb-1 text-lg font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-900'">No videos found</h3>
                    <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Try adjusting your filters or search terms</p>
                </div>

                <!-- Pagination -->
                <div v-if="videos.last_page > 1" class="mt-8 flex justify-center">
                    <nav class="flex gap-1">
                        <button
                            v-for="page in videos.last_page"
                            :key="page"
                            @click="goToPage(page)"
                            class="rounded-md px-3 py-1 text-sm font-medium transition-colors"
                            :class="[
                                page === videos.current_page
                                    ? 'bg-indigo-600 text-white'
                                    : isDarkMode
                                      ? 'bg-gray-800 text-gray-300 hover:bg-gray-700'
                                      : 'bg-white text-gray-700 hover:bg-gray-100',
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
