<script setup>
import { Head } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'
import PrimaryButton from '@/components/PrimaryButton.vue'
import { ref } from 'vue'

const props = defineProps({
    course: Object,
    topicsProgress: Array,
    availableTopics: Array,
    learnLevels: Array,
    canCreateProgress: Boolean
})

const selectedTopic = ref(null)

const getLevelColor = (level) => {
    const colors = {
        beginner: 'bg-green-100 text-green-800',
        intermediate: 'bg-yellow-100 text-yellow-800',
        expert: 'bg-red-100 text-red-800'
    }
    return colors[level] || 'bg-gray-100 text-gray-800'
}

const getCompletionPercentage = (completedLevels) => {
    return Math.round((completedLevels.length / 3) * 100)
}
</script>

<template>
    <LearnLayout>
        <Head :title="`${course.title} - Topics`" />

        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl">
                    <div class="p-6">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">
                            {{ course.title }} - Topics to learn
                        </h1>

                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            <div
                                v-for="topic in availableTopics"
                                :key="topic.slug"
                                class="border border-gray-200 dark:border-gray-700 rounded-2xl p-6 hover:shadow-lg transition-shadow"
                            >
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    {{ topic.title }}
                                </h3>
                                
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                    {{ topic.description }}
                                </p>

                                <div v-if="topic.progress" class="mb-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Progress</span>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ getCompletionPercentage(topic.progress.completed_levels) }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div
                                            class="bg-blue-600 h-2 rounded-full transition-all"
                                            :style="`width: ${getCompletionPercentage(topic.progress.completed_levels)}%`"
                                        />
                                    </div>
                                    
                                    <div class="mt-2">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                            :class="getLevelColor(topic.progress.current_level)"
                                        >
                                            Current: {{ topic.progress.current_level }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <PrimaryButton
                                        v-if="!topic.progress && canCreateProgress"
                                        @click="selectedTopic = topic"
                                        class="text-sm"
                                    >
                                        Start
                                    </PrimaryButton>
                                    
                                    <PrimaryButton
                                        v-else-if="topic.progress"
                                        :href="`/learn/${course.slug}/topics/${topic.slug}`"
                                        class="text-sm"
                                    >
                                        Continue
                                    </PrimaryButton>
                                </div>
                            </div>
                        </div>

                        <div v-if="availableTopics.length === 0" class="text-center py-12">
                            <p class="text-gray-500 dark:text-gray-400">
                                No topics available for this course yet.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>