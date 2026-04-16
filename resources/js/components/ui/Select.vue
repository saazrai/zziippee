<template>
    <div class="relative">
         <select
            v-model="computedModel"
            :disabled="disabled"
             class="flex h-10 w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-0 disabled:cursor-not-allowed disabled:opacity-50 text-gray-900 dark:text-gray-100"
          >
              <slot />
          </select>
      </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    modelValue?: string | number | boolean;
    disabled?: boolean;
}>(), {
    disabled: false,
});

const emit = defineEmits<{
     'update:modelValue': [value: string | number | boolean];
}>();

const computedModel = computed({
    get: () => props.modelValue?.toString() ?? '',
    set: (val) => emit('update:modelValue', val),
});
</script>
