<script setup lang="ts">
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import TextInput from '@/components/TextInput.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { AcademicCapIcon, ChartBarIcon, FunnelIcon, PlayIcon, Square3Stack3DIcon } from '@heroicons/vue/24/outline';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Topic {
    id: number;
    name: string;
}

interface Lesson {
    id: number;
    name: string;
    topics: Topic[];
}

interface FlashcardDeck {
    lesson: Lesson;
    total_cards: number;
    mastered: number;
    learn: number;
    new: number;
    last_studied: string | null;
}

interface Props {
    course: Record<string, unknown>;
    product: {
        id: number;
        name: string;
        slug: string;
    };
    flashcardDecks: FlashcardDeck[];
    topics: Topic[];
    filters: {
        search?: string;
        topic_id?: number;
        difficulty?: string;
    };
}

const props = defineProps<Props>();
const { isDark } = useTheme();
const isDarkMode = isDark;

const localFilters = ref({
    search: props.filters.search || '',
    topic_id: props.filters.topic_id || null,
    difficulty: props.filters.difficulty || '',
});

const showFilters = ref(false);

const selectedTopic = computed(() => {
    return props.topics.find((t) => t.id === localFilters.value.topic_id);
});

const filteredDecks = computed(() => {
    let decks = props.flashcardDecks;

    if (localFilters.value.search) {
        const searchLower = localFilters.value.search.toLowerCase();
        decks = decks.filter(
            (deck) =>
                deck.lesson.name.toLowerCase().includes(searchLower) ||
                deck.lesson.topics.some((topic) => topic.name.toLowerCase().includes(searchLower)),
        );
    }

    if (localFilters.value.topic_id) {
        decks = decks.filter((deck) => deck.lesson.topics.some((topic) => topic.id === localFilters.value.topic_id));
    }

    return decks;
});

const totalStats = computed(() => {
    const stats = filteredDecks.value.reduce(
        (acc, deck) => {
            acc.total += deck.total_cards;
            acc.mastered += deck.mastered;
            acc.learn += deck.learn;
            acc.new += deck.new;
            return acc;
        },
        { total: 0, mastered: 0, learn: 0, new: 0 },
    );

    return stats;
});

const getProgressPercentage = (deck: FlashcardDeck): number => {
    if (deck.total_cards === 0) return 0;
    return Math.round((deck.mastered / deck.total_cards) * 100);
};

const startStudying = (deck: FlashcardDeck) => {
    // TODO: Implement flashcard study feature
    // router.get(route('learn.flashcards.study', [props.product.slug, deck.lesson.id]));
    alert('Flashcard study feature coming soon!');
};

const formatLastStudied = (date: string | null): string => {
    if (!date) return 'Never';

    const studied = new Date(date);
    const now = new Date();
    const diffTime = Math.abs(now.getTime() - studied.getTime());
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
    return `${Math.floor(diffDays / 30)} months ago`;
};

const applyFilters = () => {
    // For client-side filtering, we don't need to make a server request
    // The computed property handles the filtering
};

const clearFilters = () => {
    localFilters.value = {
        search: '',
        topic_id: null,
        difficulty: '',
    };
};
</script>

