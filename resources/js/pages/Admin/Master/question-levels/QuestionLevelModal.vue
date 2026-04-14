<template>
	<Dialog :open="show" @update:open="$emit('update:show', $event)" @close="$emit('close')">
	<TransitionRoot :show="show" enter="transform transition ease-in-out duration-300" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-300" leave-from="translate-x-0" leave-to="translate-x-full">
	<!-- Background overlay -->
	<DialogOverlay class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" />

	<!-- Panel -->
	<div class="fixed inset-0 overflow-hidden">
	   <div class="absolute inset-0 overflow-hidden">
		<div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
		   <TransitionChild
		   as="template"
		   enter="transform transition ease-in-out duration-300"
		   enter-from="translate-x-full"
		   enter-to="translate-x-0"
		   leave="transform transition ease-in-out duration-300"
		   leave-from="translate-x-0"
		   leave-to="translate-x-full"
		   >
			<DialogPanel class="pointer-events-auto w-screen max-w-md">
			   <div class="flex h-full flex-col bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl shadow-2xl border-l border-gray-200/50 dark:border-gray-700/50">
				<!-- Header -->
				<div class="flex items-center justify-between px-6 py-6 border-b border-gray-200/50 dark:border-gray-700/50">
				   <div class="flex items-center gap-4">
					<div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
					   <Brain class="h-5 w-5 text-white" />
					</div>
					<div>
					   <DialogTitle as="h2" class="text-xl font-semibold text-gray-900 dark:text-white">
						{{ isEditing ? 'Edit Question Level' : 'Create Question Level' }}
					   </DialogTitle>
					   <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
						{{ isEditing ? 'Update the question level information' : 'Create a new question level for assessments' }}
					   </p>
					</div>
				   </div>
				   <button
				   type="button"
				   @click="$emit('close')"
				   class="rounded-xl p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200"
				   >
					<X class="h-5 w-5" />
				   </button>
				</div>

				<!-- Form Content -->
				<form @submit.prevent="submit" class="flex-1 flex flex-col">
				   <div class="flex-1 px-6 py-6 space-y-6 overflow-y-auto">
					<div class="space-y-6">
					   <!-- Code -->
					   <div>
						<Label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
						 Code <span class="text-red-500">*</span>
						</Label>
						<Input
						 id="code"
						 type="text"
						 v-model="form.code"
						 autocomplete="off"
						 class="mt-1 block w-full"
						 placeholder="e.g., L1, L2"
						 required
						   :disabled="isEditing"
						/>
						<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						 Short code identifier (e.g., L1, L2, L3)
						</p>
					   </div>

					   <!-- Name -->
					   <div>
						<Label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
						 Name <span class="text-red-500">*</span>
						</Label>
						<Input
						 id="name"
						 type="text"
						 v-model="form.name"
						 autocomplete="off"
						 class="mt-1 block w-full"
						 placeholder="e.g., Basic, Easy, Average"
						 required
						/>
						<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						 Human-readable name for the level
						</p>
					   </div>

					   <!-- Level -->
					   <div>
						<Label for="level" class="block text-sm font-medium text-gray-700 dark:gray-300">
						 Level (1-6) <span class="text-red-500">*</span>
						</Label>
						<Input
						 id="level"
						 type="number"
						 v-model.number="form.level"
						 class="mt-1 block w-full"
						 min="1"
						 max="6"
						 required
						   />
					   <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						 Numeric level (1-6), with 1 being easiest
					   </p>
					   </div>

					   <!-- Sort Order -->
					   <div>
						<Label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
						   Sort Order
						</Label>
						<Input
						   id="sort_order"
						   type="number"
						   v-model.number="form.sort_order"
						   class="mt-1 block w-full"
						   min="0"
						/>
						<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						   Display order (lower numbers first)
						</p>
					   </div>

					   <!-- Description -->
					   <div>
						<Label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
						   Description
						</Label>
						<Textarea
						   id="description"
						   v-model="form.description"
						   rows="5"
						   class="mt-1 block w-full"
						   placeholder="Describe this difficulty level..."
						/>
						<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
						   Detailed description of what this level represents
						</p>
					   </div>

					   <!-- Status -->
					   <div class="flex items-center gap-3">
						<div class="w-10 h-6 rounded-full cursor-pointer transition-colors duration-200 flex-shrink-0 relative"
						     @click="form.is_active = !form.is_active"
						     :class="form.is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'">
						   <div class="w-4 h-4 rounded-full bg-white transition-transform duration-200 absolute top-1"
						     :class="form.is_active ? 'left-5 transform translate-x-full' : 'left-1'" />
						</div>
						<Label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer select-none">
						   Active
						</Label>
					   </div>
					</div>
				   </div>

				   <!-- Footer -->
				   <div class="flex items-center justify-end px-6 py-4 border-t border-gray-200/50 dark:border-gray-700/50 gap-3">
					<Button
					  type="button"
					  variant="outline"
					  @click="$emit('close')"
					  class="w-28 rounded-xl text-sm font-medium bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700"
					>
					   Cancel
					</Button>
					<Button
					  type="submit"
					  :disabled="isLoading"
					  class="w-28 rounded-xl text-sm font-medium bg-indigo-600 hover:bg-indigo-700 shadow-md"
					  :class="{ 'opacity-75 cursor-wait': isLoading }"
					>
					   <span v-if="isLoading" class="spinner mr-2" />
					   {{ isLoading ? 'Saving...' : (isEditing ? 'Update' : 'Create') }}
					</Button>
				   </div>
				</form>
			   </div>
			</DialogPanel>
		   </TransitionChild>
		</div>
	   </div>
	</div>
	</TransitionRoot>
	</Dialog>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import Dialog from '@/components/ui/Dialog.vue';
