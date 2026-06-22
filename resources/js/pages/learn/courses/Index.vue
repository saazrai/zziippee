<template>
    <LearnLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">My Courses</h1>
                <p class="mt-2 text-gray-600">Access your enrolled courses and continue to learn</p>
            </div>

            <!-- Courses Grid -->
            <div v-if="courses.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="course in courses"
                    :key="course.id"
                    class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden"
                >
                    <!-- Course Card -->
                    <div class="p-6">
                        <!-- Course Header -->
                        <div class="mb-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                {{ course.name }}
                            </h3>
                            <div class="flex items-center text-sm text-gray-600">
                                <span v-if="course.vendor">{{ course.vendor.name }}</span>
                                <span v-if="course.vendor && course.course_level" class="mx-2">•</span>
                                <span v-if="course.course_level">{{ course.course_level.name }}</span>
                            </div>
                        </div>

                        <!-- Course Description -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ course.description || 'No description available' }}
                        </p>

                        <!-- Progress Bar -->
                        <div v-if="course.user_course_progress && course.user_course_progress.length > 0" class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Progress</span>
                                <span class="text-gray-900 font-medium">
                                    {{ Math.round(course.user_course_progress[0].completion_percentage || 0) }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div
                                    class="bg-blue-600 h-2 rounded-full transition-all"
                                    :style="`width: ${course.user_course_progress[0].completion_percentage || 0}%`"
                                ></div>
                            </div>
                        </div>

                        <!-- Course Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-4 py-4 border-t border-b">
                            <div class="text-center">
                                <div class="text-lg font-semibold text-gray-900">
                                    {{ course.lessons_count || 0 }}
                                </div>
                                <div class="text-xs text-gray-600">Lessons</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-semibold text-gray-900">
                                    {{ course.duration || '—' }}
                                </div>
                                <div class="text-xs text-gray-600">Duration</div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <Link
                            v-if="getCourseUrl(course)"
                            :href="getCourseUrl(course)"
                            class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            Continue to learn
                        </Link>
                        <span
                            v-else
                            class="block w-full text-center bg-gray-200 text-gray-500 px-4 py-2 rounded-lg cursor-not-allowed"
                        >
                            Not available yet
                        </span>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-12">
                <div class="mx-auto w-24 h-24 text-gray-400 mb-4">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Courses Yet</h3>
                <p class="text-gray-600 mb-6">You haven't enrolled in any courses yet.</p>
                <Link
                    href="/store/courses"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                >
                    Browse Courses
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </Link>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'

const props = defineProps({
    courses: {
        type: Array,
        default: () => []
    }
})

// Courses are only reachable through a product; without one there is no learn URL.
const getCourseUrl = (course) => {
    if (course.products && course.products.length > 0) {
        return `/learn/${course.products[0].slug}`
    }
    return null
}
</script>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>