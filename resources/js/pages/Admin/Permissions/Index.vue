<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
             <!-- Header -->
             <div class="sm:flex sm:items-center sm:justify-between mb-8">
                 <div class="sm:flex-auto">
                     <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Permissions</h1>
                      <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                         Manage system permissions and role assignments
                      </p>
                  </div>
                  <div class="mt-4 sm:mt-0">
                      <button
                          @click="$inertia.visit(route('admin.permissions.create'))"
                          class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700"
                      >
                          <Plus class="h-4 w-4 mr-2" />
                          Add Permission
                      </button>
                  </div>
              </div>

              <!-- Stats -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                      <div class="flex items-center">
                          <div class="p-2 bg-blue-500/10 rounded-lg">
                              <Shield class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                          </div>
                          <div class="ml-4">
                              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                  Total Permissions
                              </p>
                              <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                  {{ stats.total_permissions }}
                              </p>
                          </div>
                      </div>
                  </div>

                  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                      <div class="flex items-center">
                          <div class="p-2 bg-green-500/10 rounded-lg">
                              <Users class="h-6 w-6 text-green-600 dark:text-green-400" />
                          </div>
                          <div class="ml-4">
                              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                  Total Roles
                              </p>
                              <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                  {{ stats.total_roles }}
                              </p>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Filters -->
              <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                      <!-- Search -->
                      <div>
                          <Label for="search">Search</Label>
                          <Input
                              type="text"
                              id="search"
                              v-model="filters.search"
                              @input="debouncedSearch"
                              placeholder="Search permissions..."
                              class="mt-1 h-10"
                          />
                      </div>
                  </div>

                  <!-- Clear Filters -->
                  <div v-if="hasActiveFilters" class="mt-4">
                      <button
                          @click="clearFilters"
                          class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300"
                      >
                          Clear all filters
                      </button>
                  </div>
              </div>

              <!-- Permissions Table -->
              <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                  <div class="overflow-x-auto">
                      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                          <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                              <tr>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white cursor-pointer" @click="sort('name')">
                                      Permission Name
                                      <ArrowUpDown class="h-3 w-3 inline-block ml-1" />
                                  </th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                      Guard
                                  </th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                      Assigned Roles
                                  </th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                      Created
                                  </th>
                                  <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                      Actions
                                  </th>
                              </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                              <tr
                                  v-for="permission in permissions.data"
                                  :key="permission.id"
                                  class="hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer"
                                  @click="$inertia.visit(route('admin.permissions.show', permission.id))"
                              >
                                  <td class="px-3 py-4 whitespace-nowrap">
                                      <div class="flex items-center">
                                          <Shield class="h-5 w-5 text-gray-400 dark:text-gray-500 mr-3" />
                                          <span class="text-sm font-medium text-gray-900 dark:text-white">
                                              {{ permission.name }}
                                          </span>
                                      </div>
                                  </td>
                                  <td class="px-3 py-4 whitespace-nowrap">
                                      <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                          {{ permission.guard_name }}
                                      </span>
                                  </td>
                                  <td class="px-3 py-4">
                                      <div class="flex flex-wrap gap-1">
                                          <span
                                              v-for="role in permission.roles_list"
                                              :key="role"
                                              class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
                                          >
                                              {{ role }}
                                          </span>
                                          <span
                                              v-if="permission.roles_count === 0"
                                              class="text-xs text-gray-500 dark:text-gray-400"
                                          >
                                              No roles assigned
                                          </span>
                                      </div>
                                  </td>
                                  <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                      {{ new Date(permission.created_at).toLocaleDateString() }}
                                  </td>
                                  <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" @click.stop>
                                      <div class="flex items-center gap-2">
                                          <button
                                              @click="$inertia.visit(route('admin.permissions.edit', permission.id))"
                                              class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"
                                          >
                                              Edit
                                          </button>
                                          <button
                                              @click="deletePermission(permission)"
                                              class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                          >
                                              Delete
                                          </button>
                                      </div>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>

                  <!-- Empty State -->
                  <div v-if="permissions.data.length === 0" class="text-center py-12">
                      <div class="mx-auto h-12 w-12 text-gray-400">
                          <Shield class="h-12 w-12" />
                      </div>
                      <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No permissions found</h3>
                      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No permissions match your current filters.</p>
                  </div>
              </div>

              <!-- Pagination -->
              <div v-if="permissions.links.length > 3" class="mt-6">
                  <nav class="flex items-center justify-between">
                      <div class="flex-1 flex justify-between sm:hidden">
                          <button
                              v-if="permissions.prev_page_url"
                              @click.prevent="$inertia.visit(permissions.prev_page_url)"
                              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600"
                          >
                              Previous
                          </button>
                          <span
                              v-else
                              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-gray-100 cursor-not-allowed dark:bg-gray-800 dark:text-gray-500 dark:border-gray-600"
                          >
                              Previous
                          </span>
                          <button
                              v-if="permissions.next_page_url"
                              @click.prevent="$inertia.visit(permissions.next_page_url)"
                              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600"
                          >
                              Next
                          </button>
                          <span
                              v-else
                              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-gray-100 cursor-not-allowed dark:bg-gray-800 dark:text-gray-500 dark:border-gray-600"
                          >
                              Next
                          </span>
                      </div>
                      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                          <div>
                              <p class="text-sm text-gray-700 dark:text-gray-300">
                                  Showing {{ permissions.from }} to {{ permissions.to }} of {{ permissions.total }} results
                              </p>
                          </div>
                          <div>
                              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                  <template v-for="link in permissions.links" :key="link.label">
                                      <button
                                          v-if="link.url !== null"
                                          @click.prevent="$inertia.visit(link.url)"
                                          :class="[
                                              'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                                              link.active
                                                  ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600 dark:bg-indigo-900/20 dark:border-indigo-400 dark:text-indigo-300'
                                                  : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600'
                                          ]"
                                      >
                                          {{ link.label }}
                                      </button>
                                      <span
                                          v-else
                                          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium bg-gray-100 text-gray-400 cursor-not-allowed dark:bg-gray-800 dark:text-gray-500 dark:border-gray-600"
                                      >
                                          {{ link.label }}
                                      </span>
                                  </template>
                              </nav>
                          </div>
                      </div>
                  </nav>
              </div>
          </div>
      </AdminLayout>
  </template>

  <script setup lang="ts">
  import { ref, computed } from 'vue';
  import { router } from '@inertiajs/vue3';
  import { debounce } from 'lodash';
  import AdminLayout from '@/layouts/AdminLayout.vue';
  import { Shield, Users, Plus, ArrowUpDown } from 'lucide-vue-next';
  import { Input } from '@/components/shadcn/ui/input';
  import { Label } from '@/components/shadcn/ui/label';

  const props = defineProps({
      permissions: Object,
      filters: Object,
      stats: Object,
  });

  const filters = ref({
      search: props.filters?.search || '',
  });

  const hasActiveFilters = computed(() => {
      return filters.value.search;
  });

  const applyFilters = () => {
      const filterData = Object.fromEntries(
          Object.entries({
              search: filters.value.search,
          }).filter(([, value]) => value !== '' && value !== null && value !== undefined)
      );

      router.get(route('admin.permissions.index'), filterData, {
          preserveState: true,
          preserveScroll: true,
          replace: true,
      });
  };

  const debouncedSearch = debounce(applyFilters, 300);

  const clearFilters = () => {
      filters.value = {
          search: '',
      };
      applyFilters();
  };

  const sort = (column) => {
      // Sort logic can be handled by backend with query params
      router.get(route('admin.permissions.index'), {
          sort_by: column,
          sort_order: 'asc',
      }, {
          preserveState: true,
          replace: true,
      });
  };

  const deletePermission = (permission) => {
      if (permission.roles_count > 0) {
          alert('Cannot delete permission that is assigned to roles. Remove role assignments first.');
          return;
      }

      if (confirm(`Are you sure you want to delete the "${permission.name}" permission?`)) {
          router.delete(route('admin.permissions.destroy', permission.id));
      }
  };
  </script>