import DialogPanel from '@/components/ui/DialogPanel.vue';
import DialogOverlay from '@/components/ui/DialogOverlay.vue';
import DialogTitle from '@/components/ui/DialogTitle.vue';
import TransitionRoot from '@/components/ui/TransitionRoot.vue';
import TransitionChild from '@/components/ui/TransitionChild.vue';
import { Input, Label, Button, Textarea } from '@/components/ui';
import { Brain, X } from 'lucide-vue-next';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
      },
    level: {
        type: Object,
        default: null
      },
    isEditing: {
        type: Boolean,
        default: false
      },
});

const emit = defineEmits(['close', 'saved', 'update:show']);

const form = ref({
    code: '',
    name: '',
    level: 3,
    sort_order: 3,
    description: '',
    is_active: true
});

const isLoading = ref(false);

// Watch show prop
watch(() => props.show, (value) => {
    if (value) {
        resetForm();
        if (props.level) {
            form.value = {
                code: props.level.code || '',
                name: props.level.name || '',
                level: props.level.level || 3,
                sort_order: props.level.sort_order || 3,
                description: props.level.description || '',
                is_active: props.level.is_active !== false
             };
          }
        // Focus input after animation
        setTimeout(() => {
            const input = document.getElementById('code');
            if (input) input.focus();
          }, 300);
      }
});

// Watch isOpen to emit close
watch(
     () => props.show,
     (value) => {
        if (!value) {
            emit('close');
          }
      }
);

// Form helpers
const resetForm = () => {
    form.value = {
        code: '',
        name: '',
        level: 3,
        sort_order: 3,
        description: '',
        is_active: true
     };
};

const submit = async () => {
    isLoading.value = true;

    const url = props.isEditing
          ? route('admin.master.question-levels.update', { questionLevel: props.level.id })
          : route('admin.master.question-levels.index');

    const method = props.isEditing ? 'put' : 'post';

    try {
        await router[method](
            url,
              {
                code: form.value.code,
                name: form.value.name,
                level: form.value.level,
                sort_order: form.value.sort_order,
                description: form.value.description,
                is_active: form.value.is_active ? 1 : 0
              },
              {
                preserveScroll: true,
                preserveState: true,
                onFinish: () => {
                    isLoading.value = false;
                    emit('saved');
                  }
              }
          );
      } catch (error) {
        console.error('Error saving question level:', error);
        isLoading.value = false;
      }
};
</script>

<style scoped>
.spinner {
      width: 1rem; height: 1rem; border: 2px solid; border-top-color: transparent; border-color: #ffffff; border-radius: 9999px; animation: spin 1s linear infinite;
}
</style>
