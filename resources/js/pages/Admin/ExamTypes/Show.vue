<template>
    <div class="p-6">
         <div class="mb-8 flex justify-between items-center">
             <div>
                 <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Exam Type Details</h1>
                 <p class="mt-2 text-gray-600 dark:text-gray-400">{{ examType.name }}</p>
             </div>
             <div class="flex space-x-3">
                 <Link
                     :href="route('admin.exam-types.edit', examType.id)"
                     class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md transition-colors"
                  >
                     <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                     Edit Type
                  </Link>
                 <Link
                     :href="route('admin.exam-types.index')"
                     class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700"
                  >
                     Back to List
                  </Link>
              </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <!-- Basic Information -->
              <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                  <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Basic Information</h2>
                  <dl class="space-y-3">
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</dt>
                          <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examType.name }}</dd>
                      </div>
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Code</dt>
                          <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ examType.code }}</dd>
                      </div>
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                          <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examType.description }}</dd>
                      </div>
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                          <dd class="mt-1">
                              <span v-if="examType.is_active" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                 Active
                              </span>
                              <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
                                 Inactive
                              </span>
                          </dd>
                      </div>
                  </dl>
              </div>

              <!-- Configuration -->
              <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                  <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Configuration</h2>
                  <pre class="text-sm bg-gray-50 dark:bg-gray-900 p-4 rounded-md overflow-x-auto">{{ JSON.stringify(examType.configuration, null, 2) }}</pre>
              </div>

              <!-- Timestamps -->
              <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                  <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Timestamps</h2>
                  <dl class="space-y-3">
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                          <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examType.created_at) }}</dd>
                      </div>
                      <div>
                          <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                          <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examType.updated_at) }}</dd>
                      </div>
                  </dl>
              </div>
          </div>
      </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout
});

const props = defineProps({
    examType: Object,
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
     });
};
</script>
