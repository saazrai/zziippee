<template>
  <AdminLayout pageTitle="Vendors">
    <div class="container mx-auto px-4 py-8">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Vendors</h1>
          <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
            Certification body / vendor management
          </p>
        </div>
        <Link
          :href="route('admin.catalog.vendors.create')"
          class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
        >
          + New Vendor
        </Link>
      </div>

      <!-- Filters -->
      <div :class="['rounded-lg p-4 mb-6 flex flex-wrap gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm']">
        <input
          v-model="search"
          type="text"
          placeholder="Search by name or code…"
          :class="[
            'flex-1 min-w-48 px-3 py-2 rounded-md text-sm border',
            isDark
              ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
              : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'
          ]"
          @input="debouncedSearch"
        />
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
        <table class="w-full text-sm">
          <thead>
            <tr :class="[isDark ? 'bg-gray-750 border-b border-gray-700' : 'bg-gray-50 border-b border-gray-200']">
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Vendor</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Code</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Website</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Courses</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Status</th>
              <th :class="['px-6 py-3 text-left text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Order</th>
              <th :class="['px-6 py-3 text-right text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Actions</th>
            </tr>
          </thead>
          <tbody :class="['divide-y', isDark ? 'divide-gray-700' : 'divide-gray-200']">
            <tr v-if="vendors.data.length === 0">
              <td colspan="7" :class="['px-6 py-12 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                No vendors found.
              </td>
            </tr>
            <tr
              v-for="vendor in vendors.data"
              :key="vendor.id"
              :class="[isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
            >
              <td class="px-6 py-4">
                <Link
                  :href="route('admin.catalog.vendors.show', vendor.id)"
                  :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']"
                >
                  {{ vendor.name }}
                </Link>
              </td>
              <td class="px-6 py-4">
                <code :class="['text-xs px-2 py-0.5 rounded font-mono', isDark ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700']">
                  {{ vendor.code }}
                </code>
              </td>
              <td class="px-6 py-4">
                <a
                  v-if="vendor.website"
                  :href="vendor.website"
                  target="_blank"
                  rel="noopener noreferrer"
                  :class="['text-sm truncate max-w-xs block', isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                >
                  {{ vendor.website }}
                </a>
                <span v-else :class="['text-sm', isDark ? 'text-gray-600' : 'text-gray-400']">—</span>
              </td>
              <td class="px-6 py-4">
                <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                  {{ vendor.courses_count }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  vendor.is_active
                    ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                    : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                ]">
                  {{ vendor.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">{{ vendor.sort_order }}</span>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <Link
                    :href="route('admin.catalog.vendors.show', vendor.id)"
                    :class="['text-xs px-3 py-1.5 rounded font-medium', isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200']"
                  >
                    View
                  </Link>
                  <Link
                    :href="route('admin.catalog.vendors.edit', vendor.id)"
                    :class="['text-xs px-3 py-1.5 rounded font-medium', isDark ? 'bg-indigo-900/30 text-indigo-400 hover:bg-indigo-900/50' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100']"
                  >
                    Edit
                  </Link>
                  <button
                    v-if="vendor.courses_count === 0"
                    @click="deleteVendor(vendor)"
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

      <!-- Pagination -->
      <div v-if="vendors.last_page > 1" class="mt-4 flex justify-center gap-2">
        <Link
          v-for="link in vendors.links"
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
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { debounce } from 'lodash'

const props = defineProps({
  vendors: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
})

const isDark = ref(false)
const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')

const updateDark = () => {
  isDark.value = document.documentElement.classList.contains('dark')
}
let observer = null
onMounted(() => {
  updateDark()
  observer = new MutationObserver(updateDark)
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] })
})
onUnmounted(() => observer?.disconnect())

const applyFilters = () => {
  router.get(route('admin.catalog.vendors.index'), {
    search: search.value || undefined,
    status: statusFilter.value || undefined,
  }, { preserveState: true, replace: true })
}

const debouncedSearch = debounce(applyFilters, 300)

const deleteVendor = (vendor) => {
  if (!confirm(`Delete vendor "${vendor.name}"? This cannot be undone.`)) return
  router.delete(route('admin.catalog.vendors.destroy', vendor.id))
}
</script>
