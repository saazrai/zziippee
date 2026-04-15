<template>
   <AdminLayout pageTitle="Edit Vendor">
     <div class="container mx-auto px-4 py-8">
       <div class="max-w-2xl mx-auto">
         <!-- Header -->
         <div class="mb-6">
            <Link
              :href="route('admin.catalog.vendors.index')"
              class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
              >
              <ArrowLeft class="h-4 w-4" />
              Back to Vendors
            </Link>
            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
               Edit Vendor
            </h1>
            <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
               Update vendor information
            </p>
         </div>

          <!-- Form -->
          <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
            <form @submit.prevent="submit">
              <div class="space-y-6">
                <!-- Name -->
                <div>
                  <label
                    :for="`vendor-name`"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Vendor Name <span class="text-red-500">*</span>
                    </label>
                  <input
                     id="vendor-name"
                     v-model="form.name"
                     type="text"
                     required
                     :class="[
                       isDark
                          ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                          : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                       'w-full rounded-md border px-3 py-2'
                     ]"
                     placeholder="e.g., Pearson Vue"
                   />
                  <p v-if="form.errors.name" :class="['text-red-500 text-sm mt-1']">{{ form.errors.name || "" }}</p>
                </div>

                <!-- Code -->
                <div>
                  <label
                    :for="`vendor-code`"
                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Vendor Code <span class="text-red-500">*</span>
                    </label>
                  <div class="flex gap-2">
                    <input
                       id="vendor-code"
                       v-model="form.code"
                       type="text"
                       required
                       uppercase
                       :class="[
                         isDark
                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                          'flex-1 rounded-md border px-3 py-2'
                       ]"
                       :value="props.vendor.code"
                      />
                    <span
                       :class="[isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                       class="px-3 py-2 rounded-md text-sm font-mono self-start"
                      >
                       AUTO-UPPERCASE
                      </span>
                    </div>
                    <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                     Short code identifier (max 10 characters)
                    </p>
                    <p v-if="form.errors.code" :class="['text-red-500 text-sm mt-1']">{{ form.errors.code || "" }}</p>
                  </div>

                  <!-- Description -->
                  <div>
                    <label
                      :for="`vendor-description`"
                      :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                     class="block text-sm font-medium mb-2"
                    >
                     Description
                    </label>
                    <textarea
                     id="vendor-description"
                     v-model="form.description"
                     rows="4"
                      :class="[
                       isDark
                          ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                          : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                        'w-full rounded-md border px-3 py-2'
                      ]"
                     :placeholder="`Brief description of the vendor...`"
                    ></textarea>
                    <p v-if="form.errors.description" :class="['text-red-500 text-sm mt-1']">{{ form.errors.description || "" }}</p>
                  </div>

                  <!-- Website -->
                  <div>
                    <label
                      :for="`vendor-website`"
                      :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                     class="block text-sm font-medium mb-2"
                    >
                     Website URL
                    </label>
                    <input
                     id="vendor-website"
                     v-model="form.website"
                     type="url"
                      :class="[
                       isDark
                          ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                          : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                        'w-full rounded-md border px-3 py-2'
                      ]"
                     :placeholder="`https://example.com`"
                    />
                    <p v-if="form.errors.website" :class="['text-red-500 text-sm mt-1']">{{ form.errors.website || "" }}</p>
                  </div>

<!-- Logo Upload -->
 <div>
  <label
    :for="`vendor-logo`"
    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
  class="block text-sm font-medium mb-2"
   >
  Vendor Logo
   </label>
  
  <!-- Current Logo Preview -->
  <div v-if="props.vendor.logo_url" class="mb-4">
    <div :class="[isDark ? 'bg-gray-700' : 'bg-gray-100']" class="inline-flex items-center gap-4 p-3 rounded-lg">
      <img
        :src="props.vendor.logo_url"
        :alt="props.vendor.name"
       class="w-20 h-20 object-contain rounded-lg bg-white p-2"
      />
      <div class="flex-1">
        <p :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="font-medium">
         Current Logo
        </p>
        <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-sm">
          {{ props.vendor.logo_url }}
        </p>
      </div>
      <button
       type="button"
        @click="removeLogo"
        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm font-medium transition-colors"
       >
        Remove Logo
       </button>
     </div>
   </div>
  
  <!-- Upload Options -->
  <div class="space-y-3">
    <!-- File Input -->
    <input
      id="vendor-logo-file"
      ref="logoInput"
      @change="handleLogoUpload"
      type="file"
      accept="image/png,image/jpeg,image/jpg,image/webp"
      class="hidden"
    />
    
    <div class="flex items-center gap-3">
      <button
        type="button"
        @click="logoInput?.click()"
        :class="[
          isDark
            ? 'bg-gray-700 text-gray-200 hover:bg-gray-600 border-gray-600'
            : 'bg-white text-gray-700 hover:bg-gray-50 border-gray-300',
          'border rounded-md px-4 py-2 text-sm font-medium'
        ]"
      >
        Choose File
      </button>
      
      <span v-if="logoFile && !logoPreviewUrl" :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-sm">
        {{ logoFile.name }} ({{ (logoFile.size / 1024).toFixed(2) }} KB)
      </span>
      
      <p v-if="form.errors.logo" :class="['text-red-500 text-sm']">{{ form.errors.logo || "" }}</p>
    </div>
    
    <!-- Preview -->
    <div v-if="logoPreviewUrl && !deletedLogo" class="mt-3">
      <p :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-sm mb-2">
        New Preview:
      </p>
      <div :class="[isDark ? 'bg-gray-700' : 'bg-gray-100']" class="p-3 rounded-lg inline-flex items-center gap-3">
        <img
          :src="logoPreviewUrl"
          alt="Logo preview"
          class="w-20 h-20 object-contain rounded-lg bg-white p-2"
          @error="logoPreviewUrl = null"
        />
        <div class="flex-1">
          <p :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="font-medium">
            New Logo
          </p>
          <p :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-sm">
            {{ logoFile.name }}
          </p>
        </div>
        <button
          type="button"
          @click="cancelLogo"
          class="px-3 py-1 bg-gray-500 hover:bg-gray-600 text-white rounded text-xs font-medium"
        >
          Cancel
        </button>
      </div>
    </div>
    
    <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-2">
      <strong>Accepted formats:</strong> JPG, PNG, WebP <strong>Max size:</strong> 5MB
    </p>
  </div>
