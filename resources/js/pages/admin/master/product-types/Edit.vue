<script setup lang="ts">
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ChevronRight, AlertCircle } from 'lucide-vue-next';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Textarea } from '@/components/shadcn/ui/textarea';
import { Button } from '@/components/shadcn/ui/button';

const props = defineProps<{
    productType: {
        id: number
        name: string
        slug: string
        description?: string
        is_active: boolean
     }
}>();

const processing = ref(false);
const errors = ref<Record<string, string>>({});

const form = ref({
    name: '',
    description: '',
    is_active: true,
});

watch(() => props.productType, (newProductType) => {
    if (newProductType) {
        form.value = {
            name: newProductType.name || '',
            description: newProductType.description || '',
            is_active: newProductType.is_active,
         };
     }
}, { immediate: true });

const submit = () => {
    processing.value = true;
    errors.value = {};

    router.put(route('admin.master.product-types.update', props.productType.id), form.value, {
        onSuccess: () => {
            processing.value = false;
         },
        onError: (responseErrors) => {
            errors.value = responseErrors;
            processing.value = false;
         },
      });
};
</script>

<template>
     <AdminLayout>
         <div class="py-12">
             <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                  <!-- Breadcrumb + Header -->
                  <div class="md:flex md:items-center md:justify-between mb-8">
                      <div class="flex-1">
                          <nav class="flex mb-4" aria-label="Breadcrumb">
                              <ol class="flex items-center space-x-2">
                                  <li>
                                      <Link
                                          :href="route('admin.master.product-types.index')"
                                         class="flex items-center text-sm font-medium text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors duration-200"
                                      >
                                          <ChevronRight class="h-4 w-4 rotate-180 mr-1" />
                                         Product Types
                                      </Link>
                                  </li>
                                  <li>
                                      <ChevronRight class="h-4 w-4 text-gray-400" />
                                  </li>
                                  <li>
                                      <span class="text-sm font-medium text-gray-900 dark:text-white">Edit</span>
                                  </li>
                              </ol>
                          </nav>

                          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                             Edit Product Type
                          </h1>
                          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                             Update the product type information
                          </p>
                      </div>
                  </div>

                  <!-- Form Card -->
                  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                      <div class="p-6 space-y-6">
                          <form @submit.prevent="submit" class="space-y-6">
                              <!-- Name -->
                              <div>
                                  <Label for="name" class="text-sm font-semibold text-gray-900 dark:text-white mb-2 block">
                                     Name <span class="text-red-500">*</span>
                                  </Label>
                                  <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="h-10 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100"
                                      :class="{ 'border-red-500 focus:ring-red-500': errors.name }"
                                    placeholder="e.g., Certification Exam Prep"
                                  />
                                  <p v-if="errors.name" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                      <AlertCircle class="h-4 w-4" />
                                      {{ errors.name }}
                                  </p>
                              </div>

                              <!-- Description -->
                              <div>
                                  <Label for="description" class="text-sm font-semibold text-gray-900 dark:text-white mb-2 block">
                                     Description
                                  </Label>
                                  <Textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="4"
                                    class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600 resize-none"
                                      :class="{ 'border-red-500 focus:ring-red-500': errors.description }"
                                    placeholder="Describe this product type..."
                                  ></Textarea>
                                  <p v-if="errors.description" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                      <AlertCircle class="h-4 w-4" />
                                      {{ errors.description }}
                                  </p>
                              </div>

                              <!-- Is Active Toggle -->
                              <div class="flex items-center justify-between p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                  <Label for="is_active" class="text-sm font-medium text-gray-900 dark:text-white cursor-pointer select-none">
                                     Active
                                  </Label>
                                  <button
                                    type="button"
                                      @click="form.is_active = !form.is_active"
                                      :class="form.is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"
                                     class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2"
                                  >
                                      <span
                                          :class="form.is_active ? 'translate-x-5' : 'translate-x-0'"
                                         class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                      />
                                  </button>
                              </div>

                              <p v-if="errors.is_active" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                  <AlertCircle class="h-4 w-4" />
                                  {{ errors.is_active }}
                              </p>
                          </form>
                      </div>
                  </div>

                  <!-- Actions -->
                  <div class="mt-6 flex justify-end space-x-3">
                      <Link
                         :href="route('admin.master.product-types.index')"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-200 font-medium text-sm"
                      >
                        Cancel
                      </Link>
                      <Button
                         @click="submit"
                         :disabled="processing"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white disabled:opacity-50"
                      >
                         {{ processing ? 'Updating...' : 'Update Product Type' }}
                      </Button>
                  </div>
              </div>
          </div>
      </AdminLayout>
  </template>
