<template>
    <div class="preview-window-root" :class="isDark ? 'bg-gray-900' : 'bg-gray-100'">
        <!-- Toolbar -->
        <div
            class="flex flex-shrink-0 items-center justify-between border-b px-4 py-2 select-none"
            :class="isDark ? 'border-gray-700 bg-gray-800 text-gray-300' : 'border-gray-200 bg-white text-gray-600'"
        >
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium">PBQ Preview</span>
                <span v-if="pbq" class="max-w-xs truncate font-mono text-xs opacity-60">{{ pbq.title }}</span>
                <span v-else class="text-xs italic opacity-50">Waiting for editor…</span>
            </div>

            <div class="flex items-center gap-4">
                <!-- Mode toggle -->
                <div
                    class="flex items-center gap-1 overflow-hidden rounded-md border text-xs font-medium"
                    :class="isDark ? 'border-gray-600' : 'border-gray-300'"
                >
                    <button
                        @click="mode = 'practice'"
                        class="px-3 py-1 transition-colors"
                        :class="
                            mode === 'practice'
                                ? 'bg-indigo-600 text-white'
                                : isDark
                                  ? 'text-gray-300 hover:bg-gray-700'
                                  : 'text-gray-600 hover:bg-gray-100'
                        "
                    >
                        Practice
                    </button>
                    <button
                        @click="mode = 'review'"
                        class="px-3 py-1 transition-colors"
                        :class="
                            mode === 'review'
                                ? 'bg-indigo-600 text-white'
                                : isDark
                                  ? 'text-gray-300 hover:bg-gray-700'
                                  : 'text-gray-600 hover:bg-gray-100'
                        "
                    >
                        Review
                    </button>
                </div>

                <!-- Reset -->
                <button
                    @click="resetKey++"
                    class="rounded border px-3 py-1 text-xs transition-colors"
                    :class="isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-100'"
                >
                    Reset
                </button>

                <!-- Dark mode -->
                <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                    <input type="checkbox" v-model="isDark" class="h-3.5 w-3.5 rounded" />
                    Dark
                </label>
            </div>
        </div>

        <!-- Renderer -->
        <div class="preview-content">
            <div v-if="!pbq" class="flex h-full items-center justify-center">
                <div class="text-center">
                    <div class="mb-3 text-4xl opacity-30">⏳</div>
                    <p class="text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                        Keep this window open and edit the PBQ JSON in the editor.
                    </p>
                </div>
            </div>
            <PBQRenderer v-else :key="`${renderKey}-${resetKey}`" :pbq="pbq" :mode="mode" :is-theme-dark="isDark" />
        </div>
    </div>
</template>

<script setup lang="ts">
import PBQRenderer from '@/components/pbq/PBQRenderer.vue';
import type { PBQ } from '@/types/pbq';
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps<{
    initialPbq?: PBQ;
}>();

const pbq = ref<PBQ | null>(props.initialPbq ?? null);
const renderKey = ref(0);
const resetKey = ref(0);
const mode = ref<'practice' | 'review'>('practice');
const isDark = ref(document.documentElement.classList.contains('dark'));

function onMessage(e: MessageEvent) {
    // ASVS V3.5.5: Discard messages from untrusted origins
    if (e.origin !== window.location.origin) return;

    if (e.data?.type === 'pbq_update' && e.data.pbq) {
        pbq.value = e.data.pbq as PBQ;
        renderKey.value++;
    }
}

function onBeforeUnload() {
    try {
        window.opener?.postMessage({ type: 'preview_closed' }, window.location.origin);
    } catch {
        // opener may be gone
    }
}

onMounted(() => {
    window.addEventListener('message', onMessage);
    window.addEventListener('beforeunload', onBeforeUnload);
    try {
        window.opener?.postMessage({ type: 'preview_ready' }, window.location.origin);
    } catch {
        // opener may be gone
    }
});

onUnmounted(() => {
    window.removeEventListener('message', onMessage);
    window.removeEventListener('beforeunload', onBeforeUnload);
});
</script>

<style scoped>
.preview-window-root {
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow: hidden;
}

.preview-content {
    flex: 1;
    overflow: auto;
    min-height: 0;
}
</style>
