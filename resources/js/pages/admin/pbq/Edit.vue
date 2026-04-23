<template>
   <AdminLayout page-title="Edit PBQ">
     <div class="container mx-auto px-4 py-8">
       <!-- Header -->
       <div class="mb-6">
         <Link
           :href="route('admin.catalog.pbqs.show', pbq)"
           class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
         >
           <ArrowLeft class="h-4 w-4" />
           Back to PBQ
         </Link>
         <h1 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-2xl font-bold">
           Edit PBQ
         </h1>
         <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
           {{ pbq.title }}
         </p>
       </div>

       <!-- Form -->
       <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border">
         <form @submit.prevent="submit" class="p-6">
           <div class="space-y-6">
             <!-- Title -->
             <div>
               <label
                 :for="`pbq-title`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Title <span class="text-red-500">*</span>
               </label>
               <input
                 id="pbq-title"
                 v-model="form.title"
                 type="text"
                 required
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2'
                  ]"
                 placeholder="PBQ title"
               />
               <p v-if="form.errors.title" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.title }}
               </p>
             </div>

             <!-- Slug -->
             <div>
               <label
                 :for="`pbq-slug`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Slug <span class="text-red-500">*</span>
               </label>
               <input
                 id="pbq-slug"
                 v-model="form.slug"
                 type="text"
                 required
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2'
                  ]"
                 placeholder="pbq-example"
               />
               <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                 Unique identifier (alphanumeric, hyphens only)
               </p>
               <p v-if="form.errors.slug" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.slug }}
               </p>
             </div>

             <!-- Type -->
             <div>
               <label
                 :for="`pbq-type`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Type <span class="text-red-500">*</span>
               </label>
               <select
                 id="pbq-type"
                 v-model="form.type"
                 required
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white'
                      : 'bg-white border-gray-300 text-gray-900',
                    'w-full rounded-md border px-3 py-2'
                  ]"
               >
                 <option value="">Select type...</option>
                 <option v-for="type in pbqTypes" :key="type" :value="type">
                   {{ type }}
                 </option>
               </select>
               <p v-if="form.errors.type" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.type }}
               </p>
             </div>

             <!-- Instructions -->
             <div>
               <label
                 :for="`pbq-instructions`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Instructions <span class="text-red-500">*</span>
               </label>
               <textarea
                 id="pbq-instructions"
                 v-model="form.instructions"
                 rows="4"
                 required
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2'
                  ]"
                 placeholder="User instructions for the PBQ..."
               ></textarea>
               <p v-if="form.errors.instructions" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.instructions }}
               </p>
             </div>

             <!-- Description -->
             <div>
               <label
                 :for="`pbq-description`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Description
               </label>
               <textarea
                 id="pbq-description"
                 v-model="form.description"
                 rows="3"
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                      : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                    'w-full rounded-md border px-3 py-2'
                  ]"
                 placeholder="Short description (optional)"
               ></textarea>
               <p v-if="form.errors.description" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.description }}
               </p>
             </div>

             <!-- Status -->
             <div>
               <label
                 :for="`pbq-status`"
                 class="block text-sm font-medium mb-2"
                 :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
               >
                 Status <span class="text-red-500">*</span>
               </label>
               <select
                 id="pbq-status"
                 v-model="form.status"
                 required
                 class="[
                   isDark
                      ? 'bg-gray-700 border-gray-600 text-white'
                      : 'bg-white border-gray-300 text-gray-900',
                    'w-full rounded-md border px-3 py-2'
                  ]"
               >
                 <option value="draft">Draft</option>
                 <option value="active">Active</option>
                 <option value="archived">Archived</option>
               </select>
               <p v-if="form.errors.status" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.status }}
               </p>
             </div>

             <!-- Published -->
             <div>
               <label class="block text-sm font-medium mb-2">
                 Published
               </label>
               <div class="flex items-center gap-2">
                 <input
                   id="pbq-published"
                   v-model="form.is_published"
                   type="checkbox"
                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                 />
                 <label :for="`pbq-published`" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                   Make this PBQ publicly available
                 </label>
               </div>
             </div>

             <!-- Courses -->
             <div>
               <label class="block text-sm font-medium mb-2">
                 Courses <span class="text-gray-500 text-xs">(Select multiple)</span>
               </label>
               <div class="border rounded-md p-3" :class="[isDark ? 'bg-gray-700 border-gray-600' : 'bg-gray-50 border-gray-200']">
                 <div v-if="courses.length === 0" :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-sm py-2">
                   No active courses available
                 </div>
                 <div v-else class="space-y-2 max-h-60 overflow-y-auto">
                   <label
                     v-for="course in courses"
                     :key="course.id"
                     class="flex items-center gap-2 cursor-pointer p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600"
                   >
                     <input
                       type="checkbox"
                       :value="course.id"
                       v-model="form.course_ids"
                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                     />
                     <span :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm">
                       {{ course.code }} - {{ course.name }}
                     </span>
                   </label>
                 </div>
               </div>
               <p v-if="form.errors.course_ids" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                 {{ form.errors.course_ids }}
               </p>
             </div>

             <!-- Additional Fields -->
             <div v-if="pbq" class="border-t pt-6 mt-6">
               <h3 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-medium mb-4">
                 Advanced Configuration
               </h3>
               <div :class="[isDark ? 'bg-gray-700' : 'bg-gray-50']" class="rounded-lg p-4 space-y-4">
                 <!-- Background Image -->
                 <div>
                   <label class="block text-sm font-medium mb-2" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                     Background Image URL
                   </label>
                   <input
                     v-model="form.background_image"
                     type="url"
                     class="[
                       isDark
                          ? 'bg-gray-600 border-gray-500 text-white'
                          : 'bg-white border-gray-300 text-gray-900',
                        'w-full rounded-md border px-3 py-2'
                      ]"
                     placeholder="https://example.com/background.png"
                   />
                   <p :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-xs mt-1">
                     URL to background diagram/image
                   </p>
                   <p v-if="form.errors.background_image" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                     {{ form.errors.background_image }}
                   </p>
                 </div>

                 <!-- Components JSON -->
                 <div>
                   <label class="block text-sm font-medium mb-2" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                     Components Configuration
                   </label>
                   <textarea
                     v-model="form.components"
                     rows="10"
                     placeholder='{
  "components": []
}'
                     class="[
                       isDark
                          ? 'bg-gray-600 border-gray-500 text-white font-mono text-sm'
                          : 'bg-white border-gray-300 text-gray-900 font-mono text-sm',
                        'w-full rounded-md border px-3 py-2'
                      ]"
                   ></textarea>
                   <p :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-xs mt-1">
                     JSON configuration for PBQ components
                   </p>
                   <p v-if="form.errors.components" :class="[isDark ? 'text-red-400' : 'text-red-600']" class="text-sm mt-1">
                     {{ form.errors.components }}
                   </p>
                 </div>
               </div>
             </div>
           </div>

           <!-- Actions -->
           <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t" :class="[isDark ? 'border-gray-700' : 'border-gray-200']">
             <Link
               :href="route('admin.catalog.pbqs.index')"
               :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
               class="text-sm"
             >
               Cancel
             </Link>
             <button
               type="submit"
               :disabled="form.processing"
               class="[
                 form.processing
                    ? 'bg-indigo-400 cursor-not-allowed'
                    : 'bg-indigo-600 hover:bg-indigo-700',
                  'px-6 py-2 rounded-md text-white font-medium'
                ]"
             >
               {{ form.processing ? 'Saving...' : 'Save Changes' }}
             </button>
           </div>
         </form>
       </div>
     </div>
   </AdminLayout>
 </template>

 <script setup lang="ts">
   import { Link, router, useForm } from '@inertiajs/vue3'
   import { ref, onMounted } from 'vue'
