<template>
  <AdminLayout page-title="Create Study Note">
    <div :class="['p-6', isDarkMode ? 'bg-gray-900 text-white' : 'bg-white text-gray-900']">
      <!-- Breadcrumb -->
      <div class="mb-6">
        <nav class="flex" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
              <Link :href="route('admin.content.study-notes.index')" :class="['transition-colors', isDarkMode ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']">
                Study Notes
              </Link>
            </li>
            <li>
              <div class="flex items-center">
                <svg :class="['w-6 h-6', isDarkMode ? 'text-gray-500' : 'text-gray-400']" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
                <span :class="['ml-1 text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Create Study Note</span>
              </div>
            </li>
          </ol>
        </nav>
        <h1 :class="['mt-4 text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Create New Study Note</h1>
        <p :class="['mt-1 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Create study notes for topics</p>
      </div>

      <div :class="['shadow-sm rounded-lg', isDarkMode ? 'bg-gray-800 border border-gray-700' : 'bg-white border border-gray-200']">
        <form @submit.prevent="submit" class="p-6 space-y-6">
          <!-- Topic Selection -->
          <div>
            <label for="topic_id" :class="['block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">Topic *</label>
            <select
              id="topic_id"
              v-model="form.topic_id"
              :class="[
                'mt-1 block w-full rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'
              ]"
              required
              @change="updateTopicInfo"
            >
              <option value="">Select a topic...</option>
              <optgroup v-for="course in groupedTopics" :key="course.name" :label="course.name">
                <option v-for="topic in course.topics" :key="topic.id" :value="topic.id">
                  {{ topic.name }}
                </option>
              </optgroup>
            </select>
            <div v-if="form.errors.topic_id" class="mt-2 text-sm text-red-600">{{ form.errors.topic_id }}</div>

            <!-- Topic Info -->
            <div v-if="selectedTopic" :class="['mt-2 p-3 rounded-md', isDarkMode ? 'bg-gray-700 border border-gray-600' : 'bg-gray-50 border border-gray-200']">
              <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                <strong>Course:</strong> {{ getTopicCourse(selectedTopic) }}<br>
                <strong>Domain:</strong> {{ selectedTopic.domain?.name || 'N/A' }}
              </p>
            </div>
          </div>

          <!-- Level Selection -->
          <div>
            <label for="level" :class="['block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">Difficulty Level *</label>
            <select
              id="level"
              v-model="form.level"
              :class="[
                'mt-1 block w-full rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                isDarkMode ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'
              ]"
              required
            >
              <option value="">Select level...</option>
              <option value="beginner">Beginner</option>
              <option value="intermediate">Intermediate</option>
              <option value="advanced">Advanced</option>
            </select>
            <div v-if="form.errors.level" class="mt-2 text-sm text-red-600">{{ form.errors.level }}</div>
          </div>

          <!-- AI Prompt (Optional) -->
          <div :class="['border-t pt-6', isDarkMode ? 'border-gray-700' : 'border-gray-200']">
            <label for="ai_prompt" :class="['block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
              AI Prompt (Optional)
            </label>
            <textarea
              id="ai_prompt"
              v-model="form.ai_prompt"
              rows="3"
              :class="[
                'mt-1 block w-full rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm',
                isDarkMode ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-500'
              ]"
              placeholder="Optional prompt for future AI content generation"
            ></textarea>
            <div v-if="form.errors.ai_prompt" class="mt-2 text-sm text-red-600">{{ form.errors.ai_prompt }}</div>
          </div>

          <!-- Form Actions -->
          <div :class="['flex justify-end space-x-3 pt-6 border-t', isDarkMode ? 'border-gray-700' : 'border-gray-200']">
            <Link
              :href="route('admin.content.study-notes.index')"
              :class="[
                'inline-flex items-center px-4 py-2 border shadow-sm text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500',
                isDarkMode ? 'border-gray-600 text-gray-300 bg-gray-800 hover:bg-gray-700' : 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50'
              ]"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
            >
              <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ form.processing ? 'Creating...' : 'Create Study Note' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const isDarkMode = ref(false)

const handleDarkModeChange = (event) => {
  if (event.key === 'adminDarkMode') {
    isDarkMode.value = JSON.parse(event.newValue || 'false')
  }
}

const handleAdminDarkModeChange = (event) => {
  isDarkMode.value = event.detail
}

onMounted(() => {
  const saved = localStorage.getItem('adminDarkMode')
  if (saved !== null) isDarkMode.value = JSON.parse(saved)
  window.addEventListener('storage', handleDarkModeChange)
  window.addEventListener('adminDarkModeChanged', handleAdminDarkModeChange)
})

onUnmounted(() => {
  window.removeEventListener('storage', handleDarkModeChange)
  window.removeEventListener('adminDarkModeChanged', handleAdminDarkModeChange)
})

const props = defineProps({
  topics: Array,
  levels: Array,
})

const form = useForm({
  topic_id: '',
  level: '',
  ai_prompt: '',
})

const selectedTopic = ref(null)

const groupedTopics = computed(() => {
  const groups = {}
  props.topics.forEach(topic => {
    const courseName = getTopicCourse(topic)
    if (!groups[courseName]) {
      groups[courseName] = { name: courseName, topics: [] }
    }
    groups[courseName].topics.push(topic)
  })
  return Object.values(groups).sort((a, b) => a.name.localeCompare(b.name))
})

const updateTopicInfo = () => {
  selectedTopic.value = props.topics.find(t => t.id === parseInt(form.topic_id))
}

const getTopicCourse = (topic) => {
  return topic?.domain?.course?.name || 'No Course'
}

function submit() {
  form.post(route('admin.content.study-notes.store'))
}
</script>
