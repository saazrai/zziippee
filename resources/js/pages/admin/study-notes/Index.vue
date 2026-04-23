<template>
  <AdminLayout page-title="Study Notes">
    <div :class="['container mx-auto px-4 py-8', isDarkMode ? 'text-white bg-gray-900' : 'text-gray-900 bg-white']">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
          <h1 :class="['text-3xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Study Notes Workspace</h1>
          <p :class="isDarkMode ? 'text-gray-300' : 'text-gray-600'">Choose a course to open topic-level study note management.</p>
        </div>
        <Link
          :href="route('admin.content.study-notes.generate')"
          :class="[
            'inline-flex items-center px-4 py-2 text-white text-sm font-medium rounded-md transition-colors mt-4 md:mt-0',
            isDarkMode ? 'bg-emerald-700 hover:bg-emerald-800' : 'bg-emerald-600 hover:bg-emerald-700'
          ]"
        >
          Global Generate Workspace
        </Link>
      </div>

      <div v-if="courses.length" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        <Link
          v-for="course in courses"
          :key="course.id"
          :href="
            course.workspace_product_slug
              ? route('admin.learn.study-notes.workspace', { product: course.workspace_product_slug })
              : '#'
          "
          :class="[
            'rounded-xl border p-5 transition-all',
            course.workspace_product_slug
              ? isDarkMode
                ? 'bg-gray-800 border-gray-700 hover:border-blue-500 hover:bg-gray-750'
                : 'bg-white border-gray-200 hover:border-blue-400 hover:shadow-md'
              : isDarkMode
                ? 'bg-gray-800 border-gray-700 opacity-60 cursor-not-allowed'
                : 'bg-white border-gray-200 opacity-60 cursor-not-allowed'
          ]"
          @click="!course.workspace_product_slug && $event.preventDefault()"
        >
          <div class="flex items-center justify-between mb-3">
            <h2 :class="['text-lg font-semibold line-clamp-2', isDarkMode ? 'text-white' : 'text-gray-900']">{{ course.name }}</h2>
            <span :class="['text-xs px-2 py-1 rounded-full', isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700']">
              {{ course.code || 'Course' }}
            </span>
          </div>
          <p :class="['text-sm mb-4 line-clamp-2', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
            {{ course.description || 'Open this course to view topics and manage study notes.' }}
          </p>
          <div class="grid grid-cols-3 gap-2 text-center text-xs">
            <div :class="isDarkMode ? 'bg-gray-700 text-gray-200 rounded p-2' : 'bg-gray-50 text-gray-700 rounded p-2'">
              <div class="font-semibold">{{ course.domains_count }}</div>
              <div>Domains</div>
            </div>
            <div :class="isDarkMode ? 'bg-gray-700 text-gray-200 rounded p-2' : 'bg-gray-50 text-gray-700 rounded p-2'">
              <div class="font-semibold">{{ course.products_count }}</div>
              <div>Products</div>
            </div>
            <div :class="isDarkMode ? 'bg-gray-700 text-gray-200 rounded p-2' : 'bg-gray-50 text-gray-700 rounded p-2'">
              <div class="font-semibold">{{ course.study_notes_count }}</div>
              <div>Notes</div>
            </div>
          </div>
        </Link>
      </div>

      <div v-else class="text-center py-16">
        <p :class="isDarkMode ? 'text-gray-400' : 'text-gray-600'">No courses found.</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'

defineProps({
  courses: {
    type: Array,
    default: () => [],
  },
})

const { isDark } = useTheme()
const isDarkMode = computed(() => isDark.value)
</script>
