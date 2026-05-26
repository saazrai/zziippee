<template>
  <div
    class="pbq-component absolute overflow-hidden rounded"
    :style="wrapperStyle"
  >
    <img
      v-if="component.image_src"
      :src="component.image_src"
      :alt="component.label || ''"
      class="w-full h-full select-none"
      :style="{ objectFit: component.object_fit ?? 'contain' }"
      draggable="false"
    />
    <div
      v-else
      class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400 text-xs select-none"
    >
      No image
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PBQComponent } from '@/types/pbq';
import { componentStyle } from '../utils/positioning';

const props = defineProps<{
  component: PBQComponent;
  usingPixels: boolean;
}>();

const wrapperStyle = computed(() => componentStyle(props.component, props.usingPixels));
</script>