<template>
    <LearnLayout
        :course="course"
        :product="product"
        :page-title="`Flashcards — ${product.name}`"
        :back-url="route('learn.resources.index', product.slug)"
        back-text="Back to resources"
        :show-blocks-sidebar="false"
        content-class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8"
    >
        <Head :title="`Flashcards - ${product.name}`" />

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
                                    :href="route('learn.resources.index', product.slug)"
                                    :class="['text-sm font-medium hover:text-indigo-600', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                                >
                                    Resources
                                </Link>
                            </li>
                            <li class="flex items-center">
                                <span class="mx-2" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">/</span>
                                <span class="text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Flashcards </span>
                            </li>
                        </ol>
                    </nav>

                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">Flashcard Decks</h1>
                            <p class="mt-1 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                                {{ flashcardDecks.length }} decks available
                            </p>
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

                <!-- Overall Stats -->
                <div class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div class="rounded-2xl p-4" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Total Cards</p>
                                <p class="text-2xl font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                                    {{ totalStats.total }}
                                </p>
                            </div>
                            <Square3Stack3DIcon class="h-8 w-8" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'" />
                        </div>
                    </div>

                    <div class="rounded-2xl p-4" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Mastered</p>
                                <p class="text-2xl font-bold text-green-600">{{ totalStats.mastered }}</p>
                            </div>
                            <AcademicCapIcon class="h-8 w-8 text-green-600" />
                        </div>
                    </div>

                    <div class="rounded-2xl p-4" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">In progress</p>
                                <p class="text-2xl font-bold text-yellow-600">{{ totalStats.learn }}</p>
                            </div>
                            <ChartBarIcon class="h-8 w-8 text-yellow-600" />
                        </div>
                    </div>

                    <div class="rounded-2xl p-4" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">New</p>
                                <p class="text-2xl font-bold text-blue-600">{{ totalStats.new }}</p>
                            </div>
                            <PlayIcon class="h-8 w-8 text-blue-600" />
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div v-if="showFilters" class="mb-6 rounded-2xl p-6" :class="isDarkMode ? 'bg-gray-800' : 'bg-white'">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Search </label>
                            <TextInput
                                v-model="localFilters.search"
                                type="text"
                                placeholder="Search decks..."
                                @keyup="applyFilters"
                                :class="isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : ''"
                            />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'"> Topic </label>
                            <select
                                v-model="localFilters.topic_id"
                                @change="applyFilters"
                                class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : ''"
                            >
                                <option :value="null">All Topics</option>
                                <option v-for="topic in topics" :key="topic.id" :value="topic.id">
                                    {{ topic.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end gap-2">
                        <SecondaryButton @click="clearFilters"> Clear All </SecondaryButton>
                    </div>
                </div>

                <!-- Flashcard Decks -->
                <div v-if="filteredDecks.length > 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="deck in filteredDecks"
                        :key="deck.lesson.id"
                        class="rounded-2xl p-6 shadow-sm transition-shadow hover:shadow-md"
                        :class="isDarkMode ? 'bg-gray-800' : 'bg-white'"
                    >
                        <h3 class="mb-2 text-lg font-semibold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">
                            {{ deck.lesson.name }}
                        </h3>

                        <!-- Topics -->
                        <div class="mb-4 flex flex-wrap gap-1">
                            <span
                                v-for="topic in deck.lesson.topics"
                                :key="topic.id"
                                class="rounded-full px-2 py-1 text-xs"
                                :class="isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'"
                            >
                                {{ topic.name }}
                            </span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="mb-1 flex justify-between text-sm">
                                <span :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Progress</span>
                                <span :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'"> {{ getProgressPercentage(deck) }}% </span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-gray-200" :class="isDarkMode ? 'bg-gray-700' : ''">
                                <div
                                    class="h-2 rounded-full bg-green-600 transition-all duration-300"
                                    :style="`width: ${getProgressPercentage(deck)}%`"
                                ></div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="mb-4 grid grid-cols-3 gap-2 text-center">
                            <div>
                                <p class="text-xs" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">New</p>
                                <p class="font-semibold text-blue-600">{{ deck.new }}</p>
                            </div>
                            <div>
                                <p class="text-xs" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">In progress</p>
                                <p class="font-semibold text-yellow-600">{{ deck.learn }}</p>
                            </div>
                            <div>
                                <p class="text-xs" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Mastered</p>
                                <p class="font-semibold text-green-600">{{ deck.mastered }}</p>
                            </div>
                        </div>

                        <!-- Last Studied -->
                        <p class="mb-4 text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">
                            Last studied: {{ formatLastStudied(deck.last_studied) }}
                        </p>

                        <!-- Action Button -->
                        <PrimaryButton @click="startStudying(deck)" class="w-full">
                            <PlayIcon class="mr-2 h-4 w-4" />
                            Study Now
                        </PrimaryButton>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="py-12 text-center">
                    <Square3Stack3DIcon class="mx-auto mb-4 h-12 w-12" :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'" />
                    <h3 class="mb-1 text-lg font-medium" :class="isDarkMode ? 'text-gray-300' : 'text-gray-900'">No flashcard decks found</h3>
                    <p class="text-sm" :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">Try adjusting your filters or search terms</p>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
