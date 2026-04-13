<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
             <div class="max-w-4xl mx-auto">
                 <!-- Header -->
                 <div class="mb-8">
                     <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Create Difficulty Level</h1>
                     <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        Add a new difficulty level for your assessments
                     </p>
                 </div>

                 <!-- Form -->
                 <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                     <form @submit.prevent="submitForm" class="space-y-6">
                         <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                             <!-- Name -->
                             <div class="sm:col-span-2">
                                 <Label for="name">Name *</Label>
                                 <Input
                                     id="name"
                                     type="text"
                                     v-model="form.name"
                                     required
                                     placeholder="e.g., Very Easy, Easy, Very Hard"
                                     class="mt-1"
                                     autofocus
                                 />
                                 <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Short, descriptive name for the difficulty level
                                 </p>
                             </div>

                             <!-- Difficulty Score -->
                             <div>
                                 <Label for="difficulty_score">Difficulty Score (1-5) *</Label>
                                 <Input
                                     id="difficulty_score"
                                     type="number"
                                     v-model.number="form.difficulty_score"
                                     min="1"
                                     max="5"
                                     required
                                     class="mt-1"
                                 />
                                 <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Numeric score (1 = easiest, 5 = hardest)
                                 </p>
                             </div>

                             <!-- Sort Order -->
                             <div>
                                 <Label for="sort_order">Sort Order</Label>
                                 <Input
                                     id="sort_order"
                                     type="number"
                                     v-model.number="form.sort_order"
                                     min="0"
                                     class="mt-1"
                                     default="1"
                                 />
                                 <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Display order (lower numbers appear first)
                                 </p>
                             </div>

                             <!-- Description -->
                             <div class="sm:col-span-2">
                                 <Label for="description">Description</Label>
                                 <Textarea
                                     id="description"
                                     v-model="form.description"
                                     rows="4"
                                     placeholder="Describe this difficulty level..."
                                     class="mt-1"
                                 />
                                 <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Detailed description of what this difficulty level represents
                                 </p>
                             </div>

                             <!-- Status -->
                             <div class="sm:col-span-2">
                                 <div class="flex items-center gap-3">
                                     <div 
                                          class="w-10 h-6 rounded-full cursor-pointer transition-colors duration-200 flex-shrink-0 relative"
                                         @click="form.is_active = !form.is_active"
                                         :class="form.is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"
                                     >
                                         <div 
                                             class="w-4 h-4 rounded-full bg-white transition-transform duration-200 absolute top-1"
                                             :class="form.is_active ? 'left-5 transform translate-x-full' : 'left-1'"
                                         />
                                     </div>
                                     <Label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer select-none">
                                        Active
                                     </Label>
                                 </div>
                                 <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Whether this difficulty level is available for use
                                 </p>
                             </div>
                         </div>

                         <!-- Footer -->
                         <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                             <Link
                                 :href="route('admin.master.difficulty-levels.index')"
                                 class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600"
                             >
                                Cancel
                             </Link>
                             <Button 
                                type="submit"
                                :disabled="isLoading"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white"
                                :class="{ 'opacity-50 cursor-wait': isLoading }"
                             >
                                {{ isLoading ? 'Creating...' : 'Create' }}
                             </Button>
                         </div>
                     </form>
                 </div>
             </div>
         </div>
     </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Textarea } from '@/components/shadcn/ui/textarea';
import { Button } from '@/components/shadcn/ui/button';

const form = ref({
    name: '',
    difficulty_score: 1,
    sort_order: 1,
    description: '',
    is_active: true
});

const isLoading = ref(false);

const submitForm = async () => {
    isLoading.value = true;

    try {
        await router.post(route('admin.master.difficulty-levels.store'), {
            name: form.value.name,
            difficulty_score: form.value.difficulty_score,
            sort_order: form.value.sort_order,
            description: form.value.description,
            is_active: form.value.is_active,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                isLoading.value = false;
            }
        });
    } catch (error) {
        console.error('Error creating difficulty level:', error);
        isLoading.value = false;
    }
};
</script>
