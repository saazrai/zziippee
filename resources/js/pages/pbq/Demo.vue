<template>
  <div>
    <Head>
       <title>Performance-Based Questions (PBQ) | SecureStart</title>
       <meta name="description" content="Interactive diagram-based assessments with positioning, dropdowns, and scoring" />
     </Head>

     <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
       <!-- Header -->
       <div
        class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b"
        :class="isThemeDark ? 'dark' : ''"
       >
        <div class="max-w-7xl mx-auto px-4 py-4">
           <div class="flex items-center justify-between">
             <div>
               <h1
                class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent"
               >
                 Performance-Based Questions
               </h1>
               <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                 Interactive diagram-based assessments
               </p>
             </div>
             <div class="flex items-center gap-3">
               <!-- Back to Home -->
               <Link
                href="{{ route('home') }}"
                class="px-4 py-2 text-sm font-medium rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors"
               >
                 Back to Home
               </Link>

               <!-- Timer Display (Exam Mode) -->
               <div
                v-if="pbqData?.metadata?.estimated_time_minutes"
                class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 text-sm"
               >
                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                   />
                  </svg>
                  <span>
                    Estimated: {{ pbqData.metadata.estimated_time_minutes }} min
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="max-w-7xl mx-auto px-4 py-12">
          <div class="text-center">
            <svg
            class="animate-spin w-12 h-12 mx-auto text-blue-600"
            fill="none"
            viewBox="0 0 24 24"
            >
              <circle
              class="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              stroke-width="4"
              />
              <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              />
            </svg>
            <p class="mt-4 text-gray-600 dark:text-gray-400">Loading PBQ...</p>
          </div>
        </div>

        <!-- Error State -->
        <div v-if="error" class="max-w-7xl mx-auto px-4 py-12">
          <div class="text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
              <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
              Failed to Load PBQ
            </h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">{{ error }}</p>
            <div class="flex items-center justify-center gap-3">
              <button
              @click="loadPBQ"
              class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors"
              >
                Retry
              </button>
              <Link
              href="{{ route('home') }}"
              class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-medium rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors"
              >
                Go Home
              </Link>
            </div>
          </div>
        </div>

        <!-- PBQ Renderer -->
        <div v-if="!isLoading && !error && pbqData" class="max-w-7xl mx-auto px-4 pb-6">
          <PBQRenderer
           :pbq="pbqData"
            :mode="mode"
            :is-theme-dark="isThemeDark"
            :time-limit="timeLimit"
            @submit-success="handleSubmitSuccess"
            @submit-error="handleSubmitError"
          />
        </div>
      </div>

      <!-- Results Modal -->
      <Transition name="fade">
        <div
          v-if="showSuccessModal"
          class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
          @click.self="showSuccessModal = false"
        >
          <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col"
            @click.stop
          >
            <!-- Header: score summary -->
            <div class="p-6 text-center border-b border-gray-100 dark:border-gray-700 shrink-0">
              <div
                class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-3"
                :class="resultScore >= 80 ? 'bg-green-100 dark:bg-green-900/30' : 'bg-blue-100 dark:bg-blue-900/20'"
              >
                <svg
                  class="w-7 h-7"
                  :class="resultScore >= 80 ? 'text-green-600 dark:text-green-400' : 'text-blue-500 dark:text-blue-400'"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 dark:text-white">Assessment Complete!</h3>
              <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ submitMessage }}</p>

              <!-- Score bar -->
              <div class="mt-4 p-4 rounded-xl bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600">
                <div class="text-4xl font-bold text-blue-600 dark:text-blue-400">{{ resultScore }}%</div>
                <div class="flex items-center justify-center gap-4 mt-2 text-sm text-gray-600 dark:text-gray-300">
                  <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                    {{ resultCorrect }} correct
                  </span>
                  <span class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>
                    {{ resultIncorrect }} incorrect
                  </span>
                </div>
              </div>

              <!-- Toggle breakdown -->
              <button
                @click="showBreakdown = !showBreakdown"
                class="mt-3 w-full px-4 py-2 text-sm font-medium rounded-lg border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors flex items-center justify-center gap-2"
              >
                <svg class="w-4 h-4 transition-transform" :class="showBreakdown ? 'rotate-180' : ''"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
                {{ showBreakdown ? 'Hide Answers' : 'Show Answers' }}
              </button>
            </div>

            <!-- Scrollable breakdown list -->
            <Transition name="slide-down">
              <div v-if="showBreakdown" class="overflow-y-auto flex-1 px-4 py-3 space-y-3">
                <div
                  v-for="detail in resultBreakdown"
                  :key="detail.component_id"
                  class="rounded-xl border p-4 text-left"
                  :class="detail.is_correct
                    ? 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/10'
                    : 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/10'"
                >
                  <!-- Component label + badge -->
                  <div class="flex items-start justify-between gap-2 mb-2">
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200 leading-snug">
                      {{ detail.component_label || detail.component_id }}
                    </p>
                    <span
                      class="shrink-0 text-xs font-bold px-2 py-0.5 rounded-full"
                      :class="detail.is_correct
                        ? 'bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200'
                        : 'bg-red-100 text-red-700 dark:bg-red-800 dark:text-red-200'"
                    >
                      {{ detail.is_correct ? '✓ Correct' : '✗ Incorrect' }}
                    </span>
                  </div>

                  <!-- Answers row -->
                  <div class="grid grid-cols-2 gap-2 text-xs mb-2">
                    <div>
                      <span class="text-gray-500 dark:text-gray-400">Your answer</span>
                      <p class="font-medium text-gray-800 dark:text-gray-200 mt-0.5">
                        {{ optionLabel(detail.component_id, detail.user_answers[0]) || '—' }}
                      </p>
                    </div>
                    <div>
                      <span class="text-gray-500 dark:text-gray-400">Correct answer</span>
                      <p class="font-medium text-green-700 dark:text-green-300 mt-0.5">
                        {{ optionLabel(detail.component_id, detail.correct_answers[0]) }}
                      </p>
                    </div>
                  </div>

                  <!-- Justification -->
                  <p v-if="detail.justification" class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                    {{ detail.justification }}
                  </p>
                </div>
              </div>
            </Transition>

            <!-- Footer actions -->
            <div class="p-4 border-t border-gray-100 dark:border-gray-700 shrink-0 flex gap-3">
              <button
                @click="showSuccessModal = false"
                class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-blue-600 transition-all text-sm"
              >
                Close
              </button>
              <Link
                href="/pbq"
                class="flex-1 px-4 py-2.5 text-center text-blue-600 dark:text-blue-400 font-semibold rounded-lg border border-blue-200 dark:border-blue-700 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors text-sm"
              >
                Try Again
              </Link>
            </div>
          </div>
        </div>
      </Transition>
    </div>
  </template>

  <script setup lang="ts">
  import { Head, Link, router } from '@inertiajs/vue3';
  import { ref, computed, onMounted } from 'vue';
  import PBQRenderer from '@/components/pbq/PBQRenderer.vue';
  import type { PBQ, PBQDetailedResult, PBQComponentDetail } from '@/types/pbq';

  const mode = 'practice' as const;
  const timeLimit = 900;

  // State
  const pbqData = ref<PBQ | null>(null);
  const isLoading = ref(true);
  const error = ref<string | null>(null);
  const showSuccessModal = ref(false);
  const showBreakdown = ref(false);
  const submitMessage = ref('');
  const resultScore = ref(0);
  const resultCorrect = ref(0);
  const resultIncorrect = ref(0);
  const resultBreakdown = ref<PBQComponentDetail[]>([]);

  // Theme
  const isThemeDark = computed(() =>
    document.documentElement.classList.contains('dark')
  );

  // Resolve the human-readable option label for a given component + value.
  // Falls back to the raw value if not found.
  const optionLabel = (componentId: string, value: string | undefined): string => {
    if (!value || !pbqData.value) return value ?? '—';
    const component = pbqData.value.components.find(c => c.id === componentId);
    const options = component?.options ?? pbqData.value.options ?? [];
    const match = options.find((o: { value: string; label: string }) => o.value === value);
    return match ? match.label : value;
  };

  // Load PBQ from JSON file
  const loadPBQ = async () => {
    isLoading.value = true;
    error.value = null;
    showBreakdown.value = false;

    try {
      const response = await fetch(`/data/CYSA1.json`);
      if (!response.ok) throw new Error(`Failed to load PBQ: ${response.status}`);
      pbqData.value = await response.json();
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Unknown error';
    } finally {
      isLoading.value = false;
    }
  };

  // Handle successful submission — store full result breakdown
  const handleSubmitSuccess = (result: PBQDetailedResult) => {
    showSuccessModal.value = true;
    showBreakdown.value = false;
    submitMessage.value = result.message;
    resultScore.value = result.score;
    resultCorrect.value = result.correct;
    resultIncorrect.value = result.incorrect;
    resultBreakdown.value = result.breakdown ?? [];
  };

  const handleSubmitError = (errorMsg: string) => {
    error.value = errorMsg;
  };

  const retryLastAction = () => {
    loadPBQ();
  };

  onMounted(() => {
    loadPBQ();
  });
  </script>

  <style scoped>
  .fade-enter-active,
  .fade-leave-active {
    transition: opacity 0.25s ease;
  }
  .fade-enter-from,
  .fade-leave-to {
    opacity: 0;
  }

  .slide-down-enter-active,
  .slide-down-leave-active {
    transition: all 0.25s ease;
    overflow: hidden;
  }
  .slide-down-enter-from,
  .slide-down-leave-to {
    opacity: 0;
    max-height: 0;
  }
  .slide-down-enter-to,
  .slide-down-leave-from {
    opacity: 1;
    max-height: 600px;
  }
  </style>
