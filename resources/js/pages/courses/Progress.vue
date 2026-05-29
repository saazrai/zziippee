<script setup lang="ts">
import { Link, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Course, Enrollment } from '@/types';

interface Domain {
    id: number;
    course_id: number;
    name: string;
    description?: string;
    number: number;
    topics?: Array<{
        id: number;
        domain_id: number;
        name: string;
        description?: string;
        is_active: boolean;
    }>;
}

interface Props {
    course: Course & {
        logo_path?: string | null;
        domains?: Domain[];
     };
    enrollment: Enrollment & {
        pivot?: {
            enrolled_at?: string;
            status?: string;
         };
     };
}

const props = defineProps<Props>();

const formatDuration = (minutes: number | null): string => {
    if (!minutes) return 'Not specified';
    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;
    return hours > 0 ? `${hours}h ${mins}m` : `${mins}m`;
};

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head :title="`${course.name} - Course Progress`" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
             <!-- Hero Section -->
             <div class="relative bg-white dark:bg-gray-800 overflow-hidden">
                 <!-- Course Image Banner -->
                 <div v-if="course.logo_path" class="h-48 md:h-64 w-full overflow-hidden">
                     <img
                         :src="course.logo_path"
                         :alt="course.name"
                         class="w-full h-full object-cover"
                     />
                     <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
                 </div>

                 <!-- Course Content Overlay -->
                 <div class="absolute -bottom-12 left-0 right-0 px-6 lg:px-8">
                     <div class="max-w-7xl mx-auto">
                         <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 lg:p-8">
                             <!-- Header Row -->
                             <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                 <div class="flex-1">
                                     <div class="flex items-center gap-3 mb-3">
                                         <span
                                             v-if="course.code"
                                             class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 text-sm font-semibold rounded-lg"
                                         >
                                             {{ course.code }}
                                         </span>
                                         <span
                                             v-if="course.vendor"
                                             class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-semibold rounded-lg"
                                         >
                                             {{ course.vendor.name }}
                                         </span>
                                     </div>
                                     <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-3">
                                         {{ course.name }}
                                     </h1>
                                     <p v-if="course.description" class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed max-w-3xl">
                                         {{ course.description }}
                                     </p>
                                 </div>

                                 <!-- Action Buttons -->
                                 <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                                     <Link
                                         :href="route('library.index')"
                                         class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors"
                                     >
                                         <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                         </svg>
                                         All Certifications
                                     </Link>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Main Content -->
             <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-20">
                 <!-- Course Info Bar -->
                 <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 mb-8">
                     <div class="flex flex-wrap items-center gap-6">
                         <div class="flex items-center gap-3">
                             <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                 <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                 </svg>
                             </div>
                             <div>
                                 <p class="text-xs text-gray-500 dark:text-gray-400">Enrolled</p>
                                 <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ formatDate(enrollment.enrolled_at || enrollment.pivot?.enrolled_at) }}</p>
                             </div>
                         </div>

                         <div class="flex items-center gap-3">
                             <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                 <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 7h3m-3 7h3" />
                                 </svg>
                             </div>
                             <div>
                                 <p class="text-xs text-gray-500 dark:text-gray-400">Domains</p>
                                 <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ course.domains?.length || 0 }}</p>
                             </div>
                         </div>

                         <div class="flex items-center gap-3">
                             <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                 <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                 </svg>
                             </div>
                             <div>
                                 <p class="text-xs text-gray-500 dark:text-gray-400">Exam Duration</p>
                                 <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ formatDuration(course.exam_duration_minutes) }}</p>
                             </div>
                         </div>

                         <div class="flex items-center gap-3">
                             <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900 rounded-lg flex items-center justify-center">
                                 <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                 </svg>
                             </div>
                             <div>
                                 <p class="text-xs text-gray-500 dark:text-gray-400">Total Questions</p>
                                 <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ course.total_questions || '--' }}</p>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Course Content Section -->
                 <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                     <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                         <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                             <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 19V9a2 2 0 00-2-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                             </svg>
                             Course Content
                         </h2>
                         <p class="text-gray-500 dark:text-gray-400 mt-1">Review domains and topics to prepare for your exam</p>
                     </div>

                     <div v-if="!course.domains || course.domains.length === 0" class="px-6 py-12 text-center">
                         <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                             <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                             </svg>
                         </div>
                         <p class="text-gray-500 dark:text-gray-400 text-lg">No course content available yet</p>
                     </div>

                     <div v-else class="divide-y divide-gray-100 dark:divide-gray-700">
                         <div
                             v-for="domain in course.domains"
                             :key="domain.id"
                         >
                             <!-- Domain Header -->
                             <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white dark:from-gray-700 dark:to-gray-800 hover:from-blue-50 dark:hover:from-blue-900/20 hover:to-white dark:hover:to-gray-800 transition-colors cursor-pointer">
                                 <div class="flex items-center justify-between">
                                     <div class="flex items-center gap-4 flex-1">
                                         <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                             <span class="text-white font-bold text-sm">{{ domain.number }}</span>
                                         </div>
                                         <div>
                                             <h3 class="font-semibold text-gray-900 dark:text-white text-lg">{{ domain.name }}</h3>
                                             <p v-if="domain.description" class="text-gray-500 dark:text-gray-400 text-sm mt-0.5">{{ domain.description }}</p>
                                         </div>
                                     </div>
                                     <div class="flex items-center gap-4">
                                         <span class="text-sm text-gray-500 dark:text-gray-400">{{ domain.topics?.length || 0 }} topics</span>
                                         <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                         </svg>
                                     </div>
                                 </div>
                             </div>

                             <!-- Topics List -->
                             <div
                                 v-if="domain.topics && domain.topics.length > 0"
                                 class="bg-white dark:bg-gray-800"
                             >
                                 <div class="px-6 py-3 bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
                                     <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Topics</p>
                                 </div>
                                 <div class="divide-y divide-gray-50 dark:divide-gray-700">
                                     <div
                                         v-for="topic in domain.topics"
                                         :key="topic.id"
                                         class="px-6 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors flex items-center justify-between group/item"
                                     >
                                         <div class="flex items-center gap-3">
                                             <div
                                                 class="w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                                 :class="topic.is_active ? 'border-blue-600' : 'border-gray-300 dark:border-gray-600'"
                                             >
                                                 <div
                                                     class="w-3 h-3 rounded-full"
                                                     :class="topic.is_active ? 'bg-blue-600' : 'bg-gray-300 dark:bg-gray-600'"
                                                 />
                                             </div>
                                             <div>
                                                 <p class="text-gray-900 dark:text-white font-medium">{{ topic.name }}</p>
                                                 <p v-if="topic.description" class="text-gray-500 dark:text-gray-400 text-sm">{{ topic.description }}</p>
                                             </div>
                                         </div>
                                         <div class="flex items-center gap-3">
                                             <Link
                                                 v-if="topic.is_active"
                                                 :href="route('courses.progress', { course: course.id, module: domain.id, topic: topic.id })"
                                                 class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium flex items-center gap-1"
                                             >
                                                 Review
                                                 <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                 </svg>
                                             </Link>
                                             <span
                                                 v-else-if="!topic.is_active"
                                                 class="text-gray-400 dark:text-gray-500 text-sm"
                                             >
                                                 Inactive
                                             </span>
                                             <span
                                                 v-else
                                                 class="text-gray-400 dark:text-gray-500 text-sm"
                                             >
                                                 Enroll to access
                                             </span>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Action Footer -->
                 <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-between">
                     <Link
                         :href="route('library.index')"
                         class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                     >
                         <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                         </svg>
                         Back to Certifications
                     </Link>
                     <Link
                         :href="route('library.index')"
                         class="inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-xl font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 transition-all shadow-md hover:shadow-lg"
                     >
                         View learn hub
                         <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                         </svg>
                     </Link>
                 </div>
             </div>
         </div>
     </AppLayout>
</template>
