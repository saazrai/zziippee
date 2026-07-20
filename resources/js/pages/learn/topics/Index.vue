<script setup>
import PrimaryButton from '@/components/PrimaryButton.vue';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    course: Object,
    topicsProgress: Array,
    availableTopics: Array,
    learnLevels: Array,
    canCreateProgress: Boolean,
});

const selectedTopic = ref(null);

const getLevelColor = (level) => {
    const colors = {
        beginner: 'bg-green-100 text-green-800',
        intermediate: 'bg-yellow-100 text-yellow-800',
        expert: 'bg-red-100 text-red-800',
    };
    return colors[level] || 'bg-gray-100 text-gray-800';
};

const getCompletionPercentage = (completedLevels) => {
    return Math.round((completedLevels.length / 3) * 100);
};
</script>

<template>
    <LearnLayout>
        <Head :title="`${course.title} - Topics`" />

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-gray-800">
                    <div class="p-6">
                        <h1 class="mb-6 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ course.title }} - Topics to learn</h1>

                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            <div
                                v-for="topic in availableTopics"
                                :key="topic.slug"
                                class="rounded-2xl border border-gray-200 p-6 transition-shadow hover:shadow-lg dark:border-gray-700"
                            >
                                <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    {{ topic.title }}
                                </h3>

                                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                                    {{ topic.description }}
                                </p>

                                <div v-if="topic.progress" class="mb-4">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Progress</span>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ getCompletionPercentage(topic.progress.completed_levels) }}%
                                        </span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-gray-200">
                                        <div
                                            class="h-2 rounded-full bg-blue-600 transition-all"
                                            :style="`width: ${getCompletionPercentage(topic.progress.completed_levels)}%`"
                                        />
                                    </div>

                                    <div class="mt-2">
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                            :class="getLevelColor(topic.progress.current_level)"
                                        >
                                            Current: {{ topic.progress.current_level }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <PrimaryButton v-if="!topic.progress && canCreateProgress" @click="selectedTopic = topic" class="text-sm">
                                        Start
                                    </PrimaryButton>

                                    <PrimaryButton v-else-if="topic.progress" :href="`/learn/${course.slug}/topics/${topic.slug}`" class="text-sm">
                                        Continue
                                    </PrimaryButton>
                                </div>
                            </div>
                        </div>

                        <div v-if="availableTopics.length === 0" class="py-12 text-center">
                            <p class="text-gray-500 dark:text-gray-400">No topics available for this course yet.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
