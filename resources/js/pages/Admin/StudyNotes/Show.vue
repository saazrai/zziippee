<template>
  <AdminLayout :page-title="`Study Note: ${studyNote.title}`">
    <!-- Header -->
    <div class="px-8 py-4 rounded-lg mb-6 bg-gray-800 text-white">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-semibold">{{ studyNote.title }}</h1>
          <div class="flex items-center gap-4 mt-2 text-sm text-gray-300">
            <span>Topic: {{ studyNote.topic?.name }}</span>
            <span>•</span>
            <span>Level: {{ studyNote.level }}</span>
            <span>•</span>
            <span>Version: {{ studyNote.version }}</span>
          </div>
        </div>
        <div class="flex gap-2">
          <Link
            :href="route('admin.content.study-notes.edit', studyNote.id)"
            class="px-4 py-2 rounded-md transition-colors flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white"
          >
            <Edit class="h-4 w-4" />
            Edit Content
          </Link>
          <Link
            :href="route('admin.content.study-notes.index')"
            class="px-4 py-2 rounded-md transition-colors bg-gray-600 hover:bg-gray-700 text-white"
          >
            Back to List
          </Link>
        </div>
      </div>
    </div>

    <!-- Metadata Card -->
    <div :class="['rounded-lg shadow-sm mb-6 p-6', isDarkMode ? 'bg-gray-800 border border-gray-700' : 'bg-white']">
      <h2 :class="['text-lg font-semibold mb-4', isDarkMode ? 'text-white' : 'text-gray-900']">Details</h2>
      <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Course</dt>
          <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">{{ getCourseInfo(studyNote) }}</dd>
        </div>
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Status</dt>
          <dd class="mt-1">
            <span
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              :class="studyNote.is_active
                ? (isDarkMode ? 'bg-green-900/30 text-green-400' : 'bg-green-100 text-green-800')
                : (isDarkMode ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-800')"
            >
              {{ studyNote.is_active ? 'Active' : 'Inactive' }}
            </span>
          </dd>
        </div>
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Created By</dt>
          <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">{{ studyNote.created_by || 'N/A' }}</dd>
        </div>
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Estimated Read Time</dt>
          <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
            {{ studyNote.estimated_read_time ? Math.ceil(studyNote.estimated_read_time / 60) + ' minutes' : 'N/A' }}
          </dd>
        </div>
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Created At</dt>
          <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
            {{ new Date(studyNote.created_at).toLocaleDateString() }}
          </dd>
        </div>
        <div>
          <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Last Updated</dt>
          <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
            {{ new Date(studyNote.updated_at).toLocaleDateString() }}
          </dd>
        </div>
      </dl>
    </div>

    <!-- Learn objectives -->
    <div v-if="studyNote.learn_objectives?.length > 0" :class="['rounded-lg shadow-sm mb-6 p-6', isDarkMode ? 'bg-gray-800 border border-gray-700' : 'bg-white']">
      <h2 :class="['text-lg font-semibold mb-4 flex items-center gap-2', isDarkMode ? 'text-white' : 'text-gray-900']">
        <Target :class="['h-5 w-5', isDarkMode ? 'text-blue-400' : 'text-blue-600']" />
        Learn objectives
      </h2>
      <ul class="list-disc list-inside space-y-2">
        <li v-for="(objective, index) in studyNote.learn_objectives" :key="index" :class="[isDarkMode ? 'text-gray-300' : 'text-gray-700']">
          {{ objective }}
        </li>
      </ul>
    </div>

    <!-- Content Preview -->
    <div :class="['rounded-lg shadow-sm mb-6 p-6', isDarkMode ? 'bg-gray-800 border border-gray-700' : 'bg-white']">
      <h2 :class="['text-lg font-semibold mb-4 flex items-center gap-2', isDarkMode ? 'text-white' : 'text-gray-900']">
        <FileText :class="['h-5 w-5', isDarkMode ? 'text-gray-400' : 'text-gray-600']" />
        Content Preview
      </h2>
      <div
        v-html="renderMarkdown(studyNote.content)"
        :class="[
          'max-h-96 overflow-y-auto border rounded-lg p-4 text-base leading-relaxed prose prose-md max-w-none',
          isDarkMode ? 'border-gray-600 bg-gray-900 text-gray-300 prose-invert' : 'border-gray-300 bg-white text-gray-900'
        ]"
      ></div>
    </div>

    <!-- Actions -->
    <div :class="['rounded-lg shadow-sm p-6', isDarkMode ? 'bg-gray-800 border border-gray-700' : 'bg-white']">
      <h2 :class="['text-lg font-semibold mb-4', isDarkMode ? 'text-white' : 'text-gray-900']">Actions</h2>
      <div class="flex gap-3">
        <button
          @click="toggleStatus"
          class="px-4 py-2 rounded-md transition-colors flex items-center gap-2"
          :class="studyNote.is_active ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-green-600 hover:bg-green-700 text-white'"
        >
          <Power class="h-4 w-4" />
          {{ studyNote.is_active ? 'Deactivate' : 'Activate' }}
        </button>
        <button
          @click="confirmDelete"
          class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors flex items-center gap-2"
        >
          <Trash2 class="h-4 w-4" />
          Delete
        </button>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { FileText, Target, Power, Trash2, Edit } from 'lucide-vue-next'
import { marked } from 'marked'

const props = defineProps({
  studyNote: Object,
})

const isDarkMode = ref(false)

onMounted(() => {
  isDarkMode.value = localStorage.getItem('adminDarkMode') === 'true'

  const handleStorageChange = () => {
    isDarkMode.value = localStorage.getItem('adminDarkMode') === 'true'
  }
  window.addEventListener('storage', handleStorageChange)
  window.addEventListener('adminDarkModeChanged', handleStorageChange)
})

const getCourseInfo = (studyNote) => {
  return studyNote.topic?.domain?.course?.name || 'N/A'
}

const renderMarkdown = (content) => {
  if (!content) return ''
  return marked(content)
}

const toggleStatus = () => {
  router.patch(route('admin.content.study-notes.status.toggle', props.studyNote.id), {}, { preserveScroll: true })
}

const confirmDelete = () => {
  if (confirm('Are you sure you want to delete this study note? This action cannot be undone.')) {
    router.delete(route('admin.content.study-notes.destroy', props.studyNote.id))
  }
}
</script>
