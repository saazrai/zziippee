<template>
    <template v-for="zi in images" :key="zi.id">
        <!-- ── Hotspot style: entire area is the interactive target ── -->
        <div
            v-if="zi.style === 'hotspot'"
            class="pointer-events-auto absolute z-10 cursor-pointer rounded transition-all duration-150"
            :class="
                activeId === zi.id
                    ? 'bg-blue-400/25 shadow-[0_0_0_3px_rgba(59,130,246,0.35)] ring-2 ring-blue-500'
                    : 'hover:bg-blue-300/15 hover:ring-2 hover:ring-blue-400/80'
            "
            :style="overlayStyle(zi)"
            :title="zi.label"
            role="button"
            tabindex="0"
            @click.stop="toggle(zi.id)"
            @keydown.enter.prevent="toggle(zi.id)"
            @keydown.space.prevent="toggle(zi.id)"
        />

        <!-- ── Magnifier style: badge pinned to bottom-right (default) ── -->
        <div v-else class="group pointer-events-auto absolute z-10 cursor-pointer" :style="overlayStyle(zi)" @click.stop="toggle(zi.id)">
            <div
                class="absolute right-1 bottom-1 flex h-7 w-7 items-center justify-center rounded-full border shadow-md transition-all duration-150"
                :class="
                    activeId === zi.id ? 'border-blue-700 bg-blue-600 text-white' : 'border-gray-300 bg-white/90 text-gray-600 group-hover:bg-gray-50'
                "
            >
                <svg v-if="activeId !== zi.id" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0zm-6-3v6m-3-3h6"
                    />
                </svg>
                <svg v-else class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
        </div>
    </template>
</template>

<script setup lang="ts">
import type { PBQZoomableImage } from '@/types/pbq';
import { zoomableStyle } from '../utils/positioning';

interface Props {
    images: PBQZoomableImage[];
    activeId: string | null;
    usingPixels: boolean;
}

interface Emits {
    (e: 'toggle', id: string): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

function overlayStyle(zi: PBQZoomableImage) {
    return zoomableStyle(zi, props.usingPixels);
}

function toggle(id: string) {
    emit('toggle', id);
}
</script>
