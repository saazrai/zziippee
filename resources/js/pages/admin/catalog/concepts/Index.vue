<template>
  <AdminLayout pageTitle="Concepts">
    <div class="container mx-auto px-4 py-8">
      <!-- Flash Message -->
      <div
        v-if="flashSuccess"
        :class="[
          'mb-6 rounded-lg p-4 text-sm font-medium flex items-center justify-between',
          'bg-green-50 border border-green-200 text-green-700 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400'
        ]"
      >
        <span>{{ flashSuccess }}</span>
        <button @click="dismissFlash" class="ml-4 text-green-500 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300 text-lg leading-none">&times;</button>
      </div>

      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Concepts</h1>
          <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
            Manage exam concepts and their topic assignments
          </p>
        </div>
        <Link
          :href="route('admin.catalog.concepts.create')"
          class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
        >
          + New Concept
        </Link>
      </div>

      <!-- Filters -->
      <div :class="['rounded-lg p-4 mb-6 flex flex-wrap gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm']">
        <input
          v-model="search"
          type="text"
          placeholder="Search concepts…"
          :class="[
            'flex-1 min-w-48 px-3 py-2 rounded-md text-sm border',
            isDark
              ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
              : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'
          ]"
          @input="debouncedSearch"
        />
        <select
          v-model="courseFilter"
          :class="[
            'px-3 py-2 rounded-md text-sm border',
            isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'
          ]"
          @change="applyFilters"
        >
          <option value="">All Courses</option>
          <option v-for="course in courses" :key="course.id" :value="course.id">{{ course.name }}</option>
        </select>
        <select
          v-model="statusFilter"
          :class="[
            'px-3 py-2 rounded-md text-sm border',
            isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'
          ]"
          @change="applyFilters"
        >
          <option value="">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>

      <!-- Table -->
      <div :class="['rounded-lg overflow-hidden', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm']">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr :class="[isDark ? 'bg-gray-750 border-b border-gray-700' : 'bg-gray-50 border-b border-gray-200']">
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Name</th>
               <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Canonical Concept</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Courses</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Status</th>
              <th :class="['px-6 py-3 text-right text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Actions</th>
            </tr>
          </thead>
          <tbody :class="['divide-y', isDark ? 'divide-gray-700' : 'divide-gray-200']">
            <tr v-if="concepts.data.length === 0">
              <td colspan="5" :class="['px-6 py-12 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                No concepts found.
              </td>
            </tr>
            <tr
              v-for="concept in concepts.data"
              :key="concept.id"
              :class="[isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
            >
              <td class="px-6 py-4">
                <Link
                  :href="route('admin.catalog.concepts.edit', concept.id)"
                  :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']"
                >
                  {{ concept.name }}
                </Link>
                <div :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">{{ concept.slug }}</div>
              </td>
              <td class="px-6 py-4">
                <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                  {{ concept.canonical_concept || '—' }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span v-if="concept.course_codes" :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                  {{ concept.course_codes }}
                </span>
                <span v-else :class="['text-sm', isDark ? 'text-gray-600' : 'text-gray-400']">—</span>
              </td>
              <td class="px-6 py-4">
                <span :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  concept.is_active
                    ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                    : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                ]">
                  {{ concept.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <Link
                    :href="route('admin.catalog.concepts.edit', concept.id)"
                    :class="['text-xs px-3 py-1.5 rounded font-medium', isDark ? 'bg-indigo-900/30 text-indigo-400 hover:bg-indigo-900/50' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100']"
                  >
                    Edit
                  </Link>
                  <button
                    @click="deleteConcept(concept)"
                    class="text-xs px-3 py-1.5 rounded font-medium bg-red-50 text-red-700 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="concepts.last_page > 1" class="mt-4 flex justify-center gap-2">
        <Link
          v-for="link in concepts.links"
          :key="link.label"
          :href="link.url || '#'"
          :class="[
            'px-3 py-1.5 rounded text-sm',
            link.active
              ? 'bg-indigo-600 text-white'
              : link.url
                ? (isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300')
                : (isDark ? 'bg-gray-800 text-gray-600 cursor-not-allowed' : 'bg-gray-50 text-gray-400 cursor-not-allowed')
          ]"
          v-html="link.label"
          :preserve-scroll="true"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { debounce } from 'lodash'
import { route } from 'ziggy-js'

interface Concept {
  id: number
  name: string
  slug: string
  canonical_concept: string | null
  is_active: boolean
  course_codes: string
}

interface PaginatorLink {
  url: string | null
  label: string
  active: boolean
}

interface ConceptPaginator {
  data: Concept[]
  links: PaginatorLink[]
  last_page: number
  total: number
}

interface Course {
  id: number
  name: string
}

const props = defineProps<{
  concepts: ConceptPaginator
  courses: Course[]
  filters: { search?: string; status?: string; course_id?: string }
}>()

const page = usePage()
const flashSuccess = ref<string | null>((page.props.flash as any)?.success ?? null)

const dismissFlash = () => { flashSuccess.value = null }

const isDark = ref(false)
const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')
const courseFilter = ref(props.filters.course_id || '')

const updateDark = () => {
  isDark.value = document.documentElement.classList.contains('dark')
}
let observer: MutationObserver | null = null
onMounted(() => {
  updateDark()
  observer = new MutationObserver(updateDark)
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] })
})
onUnmounted(() => observer?.disconnect())

const applyFilters = () => {
  router.get(
    route('admin.catalog.concepts.index'),
    {
      search: search.value || undefined,
      status: statusFilter.value || undefined,
      course_id: courseFilter.value || undefined,
    },
    { preserveState: true, replace: true }
  )
}

const debouncedSearch = debounce(applyFilters, 300)

const deleteConcept = (concept: Concept) => {
  if (!confirm(`Delete concept "${concept.name}"? This cannot be undone.`)) return
  router.delete(route('admin.catalog.concepts.destroy', concept.id))
}
</script>
