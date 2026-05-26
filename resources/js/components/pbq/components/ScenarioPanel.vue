<template>
  <Transition name="slide-scenario">
    <div
      v-if="visible && scenario"
      class="absolute bottom-0 left-0 z-40 flex flex-col rounded-xl overflow-hidden border-2 border-slate-500 bg-slate-50 opacity-95 backdrop-blur-md shadow-[0_4px_6px_-1px_rgba(15,23,42,0.12),0_12px_32px_-4px_rgba(15,23,42,0.22),0_0_0_1px_rgba(15,23,42,0.06)]"
      style="width: 450px; height: 550px"
    >
      <!-- Header -->
      <div class="flex items-center justify-between px-4 py-2.5 border-b-2 border-slate-300 bg-slate-100/90 flex-shrink-0">
        <h3 class="text-base font-bold text-slate-900">Scenario</h3>
        <button
          @click="$emit('close')"
          class="flex items-center gap-1.5 px-2.5 py-1 text-sm font-medium border-2 border-slate-400 rounded-lg text-slate-800 bg-white hover:bg-slate-50 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
          Close
        </button>
      </div>

      <!-- Body -->
      <div class="flex-1 overflow-y-auto px-4 py-3 bg-slate-50">
        <div class="prose prose-sm prose-slate max-w-none" v-html="renderedScenario" />
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

const props = defineProps<{
  visible: boolean;
  scenario: string | undefined;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const renderedScenario = computed(() =>
  DOMPurify.sanitize(marked.parse(props.scenario ?? '') as string)
);
</script>
