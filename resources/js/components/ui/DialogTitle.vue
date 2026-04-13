<script setup>
import { DialogTitle } from 'reka-ui';
import { cn } from '@/lib/utils';

const props = defineProps({
  class: String,
  asChild: Boolean,
  as: {
    type: [String, Object],
    default: 'h2'
      }
});
</script>

<template>
  <DialogTitle
    :class="cn('text-lg font-semibold leading-none tracking-tight', props.class)"
     v-bind="props.as === 'h2' ? {} : { as: props.as }"
    >
    <slot />
    </DialogTitle>
</template>
