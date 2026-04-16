<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
              <!-- Header -->
              <div class="mb-6">
                  <div class="sm:flex sm:items-center sm:justify-between">
                      <div>
                          <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ usage.name }}</h1>
                          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ usage.description || 'No description' }}</p>
                      </div>
                      <div class="mt-4 sm:mt-0 flex space-x-3">
                          <Link
                              :href="route('admin.master.usages.edit', usage.id)"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition-colors duration-200"
                          >
                            Edit Usage
                          </Link>
                          <Link
                              :href="route('admin.master.usages.index')"
                            class="rounded-lg bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors duration-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                          >
                            Back to List
                          </Link>
                      </div>
                  </div>
              </div>

              <!-- Detail Cards -->
              <div class="grid grid-cols-1 gap-6">
                  <!-- Main Details -->
                  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                          <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Usage Details</h2>
                      </div>
                      <div class="px-6 py-4">
                          <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                              <div>
                                  <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</dt>
                                  <dd class="mt-1">
                                      <span class="inline-flex items-center rounded-md bg-indigo-50 dark:bg-indigo-900/20 px-2.5 py-1 text-sm font-medium text-indigo-700 dark:text-indigo-400">
                                          {{ usage.name }}
                                      </span>
                                  </dd>
                              </div>
                              <div>
                                  <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                                  <dd class="mt-1 text-sm text-gray-900 dark:text-gray-300">
                                      {{ usage.description || '-' }}
                                  </dd>
                              </div>
                              <div>
                                  <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                                  <dd class="mt-1 text-sm text-gray-900 dark:text-gray-300">
                                      {{ usage.created_at }}
                                  </dd>
                              </div>
                              <div>
                                  <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Updated</dt>
                                  <dd class="mt-1 text-sm text-gray-900 dark:text-gray-300">
                                      {{ usage.updated_at }}
                                  </dd>
                              </div>
                          </dl>
                      </div>
                  </div>
              </div>
          </div>
      </AdminLayout>
  </template>

  <script setup lang="ts">
  import AdminLayout from '@/layouts/AdminLayout.vue';
  import { Link } from '@inertiajs/vue3';

  const props = defineProps({
      usage: {
          type: Object,
          required: true,
          default: () => ({
              id: null,
              name: '',
              description: '',
              created_at: '',
              updated_at: '',
           }),
       },
  });
  </script>
