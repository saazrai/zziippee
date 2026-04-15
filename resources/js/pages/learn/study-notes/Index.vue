<template>
     <StudyLayout
         :course="course"
         :product="product"
         :showNavigation="true"
     >
         <div class="flex-1 overflow-auto">
             <div class="max-w-5xl mx-auto px-8 py-8">
                 <div class="mb-8">
                     <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                        Study Notes
                     </h1>
                     <p class="text-gray-600 dark:text-gray-400">
                        Study notes organized by domain, lesson, and topic
                     </p>
                 </div>

                 <div v-if="course?.domains?.length" class="space-y-6">
                     <div
                         v-for="domain in course.domains"
                         :key="domain.id"
                         class="border border-gray-200 dark:border-gray-700 rounded-2xl bg-white dark:bg-gray-800 overflow-hidden"
                     >
                         <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                             <h2 class="text-xl font-bold text-white">
                                 {{ domain.name }}
                             </h2>
                             <p class="text-blue-100 text-sm mt-1">
                                 Domain {{ domain.number }}
                             </p>
                         </div>

                         <div v-if="domain.lessons?.length" class="p-6 space-y-8">
                             <div
                                 v-for="lesson in domain.lessons"
                                 :key="lesson.id"
                                 class="last:mb-0"
                             >
                                 <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                                     <span class="font-mono text-blue-600 dark:text-blue-400">{{ lesson.code }}</span>
                                     <span>{{ lesson.name }}</span>
                                 </h3>

                                 <div v-if="lesson.topics?.length" class="ml-2 space-y-5 border-l-2 border-gray-200 dark:border-gray-700 pl-5">
                                     <div
                                         v-for="topic in lesson.topics"
                                         :key="topic.id"
                                         class="space-y-2"
                                     >
                                         <div class="flex flex-wrap items-center justify-between gap-2">
                                             <h4 class="text-base font-medium text-gray-900 dark:text-gray-100">
                                                 <span v-if="topic.code" class="text-gray-500 dark:text-gray-400 font-mono text-sm mr-2">{{ topic.code }}</span>
                                                 {{ topic.name }}
                                             </h4>
                                             <Link
                                                 :href="route('learn.study-notes.slug', { product: product.slug, topicSlug: topic.slug })"
                                                 class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                             >
                                                 Open topic
                                             </Link>
                                         </div>

                                         <ul v-if="topic.study_notes?.length" class="ml-3 space-y-1.5 text-sm text-gray-600 dark:text-gray-400">
                                             <li
                                                 v-for="(sn, idx) in topic.study_notes"
                                                 :key="sn.study_note_id || idx"
                                                 class="flex items-center gap-2"
                                             >
                                                 <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                 </svg>
                                                 <Link
                                                     :href="route('learn.study-notes.slug', { product: product.slug, topicSlug: topic.slug })"
                                                     class="hover:text-blue-600 dark:hover:text-blue-300"
                                                 >
                                                     {{ sn.title || 'Study note' }}
                                                 </Link>
                                             </li>
                                         </ul>
                                         <p v-else class="ml-3 text-sm text-gray-600 dark:text-gray-400 italic">
                                             No published study note for this topic yet — you can still open the topic to generate content.
                                         </p>
                                     </div>
                                 </div>
                                 <p v-else class="text-sm text-gray-600 dark:text-gray-400 italic">
                                     No topics in this lesson
                                 </p>
                             </div>
                         </div>
                         <div v-else class="px-6 py-4">
                             <p class="text-gray-600 dark:text-gray-400 text-sm italic">
                                 No lessons in this domain
                             </p>
                         </div>
                     </div>
                 </div>

                 <!-- No domains message -->
                 <div v-else class="text-center py-12">
                     <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                     </svg>
                     <p class="text-gray-600 dark:text-gray-400">
                        No study notes available yet
                     </p>
                 </div>
             </div>
         </div>
     </StudyLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import StudyLayout from '@/layouts/StudyLayout.vue'

const props = defineProps({
    course: Object,
    product: Object,
    topics: Object,
    component: Object,
})
</script>
