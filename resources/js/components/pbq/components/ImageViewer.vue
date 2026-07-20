<template>
    <div class="pbq-component absolute overflow-hidden rounded" :style="wrapperStyle">
        <img
            v-if="component.image_src"
            :src="component.image_src"
            :alt="component.label || ''"
            class="h-full w-full select-none"
            :style="{ objectFit: component.object_fit ?? 'contain' }"
            draggable="false"
        />
        <div v-else class="flex h-full w-full items-center justify-center bg-gray-100 text-xs text-gray-400 select-none">No image</div>
    </div>
</template>

<script setup lang="ts">
import type { PBQComponent } from '@/types/pbq';
import { computed } from 'vue';
import { componentStyle } from '../utils/positioning';

const props = defineProps<{
    component: PBQComponent;
    usingPixels: boolean;
}>();

const wrapperStyle = computed(() => componentStyle(props.component, props.usingPixels));
</script>