import { useTheme } from '@/composables/useTheme'
   import AdminLayout from '@/layouts/AdminLayout.vue'
   import { ArrowLeft } from 'lucide-vue-next'

   interface PBQ {
     id: number
     pbq_id: string
     slug: string
     type: string
     title: string
     description?: string
     status: string
     is_published: boolean
     background_image?: string
     components?: string
     scoring?: any
     created_at: string
     updated_at: string
     courses?: { id: number }[]
    }

    interface Course {
      id: number
      name: string
      code: string
    }

    interface Props {
      pbq: PBQ
      pbqTypes: string[]
      courses: Course[]
    }

    const props = defineProps<Props>()

    const { isDark } = useTheme()

    const courseIds = props.pbq.courses?.map(c => c.id) || []

    const form = useForm({
      title: props.pbq.title,
      slug: props.pbq.slug,
      type: props.pbq.type,
      description: props.pbq.description || '',
      instructions: props.pbq.instructions || '',
      status: props.pbq.status,
      is_published: props.pbq.is_published,
      course_ids: courseIds,
      background_image: props.pbq.background_image || '',
      components: props.pbq.components || '{}',
      scoring: props.pbq.scoring || '{}',
    })

    onMounted(() => {
      isDark.value = document.documentElement.classList.contains('dark')
    })

    const submit = () => {
      form.put(route('admin.catalog.pbqs.update', props.pbq), {
        onSuccess: () => {},
        onError: (errors) => {
          // Errors handled by form.errors
        },
      })
    }
 </script>
