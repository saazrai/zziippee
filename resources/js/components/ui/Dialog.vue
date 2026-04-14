<script setup>
import { DialogRoot, DialogPortal, DialogOverlay } from 'reka-ui';

const props = defineProps({
  modelValue: Boolean,
  open: Boolean,
  defaultOpen: Boolean,
  modal: {
    type: Boolean,
    default: true
  }
});

const emit = defineEmits(['update:modelValue', 'update:open', 'close']);

const internalOpen = defineModel('open', {
  default: false
});
</script>

<template>
  <DialogRoot
    v-model:open="internalOpen"
    :default-open="defaultOpen"
    :modal="modal"
  >
    <DialogPortal>
      <DialogOverlay class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0" />
      <slot />
    </DialogPortal>
  </DialogRoot>
</template>

<style>
.dialog-enter-active,
.dialog-leave-active {
  transition: all 300ms ease;
}

.dialog-enter-from {
  opacity: 0;
}

.dialog-leave-to {
  opacity: 0;
}

.dialog-enter-from .fixed,
.dialog-leave-to .fixed {
  transform: translateX(100%);
}
</style>
