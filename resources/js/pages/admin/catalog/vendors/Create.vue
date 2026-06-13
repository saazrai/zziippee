<template>
   <AdminLayout pageTitle="Create Vendor">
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
               Create New Vendor
            </h1>
            <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
               Add a new certification vendor to the catalog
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
                       placeholder="e.g., PV"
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
                     placeholder="Brief description of the vendor..."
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
                     placeholder="https://example.com"
                   />
                   <p v-if="form.errors.website" :class="['text-red-500 text-sm mt-1']">{{ form.errors.website || "" }}</p>
                 </div>

                 <!-- Logo URL -->
                 <div>
                   <label
                     :for="`vendor-logo`"
                     :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                     class="block text-sm font-medium mb-2"
                   >
                     Logo URL
                   </label>
                   <input
                     id="vendor-logo"
                     v-model="form.logo_url"
                     type="url"
                     :class="[
                       isDark
                         ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                         : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                       'w-full rounded-md border px-3 py-2'
                     ]"
                     placeholder="https://example.com/logo.png"
                   />
                   <p v-if="form.errors.logo_url" :class="['text-red-500 text-sm mt-1']">{{ form.errors.logo_url || "" }}</p>
                 </div>

                 <!-- Sort Order -->
                 <div>
                   <label
                     :for="`vendor-sort`"
                     :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                     class="block text-sm font-medium mb-2"
                   >
                     Sort Order
                   </label>
                   <input
                     id="vendor-sort"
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
                       id="vendor-active"
                       v-model="form.is_active"
                       type="checkbox"
                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                     />
                     <label for="vendor-active" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                       Active
                     </label>
                   </div>
                   <p v-if="form.errors.is_active" :class="['text-red-500 text-sm mt-1']">{{ form.errors.is_active || "" }}</p>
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
                   {{ form.processing ? 'Creating...' : 'Create Vendor' }}
                 </button>
               </div>
             </form>
           </div>
         </div>
       </div>
     </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useTheme } from '@/composables/useTheme'
import { Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { ArrowLeft } from 'lucide-vue-next'

const form = useForm({
   name: '',
   code: '',
   description: '',
   website: '',
   logo_url: '',
   sort_order: 0,
   is_active: true,
})

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

const submit = () => {
   form.post(route('admin.catalog.vendors.store'), {
      onSuccess: () => {
         // Redirect to vendors list
       },
      onError: (errors) => {
         // Errors are handled by the form object
       }
    })
}
</script>
