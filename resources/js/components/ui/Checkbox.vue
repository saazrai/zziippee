<template>
    <div class="flex items-center">
         <input
             ref="checkbox"
             type="checkbox"
             class="peer h-4 w-4 shrink-0 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-indigo-600 focus:ring-2 focus:ring-indigo-600 focus:ring-offset-0 cursor-pointer transition-colors"
             :checked="modelValue"
             @change="$emit('update:checked', ($event.target as HTMLInputElement).checked)"
             :disabled="disabled"
         />
     </div>
</template>

<script setup lang="ts">
defineProps<{
    modelValue?: boolean;
    disabled?: boolean;
}>();

defineEmits<{
    'update:checked': [value: boolean];
}>();
</script>
