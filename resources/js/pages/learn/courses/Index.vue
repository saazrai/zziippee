<template>
    <LearnLayout>
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">My Courses</h1>
                <p class="mt-2 text-gray-600">Access your enrolled courses and continue to learn</p>
            </div>

            <!-- Courses Grid -->
            <div v-if="courses.length > 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="course in courses"
                    :key="course.id"
                    class="overflow-hidden rounded-lg bg-white shadow-sm transition-shadow hover:shadow-md"
                >
                    <!-- Course Card -->
                    <div class="p-6">
                        <!-- Course Header -->
                        <div class="mb-4">
                            <h3 class="mb-2 text-xl font-semibold text-gray-900">
                                {{ course.name }}
                            </h3>
                            <div class="flex items-center text-sm text-gray-600">
                                <span v-if="course.vendor">{{ course.vendor.name }}</span>
                                <span v-if="course.vendor && course.course_level" class="mx-2">•</span>
                                <span v-if="course.course_level">{{ course.course_level.name }}</span>
                            </div>
                        </div>

                        <!-- Course Description -->
                        <p class="mb-4 line-clamp-3 text-sm text-gray-600">
                            {{ course.description || 'No description available' }}
                        </p>

                        <!-- Progress Bar -->
                        <div v-if="course.user_course_progress && course.user_course_progress.length > 0" class="mb-4">
                            <div class="mb-1 flex justify-between text-sm">
                                <span class="text-gray-600">Progress</span>
                                <span class="font-medium text-gray-900">
                                    {{ Math.round(course.user_course_progress[0].completion_percentage || 0) }}%
                                </span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-gray-200">
                                <div
                                    class="h-2 rounded-full bg-blue-600 transition-all"
                                    :style="`width: ${course.user_course_progress[0].completion_percentage || 0}%`"
                                ></div>
                            </div>
                        </div>

                        <!-- Course Stats -->
                        <div class="mb-4 grid grid-cols-2 gap-4 border-t border-b py-4">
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
                            class="block w-full rounded-lg bg-blue-600 px-4 py-2 text-center text-white transition-colors hover:bg-blue-700"
                        >
                            Continue to learn
                        </Link>
                        <span v-else class="block w-full cursor-not-allowed rounded-lg bg-gray-200 px-4 py-2 text-center text-gray-500">
                            Not available yet
                        </span>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="py-12 text-center">
                <div class="mx-auto mb-4 h-24 w-24 text-gray-400">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                        ></path>
                    </svg>
                </div>
                <h3 class="mb-2 text-lg font-medium text-gray-900">No Courses Yet</h3>
                <p class="mb-6 text-gray-600">You haven't enrolled in any courses yet.</p>
                <Link
                    href="/store/courses"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-white transition-colors hover:bg-blue-700"
                >
                    Browse Courses
                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </Link>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    courses: {
        type: Array,
        default: () => [],
    },
});

// Courses are only reachable through a product; without one there is no learn URL.
const getCourseUrl = (course) => {
    if (course.products && course.products.length > 0) {
        return `/learn/${course.products[0].slug}`;
    }
    return null;
};
</script>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
