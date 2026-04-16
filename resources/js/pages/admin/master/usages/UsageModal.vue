<template>
    <Dialog :open="show" @update:open="$emit('close')">
        <DialogContent class="w-full sm:w-[600px] overflow-y-auto max-h-[90vh] bg-white dark:bg-gray-950 backdrop-blur-xl border border-gray-200 dark:border-gray-700">
            <DialogHeader>
                <DialogTitle class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ isEditing ? 'Edit Usage' : 'Create Usage' }}
                </DialogTitle>
                <DialogDescription class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    {{ isEditing ? 'Update the usage details.' : 'Create a new usage classification.' }}
                 </DialogDescription>
             </DialogHeader>

             <form @submit.prevent="submitForm" class="space-y-6 py-6">
                  <div class="space-y-4">
                      <!-- Name -->
                      <div>
                          <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-400">
                            Name <span class="text-red-500">*</span>
                          </Label>
                          <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g., free, exam, diagnostic, premium"
                            class="mt-1.5 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100"
                             :disabled="isSubmitting"
                          />
                          <p v-if="errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                             {{ errors.name }}
                          </p>
                      </div>

                      <!-- Description -->
                      <div>
                          <Label for="description" class="text-sm font-medium text-gray-700 dark:text-gray-400">
                            Description
                          </Label>
                          <Textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            placeholder="Describe the purpose of this usage classification..."
                            class="mt-1.5 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600"
                             :disabled="isSubmitting"
                          />
                          <p v-if="errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
                             {{ errors.description }}
                          </p>
                      </div>
                  </div>

                  <DialogFooter class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                      <Button
                        type="button"
                        variant="outline"
                         @click="$emit('close')"
                        class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700"
                         :disabled="isSubmitting"
                      >
                        Cancel
                      </Button>
                      <Button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white" :disabled="isSubmitting">
                         {{ isSubmitting ? 'Saving...' : (isEditing ? 'Save Changes' : 'Create') }}
                      </Button>
                  </DialogFooter>
             </form>
         </DialogContent>
     </Dialog>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui';
import { Button, Input, Label, Textarea } from '@/components/ui';

const props = defineProps({
    show: Boolean,
    usage: Object,
    isEditing: Boolean,
});

const emit = defineEmits(['close', 'saved']);

// Form state
const form = ref({
    name: '',
    description: '',
});

const errors = ref({
    name: '',
    description: '',
});

const isSubmitting = ref(false);

const resetForm = () => {
    form.value = {
        name: '',
        description: '',
    };
    errors.value = {
        name: '',
        description: '',
    };
};

// Watch for usage changes (edit mode)
watch(() => props.usage, (usage) => {
    if (usage) {
        form.value = {
            name: usage.name,
            description: usage.description || '',
        };
    } else {
        resetForm();
    }
}, { immediate: true });

const submitForm = () => {
     // Reset errors
    errors.value = {
        name: '',
        description: '',
    };

     // Validate
    let isValid = true;

    if (!form.value.name.trim()) {
        errors.value.name = 'Name is required';
        isValid = false;
     }

    if (!isValid) {
        return;
     }

    isSubmitting.value = true;

    const url = props.isEditing
         ? route('admin.master.usages.update', props.usage.id)
         : route('admin.master.usages.store');

    const method = props.isEditing ? 'put' : 'post';

    router[method](
        url,
         {
            name: form.value.name,
            description: form.value.description,
         },
         {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                isSubmitting.value = false;
                emit('saved');
             },
            onError: (errors) => {
                isSubmitting.value = false;
                errors.value = errors;
             },
         }
     );
};
</script>
