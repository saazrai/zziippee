<template>
   <AdminLayout pageTitle="Courses">
     <div class="container mx-auto px-4 py-8">

       <!-- Import overlay -->
       <div
         v-if="showOverlay"
         class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-black/40"
       >
         <div :class="['rounded-xl shadow-2xl p-8 w-full max-w-md mx-4', isDark ? 'bg-gray-900 border border-gray-700' : 'bg-white border border-gray-200']">
           <div class="flex items-center gap-3 mb-4">
             <Loader2 v-if="syncStatus !== 'done'" class="w-6 h-6 text-indigo-500 animate-spin" />
             <CheckCircle v-else-if="importResult.errors === 0" class="w-6 h-6 text-green-500" />
             <AlertCircle v-else class="w-6 h-6 text-yellow-500" />
             <h2 :class="['text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">
               {{ syncStatus === 'done' ? 'Sync Complete' : 'Syncing Courses…' }}
             </h2>
           </div>

           <!-- Progress bar -->
           <div :class="['h-2 rounded-full overflow-hidden mb-4', isDark ? 'bg-gray-700' : 'bg-gray-200']">
             <div
               class="h-full bg-indigo-500 transition-all duration-500"
               :style="{ width: syncProgress + '%' }"
             />
           </div>

           <!-- Stats -->
           <div v-if="syncStatus === 'done'" class="grid grid-cols-2 gap-2 mb-4 text-sm">
             <div :class="['rounded-lg p-3 text-center', isDark ? 'bg-gray-800' : 'bg-gray-50']">
               <div class="text-2xl font-bold text-green-500">{{ importResult.created }}</div>
               <div :class="isDark ? 'text-gray-400' : 'text-gray-500'">Created</div>
             </div>
             <div :class="['rounded-lg p-3 text-center', isDark ? 'bg-gray-800' : 'bg-gray-50']">
               <div class="text-2xl font-bold text-blue-500">{{ importResult.updated }}</div>
               <div :class="isDark ? 'text-gray-400' : 'text-gray-500'">Updated</div>
             </div>
           </div>

           <!-- Latest message -->
           <p v-if="progressMessages.length" :class="['text-xs mb-4 truncate', isDark ? 'text-gray-400' : 'text-gray-500']">
             {{ progressMessages[progressMessages.length - 1] }}
           </p>

           <!-- Errors -->
           <div v-if="errorMessages.length" class="mb-4">
             <p class="text-xs font-medium text-red-500 mb-1">Errors ({{ errorMessages.length }}):</p>
             <ul class="text-xs text-red-400 space-y-0.5 max-h-28 overflow-y-auto">
               <li v-for="(msg, i) in errorMessages" :key="i" class="truncate">{{ msg }}</li>
             </ul>
           </div>

           <!-- Actions -->
           <div class="flex gap-3">
             <button
               v-if="syncStatus === 'done'"
               @click="reloadCourses"
               class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
             >
               Reload Courses
             </button>
             <button
               v-if="syncStatus === 'done'"
               @click="resetOverlay"
               :class="['flex-1 px-4 py-2 rounded-md text-sm font-medium border', isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-800' : 'border-gray-300 text-gray-700 hover:bg-gray-50']"
             >
               Dismiss
             </button>
             <button
               v-if="syncStatus !== 'done'"
               @click="resetOverlay"
               :class="['flex-1 px-4 py-2 rounded-md text-sm font-medium border', isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-800' : 'border-gray-300 text-gray-700 hover:bg-gray-50']"
             >
               Dismiss
             </button>
           </div>
         </div>
       </div>

       <!-- Header -->
       <div class="flex justify-between items-center mb-6">
         <div>
           <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Courses</h1>
           <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
              Certification course management
            </p>
         </div>
         <div class="flex items-center gap-2">
           <button
             @click="syncFromSheets"
             :disabled="syncing"
             :class="[
               'px-4 py-2 rounded-md text-sm font-medium border transition-colors',
               syncing
                 ? 'opacity-50 cursor-not-allowed border-gray-300 text-gray-400'
                 : isDark
                   ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                   : 'border-gray-300 text-gray-700 hover:bg-gray-50'
             ]"
           >
             {{ syncing ? 'Syncing…' : 'Sync from Sheets' }}
           </button>
           <Link
             :href="route('admin.catalog.courses.create')"
             class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
           >
             + New Course
           </Link>
         </div>
       </div>
       <div v-if="syncError" class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-700">
         {{ syncError }}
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
                      :href="route('admin.catalog.courses.show', course)"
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
                      :href="route('admin.catalog.courses.show', course)"
                      :class="[isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200']"
                      class="text-xs px-3 py-1.5 rounded font-medium"
                    >
                      View
                    </Link>
                    <Link
                      :href="route('admin.catalog.courses.edit', course)"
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
  import { ref, computed, onMounted, onUnmounted } from 'vue'
  import { Link, router } from '@inertiajs/vue3'
  import { route } from 'ziggy-js'
  import AdminLayout from '@/layouts/AdminLayout.vue'
  import { AlertCircle, CheckCircle, Loader2 } from 'lucide-vue-next'
  import { debounce } from 'lodash'
  import axios from 'axios'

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
    router.visit(route('admin.catalog.courses.toggle', course), {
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

  // --- Sheets sync ---
  const syncing = ref(false)
  const syncStatus = ref<'idle' | 'queued' | 'processing' | 'done'>('idle')
  const syncProgress = ref(0)
  const syncError = ref('')
  const importId = ref('')
  const importResult = ref({ created: 0, updated: 0, processed: 0, total: 0, errors: 0 })
  const errorMessages = ref<string[]>([])
  const progressMessages = ref<string[]>([])
  let importStream: EventSource | null = null
  let pollInterval: ReturnType<typeof setInterval> | null = null

  const showOverlay = computed(() =>
    syncing.value || syncStatus.value === 'queued' || syncStatus.value === 'processing' || syncStatus.value === 'done'
  )

  function resetOverlay() {
    syncing.value = false
    syncStatus.value = 'idle'
    syncProgress.value = 0
    importId.value = ''
    importResult.value = { created: 0, updated: 0, processed: 0, total: 0, errors: 0 }
    errorMessages.value = []
    progressMessages.value = []
    importStream?.close()
    importStream = null
    if (pollInterval) { clearInterval(pollInterval); pollInterval = null }
  }

  function applyImportPayload(data: any) {
    if (!data) return
    syncProgress.value = data.progress ?? syncProgress.value
    syncStatus.value = ['completed', 'failed'].includes(data.status) ? 'done' : data.status ?? syncStatus.value
    if (data.message) progressMessages.value.push(data.message)
    if (data.data) {
      importResult.value = {
        created: data.data.created ?? 0,
        updated: data.data.updated ?? 0,
        processed: data.data.processed ?? 0,
        total: data.data.total ?? 0,
        errors: data.data.errors ?? 0,
      }
      errorMessages.value = data.data.errorMessages ?? []
    }
  }

  function setupEventSource(id: string) {
    importStream = new EventSource(route('admin.catalog.courses.sync-catalog-stream', { importId: id }))
    importStream.addEventListener('progress', (e: MessageEvent) => {
      const payload = JSON.parse(e.data)
      applyImportPayload(payload)
      if (payload.status === 'completed' || payload.status === 'failed') {
        importStream?.close()
        importStream = null
        syncing.value = false
      }
    })
    importStream.onerror = () => {
      importStream?.close()
      importStream = null
      pollInterval = setInterval(async () => {
        try {
          const res = await axios.get(route('admin.catalog.courses.sync-catalog-status', { importId: id }))
          applyImportPayload(res.data)
          if (res.data.status === 'completed' || res.data.status === 'failed') {
            clearInterval(pollInterval!); pollInterval = null
            syncing.value = false
          }
        } catch { /* keep polling */ }
      }, 2000)
    }
  }

  async function syncFromSheets() {
    const name = window.prompt('Google Sheets spreadsheet name (leave blank for "Courses"):', 'Courses')
    if (name === null) return

    resetOverlay()
    syncing.value = true
    syncStatus.value = 'queued'
    syncError.value = ''

    try {
      const res = await axios.post(route('admin.catalog.courses.sync-catalog'), {
        sheet_name: name || 'Courses',
      })
      importId.value = res.data.importId
      setupEventSource(res.data.importId)
    } catch (err: any) {
      syncing.value = false
      syncStatus.value = 'idle'
      syncError.value = 'Courses sync: ' + (err.response?.data?.message ?? err.message ?? 'Unknown error')
    }
  }

  function reloadCourses() {
    resetOverlay()
    router.reload()
  }

  onUnmounted(() => {
    importStream?.close()
    if (pollInterval) clearInterval(pollInterval)
  })
  </script>
