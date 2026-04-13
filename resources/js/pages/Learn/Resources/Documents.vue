<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import LearnLayout from '@/Layouts/LearnLayout.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useTheme } from '@/Composables/useTheme';
import { DocumentTextIcon, ArrowDownTrayIcon, StarIcon, FunnelIcon } from '@heroicons/vue/24/outline';
import { StarIcon as StarIconSolid } from '@heroicons/vue/24/solid';

interface ResourceRating {
    id: number;
    rating: number;
}

interface Resource {
    id: number;
    name: string;
    path: string;
    type: string;
    size: number;
    resource_ratings: ResourceRating[];
}

interface Props {
    course: Record<string, unknown>;
    product: {
        id: number;
        name: string;
        slug: string;
    };
    resources: {
        data: Resource[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    topics: Array<{
        id: number;
        name: string;
    }>;
    resourceTypes: string[];
    filters: {
        search?: string;
        topic_id?: number;
        type?: string;
    };
}

const props = defineProps<Props>();
const { isDark } = useTheme();
const isDarkMode = isDark;

const localFilters = ref({
    search: props.filters.search || '',
    topic_id: props.filters.topic_id || null,
    type: props.filters.type || ''
});

const showFilters = ref(false);

const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const getFileIcon = (type: string): string => {
    const iconMap: { [key: string]: string } = {
        'pdf': '📄',
        'doc': '📝',
        'docx': '📝',
        'xls': '📊',
        'xlsx': '📊',
        'ppt': '📊',
        'pptx': '📊',
        'zip': '📦',
        'txt': '📃',
        'default': '📎'
    };
    return iconMap[type.toLowerCase()] || iconMap.default;
};

const applyFilters = () => {
    router.get(route('learn.resources.documents', props.product.slug), {
        search: localFilters.value.search || undefined,
        topic_id: localFilters.value.topic_id || undefined,
        type: localFilters.value.type || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    localFilters.value = {
        search: '',
        topic_id: null,
        type: ''
    };
    applyFilters();
};

const downloadResource = (resource: Resource) => {
    window.open(resource.path, '_blank');
};

const rateResource = (resource: Resource, rating: number) => {
    router.post(route('learn.resources.rate', [props.product.slug, resource.id]), {
        rating: rating
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Rating updated
        }
    });
};

const getUserRating = (resource: Resource): number => {
    return resource.resource_ratings.length > 0 ? resource.resource_ratings[0].rating : 0;
};

const goToPage = (page: number) => {
    router.get(route('learn.resources.documents', props.product.slug), {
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
        :page-title="`Documents — ${product.name}`"
        :back-url="route('learn.resources.index', product.slug)"
        back-text="Back to resources"
        :show-blocks-sidebar="false"
        content-class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8"
    >
        <Head :title="`Documents - ${product.name}`" />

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
                                    :href="route('learn.resources.index', product.slug)" 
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
                                    Documents
                                </span>
                            </li>
                        </ol>
                    </nav>

                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                Documents & Resources
                            </h1>
                            <p class="mt-1 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                {{ resources.total }} documents available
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
                                placeholder="Search documents..."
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
                                File Type
                            </label>
                            <select
                                v-model="localFilters.type"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : ''"
                            >
                                <option value="">All Types</option>
                                <option v-for="type in resourceTypes" :key="type" :value="type">
                                    {{ type.toUpperCase() }}
                                </option>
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

                <!-- Resources List -->
                <div v-if="resources.data.length > 0" class="space-y-4">
                    <div
                        v-for="resource in resources.data"
                        :key="resource.id"
                        class="p-6 rounded-2xl shadow-sm hover:shadow-md transition-shadow"
                        :class="isDarkMode ? 'bg-gray-800' : 'bg-white'"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-start gap-4 flex-1">
                                <div class="text-3xl">
                                    {{ getFileIcon(resource.type) }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-lg" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                        {{ resource.name }}
                                    </h3>
                                    <div class="flex items-center gap-4 mt-1 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                        <span>{{ resource.type.toUpperCase() }}</span>
                                        <span>•</span>
                                        <span>{{ formatFileSize(resource.size) }}</span>
                                    </div>
                                    
                                    <!-- Star Rating -->
                                    <div class="flex items-center gap-1 mt-2">
                                        <button
                                            v-for="star in 5"
                                            :key="star"
                                            @click="rateResource(resource, star)"
                                            class="p-1 hover:scale-110 transition-transform"
                                        >
                                            <component
                                                :is="getUserRating(resource) >= star ? StarIconSolid : StarIcon"
                                                class="h-4 w-4"
                                                :class="getUserRating(resource) >= star ? 'text-yellow-500' : isDarkMode ? 'text-gray-600' : 'text-gray-400'"
                                            />
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <button
                                @click="downloadResource(resource)"
                                class="flex items-center gap-2 px-4 py-2 rounded-2xl text-sm font-medium transition-colors"
                                :class="[
                                    isDarkMode
                                        ? 'bg-indigo-600 text-white hover:bg-indigo-700'
                                        : 'bg-indigo-600 text-white hover:bg-indigo-700'
                                ]"
                            >
                                <ArrowDownTrayIcon class="h-4 w-4" />
                                Download
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12">
                    <DocumentTextIcon class="mx-auto h-12 w-12 mb-4" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'" />
                    <h3 class="text-lg font-medium mb-1" :class="isDarkMode ? 'text-gray-300' : 'text-gray-900'">
                        No documents found
                    </h3>
                    <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                        Try adjusting your filters or search terms
                    </p>
                </div>

                <!-- Pagination -->
                <div v-if="resources.last_page > 1" class="mt-8 flex justify-center">
                    <nav class="flex gap-1">
                        <button
                            v-for="page in resources.last_page"
                            :key="page"
                            @click="goToPage(page)"
                            class="px-3 py-1 rounded-md text-sm font-medium transition-colors"
                            :class="[
                                page === resources.current_page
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