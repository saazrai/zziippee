<template>
    <AdminLayout pageTitle="Create Course">
      <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
             <Link
               :href="route('admin.catalog.courses.index')"
             class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
              >
               <ArrowLeft class="h-4 w-4" />
             Back to Courses
             </Link>
             <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
             Create New Course
             </h1>
             <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
             Add a new certification course to the catalog
             </p>
          </div>

          <!-- Form -->
          <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
            <form @submit.prevent="submit">
              <div class="space-y-6">
                <!-- Vendor -->
                <div>
                  <label
                    :for="`course-vendor`"
                  class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Vendor <span class="text-red-500">*</span>
                  </label>
                  <select
                  id="course-vendor"
                  v-model="form.vendor_id"
                  required
                   :class="[
                   isDark
                         ? 'bg-gray-700 border-gray-600 text-white'
                         : 'bg-white border-gray-300 text-gray-900',
                     'w-full rounded-md border px-3 py-2'
                   ]">
                   <option value="">Select a vendor...</option>
                   <option
                  v-for="vendor in vendors"
                   :key="vendor.id"
                   :value="vendor.id"
                   >
                   {{ vendor.name }}
                   </option>
                 </select>
                 <p v-if="form.errors.vendor_id" :class="['text-red-500 text-sm mt-1']">{{ form.errors.vendor_id }}</p>
               </div>

               <!-- Course Name -->
               <div>
                 <label
                    :for="`course-name`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Course Name <span class="text-red-500">*</span>
                  </label>
                  <input
                 id="course-name"
                 v-model="form.name"
                 type="text"
                 required
                  :class="[
                   isDark
                         ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                         : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                     'w-full rounded-md border px-3 py-2'
                   ]"
                 placeholder="e.g., AWS Solutions Architect"
                  />
                 <p v-if="form.errors.name" :class="['text-red-500 text-sm mt-1']">{{ form.errors.name || "" }}</p>
               </div>

               <!-- Course Code -->
               <div>
                 <label
                    :for="`course-code`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Course Code <span class="text-red-500">*</span>
                  </label>
                  <input
                 id="course-code"
                 v-model="form.code"
                 type="text"
                 required
                 uppercase
                  :class="[
                   isDark
                         ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                         : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                     'w-full rounded-md border px-3 py-2'
                   ]"
                 placeholder="e.g., AWS-SAA"
                  />
                 <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                 Short code identifier (max 20 characters)
                 </p>
                 <p v-if="form.errors.code" :class="['text-red-500 text-sm mt-1']">{{ form.errors.code || "" }}</p>
               </div>

               <!-- Description -->
               <div>
                 <label
                    :for="`course-description`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Description
                 </label>
                 <textarea
                id="course-description"
                v-model="form.description"
                rows="4"
                 :class="[
                 isDark
                       ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                       : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                   'w-full rounded-md border px-3 py-2'
                  ]"
                placeholder="Brief description of the course..."
                 ></textarea>
                 <p v-if="form.errors.description" :class="['text-red-500 text-sm mt-1']">{{ form.errors.description || "" }}</p>

<!-- Course Image -->
<div>
    <label
        :for="`course-image`"
        class="block text-sm font-medium mb-2"
         :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
    >
        Course Image URL
    </label>
    <input
        id="course-image"
        v-model="form.image_url"
        type="url"
        :class="[
            isDark
                 ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                 : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
             'w-full rounded-md border px-3 py-2'
         ]"
        placeholder="https://example.com/course-image.jpg"
    />
    <p v-if="form.errors.image_url" :class="['text-red-500 text-sm mt-1']">{{ form.errors.image_url || "" }}</p>
    <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
        Enter a URL for the course image. Leave empty for default placeholder.
    </p>
