<template>
    <Dialog :model-value="localShow" class="relative z-50" @update:model-value="localShow = $event" @close="$emit('close')">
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
                            <div
                                class="flex h-full flex-col border-l border-gray-200/50 bg-white/95 shadow-2xl backdrop-blur-xl dark:border-gray-700/50 dark:bg-gray-900/95"
                            >
                                <!-- Header -->
                                <div class="flex items-center justify-between border-b border-gray-200/50 px-6 py-6 dark:border-gray-700/50">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg"
                                        >
                                            <Dribbble class="h-5 w-5 text-white" />
                                        </div>
                                        <div>
                                            <DialogTitle as="h2" class="text-xl font-semibold text-gray-900 dark:text-white">
                                                {{ isEditing ? 'Edit Difficulty Level' : 'Create Difficulty Level' }}
                                            </DialogTitle>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                {{
                                                    isEditing
                                                        ? 'Update the difficulty level information'
                                                        : 'Create a new difficulty level for assessments'
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="$emit('close')"
                                        class="rounded-xl p-2 text-gray-400 transition-colors duration-200 hover:bg-gray-100 hover:text-gray-500 dark:hover:bg-gray-800 dark:hover:text-gray-300"
                                    >
                                        <X class="h-5 w-5" />
                                    </button>
                                </div>

                                <!-- Form Content -->
                                <form @submit.prevent="submit" class="flex flex-1 flex-col">
                                    <div class="flex-1 space-y-6 overflow-y-auto px-6 py-6">
                                        <div class="space-y-6">
                                            <!-- Difficulty Score -->
                                            <div>
                                                <Label for="difficulty_score" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                    Difficulty Score (1-5) <span class="text-red-500">*</span>
                                                </Label>
                                                <Input
                                                    id="difficulty_score"
                                                    type="number"
                                                    v-model.number="form.difficulty_score"
                                                    class="mt-1 block w-full"
                                                    min="1"
                                                    max="5"
                                                    required
                                                />
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    Numeric score (1-5), with 1 being very easy and 5 being very hard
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
                                                    placeholder="e.g., Easy, Medium, Hard"
                                                    required
                                                />
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    Human-readable name for the difficulty level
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
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Display order (lower numbers first)</p>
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
                                                    Detailed description of what this difficulty level represents
                                                </p>
                                            </div>

                                            <!-- Status -->
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="relative h-6 w-10 flex-shrink-0 cursor-pointer rounded-full transition-colors duration-200"
                                                    @click="form.is_active = !form.is_active"
                                                    :class="form.is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"
                                                >
                                                    <div
                                                        class="absolute top-1 h-4 w-4 rounded-full bg-white transition-transform duration-200"
                                                        :class="form.is_active ? 'left-5 translate-x-full transform' : 'left-1'"
                                                    />
                                                </div>
                                                <Label
                                                    for="is_active"
                                                    class="cursor-pointer text-sm font-medium text-gray-700 select-none dark:text-gray-300"
                                                >
                                                    Active
                                                </Label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="flex items-center justify-end gap-3 border-t border-gray-200/50 px-6 py-4 dark:border-gray-700/50">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            @click="$emit('close')"
                                            class="w-28 rounded-xl bg-gray-100 text-sm font-medium hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
                                        >
                                            Cancel
                                        </Button>
                                        <Button
                                            type="submit"
                                            :disabled="isLoading"
                                            class="w-28 rounded-xl bg-indigo-600 text-sm font-medium shadow-md hover:bg-indigo-700"
                                            :class="{ 'cursor-wait opacity-75': isLoading }"
                                        >
                                            <span v-if="isLoading" class="spinner mr-2" />
                                            {{ isLoading ? 'Saving...' : isEditing ? 'Update' : 'Create' }}
                                        </Button>
                                    </div>
                                </form>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </div>
    </Dialog>
</template>

<script setup lang="ts">
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Textarea } from '@/components/shadcn/ui/textarea';
import { Dialog, DialogOverlay, DialogPanel, DialogTitle, TransitionChild } from '@/components/ui';
import { router } from '@inertiajs/vue3';
import { Dribbble, X } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    level: {
        type: Object,
        default: null,
    },
    isEditing: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'saved', 'update:show']);

const localShow = ref(props.show);

// Sync local show with prop
watch(
    () => props.show,
    (value) => {
        localShow.value = value;
    },
);

// Emit update event when show changes
watch(localShow, (value) => {
    emit('update:show', value);
});

const form = ref({
    name: '',
    description: '',
    difficulty_score: 3,
    sort_order: 3,
    is_active: true,
});

const isLoading = ref(false);

// Watch show prop
watch(
    () => props.show,
    (value) => {
        if (value) {
            resetForm();
            if (props.level) {
                form.value = {
                    name: props.level.name || '',
                    description: props.level.description || '',
                    difficulty_score: props.level.difficulty_score || 3,
                    sort_order: props.level.sort_order || 3,
                    is_active: props.level.is_active !== false,
                };
            }
            // Focus input after animation
            setTimeout(() => {
                const input = document.getElementById('name');
                if (input) input.focus();
            }, 300);
        }
    },
);

// Watch isOpen to emit close
watch(
    () => props.show,
    (value) => {
        if (!value) {
            emit('close');
        }
    },
);

// Form helpers
const resetForm = () => {
    form.value = {
        name: '',
        description: '',
        difficulty_score: 3,
        sort_order: 3,
        is_active: true,
    };
};

const submit = async () => {
    isLoading.value = true;

    const url = props.isEditing
        ? route('admin.master.difficulty-levels.update', { difficultyLevel: props.level.id })
        : route('admin.master.difficulty-levels.index');

    const method = props.isEditing ? 'put' : 'post';

    try {
        await router[method](
            url,
            {
                name: form.value.name,
                description: form.value.description,
                difficulty_score: form.value.difficulty_score,
                sort_order: form.value.sort_order,
                is_active: form.value.is_active ? 1 : 0,
            },
            {
                preserveScroll: true,
                preserveState: true,
                onFinish: () => {
                    isLoading.value = false;
                    emit('saved');
                },
            },
        );
    } catch (error) {
        console.error('Error saving difficulty level:', error);
        isLoading.value = false;
    }
};
</script>

<style scoped>
.spinner {
    width: 1rem;
    height: 1rem;
    border: 2px solid;
    border-top-color: transparent;
    border-color: #ffffff;
    border-radius: 9999px;
    animation: spin 1s linear infinite;
}
</style>
