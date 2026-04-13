<script setup>
import { cn } from '@/lib/utils';

const props = defineProps({
  class: String,
  for: String
});
</script>

<template>
  <label
    :for="props.for"
    :class="cn('text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-gray-700 dark:text-gray-300', props.class)"
  >
    <slot />
  </label>
</template>
