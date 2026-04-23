<template>
   <AdminLayout pageTitle="Create PBQ">
     <div class="container mx-auto px-4 py-8">
       <!-- Header -->
       <div class="mb-6">
        <Link
          :href="route('admin.catalog.pbqs.index')"
          class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
         >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Back to PBQs
         </Link>
        <h1 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-2xl font-bold">
          Create New Performance-Based Question
         </h1>
        <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="mt-1">
          Set up a diagram-based interactive assessment
         </p>
       </div>

       <!-- Form -->
       <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
         <!-- Left Column: Basic Info -->
         <div class="lg:col-span-2 space-y-6">
           <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
             <form @submit.prevent="submit">
               <div class="space-y-6">
                 <!-- Title -->
                 <div>
                   <label
                    for="pbq-title"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Title <span class="text-red-500">*</span>
                   </label>
                   <input
                    id="pbq-title"
                    v-model="form.title"
                    type="text"
                    required
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white'
                        : 'bg-white border-gray-300 text-gray-900',
                      'w-full rounded-md border px-3 py-2'
                    ]"
                    placeholder="Enter PBQ title..."
                   />
                   <p v-if="form.errors.title" :class="['text-red-500 text-sm mt-1']">{{ form.errors.title }}</p>
                 </div>

                 <!-- Slug -->
                 <div>
                   <label
                    for="pbq-slug"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Slug <span class="text-red-500">*</span>
                   </label>
                   <div class="flex">
                     <span :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="flex items-center rounded-l-md border border-r-0 bg-gray-50 px-3 py-2">
                      /pbq/
                     </span>
                     <input
                      id="pbq-slug"
                      v-model="form.slug"
                      type="text"
                      required
                      @change="generateSlugFromTitle"
                      :class="[
                        isDark
                          ? 'bg-gray-700 border-gray-600 text-white'
                          : 'bg-white border-gray-300 text-gray-900',
                        'flex-1 rounded-md border px-3 py-2'
                      ]"
                      placeholder="pbq-example"
                     />
                   </div>
                   <p v-if="form.errors.slug" :class="['text-red-500 text-sm mt-1']">{{ form.errors.slug }}</p>
                 </div>

                 <!-- Type -->
                 <div>
                   <label
                    for="pbq-type"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Type <span class="text-red-500">*</span>
                   </label>
                   <select
                    id="pbq-type"
                    v-model="form.type"
                    required
                    :class="[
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
                   <p v-if="form.errors.type" :class="['text-red-500 text-sm mt-1']">{{ form.errors.type }}</p>
                 </div>

                 <!-- Description -->
                 <div>
                   <label
                    for="pbq-description"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Description
                   </label>
                   <textarea
                    id="pbq-description"
                    v-model="form.description"
                    rows="3"
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white'
                        : 'bg-white border-gray-300 text-gray-900',
                      'w-full rounded-md border px-3 py-2'
                    ]"
                    placeholder="Brief description (max 1000 characters)"
                    :maxlength="1000"
                    ></textarea>
                   <p v-if="form.errors.description" :class="['text-red-500 text-sm mt-1']">{{ form.errors.description }}</p>
                 </div>

                 <!-- Instructions -->
                 <div>
                   <label
                    for="pbq-instructions"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Instructions <span class="text-red-500">*</span>
                   </label>
                   <textarea
                    id="pbq-instructions"
                    v-model="form.instructions"
                    rows="5"
                    required
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white'
                        : 'bg-white border-gray-300 text-gray-900',
                      'w-full rounded-md border px-3 py-2'
                    ]"
                    placeholder="Detailed instructions for users..."
                    ></textarea>
                   <p v-if="form.errors.instructions" :class="['text-red-500 text-sm mt-1']">{{ form.errors.instructions }}</p>
                 </div>

                 <!-- Background Image -->
                 <div>
                   <label
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Background Image
                   </label>
                   <div class="space-y-3">
                     <div
                      @click="triggerFileUpload"
                      class="border-2 border-dashed rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition-colors"
                      :class="[isDark ? 'border-gray-600 hover:bg-gray-700' : 'border-gray-300 hover:bg-gray-50']"
                      >
                       <input
                        ref="fileInput"
                        type="file"
                        accept="image/*"
                        class="hidden"
                        @change="handleFileUpload"
                       />
                       <svg
                        class="mx-auto h-12 w-12"
                        :class="[isDark ? 'text-gray-500' : 'text-gray-400']"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        >
                         <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                         />
                       </svg>
                       <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="mt-2 text-sm">
                        Click to upload image (PNG, JPG, SVG, max 5MB)
                       </p>
                     </div>
                     <div v-if="form.background_image" class="relative">
                       <img
                        :src="form.background_image"
                        alt="Background preview"
                        class="max-h-64 rounded-lg border"
                       />
                       <button
                        @click="removeImage"
                        type="button"
                        class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                        >
                         <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                         </svg>
                       </button>
                     </div>
                   </div>
                   <p v-if="form.errors.background_image" :class="['text-red-500 text-sm mt-1']">{{ form.errors.background_image }}</p>
                 </div>
               </div>

               <!-- Submit Button -->
               <div class="mt-8 flex items-center justify-end gap-3">
                 <Link
                   href="{{ route('admin.catalog.pbqs.index') }}"
                   :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                   class="text-sm font-medium"
                   >
                   Cancel
                  </Link>
                 <button
                   type="submit"
                   :disabled="form.processing"
                   class="rounded-md bg-blue-600 px-6 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                   :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                   >
                   {{ form.processing ? 'Creating...' : 'Create PBQ' }}
                 </button>
               </div>
             </form>
           </div>
         </div>

         <!-- Right Column: Additional Settings -->
         <div class="space-y-6">
           <!-- Status -->
           <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
             <h3 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold mb-4">
              Status
             </h3>
             <div class="space-y-4">
               <div>
                 <label class="flex items-center">
                   <input
                    v-model="form.is_published"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                   />
                   <span :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="ml-2">Published</span>
                 </label>
                 <p :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="mt-1 text-sm">
                  Make this PBQ visible to users
                 </p>
               </div>

               <div>
                 <label
                  for="pbq-status"
                  :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                  class="block text-sm font-medium mb-1"
                  >
                  Status
                 </label>
                 <select
                  id="pbq-status"
                  v-model="form.status"
                  :class="[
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
               </div>
             </div>
           </div>

           <!-- Type Info -->
           <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
             <h3 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-sm font-semibold mb-4">
              Help
             </h3>
             <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="text-sm">
              The slug is used in the URL to identify the PBQ. Use lowercase letters, numbers, and hyphens only.
             </p>
           </div>
         </div>
       </div>
     </div>
   </AdminLayout>
 </template>