</div>

<!-- Sort Order and Status in same row - Compact Apple Style -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <!-- Sort Order -->
  <div>
    <label
      :for="`vendor-sort`"
      :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
    class="block text-sm font-medium mb-2"
      >
    Sort Order
    </label>
     <div :class="[isDark && 'bg-gray-700 border-gray-600']" class="relative">
       <input
      id="vendor-sort"
      v-model.number="form.sort_order"
      type="number"
      min="0"
      class="w-full rounded-lg border px-4 py-2.5 pr-10 text-sm shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        />
        <div :class="[isDark && 'text-gray-500']" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">
          #
        </div>
      </div>
    <p v-if="form.errors.sort_order" :class="['text-red-500 text-xs mt-1']">{{ form.errors.sort_order }}</p>
  </div>

  <!-- Status - Apple Style Toggle -->
  <div>
    <label class="block text-sm font-medium mb-2">
    Status
    </label>
    <div class="flex items-center">
      <label class="relative inline-flex items-center cursor-pointer">
        <input
        type="checkbox"
        v-model="form.is_active"
        class="sr-only peer"
        id="vendor-active"
        />
        <div
        :class="[
        form.is_active ? 'bg-green-500' : (isDark ? 'bg-gray-600' : 'bg-gray-300'),
        'peer-focus:ring-2 peer-focus:ring-green-300/50 rounded-full peer transition-all duration-300 ease-in-out',
        'w-12 h-7'
        ]"
        ><span
        :class="[
        form.is_active ? 'translate-x-5' : 'translate-x-0.5',
        'absolute left-0.5 top-0.5 h-6 w-6 rounded-full bg-white shadow-sm transition-transform duration-300 ease-in-out flex items-center justify-center'
        ]"
        ><svg v-if="form.is_active" class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        </span>
        </div>
      </label>
    </div>
    <p v-if="form.errors.is_active" :class="['text-red-500 text-xs mt-1']">{{ form.errors.is_active }}</p>
  </div>
</div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                  <Link
                   :href="route('admin.catalog.vendors.index')"
                    :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                   class="text-sm"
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
                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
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

 const props = defineProps<{
    vendor: {
      id: number
      name: string
      code: string
      description?: string
      website?: string
      logo_url?: string
      sort_order: number
      is_active: boolean
    }
 }>()

 const logoInput = ref<HTMLInputElement | null>(null)
 const logoFile = ref<File | null>(null)
 const logoPreviewUrl = ref<string | null>(null)
 const deletedLogo = ref(false)

 const form = useForm({
    name: props.vendor.name,
    code: props.vendor.code,
    description: props.vendor.description || '',
    website: props.vendor.website || '',
    logo: null,
    remove_logo: false,
    sort_order: props.vendor.sort_order || 0,
    is_active: props.vendor.is_active,
 })

 const isDark = ref(false)

 onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark')
 })

 const handleLogoUpload = (event: Event) => {
    const input = event.target as HTMLInputElement
    if (input.files && input.files[0]) {
      const file = input.files[0]
      
      // Validate file size (5MB max)
      if (file.size > 5 * 1024 * 1024) {
        form.errors.logo = 'File size must not exceed 5MB'
        return
      }
      
      // Validate file type (already limited by accept attribute, but double-check)
      const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp']
      if (!allowedTypes.includes(file.type)) {
        form.errors.logo = 'Only JPG, PNG, and WebP images are allowed'
        return
      }
      
      logoFile.value = file
      logoPreviewUrl.value = URL.createObjectURL(file)
      deletedLogo.value = false
      form.errors.logo = ''
      form.logo = file
     }
   }

 const cancelLogo = () => {
    logoFile.value = null
    if (logoPreviewUrl.value) {
      URL.revokeObjectURL(logoPreviewUrl.value)
     }
    logoPreviewUrl.value = null
    deletedLogo.value = false
    form.logo = null
    form.errors.logo = ''
    if (logoInput.value) {
      logoInput.value.value = ''
     }
   }

 const removeLogo = () => {
     if (!confirm('Are you sure you want to remove the logo? This action cannot be undone.')) {
       return
     }
     
     router.post(route('admin.catalog.vendors.remove-logo', props.vendor.id), {
       onSuccess: () => {
         logoPreviewUrl.value = null
         logoFile.value = null
         deletedLogo.value = true
         form.remove_logo = false
         if (logoInput.value) {
           logoInput.value.value = ''
         }
       }
     })
   }

 const submit = () => {
    form.put(route('admin.catalog.vendors.update', props.vendor.id), {
      onSuccess: () => {
         // Redirect to vendor show page
        router.visit(route('admin.catalog.vendors.show', props.vendor.id))
       },
      onError: (errors) => {
         // Errors are handled by the form object
       }
     })
   }
   </script>
