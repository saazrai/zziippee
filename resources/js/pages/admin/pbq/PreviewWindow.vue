<template>
  <div class="preview-window-root" :class="isDark ? 'bg-gray-900' : 'bg-gray-100'">
    <!-- Toolbar -->
    <div
      class="flex-shrink-0 flex items-center justify-between px-4 py-2 border-b select-none"
      :class="isDark ? 'bg-gray-800 border-gray-700 text-gray-300' : 'bg-white border-gray-200 text-gray-600'"
    >
      <div class="flex items-center gap-3">
        <span class="text-sm font-medium">PBQ Preview</span>
        <span v-if="pbq" class="text-xs opacity-60 font-mono truncate max-w-xs">{{ pbq.title }}</span>
        <span v-else class="text-xs opacity-50 italic">Waiting for editor…</span>
      </div>

      <div class="flex items-center gap-4">
        <!-- Mode toggle -->
        <div class="flex items-center gap-1 rounded-md border overflow-hidden text-xs font-medium"
          :class="isDark ? 'border-gray-600' : 'border-gray-300'"
        >
          <button
            @click="mode = 'practice'"
            class="px-3 py-1 transition-colors"
            :class="mode === 'practice'
              ? 'bg-indigo-600 text-white'
              : (isDark ? 'text-gray-300 hover:bg-gray-700' : 'text-gray-600 hover:bg-gray-100')"
          >Practice</button>
          <button
            @click="mode = 'review'"
            class="px-3 py-1 transition-colors"
            :class="mode === 'review'
              ? 'bg-indigo-600 text-white'
              : (isDark ? 'text-gray-300 hover:bg-gray-700' : 'text-gray-600 hover:bg-gray-100')"
          >Review</button>
        </div>

        <!-- Reset -->
        <button
          @click="resetKey++"
          class="text-xs px-3 py-1 rounded border transition-colors"
          :class="isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-100'"
        >Reset</button>

        <!-- Dark mode -->
        <label class="flex items-center gap-1.5 cursor-pointer text-xs">
          <input type="checkbox" v-model="isDark" class="h-3.5 w-3.5 rounded" />
          Dark
        </label>
      </div>
    </div>

    <!-- Renderer -->
    <div class="preview-content">
      <div v-if="!pbq" class="flex items-center justify-center h-full">
        <div class="text-center">
          <div class="text-4xl mb-3 opacity-30">⏳</div>
          <p class="text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
            Keep this window open and edit the PBQ JSON in the editor.
          </p>
        </div>
      </div>
      <PBQRenderer
        v-else
        :key="`${renderKey}-${resetKey}`"
        :pbq="pbq"
        :mode="mode"
        :is-theme-dark="isDark"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import PBQRenderer from '@/components/pbq/PBQRenderer.vue'
import type { PBQ } from '@/types/pbq'

const props = defineProps<{
  initialPbq?: PBQ
}>()

const pbq = ref<PBQ | null>(props.initialPbq ?? null)
const renderKey = ref(0)
const resetKey = ref(0)
const mode = ref<'practice' | 'review'>('practice')
const isDark = ref(document.documentElement.classList.contains('dark'))

function onMessage(e: MessageEvent) {
  if (e.data?.type === 'pbq_update' && e.data.pbq) {
    pbq.value = e.data.pbq as PBQ
    renderKey.value++
  }
}

function onBeforeUnload() {
  try {
    window.opener?.postMessage({ type: 'preview_closed' }, '*')
  } catch {
    // opener may be gone
  }
}

onMounted(() => {
  window.addEventListener('message', onMessage)
  window.addEventListener('beforeunload', onBeforeUnload)
  try {
    window.opener?.postMessage({ type: 'preview_ready' }, '*')
  } catch {
    // opener may be gone
  }
})

onUnmounted(() => {
  window.removeEventListener('message', onMessage)
  window.removeEventListener('beforeunload', onBeforeUnload)
})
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
