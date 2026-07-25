<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue?: string | number;
        class?: string;
        disabled?: boolean;
    }>(),
    {
        modelValue: '',
        disabled: false,
    }
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const composedClass = computed(() => [
    'flex rounded-md shadow-sm dark:bg-gray-800',
    props.class,
]);
</script>

<template>
    <textarea
        :value="modelValue"
        @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
        :class="composedClass"
        :disabled="disabled"
        class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl focus:border-brand-500 focus:ring-brand-500 sm:text-sm p-3 disabled:opacity-50 disabled:cursor-not-allowed"
    />
</template>
