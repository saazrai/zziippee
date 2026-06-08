<template>
    <LearnLayout>
        <Head title="Objective Quizzes" />

        <div :class="['pt-24 px-6 pb-6 min-h-screen transition-colors duration-300', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div :class="['rounded-2xl shadow-sm border p-8 mb-8 transition-colors duration-300', isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
                    <h1 :class="['text-3xl font-bold mb-2 transition-colors duration-300', isDarkMode ? 'text-white' : 'text-gray-900']">Objective Quizzes</h1>
                    <p :class="['transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Practice individual objectives within each domain of {{ course.name }}</p>
                </div>

                <!-- Domains with Objectives -->
                <div class="space-y-6">
                    <div v-for="domain in domains" :key="domain.id"
                         :class="['rounded-2xl shadow-sm border overflow-hidden transition-colors duration-300', isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">

                        <!-- Domain Header -->
                        <div :class="['p-5 border-b cursor-pointer flex items-center justify-between', isDarkMode ? 'bg-gray-750 border-gray-700' : 'bg-gray-50 border-gray-200']"
                             @click="toggleDomain(domain.id)">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl text-white font-bold shadow-md">
                                    {{ domain.number }}
                                </div>
                                <div>
                                    <h2 :class="['text-lg font-semibold transition-colors duration-300', isDarkMode ? 'text-white' : 'text-gray-900']">
                                        {{ domain.name }}
                                    </h2>
                                    <p :class="['text-sm transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                        {{ domain.objectives.length }} objectives
                                    </p>
                                </div>
                            </div>
                            <svg :class="['w-5 h-5 transition-transform duration-200', expandedDomains.includes(domain.id) ? 'rotate-180' : '', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>

                        <!-- Objectives List -->
                        <div v-if="expandedDomains.includes(domain.id)" class="divide-y" :class="isDarkMode ? 'divide-gray-700' : 'divide-gray-100'">
                            <div v-for="obj in domain.objectives" :key="obj.id" class="p-5 flex items-center justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span :class="['text-xs font-mono font-semibold px-2 py-0.5 rounded', isDarkMode ? 'bg-indigo-900/40 text-indigo-300' : 'bg-indigo-50 text-indigo-600']">
                                            {{ obj.number }}
                                        </span>
                                        <span v-if="getLatestAssessment(obj.id)" :class="[getStatusBadgeClass(getLatestAssessment(obj.id).status), 'px-2 py-0.5 text-xs font-medium rounded-full']">
                                            {{ getStatusText(getLatestAssessment(obj.id).status) }}
                                        </span>
                                    </div>
                                    <p :class="['font-medium transition-colors duration-300', isDarkMode ? 'text-gray-200' : 'text-gray-800']">
                                        {{ obj.name }}
                                    </p>
                                    <div class="mt-1 flex items-center gap-3">
                                        <span :class="['text-xs transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                            {{ obj.questions_count }} question{{ obj.questions_count !== 1 ? 's' : '' }}
                                        </span>
                                        <template v-if="getLatestAssessment(obj.id) && getLatestAssessment(obj.id).status === 'completed'">
                                            <span :class="['text-xs font-semibold', getScoreColor(getLatestAssessment(obj.id).score)]">
                                                {{ getLatestAssessment(obj.id).score }}%
                                            </span>
                                        </template>
                                        <template v-else-if="getLatestAssessment(obj.id) && getLatestAssessment(obj.id).status === 'in_progress'">
                                            <span :class="['text-xs transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                                {{ getLatestAssessment(obj.id).responses.length }}/{{ getLatestAssessment(obj.id).total_questions }} answered
                                            </span>
                                        </template>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex-shrink-0 flex gap-2">
                                    <template v-if="!getLatestAssessment(obj.id)">
                                        <Link v-if="obj.questions_count > 0"
                                              :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                              class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                            Start
                                        </Link>
                                        <span v-else class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-400 text-sm rounded-lg cursor-not-allowed">
                                            No questions
                                        </span>
                                    </template>

                                    <template v-else-if="getLatestAssessment(obj.id).status === 'in_progress'">
                                        <Link :href="route('learn.objectives.test.quiz', [product.slug, obj.slug, getLatestAssessment(obj.id).id])"
                                              class="inline-flex items-center px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                            Continue
                                        </Link>
                                    </template>

                                    <template v-else>
                                        <Link :href="route('learn.objectives.test.review', [product.slug, obj.slug, getLatestAssessment(obj.id).id])"
                                              class="inline-flex items-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                            Review
                                        </Link>
                                        <Link :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                              :class="['inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg border transition-colors duration-200', isDarkMode ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-700 hover:bg-gray-50']">
                                            Retake
                                        </Link>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'

export default {
    components: { Head, Link, LearnLayout },
    setup() {
        const { isDarkMode } = useTheme()
        return { isDarkMode }
    },
    props: {
        product: Object,
        course: Object,
        domains: Array,
        latestAssessments: Object,
    },
    data() {
        return {
            expandedDomains: this.domains.map(d => d.id),
        }
    },
    methods: {
        toggleDomain(id) {
            const idx = this.expandedDomains.indexOf(id)
            if (idx === -1) {
                this.expandedDomains.push(id)
            } else {
                this.expandedDomains.splice(idx, 1)
            }
        },
        getLatestAssessment(objectiveId) {
            return this.latestAssessments[objectiveId] || null
        },
        getStatusText(status) {
            return { in_progress: 'In Progress', completed: 'Completed', paused: 'Paused' }[status] || 'Not Started'
        },
        getStatusBadgeClass(status) {
            return {
                in_progress: 'bg-yellow-100 text-yellow-800',
                completed: 'bg-green-100 text-green-800',
                paused: 'bg-gray-100 text-gray-800',
            }[status] || 'bg-gray-100 text-gray-800'
        },
        getScoreColor(score) {
            if (score >= 80) return 'text-green-600'
            if (score >= 70) return 'text-yellow-600'
            return 'text-red-600'
        },
    },
}
</script>
