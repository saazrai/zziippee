<script setup>
import { computed } from 'vue';

const props = defineProps({
  as: {
    type: [String, Object],
    default: 'Transition'
      },
  show: {
    type: Boolean,
    default: false
      },
  enter: {
    type: String,
    default: ''
      },
  enterFrom: {
    type: String,
    default: ''
      },
  enterTo: {
    type: String,
    default: ''
      },
  leave: {
    type: String,
    default: ''
      },
  leaveFrom: {
    type: String,
    default: ''
      },
  leaveTo: {
    type: String,
    default: ''
      }
});
</script>

<template>
  <Transition
    v-bind="props"
    :enter="props.enter"
     :enter-from="props.enterFrom"
     :enter-to="props.enterTo"
     :leave="props.leave"
     :leave-from="props.leaveFrom"
     :leave-to="props.leaveTo"
    >
    <slot />
    </Transition>
</template>
