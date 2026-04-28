<template>
   <AdminLayout pageTitle="Courses">
     <div class="container mx-auto px-4 py-8">
       <!-- Header -->
       <div class="flex justify-between items-center mb-6">
         <div>
           <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Courses</h1>
           <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
              Certification course management
            </p>
         </div>
         <Link
           :href="route('admin.catalog.courses.create')"
            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
           >
            + New Course
          </Link>
        </div>

        <!-- Filters -->
        <div :class="['rounded-lg p-4 mb-6 flex flex-wrap gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm']">
          <input
            v-model="search"
            type="text"
            placeholder="Search by name or code..."
            :class="[
              'flex-1 min-w-48 px-3 py-2 rounded-md text-sm border',
              isDark
                ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'
            ]"
            @input="debouncedSearch"
          />
          <select
            v-model="filters.vendor_id"
            :class="[
              'px-3 py-2 rounded-md text-sm border',
              isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'
            ]"
            @change="applyFilters"
          >
            <option value="">All Vendors</option>
            <option
              v-for="vendor in vendors"
              :key="vendor.id"
              :value="vendor.id"
            >
              {{ vendor.name }}
            </option>
          </select>
          <select
            v-model="filters.status"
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
          <table class="w-full text-sm">
            <thead>
              <tr :class="[isDark ? 'bg-gray-750 border-b border-gray-700' : 'bg-gray-50 border-b border-gray-200']">
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Course
                </th>
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Code
                </th>
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Vendor
                </th>
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Level
                </th>
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Questions
                </th>
                <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Status
                </th>
                <th :class="['px-6 py-3 text-right text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody :class="['divide-y', isDark ? 'divide-gray-700' : 'divide-gray-200']">
              <tr v-if="courses.data.length === 0">
                <td
                  colspan="7"
                  :class="['px-6 py-12 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']"
                >
                  No courses found.
                </td>
              </tr>
              <tr
                v-for="course in courses.data"
                :key="course.id"
                :class="[isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
              >
                <td class="px-6 py-4">
                  <div>
                    <Link
                      :href="route('admin.catalog.courses.show', course.code)"
                      :class="[isDark ? 'text-white' : 'text-gray-900']"
                      class="font-medium"
                    >
                      {{ course.name }}
                    </Link>
                    <p v-if="course.description" :class="['text-xs truncate max-w-xs', isDark ? 'text-gray-400' : 'text-gray-500']">
                      {{ course.description }}
                    </p>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <code :class="['text-xs px-2 py-0.5 rounded font-mono', isDark ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700']">
                    {{ course.code }}
                  </code>
                </td>
                <td class="px-6 py-4">
                  <Link
                    :href="route('admin.catalog.vendors.show', course.vendor?.id)"
                    :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                    class="text-sm"
                  >
                    {{ course.vendor?.name || 'N/A' }}
                  </Link>
                </td>
                <td class="px-6 py-4">
                  <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium uppercase', 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400']">
                    {{ course.level }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                    {{ course.total_questions || 0 }}
                  </span>
                </td>
                <td class="px-6 py-4">
                   <label class="relative inline-flex items-center cursor-pointer">
                     <input
                      type="checkbox"
                       :checked="course.is_active"
                       @change="toggleCourseStatus(course)"
                      class="sr-only peer"
                     />
                     <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600 dark:peer-checked:bg-green-500"></div>
                   </label>
                 </td>
                <td class="px-6 py-4 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="route('admin.catalog.courses.show', course.code)"
                      :class="[isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200']"
                      class="text-xs px-3 py-1.5 rounded font-medium"
                    >
                      View
                    </Link>
                    <Link
                      :href="route('admin.catalog.courses.edit', course.code)"
                      :class="[isDark ? 'bg-indigo-900/30 text-indigo-400 hover:bg-indigo-900/50' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100']"
                      class="text-xs px-3 py-1.5 rounded font-medium"
                    >
                      Edit
                    </Link>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="courses.last_page > 1" class="mt-4 flex justify-center gap-2">
          <Link
            v-for="link in courses.links"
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
  import { ref, onMounted, onUnmounted } from 'vue'
  import { Link, router } from '@inertiajs/vue3'
  import AdminLayout from '@/layouts/AdminLayout.vue'
  import { debounce } from 'lodash'

  interface Vendor {
    id: number
    name: string
    code: string
  }

  interface Course {
    id: number
    name: string
    code: string
    description?: string
    level: string
    total_questions: number
    is_active: boolean
    vendor?: Vendor
  }

  interface CoursesResponse {
    data: Course[]
    current_page: number
    last_page: number
    from: number
    to: number
    total: number
    links: { [key: string]: { url: string | null } }
  }

  interface VendorsResponse {
    data: Vendor[]
  }

  const props = defineProps<{
    courses: CoursesResponse
    vendors: VendorsResponse
    filters: {
      search?: string
      vendor_id?: string
      status?: string
    }
  }>()

  const isDark = ref(false)
  const search = ref(props.filters.search || '')
  const observer = ref<MutationObserver | null>(null)

  const updateDark = () => {
    isDark.value = document.documentElement.classList.contains('dark')
   }
  onMounted(() => {
    updateDark()
    observer.value = new MutationObserver(updateDark)
    observer.value?.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] })
   })
  onUnmounted(() => observer.value?.disconnect())

  const applyFilters = () => {
    router.get(route('admin.catalog.courses.index'), {
      search: search.value || undefined,
      vendor_id: props.filters.vendor_id || undefined,
      status: props.filters.status || undefined,
     }, { preserveState: true, replace: true })
   }

  const toggleCourseStatus = (course: Course) => {
    router.visit(route('admin.catalog.courses.toggle', course.code), {
      method: 'post',
      preserveState: true,
      preserveScroll: true,
      onSuccess: () => {
        // Status updated successfully
       },
      onError: (errors) => {
        alert(errors.message || 'Failed to toggle course status')
        }
      })
     }

  const debouncedSearch = debounce(applyFilters, 300)
  </script>