<script setup lang="ts">
 import { Link, useForm } from '@inertiajs/vue3'
 import AdminLayout from '@/layouts/AdminLayout.vue'

 const props = defineProps<{
  pbqTypes: string[]
 }>()

 const form = useForm({
  title: '',
  slug: '',
  type: '',
  description: '',
  instructions: '',
  background_image: null as string | null,
  status: 'draft',
  is_published: false,
 })

 const fileInput = ref<HTMLInputElement | null>(null)
 const isDark = ref(false)

 onMounted(() => {
  isDark.value = document.documentElement.classList.contains('dark')
 })

 const generateSlugFromTitle = () => {
  const slug = form.title
    .toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^a-z0-9-]/g, '')
    .replace(/-+/g, '-')
    .replace(/^-|$/g, '')

  form.slug = slug
 }

 const triggerFileUpload = () => {
  fileInput.value?.click()
 }

 const handleFileUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return

  if (file.size > 5 * 1024 * 1024) {
   form.background_image = null
   form.errors.background_image = 'Image must be less than 5MB'
   return
  }

  const formData = new FormData()
  formData.append('image', file)

  try {
   const response = await fetch('/api/admin/pbqs/upload-background', {
    method: 'POST',
    headers: {
     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
    },
    body: formData,
   })

   if (response.ok) {
    const data = await response.json()
    form.background_image = data.url
    form.errors.background_image = null
   } else {
    form.background_image = null
    form.errors.background_image = 'Failed to upload image'
   }
  } catch (error) {
   console.error('Image upload failed:', error)
   form.background_image = null
   form.errors.background_image = 'Image upload error'
  }
 }

 const removeImage = () => {
  form.background_image = null
  form.errors.background_image = null
  if (fileInput.value) {
   fileInput.value.value = ''
  }
 }

 const submit = () => {
  form.post(route('admin.catalog.pbqs.store'), {
   onSuccess: () => {
    // Form submission successful
   },
   onError: (errors) => {
    // Errors handled by form object
   },
  })
 }
</script>