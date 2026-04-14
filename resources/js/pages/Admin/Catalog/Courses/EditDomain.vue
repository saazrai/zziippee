<template>
    <AdminLayout pageTitle="Edit Domain">
      <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6">
          <div class="flex items-center gap-4 mb-4">
            <Link
              :href="route('admin.catalog.courses.show', course.id)"
              class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1"
            >
              <ArrowLeft class="h-4 w-4" />
              Back to Course
            </Link>
            <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">
              Edit Domain
            </h1>
          </div>
        </div>

        <!-- Edit Form -->
        <div :class="[isDark ? 'bg-gray-800' : 'bg-white']" class="rounded-lg border p-6">
          <form @submit.prevent="updateDomain">
            <div class="space-y-4">
              <div>
                <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="block text-sm font-medium mb-1">
                  Domain Name
                </label>
                <input
                  v-model="formData.name"
                  type="text"
                  required
                  :class="[
                    isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2 text-sm'
                  ]"
                  placeholder="Domain name"
                />
              </div>

              <div>
                <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="block text-sm font-medium mb-1">
                  Description
                </label>
                <textarea
                  v-model="formData.description"
                  :class="[
                    isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2 text-sm'
                  ]"
                  rows="3"
                  placeholder="Domain description"
                ></textarea>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="block text-sm font-medium mb-1">
                    Weight (%)
                  </label>
                  <input
                    v-model.number="formData.weight_percentage"
                    type="number"
                    min="0"
                    max="100"
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white'
                        : 'bg-white border-gray-300 text-gray-900',
                      'w-full rounded-md border px-3 py-2 text-sm'
                    ]"
                    placeholder="0"
                  />
                </div>

                <div>
                  <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="block text-sm font-medium mb-1">
                    Sort Order
                  </label>
                  <input
                    v-model.number="formData.sort_order"
                    type="number"
                    min="0"
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white'
                        : 'bg-white border-gray-300 text-gray-900',
                      'w-full rounded-md border px-3 py-2 text-sm'
                    ]"
                    placeholder="0"
                  />
                </div>
              </div>

              <div>
                <label class="flex items-center gap-2">
                  <input
                    v-model="formData.is_active"
                    type="checkbox"
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-indigo-600'
                        : 'bg-white border-gray-300 text-indigo-600 rounded',
                      'rounded'
                    ]"
                  />
                  <span :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm font-medium">
                    Active
                  </span>
                </label>
              </div>

              <div class="flex gap-2 pt-4">
                <button
                  type="submit"
                  :class="[
                    isDark
                      ? 'bg-indigo-600 hover:bg-indigo-700 text-white'
                      : 'bg-indigo-600 hover:bg-indigo-700 text-white',
                    'px-4 py-2 rounded-md text-sm font-medium'
                  ]"
                >
                  Save Changes
                </button>
                <Link
                  :href="route('admin.catalog.courses.show', course.id)"
                  :class="[
                    isDark
                      ? 'bg-gray-700 hover:bg-gray-600 text-white'
                      : 'bg-gray-200 hover:bg-gray-300 text-gray-800',
                    'px-4 py-2 rounded-md text-sm font-medium'
                  ]"
                >
                  Cancel
                </Link>
              </div>
            </div>
          </form>
        </div>
      </div>
    </AdminLayout>
  </template>

  <script setup lang="ts">
    import { ref, onMounted } from 'vue'
    import { Link, router } from '@inertiajs/vue3'
    import AdminLayout from '@/Layouts/AdminLayout.vue'
    import { ArrowLeft } from 'lucide-vue-next'

    interface Course {
      id: number
      name: string
    }

    interface Domain {
      id: number
      course_id: number
      name: string
      slug: string
      description: string | null
      weight_percentage: number | null
      sort_order: number
      is_active: boolean
    }

    const props = defineProps<{
      course: Course
      domain: Domain
    }>()

    const isDark = ref(false)
    const formData = ref({
      name: props.domain.name,
      description: props.domain.description ?? '',
      weight_percentage: props.domain.weight_percentage ?? 0,
      sort_order: props.domain.sort_order,
      is_active: props.domain.is_active,
    })

    onMounted(() => {
      isDark.value = document.documentElement.classList.contains('dark')
    })

    const updateDomain = () => {
      router.put(route('admin.catalog.domains.update', props.domain.id), formData.value, {
        onSuccess: () => {
          router.get(route('admin.catalog.courses.show', props.course.id))
        },
        onError: (errors) => {
          alert(errors.name || 'Failed to update domain')
        },
      })
    }
  </script>