</div>
               </div>

               <!-- Course Level -->
               <div>
                  <label
                    :for="`course-level`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Course Level <span class="text-red-500">*</span>
                 </label>
                  <select
                  id="course-level"
                  v-model="form.course_level_id"
                  required
                   :class="[
                   isDark
                         ? 'bg-gray-700 border-gray-600 text-white'
                         : 'bg-white border-gray-300 text-gray-900',
                     'w-full rounded-md border px-3 py-2'
                   ]">
                   <option value="">Select level...</option>
                   <option
                  v-for="level in course_levels"
                     :key="level.id"
                     :value="level.id"
                     >
                     {{ level.name }} - {{ level.code }}
                   </option>
                  </select>
                 <p v-if="form.errors.course_level_id" :class="['text-red-500 text-sm mt-1']">{{ form.errors.course_level_id || "" }}</p>
               </div>

               <!-- Exam Duration -->
               <div>
                 <label
                    :for="`course-duration`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Exam Duration (minutes)
                 </label>
                 <input
                id="course-duration"
                v-model.number="form.exam_duration_minutes"
                type="number"
                min="1"
                 :class="[
                 isDark
                       ? 'bg-gray-700 border-gray-600 text-white'
                       : 'bg-white border-gray-300 text-gray-900',
                   'w-full rounded-md border px-3 py-2'
                  ]"
                placeholder="e.g., 90"
                 />
                 <p v-if="form.errors.exam_duration_minutes" :class="['text-red-500 text-sm mt-1']">{{ form.errors.exam_duration_minutes || "" }}</p>
               </div>

               <!-- Passing Score -->
               <div>
                 <label
                    :for="`course-passing-score`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Passing Score (%)
                 </label>
                 <input
                id="course-passing-score"
                v-model.number="form.passing_score"
                type="number"
                min="0"
                max="100"
                 :class="[
                 isDark
                       ? 'bg-gray-700 border-gray-600 text-white'
                       : 'bg-white border-gray-300 text-gray-900',
                   'w-full rounded-md border px-3 py-2'
                  ]"
                placeholder="e.g., 70"
                 />
                 <p v-if="form.errors.passing_score" :class="['text-red-500 text-sm mt-1']">{{ form.errors.passing_score || "" }}</p>
               </div>

               <!-- Total Questions -->
               <div>
                 <label
                    :for="`course-questions`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Total Questions
                 </label>
                 <input
                id="course-questions"
                v-model.number="form.total_questions"
                type="number"
                min="1"
                 :class="[
                 isDark
                       ? 'bg-gray-700 border-gray-600 text-white'
                       : 'bg-white border-gray-300 text-gray-900',
                   'w-full rounded-md border px-3 py-2'
                  ]"
                placeholder="e.g., 100"
                 />
                 <p v-if="form.errors.total_questions" :class="['text-red-500 text-sm mt-1']">{{ form.errors.total_questions || "" }}</p>
               </div>

               <!-- Sort Order -->
               <div>
                 <label
                    :for="`course-sort`"
                 class="block text-sm font-medium mb-2"
                   :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                   >
                 Sort Order
                 </label>
                 <input
                id="course-sort"
                v-model.number="form.sort_order"
                type="number"
                min="0"
                 :class="[
                 isDark
                       ? 'bg-gray-700 border-gray-600 text-white'
                       : 'bg-white border-gray-300 text-gray-900',
                   'w-full rounded-md border px-3 py-2'
                  ]"
                value="0"
                 />
                 <p v-if="form.errors.sort_order" :class="['text-red-500 text-sm mt-1']">{{ form.errors.sort_order || "" }}</p>
               </div>

               <!-- Status -->
               <div>
                 <label class="block text-sm font-medium mb-2">
                Status
                 </label>
                 <div class="flex items-center gap-2">
                   <input
                   id="course-active"
                   v-model="form.is_active"
                   type="checkbox"
                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                   />
                   <label for="course-active" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                   Active
                   </label>
                 </div>
                 <p v-if="form.errors.is_active" :class="['text-red-500 text-sm mt-1']">{{ form.errors.is_active || "" }}</p>
               </div>
              </div>

              <!-- Actions -->
              <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <Link
                  :href="route('admin.catalog.courses.index')"
                 :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                >
                 Cancel
                </Link>
                <button
                type="submit"
                 :class="[
                 form.processing
                     ? 'bg-indigo-400 cursor-not-allowed'
                     : 'bg-indigo-600 hover:bg-indigo-700',
                 'px-6 py-2 rounded-md text-white font-medium'
                 ]"
                  :disabled="form.processing"
                >
                 {{ form.processing ? 'Creating...' : 'Create Course' }}
                </button>
              </div>
            </form>
          </div>
        </div>
        </div>
     </AdminLayout>
  </template>

<script setup lang="ts">
  import { ref, onMounted } from 'vue'
  import { Link, router, useForm } from '@inertiajs/vue3'
  import AdminLayout from '@/layouts/AdminLayout.vue'
  import { ArrowLeft } from 'lucide-vue-next'

  interface Vendor {
    id: number
    name: string
    code: string
     }

  interface CourseLevel {
    id: number
    name: string
    code: string
     }

  interface VendorsResponse {
    data: Vendor[]
     }

  const props = defineProps<{
    vendors: VendorsResponse
    course_levels: CourseLevel[]
     }>()

  const form = useForm({
    vendor_id: '',
    name: '',
    code: '',
    description: '',
    image_url: '',
    level: '',
    course_level_id: '',
    exam_duration_minutes: null,
    passing_score: null,
    total_questions: null,
    sort_order: 0,
    is_active: true,
     })

  const isDark = ref(false)

  onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark')
     })

  const submit = () => {
    form.post(route('admin.catalog.courses.store'), {
      onSuccess: () => {
           // Redirect to courses list
         },
      onError: (errors) => {
           // Errors are handled by the form object
         }
       })
     }
     </script>
