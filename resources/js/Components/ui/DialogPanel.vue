<script setup>
import { DialogContent } from 'reka-ui';
import { cn } from '@/lib/utils';

const props = defineProps({
  class: String,
  asChild: Boolean,
  as: {
    type: [String, Object],
    default: 'div'
   }
});
</script>

<template>
  <DialogContent
    :class="cn('fixed inset-y-0 right-0 z-50 flex h-full w-screen flex-col bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl shadow-2xl border-l border-gray-200/50 dark:border-gray-700/50', props.class)"
     v-bind="props.as === 'div' ? {} : { as: props.as }"
   >
    <slot />
  </DialogContent>
</template>
