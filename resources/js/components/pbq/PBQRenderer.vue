<template>
  <div
    v-if="pbq"
    class="pbq-engine flex flex-col h-full"
    :class="isThemeDark ? 'dark' : ''"
    :data-pbq-id="pbq.id"
  >

    <!-- ── Error Banner ──────────────────────────────────────────────────── -->
    <Transition name="slide-down">
      <div
        v-if="error"
        class="flex items-center justify-between gap-3 px-4 py-3 bg-red-50 dark:bg-red-900/40 border-b border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm"
      >
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
          <span>{{ error }}</span>
        </div>
        <div class="flex items-center gap-2">
          <button
            v-if="lastAction"
            @click="retryLastAction"
            class="px-3 py-1 text-xs font-semibold bg-red-100 dark:bg-red-800 hover:bg-red-200 dark:hover:bg-red-700 rounded-md transition-colors"
          >
            Retry
          </button>
          <button @click="error = null" class="p-0.5 hover:opacity-70">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
      </div>
    </Transition>

    <!-- ── Header ────────────────────────────────────────────────────────── -->
    <div class="pbq-header flex-shrink-0 px-4 py-3 border-b backdrop-blur-md bg-white/80 dark:bg-gray-900/80 border-gray-200 dark:border-gray-700">
      <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
          <h2 class="text-base font-bold text-gray-900 dark:text-white truncate">
            {{ pbq.title }}
          </h2>
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 leading-snug" v-html="currentInstructions" />
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
          <!-- Auto-save indicator -->
          <div class="hidden sm:flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500">
            <template v-if="session.isSaving.value">
              <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
              </svg>
              <span>Saving…</span>
            </template>
            <template v-else-if="session.lastSaved.value">
              <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
              <span>Saved</span>
            </template>
          </div>

          <!-- Timer (exam mode) -->
          <div
            v-if="props.timeLimit && !isSubmitted"
            class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-sm font-mono font-semibold transition-colors"
            :class="timerClasses"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ timer.formattedTime.value }}
          </div>

          <!-- Reset (practice only) -->
          <button
            v-if="canReset"
            @click="handleReset"
            class="px-3 py-1.5 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 transition-colors"
          >
            Reset
          </button>

          <!-- Submit (hidden in review/preview) -->
          <button
            v-if="!isReviewMode && !isPreviewMode && !isSubmitted"
            :disabled="isSubmitting || !canSubmit"
            @click="handleSubmit"
            class="px-4 py-1.5 text-xs font-semibold rounded-lg transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
            :class="canSubmit ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400'"
          >
            <span v-if="isSubmitting" class="flex items-center gap-1.5">
              <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
              </svg>
              Submitting…
            </span>
            <span v-else>Submit Answers</span>
          </button>
        </div>
      </div>

      <!-- Slot progress bar -->
      <div v-if="!isSubmitted && !isReviewMode" class="mt-2">
        <div class="flex items-center justify-between text-xs text-gray-400 dark:text-gray-500 mb-1">
          <span>{{ completedSlots }} / {{ requiredSlots }} answered</span>
          <span>{{ Math.round(progressPercentage) }}%</span>
        </div>
        <div class="h-1 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
          <div
            class="h-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
            :style="{ width: `${progressPercentage}%` }"
          />
        </div>
      </div>
    </div>

    <!-- ── Step Navigator ─────────────────────────────────────────────────── -->
    <div
      v-if="hasSteps && !isSubmitted"
      class="flex-shrink-0 px-4 py-2 border-b bg-gray-50 dark:bg-gray-800/50 border-gray-200 dark:border-gray-700 flex items-center gap-1 overflow-x-auto"
    >
      <button
        v-for="(step, i) in pbq.steps"
        :key="step.id"
        @click="!isExamMode && navigateToStep(i)"
        class="flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium transition-colors flex-shrink-0"
        :class="stepButtonClasses(i)"
        :disabled="isExamMode && i > currentStep"
      >
        <span
          class="w-4 h-4 rounded-full flex items-center justify-center text-xs font-bold"
          :class="stepNumberClasses(i)"
        >
          <svg v-if="isStepComplete(i) && i !== currentStep" class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
          </svg>
          <span v-else>{{ i + 1 }}</span>
        </span>
        <span class="hidden sm:inline">{{ step.title }}</span>
      </button>
    </div>

    <!-- ── Diagram Canvas ─────────────────────────────────────────────────── -->
    <div class="pbq-content flex-1 overflow-auto bg-white relative" style="min-height: 600px; padding-top: 50px; color-scheme: light">

      <component
        v-if="pbqCustomCss"
        :is="'style'"
        type="text/css"
      >{{ pbqCustomCss }}</component>

      <!-- ── Scenario panel ─────────────────────────────────────────────── -->
      <!-- Lives inside pbq-content (relative) so left:0 is the full edge   -->
      <!-- bottom:0 sits it just above the Scenario footer bar              -->
      <Transition name="slide-scenario">
        <div
          v-if="showScenario && pbq.scenario"
          class="absolute bottom-0 left-0 z-40 flex flex-col rounded-xl overflow-hidden border-2 border-slate-500 bg-slate-50 opacity-95 backdrop-blur-md shadow-[0_4px_6px_-1px_rgba(15,23,42,0.12),0_12px_32px_-4px_rgba(15,23,42,0.22),0_0_0_1px_rgba(15,23,42,0.06)]"
          style="width: 450px; height: 550px"
        >
          <!-- Header -->
          <div class="flex items-center justify-between px-4 py-2.5 border-b-2 border-slate-300 bg-slate-100/90 flex-shrink-0">
            <h3 class="text-base font-bold text-slate-900">
              {{ pbq.scenario.title ?? 'Scenario' }}
            </h3>
            <button
              @click="showScenario = false"
              class="flex items-center gap-1.5 px-2.5 py-1 text-sm font-medium border-2 border-slate-400 rounded-lg text-slate-800 bg-white hover:bg-slate-50 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
              Close
            </button>
          </div>

          <!-- Body — flex-1 constrains height so overflow-y-auto scrolls -->
          <div class="flex-1 overflow-y-auto px-4 py-3 bg-slate-50">
            <p class="text-sm text-slate-800 leading-relaxed whitespace-pre-line">
              {{ pbq.scenario.text }}
            </p>
          </div>

          <!-- Footer note -->
          <div
            v-if="pbq.scenario.footer_note"
            class="flex-shrink-0 flex items-end justify-end px-4 py-2 border-t-2 border-slate-300 bg-slate-100/90"
          >
            <p class="text-xs text-slate-600 italic">
              {{ pbq.scenario.footer_note }}
            </p>
          </div>
        </div>
      </Transition>

      <div class="relative mx-auto pbq-diagram-canvas" :data-pbq-id="pbq.id" :style="containerStyle">
        <img
          :src="pbq.background_image"
          alt="Diagram"
          class="w-full h-auto object-contain select-none pointer-events-none"
          @load="handleImageLoad"
          @error="handleImageError"
          draggable="false"
        />

        <!-- Submitting overlay -->
        <Transition name="fade">
          <div
            v-if="isSubmitting"
            class="absolute inset-0 rounded-lg bg-black/40 backdrop-blur-sm flex items-center justify-center z-50"
          >
            <div class="flex items-center gap-3 px-6 py-3 rounded-xl bg-white/90 dark:bg-gray-800/90 shadow-2xl">
              <svg class="animate-spin h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
              </svg>
              <span class="text-sm font-medium text-gray-800 dark:text-gray-100">Grading…</span>
            </div>
          </div>
        </Transition>

        <!-- Type3-style “Available items” list on-canvas — pairs with multi-slot drag_target -->
        <template v-if="type3UseOverlayBank">
          <div
            class="absolute z-24 overflow-y-auto pointer-events-auto rounded-md"
            :style="type3DragBankOuterStyle"
          >
            <Draggable
              :model-value="type3PartitionAvail"
              item-key="id"
              class="space-y-2 min-h-[80px] p-2"
              :group="{ name: type3DragGroupName, pull: true, put: true }"
              :disabled="isInputsDisabled"
              :move="onType3BankMove"
              @update:model-value="onType3BankAvailUpdate"
            >
              <template #item="{ element }">
                <div
                  class="pbq-type3-avail-chip w-full min-h-[52px] flex items-center text-xs font-semibold rounded-lg px-3 py-3 cursor-move border shadow-sm font-mono leading-snug"
                  :class="isThemeDark
                    ? 'bg-gray-700 border-gray-500 text-gray-100'
                    : 'bg-gray-100 border-gray-400 text-gray-900'"
                >
                  {{ dragItemChipText(element) }}
                </div>
              </template>
              <template #footer>
                <p
                  v-if="type3PartitionAvail.length === 0"
                  class="text-[11px] text-center text-gray-500 dark:text-gray-400 py-2 pointer-events-none"
                >
                  All commands placed — drag back from SSH Client to reorder.
                </p>
              </template>
            </Draggable>
          </div>
        </template>

        <!-- On-canvas drag bank (native HTML5 — when drag_items define positions, no Type3 multi-slot) -->
        <template v-for="item in diagramDragItems" :key="'diagram-drag-' + item.id">
          <div
            v-if="!bankDepletedDragItemIds.has(item.id)"
            :title="item.label"
            class="pbq-component absolute z-20 pbq-diagram-drag-chip flex rounded shadow-sm cursor-grab active:cursor-grabbing border border-black/10"
            :class="dragItemUsesChipDisplay(item) ? 'items-center justify-center' : 'items-center'"
            :style="diagramDragItemStyle(item)"
            :draggable="!isInputsDisabled"
            @dragstart="handleDragStart(item.id, null, $event)"
            @dragend="handleDragEnd"
          >
            <span
              class="font-mono leading-tight"
              :class="dragItemUsesChipDisplay(item)
                ? 'text-sm font-bold text-center'
                : 'px-2 w-full text-left text-xs'"
            >{{ dragItemChipText(item) }}</span>
          </div>
          <div
            v-else-if="!dragBankInfinite"
            :title="item.label"
            class="pbq-component absolute z-10 pbq-diagram-drag-chip flex items-center justify-center rounded border border-gray-300 opacity-45 select-none"
            :style="diagramDragItemStyle(item)"
          >
            <span
              class="font-mono leading-tight text-gray-600"
              :class="dragItemUsesChipDisplay(item) ? 'text-sm font-bold' : 'px-2 w-full text-left text-xs'"
            >{{ dragItemChipText(item) }}</span>
          </div>
        </template>

        <!-- Component boxes -->
        <template v-for="component in visibleComponents" :key="component.id">

          <!-- ── radio_group: render each button at its own pixel position ── -->
          <template v-if="component.type === 'radio_group'">
            <div
              v-for="btn in component.radio_buttons ?? []"
              :key="`${component.id}__${btn.value}`"
              class="pbq-component absolute"
              :style="radioButtonStyle(btn, component)"
              :class="isInputsDisabled ? 'cursor-default' : 'cursor-pointer'"
              @click="!isInputsDisabled && handleAnswerChange(component.id, 0, btn.value)"
            >
              <!-- Square checkbox style -->
              <template v-if="component.radio_style === 'square'">
                <div
                  class="w-full h-full border-2 flex items-center justify-center bg-white transition-colors"
                  :class="radioCircleClasses(component, btn.value)"
                >
                  <!-- Checkmark when selected -->
                  <svg
                    v-if="componentAnswers(component.id)[0] === btn.value"
                    class="w-full h-full pointer-events-none"
                    viewBox="0 0 20 20"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      fill-rule="evenodd" clip-rule="evenodd"
                      d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                      :fill="radioCheckmarkColor(component, btn.value)"
                    />
                  </svg>
                </div>
              </template>

              <!-- Circle radio style (default) -->
              <template v-else>
                <div
                  class="w-full h-full rounded-full border-2 flex items-center justify-center bg-white transition-colors"
                  :class="radioCircleClasses(component, btn.value)"
                >
                  <!-- Filled dot when selected -->
                  <div
                    v-if="componentAnswers(component.id)[0] === btn.value"
                    class="rounded-full"
                    :class="radioInnerClasses(component, btn.value)"
                    style="width: 45%; height: 45%"
                  />
                </div>
              </template>
            </div>
          </template>

          <!-- ── drag_target: one zone, or one box with stacked sequence slots ── -->
          <template v-else-if="component.type === 'drag_target'">
            <div
              class="pbq-component absolute flex flex-col overflow-hidden"
              :class="dragTargetSlotCount(component) > 1 ? 'rounded-md ring-2 ring-amber-400' : ''"
              :style="componentStyle(component)"
            >
              <!-- Single slot (legacy) -->
              <template v-if="dragTargetSlotCount(component) <= 1">
                <div
                  class="w-full h-full min-h-[2.25rem] flex items-center justify-center transition-colors rounded"
                  :class="dragTargetSingleSlotDragOverClasses(component.id)"
                  @dragover.prevent="dragOverTarget = component.id"
                  @dragleave="dragOverTarget = null"
                  @drop.prevent="handleDrop(component.id, 0)"
                >
                  <template v-if="getPlacedDragItemAt(component.id, 0)">
                    <div
                      class="pbq-slot-drag-chip flex items-center justify-center font-bold text-white select-none transition-colors shadow-sm border border-black/10"
                      :class="[
                        dragItemChipSizeClass(getPlacedDragItemAt(component.id, 0)!),
                        dragItemChipClasses(component, 0),
                      ]"
                      :draggable="!isInputsDisabled"
                      @dragstart.stop="handleDragStart(getPlacedDragItemAt(component.id, 0)!.id, component.id, $event, 0)"
                      @dragend.stop="handleDragEnd"
                    >
                      <span
                        class="text-center leading-none"
                        :class="dragItemChipTextLineClass(getPlacedDragItemAt(component.id, 0)!)"
                      >{{ dragItemChipText(getPlacedDragItemAt(component.id, 0)!) }}</span>
                    </div>
                  </template>
                  <template v-else-if="dragTargetEmptyIsQuestionMark">
                    <div
                      class="pointer-events-none select-none inline-flex items-center justify-center w-10 h-10 rounded border-2 border-amber-500/90 bg-amber-100 text-amber-700 text-lg font-bold leading-none shadow-sm"
                      aria-hidden="true"
                    >?</div>
                  </template>
                  <div
                    v-else
                    class="w-full h-full border-2 rounded flex items-center justify-center transition-colors"
                    :class="dragTargetBorderClasses(component.id)"
                  >
                    <span class="text-[10px] text-gray-400 pointer-events-none select-none">Drop here</span>
                  </div>
                </div>
              </template>

              <!-- Multiple commands: single drop zone (vuedraggable), same pattern as quiz-types/Type3.vue -->
              <template v-else>
                <div class="relative w-full h-full min-h-[120px] p-2 overflow-y-auto">
                  <Draggable
                    :model-value="type3PartitionSeq(component.id)"
                    item-key="id"
                    class="min-h-[100px]"
                    :group="{ name: type3DragGroupName, pull: true, put: true }"
                    :disabled="isInputsDisabled"
                    :move="(e: any) => type3DragMove(e, component)"
                    @update:model-value="(v) => onType3SeqUpdate(component, v as PBQDragItem[])"
                  >
                    <template #item="{ element, index }">
                      <div
                        class="pbq-type3-seq-chip mb-2 w-full min-h-[52px] flex items-center text-xs font-bold rounded-lg px-3 py-3 border select-none font-mono leading-snug"
                        :class="type3SequenceChipVisual(component, index)"
                      >
                        {{ dragItemChipText(element) }}
                      </div>
                    </template>
                    <template #footer>
                      <div
                        v-if="type3PartitionSeq(component.id).length === 0"
                        class="absolute inset-0 flex items-center justify-center text-sm font-medium pointer-events-none text-amber-800/70 dark:text-amber-200/60 px-2 text-center"
                      >
                        Drag items here
                      </div>
                    </template>
                  </Draggable>
                </div>
              </template>
            </div>
          </template>

          <!-- ── checkbox_group: render each box at its own pixel position ── -->
          <template v-else-if="component.type === 'checkbox_group'">
            <div
              v-for="cb in component.checkboxes ?? []"
              :key="`${component.id}__${cb.id}`"
              class="pbq-component absolute"
              :style="checkboxItemStyle(cb, component)"
              :class="isInputsDisabled ? 'cursor-default' : 'cursor-pointer'"
              @click="!isInputsDisabled && handleCheckboxGroupChange(component.id, cb.id)"
            >
              <div
                class="w-full h-full border-2 rounded flex items-center justify-center transition-colors"
                :class="checkboxGroupItemClasses(component, cb.id)"
              >
                <svg
                  v-if="isCheckboxGroupItemSelected(component.id, cb.id)"
                  class="w-full h-full pointer-events-none"
                  viewBox="0 0 20 20"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    fill="#1e3a5f"
                  />
                </svg>
              </div>
            </div>
          </template>

          <!-- ── text_input: free-form write-in field ── -->
          <template v-else-if="component.type === 'text_input'">
            <div
              class="pbq-component absolute flex flex-col"
              :class="{ 'min-h-0': !componentShowsLabelAbove(component) }"
              :style="diagramBareWrapperStyle(component)"
            >
              <div
                v-if="componentShowsLabelAbove(component)"
                class="mb-1 flex-shrink-0 select-none text-xs font-semibold text-gray-700"
              >
                {{ component.label }}
              </div>
              <div
                class="flex w-full flex-col"
                :class="componentShowsLabelAbove(component) ? '' : 'min-h-0 flex-1'"
              >
                <!-- Review / submitted: read-only with correct/incorrect colouring -->
                <div
                  v-if="isSubmitted || isReviewMode"
                  class="flex w-full items-center justify-start rounded-none border border-gray-400 pl-2 pr-2 text-left text-sm font-mono transition-colors"
                  :class="[
                    textInputResultClasses(component),
                    componentShowsLabelAbove(component) ? 'min-h-0' : 'min-h-0 flex-1',
                  ]"
                  :style="componentShowsLabelAbove(component) ? textInputControlStyle(component) : undefined"
                >
                  {{ componentAnswers(component.id)[0] || '—' }}
                </div>

                <!-- Interactive: fixed height only on the field row — not the error line (avoids crushing the input). -->
                <template v-else>
                  <div
                    class="pbq-text-input-wrap flex w-full flex-col rounded-none"
                    :class="componentShowsLabelAbove(component) ? 'min-h-0 shrink-0' : 'min-h-0 flex-1'"
                    :style="componentShowsLabelAbove(component) ? textInputControlStyle(component) : undefined"
                  >
                    <input
                      type="text"
                      :value="componentAnswers(component.id)[0] ?? ''"
                      :disabled="isInputsDisabled"
                      class="pbq-diagram-text-input min-h-0 w-full rounded-none border bg-white pl-2 pr-2 text-left text-sm text-gray-900 transition-[border-color,box-shadow] focus:outline-none"
                      :class="[
                        textInputFormatErrors[component.id]
                          ? 'border-red-500 ring-1 ring-red-500/40'
                          : 'border-gray-400',
                        componentShowsLabelAbove(component) ? 'h-full' : 'min-h-0 flex-1',
                      ]"
                      autocomplete="off"
                      @focus="() => clearSingleTextInputFormatError(component.id)"
                      @input="(e) => handleAnswerChange(component.id, 0, (e.target as HTMLInputElement).value)"
                      @blur="() => syncTextInputFormatError(component.id)"
                    />
                  </div>
                  <p
                    v-if="textInputFormatErrors[component.id]"
                    class="mt-1 max-w-full pointer-events-none select-none text-[11px] leading-snug tracking-tight text-red-600"
                    role="alert"
                  >
                    {{ textInputFormatErrors[component.id] }}
                  </p>
                </template>
              </div>
            </div>
          </template>

          <!-- ── All other types (dropdown, checkbox) ── -->
          <div
            v-else
            class="pbq-component absolute"
            :style="diagramBareWrapperStyle(component)"
          >
            <PBQComponentBox
              :component="component"
              :mode="props.mode"
              :answers="componentAnswers(component.id)"
              :get-available-options="(slotIndex) => getAvailableOptions(component, slotIndex)"
              :is-disabled="isInputsDisabled"
              :show-results="isSubmitted || isReviewMode"
              :correct-answers="component.correct_answers"
              :is-theme-dark="isThemeDark"
              @answer-change="(slotIdx, val) => handleAnswerChange(component.id, slotIdx, val)"
            />
          </div>

        </template>

        <!-- Zoomable image hotspots -->
        <template v-for="zi in zoomableImages" :key="zi.id">

          <!-- ── Hotspot style: entire area is the interactive target ── -->
          <div
            v-if="zi.style === 'hotspot'"
            class="absolute z-10 cursor-pointer rounded transition-all duration-150 pointer-events-auto"
            :class="activeZoomId === zi.id
              ? 'ring-2 ring-blue-500 bg-blue-400/25 shadow-[0_0_0_3px_rgba(59,130,246,0.35)]'
              : 'hover:ring-2 hover:ring-blue-400/80 hover:bg-blue-300/15'"
            :style="zoomableStyle(zi)"
            :title="zi.label"
            role="button"
            tabindex="0"
            @click.stop="toggleZoom(zi.id)"
            @keydown.enter.prevent="toggleZoom(zi.id)"
            @keydown.space.prevent="toggleZoom(zi.id)"
          />

          <!-- ── Magnifier style: badge pinned to bottom-right (default) ── -->
          <div
            v-else
            class="absolute z-10 cursor-pointer group pointer-events-auto"
            :style="zoomableStyle(zi)"
            @click.stop="toggleZoom(zi.id)"
          >
            <div
              class="absolute bottom-1 right-1 w-7 h-7 rounded-full flex items-center justify-center shadow-md transition-all duration-150 border"
              :class="activeZoomId === zi.id
                ? 'bg-blue-600 border-blue-700 text-white'
                : 'bg-white/90 border-gray-300 text-gray-600 group-hover:bg-gray-50'"
            >
              <svg v-if="activeZoomId !== zi.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0zm-6-3v6m-3-3h6"/>
              </svg>
              <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </div>
          </div>

        </template>
      </div>

      <!-- ── Zoomable image / log modal ────────────────────────────────────── -->
      <Transition name="zoom-modal">
        <div
          v-if="activeZoomImage"
          class="absolute inset-0 z-50 flex items-center justify-center bg-black/50"
          @click.self="activeZoomId = null"
        >
          <div
            class="rounded-lg shadow-2xl overflow-hidden flex flex-col min-w-0"
            :class="zoomModalUsesDarkChrome || activeZoomImage.content?.type === 'terminal'
              ? 'bg-[#1e1e1e]'
              : 'bg-white'"
            :style="zoomModalShellStyle"
          >
            <!-- Modal header -->
            <div
              class="flex items-center justify-between px-4 py-2 border-b flex-shrink-0"
              :class="zoomModalHeaderBarClass"
            >
              <span class="text-sm font-semibold" :class="zoomModalTitleClass">
                {{ activeZoomImage.label }}
              </span>
              <button
                @click="activeZoomId = null"
                class="flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium border rounded transition-colors"
                :class="zoomModalUsesDarkChrome
                  ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                  : activeZoomImage.content?.type === 'firewall_rules' ||
                      activeZoomImage.content?.type === 'terminal'
                    ? 'border-white/40 text-white hover:bg-blue-700'
                    : 'border-gray-300 text-gray-700 hover:bg-gray-50'"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Close
              </button>
            </div>

            <!-- ── Log content (antivirus / system log) ── -->
            <div
              v-if="activeZoomImage.content?.type === 'log'"
              class="overflow-y-auto flex-1 px-4 py-3 font-mono text-xs leading-5"
              style="background: #1e1e1e; min-height: 320px; max-height: 520px"
            >
              <div
                v-for="(row, i) in (activeZoomImage.content as any).rows"
                :key="i"
                class="flex gap-3 py-0.5 hover:bg-white/5 rounded px-1"
              >
                <span class="text-gray-400 shrink-0 tabular-nums w-36">{{ row.timestamp }}</span>
                <span
                  class="shrink-0 w-10 font-bold"
                  :class="{
                    'text-gray-300': row.level === 'Info',
                    'text-yellow-400': row.level === 'Warn',
                    'text-red-400':    row.level === 'Error',
                  }"
                >{{ row.level }}</span>
                <span
                  :class="{
                    'text-gray-200': row.level === 'Info',
                    'text-yellow-200': row.level === 'Warn',
                    'text-red-300':    row.level === 'Error',
                  }"
                >{{ row.message }}</span>
              </div>
            </div>

            <!-- ── Table content (firewall log) ── -->
            <div
              v-else-if="activeZoomImage.content?.type === 'table'"
              class="overflow-auto flex-1"
              style="background: #1e1e1e; min-height: 320px; max-height: 520px"
            >
              <table class="w-full text-xs font-mono border-collapse">
                <thead class="sticky top-0">
                  <tr class="bg-[#2a2a2a]">
                    <th
                      v-for="col in (activeZoomImage.content as any).columns"
                      :key="col"
                      class="px-3 py-2 text-left text-gray-300 font-semibold border-b border-gray-700 whitespace-nowrap"
                    >
                      {{ col }}
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(row, i) in (activeZoomImage.content as any).rows"
                    :key="i"
                    class="border-b border-gray-800 hover:bg-white/5"
                  >
                    <td
                      v-for="(cell, j) in row"
                      :key="j"
                      class="px-3 py-1.5 whitespace-nowrap"
                      :class="j === 5
                        ? (cell === 'Permit' ? 'text-green-400' : 'text-red-400')
                        : j === 0 ? 'text-gray-400' : 'text-gray-200'"
                    >
                      {{ cell }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- ── Firewall rules editor (dropdown matrix) ─────────────────────── -->
            <div
              v-else-if="activeZoomImage.content?.type === 'firewall_rules'"
              class="flex flex-col flex-1 min-h-0 bg-slate-100 text-gray-900"
            >
              <div class="flex flex-1 min-h-0 overflow-hidden">
                <div
                  class="w-24 shrink-0 border-r border-slate-300 bg-white flex flex-col items-center justify-start pt-6 px-2"
                >
                  <svg
                    class="w-11 h-11 text-sky-500 mb-2"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      d="M18.42 9.06a6.5 6.5 0 00-12.44 1.8A4.5 4.5 0 006.5 19h11a4.5 4.5 0 00.92-8.94z"
                      opacity=".35"
                    />
                  </svg>
                  <span class="text-[11px] font-bold text-center text-gray-700 leading-tight">Internet</span>
                </div>
                <div class="flex-1 overflow-auto p-3 min-w-0">
                  <table class="w-full text-xs border border-slate-300 border-collapse bg-white rounded-sm shadow-sm">
                    <thead>
                      <tr class="bg-slate-200 text-gray-800">
                        <th class="text-left p-2 border-b border-slate-300 font-semibold">Rule Name</th>
                        <th
                          v-for="col in firewallModalColumns"
                          :key="col.key"
                          class="text-left p-2 border-b border-slate-300 font-semibold whitespace-nowrap"
                        >
                          {{ col.label }}
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="rule in firewallModalRules"
                        :key="rule.id"
                        class="border-b border-slate-200 hover:bg-slate-50/80"
                      >
                        <td class="p-2 font-medium text-gray-800 whitespace-nowrap">{{ rule.name }}</td>
                        <td
                          v-for="col in firewallModalColumns"
                          :key="col.key"
                          class="p-1 align-middle"
                        >
                          <template v-if="isSubmitted || isReviewMode">
                            <span
                              class="block w-full text-xs px-2 py-1.5 rounded border font-medium"
                              :class="isFirewallDropdownCorrect(firewallCellId(activeFirewallPrefix, rule.id, col.key))
                                ? 'border-green-500 bg-green-50 text-green-900'
                                : 'border-red-400 bg-red-50 text-red-900'"
                            >
                              {{ firewallSelectedLabel(rule.id, col.key) }}
                            </span>
                          </template>
                          <select
                            v-else
                            :value="componentAnswers(firewallCellId(activeFirewallPrefix, rule.id, col.key))[0] ?? ''"
                            :disabled="isInputsDisabled"
                            class="w-full max-w-[140px] text-xs border border-gray-400 rounded px-1.5 py-1 bg-white text-gray-900"
                            style="color-scheme: light"
                            @change="
                              handleAnswerChange(
                                firewallCellId(activeFirewallPrefix, rule.id, col.key),
                                0,
                                ($event.target as HTMLSelectElement).value,
                              )
                            "
                          >
                            <option value="">Select</option>
                            <option
                              v-for="opt in firewallColumnOptions(col.key)"
                              :key="opt.value"
                              :value="opt.value"
                            >
                              {{ opt.label }}
                            </option>
                          </select>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div
                class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 border-t border-slate-300 bg-slate-50 flex-shrink-0"
              >
                <button
                  type="button"
                  class="px-3 py-1.5 text-xs font-medium rounded-md border border-slate-400 bg-white text-gray-700 hover:bg-slate-100 disabled:opacity-40"
                  :disabled="isInputsDisabled"
                  @click="resetActiveFirewallModalAnswers"
                >
                  Reset Answer
                </button>
                <div class="flex gap-2">
                  <button
                    type="button"
                    class="px-4 py-1.5 text-xs font-semibold rounded-md bg-green-600 hover:bg-green-700 text-white"
                    @click="activeZoomId = null"
                  >
                    Save
                  </button>
                  <button
                    type="button"
                    class="px-4 py-1.5 text-xs font-medium rounded-md border border-slate-400 bg-white text-gray-700 hover:bg-slate-100"
                    @click="activeZoomId = null"
                  >
                    Close
                  </button>
                </div>
              </div>
            </div>

            <!-- ── Interactive terminal (Type7-style commands) ─────────────────── -->
            <div
              v-else-if="activeZoomImage.content?.type === 'terminal'"
              class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden"
            >
              <PBQTerminalModal
                :config="activeZoomImage.content"
                :disabled="isInputsDisabled"
                :model-value="terminalLogsByZoomId[activeZoomImage.id] ?? []"
                @update:model-value="(v) => setTerminalLog(activeZoomImage!.id, v)"
              />
            </div>

            <!-- ── Fallback: image ── -->
            <div v-else class="overflow-auto p-3 flex-1">
              <img :src="activeZoomImage.src" :alt="activeZoomImage.label" class="max-w-full h-auto block" draggable="false" />
            </div>
          </div>
        </div>
      </Transition>
    </div>

    <!-- ── Type3 available commands below diagram (vuedraggable, same group as drop zone) ── -->
    <div
      v-if="type3UseFooterBank"
      class="flex-shrink-0 px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900"
    >
      <p
        class="text-xs font-semibold uppercase tracking-wide mb-2 text-gray-600 dark:text-gray-400"
      >
        Commands
      </p>
      <Draggable
        :model-value="type3PartitionAvail"
        item-key="id"
        class="flex flex-wrap gap-2 min-h-[56px] content-start"
        :group="{ name: type3DragGroupName, pull: true, put: true }"
        :disabled="isInputsDisabled"
        :move="onType3BankMove"
        @update:model-value="onType3BankAvailUpdate"
      >
        <template #item="{ element }">
          <div
            class="pbq-type3-avail-chip w-full sm:w-[calc(50%-0.25rem)] lg:w-[calc(33.333%-0.34rem)] max-w-full min-h-[52px] flex items-center text-xs font-semibold rounded-lg px-3 py-3 cursor-move border shadow-sm font-mono leading-snug"
            :class="isThemeDark
              ? 'bg-gray-700 border-gray-500 text-gray-100'
              : 'bg-gray-100 border-gray-400 text-gray-900'"
          >
            {{ dragItemChipText(element) }}
          </div>
        </template>
        <template #footer>
          <p
            v-if="type3PartitionAvail.length === 0"
            class="w-full text-[11px] text-center text-gray-500 dark:text-gray-400 py-2 pointer-events-none"
          >
            All commands placed — drag back from SSH Client to reorder.
          </p>
        </template>
      </Draggable>
    </div>

    <!-- ── Drag Items Bank (native HTML5 — not used for Type3 multi-slot; see footer vuedraggable above) ── -->
    <div
      v-if="showDragFooter"
      class="flex-shrink-0 flex flex-wrap items-center justify-center gap-2 px-4 py-3 border-t border-gray-200 bg-white"
      @dragover.prevent
      @drop.prevent="handleDropOnBank"
    >
      <template v-for="item in footerDragItems" :key="item.id">
        <!-- Available chip: draggable -->
        <div
          v-if="!bankDepletedDragItemIds.has(item.id)"
          draggable="true"
          :title="item.label"
          class="pbq-native-drag-chip select-none transition-colors font-bold text-white bg-teal-600 cursor-grab active:cursor-grabbing hover:bg-teal-700"
          :class="dragItemUsesChipDisplay(item)
            ? 'inline-flex items-center justify-center w-9 h-9 min-w-[2.25rem] rounded-md text-sm shadow-sm border border-black/10'
            : 'px-5 py-2 rounded text-sm'"
          @dragstart="handleDragStart(item.id, null, $event)"
          @dragend="handleDragEnd"
        >
          {{ dragItemChipText(item) }}
        </div>

        <!-- Placed chip: shown grayed-out (indicates it's been used) -->
        <div
          v-else-if="!dragBankInfinite"
          :title="item.label"
          class="pbq-native-drag-chip select-none cursor-default font-bold text-gray-400 bg-gray-100"
          :class="dragItemUsesChipDisplay(item)
            ? 'inline-flex items-center justify-center w-9 h-9 min-w-[2.25rem] rounded-md text-sm border border-gray-200'
            : 'px-5 py-2 rounded text-sm'"
        >
          {{ dragItemChipText(item) }}
        </div>
      </template>
    </div>

    <!-- ── Step Navigation Footer ─────────────────────────────────────────── -->
    <div
      v-if="hasSteps && !isSubmitted && !isReviewMode"
      class="flex-shrink-0 flex items-center justify-between px-4 py-3 border-t bg-white/80 dark:bg-gray-900/80 border-gray-200 dark:border-gray-700"
    >
      <button
        :disabled="!canGoPrev"
        @click="handlePrev"
        class="flex items-center gap-1.5 px-4 py-2 text-sm font-medium rounded-lg transition-colors disabled:opacity-30 disabled:cursor-not-allowed bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Previous
      </button>

      <span class="text-xs text-gray-400 dark:text-gray-500">
        Step {{ currentStep + 1 }} of {{ pbq.steps?.length ?? 1 }}
      </span>

      <button
        v-if="!isLastStep"
        :disabled="!canGoNext"
        @click="handleNext"
        class="flex items-center gap-1.5 px-4 py-2 text-sm font-medium rounded-lg transition-colors disabled:opacity-30 disabled:cursor-not-allowed bg-blue-600 hover:bg-blue-700 text-white"
      >
        Next
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>

      <button
        v-else
        :disabled="isSubmitting || !canSubmit"
        @click="handleSubmit"
        class="px-4 py-2 text-sm font-semibold rounded-lg bg-green-600 hover:bg-green-700 text-white transition-colors disabled:opacity-30"
      >
        Submit All
      </button>
    </div>

    <!-- ── Scenario Footer ───────────────────────────────────────────────── -->
    <div
      v-if="pbq.scenario && !isSubmitted"
      class="flex-shrink-0 flex items-center justify-between px-4 py-2 border-t bg-white border-gray-200"
    >
      <button
        @click="showScenario = !showScenario"
        class="flex items-center gap-2 px-3 py-1.5 text-xs font-medium rounded border transition-colors"
        :class="showScenario
          ? 'bg-blue-50 border-blue-300 text-blue-700'
          : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        {{ pbq.scenario.title ?? 'Scenario' }}
      </button>

      <div class="flex items-center gap-2">
        <button
          v-if="canReset"
          @click="handleReset"
          class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Reset
        </button>

        <button
          v-if="!isReviewMode && !isPreviewMode"
          :disabled="isSubmitting || !canSubmit"
          @click="handleSubmit"
          class="flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold rounded border transition-all disabled:opacity-40 disabled:cursor-not-allowed"
          :class="canSubmit
            ? 'bg-white border-gray-400 text-gray-700 hover:bg-gray-50'
            : 'bg-white border-gray-200 text-gray-400'"
        >
          <span v-if="isSubmitting" class="flex items-center gap-1.5">
            <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
            </svg>
            Grading…
          </span>
          <template v-else>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Finish
          </template>
        </button>
      </div>
    </div>

    <!-- ── Results Panel ──────────────────────────────────────────────────── -->
    <Transition name="slide-up">
      <div
        v-if="(isSubmitted || isReviewMode) && results"
        class="flex-shrink-0 border-t bg-white/95 dark:bg-gray-900/95 border-gray-200 dark:border-gray-700"
      >
        <div class="px-4 py-3">
          <div class="flex items-center justify-between mb-3">
            <div>
              <h3 class="text-sm font-bold text-gray-900 dark:text-white">Results</h3>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ scorableResultMessage }}</p>
            </div>
            <div class="text-right">
              <div class="text-2xl font-bold" :class="scoreClasses">{{ scorableResultSummary.score }}%</div>
              <div class="text-xs text-gray-400 dark:text-gray-500">
                {{ scorableResultSummary.correct }} correct · {{ scorableResultSummary.incorrect }} incorrect
                <template v-if="results.time_taken"> · {{ formatTimeTaken(results.time_taken) }}</template>
              </div>
            </div>
          </div>

          <!-- Breakdown table -->
          <div class="max-h-44 overflow-y-auto rounded-lg border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">
            <div
              v-for="detail in scorableBreakdown"
              :key="detail.component_id"
              class="flex items-start justify-between gap-3 px-3 py-2 hover:bg-gray-50 dark:hover:bg-gray-800/50"
            >
              <div class="min-w-0">
                <p class="text-xs font-medium text-gray-800 dark:text-gray-200 truncate">
                  {{ detail.component_label }}
                </p>
                <p v-if="!detail.is_correct && !detail.is_skipped && !detail.is_not_scored && detail.correct_answers.length" class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                  Expected: {{ detail.correct_answers.join(', ') }}
                </p>
                <p v-if="detail.justification" class="text-xs text-blue-500 dark:text-blue-400 mt-0.5 italic">
                  {{ detail.justification }}
                </p>
              </div>
              <span
                class="flex-shrink-0 text-xs font-semibold px-1.5 py-0.5 rounded"
                :class="detailBadgeClasses(detail)"
              >
                {{ detail.is_not_scored ? 'Not scored' : detail.is_skipped ? 'Skipped' : detail.is_correct ? 'Correct' : detail.score > 0 ? 'Partial' : 'Incorrect' }}
              </span>
            </div>
          </div>

          <!-- Try again (practice only) -->
          <button
            v-if="isPracticeMode && isSubmitted"
            @click="handleReset"
            class="w-full mt-3 px-4 py-2 text-sm font-medium rounded-lg bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 transition-colors"
          >
            Try Again
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import DOMPurify from 'dompurify';
import { ref, reactive, computed, watch, onMounted, nextTick } from 'vue';
import axios, { isAxiosError } from 'axios';
import Draggable from 'vuedraggable';
import PBQComponentBox from './PBQComponentBox.vue';
import PBQTerminalModal from './PBQTerminalModal.vue';
import { usePBQSession } from '@/composables/usePBQSession';
import { usePBQTimer } from '@/composables/usePBQTimer';
import { validatePbqTextInput, type PbqInputValidationRule } from '@/utils/pbqInputValidation';
import type {
  PBQ,
  PBQComponent,
  PBQComponentDetail,
  PBQOption,
  PBQMode,
  PBQDetailedResult,
  PBQZoomableImage,
  PBQFirewallRulesContent,
  PBQRadioButton,
  PBQDragItem,
  PBQCheckboxItem,
  PBQTerminalLogEntry,
} from '@/types/pbq';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
  /** Full PBQ JSON — parent is responsible for fetching */
  pbq: PBQ;
  mode?: PBQMode;
  /** Existing session ID to resume; null starts a fresh session */
  sessionId?: string | null;
  /** Exam countdown in seconds; null disables the timer */
  timeLimit?: number | null;
  /** Pre-filled answers displayed in review mode */
  savedAnswers?: Record<string, string[]>;
  isThemeDark?: boolean;
}

interface Emits {
  (e: 'submit-success', result: PBQDetailedResult, sessionId: string): void;
  (e: 'submit-error', error: string): void;
  (e: 'session-started', sessionId: string): void;
  (e: 'step-changed', step: number): void;
}

const props = withDefaults(defineProps<Props>(), {
  mode: 'practice',
  sessionId: null,
  timeLimit: null,
  savedAnswers: () => ({}),
  isThemeDark: false,
});

const emit = defineEmits<Emits>();

// ── Composables ───────────────────────────────────────────────────────────────

const session = usePBQSession();
const timer = usePBQTimer(props.timeLimit ?? 0, () => handleAutoSubmit());

// ── Scenario panel ────────────────────────────────────────────────────────────

/** Scenario panel starts open whenever the PBQ defines `scenario` (see watch on pbq.id). */
const showScenario = ref(true);

// ── Zoomable images ───────────────────────────────────────────────────────────

const activeZoomId = ref<string | null>(null);
const zoomableImages = computed<PBQZoomableImage[]>(() => props.pbq.zoomable_images ?? []);
const activeZoomImage = computed(() =>
  zoomableImages.value.find((z) => z.id === activeZoomId.value) ?? null,
);

const zoomModalUsesDarkChrome = computed(() => {
  const t = activeZoomImage.value?.content?.type;
  return t === 'log' || t === 'table';
});

const zoomModalMinWidth = computed(() => {
  const t = activeZoomImage.value?.content?.type;
  if (t === 'firewall_rules') return '760px';
  if (t === 'terminal') return 'min(720px, 92vw)';
  return '520px';
});

/** Terminal: fixed width bucket so long output wraps instead of stretching the dialog. */
const zoomModalShellStyle = computed((): Record<string, string> => {
  const t = activeZoomImage.value?.content?.type;
  const maxH = '85%';
  if (t === 'terminal') {
    const w = 'min(720px, 92vw)';
    return {
      width: w,
      maxWidth: w,
      minWidth: w,
      maxHeight: maxH,
      overflow: 'hidden',
    };
  }
  return {
    minWidth: zoomModalMinWidth.value,
    maxWidth: '92%',
    maxHeight: maxH,
  };
});

const zoomModalHeaderBarClass = computed(() => {
  if (zoomModalUsesDarkChrome.value) return 'border-gray-700 bg-[#2a2a2a]';
  if (activeZoomImage.value?.content?.type === 'firewall_rules') return 'border-blue-800 bg-blue-600';
  if (activeZoomImage.value?.content?.type === 'terminal') return 'border-blue-800 bg-blue-600';
  return 'border-gray-200 bg-white';
});

const zoomModalTitleClass = computed(() => {
  if (
    zoomModalUsesDarkChrome.value ||
    activeZoomImage.value?.content?.type === 'firewall_rules' ||
    activeZoomImage.value?.content?.type === 'terminal'
  ) {
    return 'text-white';
  }
  return 'text-gray-800';
});

/** Persists terminal scrollback per zoom hotspot while the PBQ is mounted. */
const terminalLogsByZoomId = reactive<Record<string, PBQTerminalLogEntry[]>>({});

function setTerminalLog(zoomId: string, entries: PBQTerminalLogEntry[]) {
  terminalLogsByZoomId[zoomId] = entries;
}

function clearTerminalLogs() {
  for (const k of Object.keys(terminalLogsByZoomId)) {
    delete terminalLogsByZoomId[k];
  }
}

const firewallModalContent = computed((): PBQFirewallRulesContent | null => {
  const c = activeZoomImage.value?.content;
  return c?.type === 'firewall_rules' ? c : null;
});

const firewallModalRules = computed(() => firewallModalContent.value?.rules ?? []);
const firewallModalColumns = computed(() => firewallModalContent.value?.columns ?? []);
const activeFirewallPrefix = computed(() => firewallModalContent.value?.component_id_prefix ?? '');

const firewallCellId = (prefix: string, ruleId: string, colKey: string) =>
  `${prefix}${ruleId}_${colKey}`;

const firewallColumnOptions = (colKey: string): PBQOption[] => {
  const fr = firewallModalContent.value;
  if (!fr) return [];
  const poolName = fr.column_option_groups[colKey];
  const pools = props.pbq.metadata?.option_groups ?? {};
  return poolName ? pools[poolName] ?? [] : [];
};

const resetActiveFirewallModalAnswers = () => {
  const fr = firewallModalContent.value;
  if (!fr) return;
  const prefix = fr.component_id_prefix;
  const m = new Map(answers.value);
  for (const c of props.pbq.components) {
    if (c.id.startsWith(prefix)) {
      m.set(c.id, ['']);
    }
  }
  answers.value = new Map(m);
};

const toggleZoom = (id: string) => {
  activeZoomId.value = activeZoomId.value === id ? null : id;
};

const zoomableStyle = (zi: PBQZoomableImage) => {
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  return {
    left: pos(zi.position.x),
    top: pos(zi.position.y),
    width: pos(zi.size.width),
    height: pos(zi.size.height),
  };
};

// ── Core state ────────────────────────────────────────────────────────────────

const answers = ref<Map<string, string[]>>(new Map());
const currentStep = ref(0);
const isSubmitted = ref(false);
const isSubmitting = ref(false);
const results = ref<PBQDetailedResult | null>(null);
const error = ref<string | null>(null);
/** Per-component messages for `text_input` + `input_validation` (diagram fields). */
const textInputFormatErrors = reactive<Record<string, string>>({});
const lastAction = ref<(() => Promise<void>) | null>(null);
const activeSessionId = ref<string | null>(props.sessionId ?? null);
const startedAt = ref<Date>(new Date());

// ── Mode flags ────────────────────────────────────────────────────────────────

const isPracticeMode = computed(() => props.mode === 'practice');
const isExamMode = computed(() => props.mode === 'exam');
const isReviewMode = computed(() => props.mode === 'review');
const isPreviewMode = computed(() => props.mode === 'preview');
const isThemeDark = computed(() => props.isThemeDark);

const isInputsDisabled = computed(
  () => isSubmitted.value || isSubmitting.value || isReviewMode.value || isPreviewMode.value,
);

// ── Steps ─────────────────────────────────────────────────────────────────────

const hasSteps = computed(() => (props.pbq.steps?.length ?? 0) > 1);

const isLastStep = computed(
  () => !hasSteps.value || currentStep.value === (props.pbq.steps!.length - 1),
);

const canGoPrev = computed(() => currentStep.value > 0);

const canGoNext = computed(() => {
  if (!hasSteps.value) return false;
  return isCurrentStepComplete.value;
});

const isCurrentStepComplete = computed(() => isStepComplete(currentStep.value));

const visibleComponents = computed((): PBQComponent[] => {
  const base = !hasSteps.value
    ? props.pbq.components
    : props.pbq.components.filter((c) =>
        props.pbq.steps![currentStep.value].component_ids.includes(c.id),
      );
  return base.filter((c) => !c.hide_on_diagram);
});

const currentInstructions = computed(() => {
  const raw = hasSteps.value
    ? (props.pbq.steps![currentStep.value].instructions || props.pbq.instructions)
    : props.pbq.instructions;
  return DOMPurify.sanitize(raw ?? '');
});

const isComponentScorable = (c: PBQComponent): boolean => c.scorable !== false;

const isStepComplete = (stepIndex: number): boolean => {
  if (!hasSteps.value) {
    return totalSlots.value > 0 && completedSlots.value === totalSlots.value;
  }
  const step = props.pbq.steps![stepIndex];
  return step.component_ids.every((compId) => {
    const component = props.pbq.components.find((c) => c.id === compId);
    if (!component) return true;
    if (!isComponentScorable(component)) return true;
    const ans = answers.value.get(compId) ?? [];
    return ans.filter(Boolean).length >= (typeof component.slots === 'number' ? component.slots : 1);
  });
};

// ── Progress ──────────────────────────────────────────────────────────────────
// radio_group is a single component with slots: 1, so these stay simple.
// Submit / progress count ALL interactive components so min_answers can mean
// "any N components" (e.g. PBQ1). PBQComponent.scorable only affects grading.

const totalSlots = computed(() =>
  props.pbq.components.reduce((sum, c) => sum + (typeof c.slots === 'number' ? c.slots : 1), 0),
);

const completedSlots = computed(() =>
  visibleComponents.value.reduce((sum, c) => {
    if (c.type === 'checkbox_group') {
      // Complete when ≥1 box is ticked (it counts as one logical slot)
      return sum + ((answers.value.get(c.id)?.length ?? 0) > 0 ? 1 : 0);
    }
    return sum + (answers.value.get(c.id)?.filter(Boolean).length ?? 0);
  }, 0),
);

/** Effective slot target shown in the progress bar and used for canSubmit. */
const requiredSlots = computed(() => {
  const cap = totalSlots.value;
  const min = props.pbq.constraints?.min_answers;
  if (min === undefined) return cap;
  return cap > 0 ? Math.min(min, cap) : min;
});

const progressPercentage = computed(() =>
  requiredSlots.value > 0
    ? Math.min((completedSlots.value / requiredSlots.value) * 100, 100)
    : 0,
);

const canSubmit = computed(() => {
  if (props.pbq.constraints?.allow_partial_submission) return completedSlots.value > 0;
  return completedSlots.value >= requiredSlots.value;
});

const canReset = computed(() => isPracticeMode.value && !isSubmitting.value);

// ── Layout ────────────────────────────────────────────────────────────────────

/**
 * Two coordinate modes controlled by background_containers.use_percentage:
 *
 *   true  — values are plain percentages (e.g. 39 → "39%").
 *            Container auto-sizes; image scales to fill available width.
 *
 *   false — values are raw pixels relative to the image's natural dimensions.
 *            The container is locked to the image's naturalWidth × naturalHeight
 *            (read from the DOM after load) so no hardcoded dimensions are
 *            needed in the JSON — the image itself is the source of truth.
 */
const usingPixels = computed(() => !props.pbq.background_containers?.use_percentage);

// Populated once the background image fires its load event.
const imageNaturalSize = ref({ width: 0, height: 0 });

const handleImageLoad = (e: Event) => {
  const img = e.target as HTMLImageElement;
  imageNaturalSize.value = { width: img.naturalWidth, height: img.naturalHeight };
};

const containerStyle = computed(() => {
  if (usingPixels.value) {
    const { width, height } = imageNaturalSize.value;
    // While the image hasn't loaded yet, let the layout be auto so there's no flash.
    if (width > 0 && height > 0) {
      return { width: `${width}px`, height: `${height}px` };
    }
    return { width: 'auto', height: 'auto' };
  }
  return { width: 'auto', height: 'auto' };
});

const componentStyle = (component: PBQComponent) => {
  // Slot-array format: each slot carries its own x_percent/y_percent
  if (component.slots && Array.isArray(component.slots) && component.slots.length > 0) {
    const firstSlot = component.slots[0];
    return {
      left: `${firstSlot.x_percent}%`,
      top: `${firstSlot.y_percent}%`,
      width: 'auto',
      height: 'auto',
    };
  }

  // Legacy position + size format.
  // Pixel mode  → emit "Npx"  (direct, no conversion).
  // Percent mode → emit "N%".
  // size.height === 0 means let the component box auto-size vertically.
  const u = usingPixels.value;
  const pos = (v: number) => u ? `${v}px` : `${v}%`;
  return {
    left:  pos(component.position?.x ?? 0),
    top:   pos(component.position?.y ?? 0),
    width: pos(component.size?.width  ?? 0),
    ...(( component.size?.height ?? 0) > 0 ? { height: pos(component.size!.height) } : {}),
  };
};

/** Same predicate as PBQComponentBox `isLabelAbove`. */
const componentShowsLabelAbove = (component: PBQComponent): boolean =>
  !!component.label_above && !!(component.label?.trim());

/**
 * For bare `label_above` controls, JSON `size.height` is the field only (select/input),
 * not the label — same as PBQComponentBox `bareSelectStyle` on the `<select>`.
 * The positioned wrapper omits `height` so the label stacks above without shrinking the control.
 */
const diagramBareWrapperStyle = (component: PBQComponent): Record<string, string> => {
  const style = componentStyle(component);
  if (!componentShowsLabelAbove(component)) {
    return style;
  }
  const rest = { ...(style as Record<string, string>) };
  delete rest.height;
  return rest;
};

/** Inline height/padding for diagram `text_input` when `label_above` (mirrors `bareSelectStyle`). */
const textInputControlStyle = (component: PBQComponent): Record<string, string> => {
  const h = component.size?.height ?? 0;
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  if (h > 0) {
    return { height: pos(h) };
  }
  return {
    paddingTop: '0.25rem',
    paddingBottom: '0.25rem',
  };
};

// ── Drag-and-drop state ───────────────────────────────────────────────────────

const dragItems = computed<PBQDragItem[]>(() => props.pbq.drag_items ?? []);

const dragTargetEmptyIsQuestionMark = computed(
  () => props.pbq.metadata?.drag_target_empty_style === 'question_mark',
);

function dragItemChipText(item: PBQDragItem): string {
  const d = item.chip_display?.trim();
  return d && d.length > 0 ? d : item.label;
}

function dragItemUsesChipDisplay(item: PBQDragItem): boolean {
  return (item.chip_display?.trim() ?? '').length > 0;
}

function dragItemChipSizeClass(item: PBQDragItem): string {
  return dragItemUsesChipDisplay(item)
    ? 'w-9 h-9 min-w-[2.25rem] shrink-0 rounded-md text-sm'
    : 'w-full h-full min-h-[2.25rem] rounded px-1 py-0.5 text-xs';
}

function dragItemChipTextLineClass(item: PBQDragItem): string {
  return dragItemUsesChipDisplay(item) ? '' : 'leading-tight break-words';
}

function dragTargetSingleSlotDragOverClasses(componentId: string): string {
  return dragOverTarget.value === componentId && !isInputsDisabled.value
    ? 'ring-2 ring-blue-400 ring-inset bg-blue-50/30'
    : '';
}

const pbqCustomCss = computed(() => props.pbq.metadata?.custom_css?.trim() ?? '');

/** First visible multi-slot drag_target — vuedraggable Type3-style bank + single drop list */
const primaryMultiSlotDragTarget = computed(
  () =>
    visibleComponents.value.find(
      (c) => c.type === 'drag_target' && typeof c.slots === 'number' && c.slots > 1,
    ) ?? null,
);

const diagramDragItems = computed(() => {
  if (primaryMultiSlotDragTarget.value) return [];
  return dragItems.value.filter((i) => i.position);
});

/** Footer lists only chips without on-diagram coordinates (see diagramDragItems) */
const footerDragItems = computed(() => dragItems.value.filter((i) => !i.position));

/** Type3 bank below diagram when requested or when no on-canvas bounds resolve */
const type3UseFooterBank = computed(() => {
  if (!primaryMultiSlotDragTarget.value) return false;
  if (props.pbq.metadata?.drag_bank_in_footer === true) return true;
  return !type3DragBankOuterStyle.value;
});

const type3UseOverlayBank = computed(
  () =>
    !!primaryMultiSlotDragTarget.value &&
    !!type3DragBankOuterStyle.value &&
    !type3UseFooterBank.value,
);

const showDragFooter = computed(
  () => footerDragItems.value.length > 0 && !type3UseFooterBank.value,
);

const diagramDragItemStyle = (item: PBQDragItem): Record<string, string> => {
  if (!item.position) return {};
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  const w = item.size?.width ?? 420;
  const h = item.size?.height ?? 44;
  return {
    left: pos(item.position.x),
    top: pos(item.position.y),
    width: pos(w),
    height: pos(h),
  };
};

const dragTargetSlotCount = (c: PBQComponent): number =>
  typeof c.slots === 'number' && c.slots > 1 ? c.slots : 1;

type DragPartition = { avail: PBQDragItem[]; seq: PBQDragItem[] };

const dragPartitions = ref<Record<string, DragPartition>>({});

const type3DragGroupName = computed(() => {
  const c = primaryMultiSlotDragTarget.value;
  return c ? `pbq-seq-${props.pbq.id}-${c.id}` : 'pbq-seq-none';
});

const type3PartitionAvail = computed(
  () => dragPartitions.value[primaryMultiSlotDragTarget.value?.id ?? '']?.avail ?? [],
);

function type3PartitionSeq(componentId: string): PBQDragItem[] {
  return dragPartitions.value[componentId]?.seq ?? [];
}

function resolveType3DragBankBounds(): { x: number; y: number; width: number; height: number } | null {
  const b = props.pbq.metadata?.drag_bank_bounds;
  if (b && typeof b.x === 'number' && typeof b.width === 'number') {
    return {
      x: b.x,
      y: b.y,
      width: b.width,
      height: typeof b.height === 'number' ? b.height : 0,
    };
  }
  const withPos = dragItems.value.filter((i) => i.position);
  if (withPos.length === 0) return null;
  let minX = Infinity;
  let minY = Infinity;
  let maxX = -Infinity;
  let maxY = -Infinity;
  for (const i of withPos) {
    const x = i.position!.x;
    const y = i.position!.y;
    const w = i.size?.width ?? 120;
    const h = i.size?.height ?? 40;
    minX = Math.min(minX, x);
    minY = Math.min(minY, y);
    maxX = Math.max(maxX, x + w);
    maxY = Math.max(maxY, y + h);
  }
  return { x: minX, y: minY, width: maxX - minX, height: maxY - minY };
}

const type3DragBankOuterStyle = computed((): Record<string, string> | null => {
  if (!primaryMultiSlotDragTarget.value) return null;
  const b = resolveType3DragBankBounds();
  if (!b || b.width <= 0) return null;
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  const style: Record<string, string> = {
    position: 'absolute',
    left: pos(b.x),
    top: pos(b.y),
    width: pos(b.width),
  };
  if (b.height > 0) {
    style.height = pos(b.height);
  } else {
    style.minHeight = pos(200);
  }
  return style;
});

function rebuildDragPartitions() {
  const next: Record<string, DragPartition> = {};
  for (const c of props.pbq.components) {
    if (c.type !== 'drag_target' || !(typeof c.slots === 'number' && c.slots > 1)) continue;
    const raw = answers.value.get(c.id) ?? [];
    const ids = raw.filter((x): x is string => typeof x === 'string' && x !== '');
    let seq = ids
      .map((id) => dragItems.value.find((d) => d.id === id))
      .filter((x): x is PBQDragItem => !!x);
    const max = c.slots ?? seq.length;
    seq = seq.slice(0, max);
    const seqIds = new Set(seq.map((i) => i.id));
    next[c.id] = {
      seq,
      avail: dragItems.value.filter((i) => !seqIds.has(i.id)),
    };
  }
  dragPartitions.value = next;
}

function flushType3Answers(c: PBQComponent) {
  const p = dragPartitions.value[c.id];
  if (!p) return;
  const n = typeof c.slots === 'number' ? c.slots : p.seq.length;
  const arr: string[] = Array.from({ length: n }, (_, i) => p.seq[i]?.id ?? '');
  answers.value.set(c.id, arr);
  answers.value = new Map(answers.value);
  if (activeSessionId.value) {
    session.scheduleAutoSave(
      activeSessionId.value,
      answers.value,
      currentStep.value,
      timer.remaining.value > 0 ? timer.remaining.value : undefined,
    );
  }
}

function onType3SeqUpdate(c: PBQComponent, nextSeq: PBQDragItem[]) {
  const max = typeof c.slots === 'number' ? c.slots : 99;
  const seq = nextSeq.slice(0, max);
  const seqIds = new Set(seq.map((i) => i.id));
  dragPartitions.value = {
    ...dragPartitions.value,
    [c.id]: {
      seq,
      avail: dragItems.value.filter((i) => !seqIds.has(i.id)),
    },
  };
  flushType3Answers(c);
}

function onType3AvailUpdate(c: PBQComponent, nextAvail: PBQDragItem[]) {
  const availIds = new Set(nextAvail.map((i) => i.id));
  let seq = dragItems.value.filter((i) => !availIds.has(i.id));
  const max = typeof c.slots === 'number' ? c.slots : 99;
  seq = seq.slice(0, max);
  const seqIds = new Set(seq.map((i) => i.id));
  dragPartitions.value = {
    ...dragPartitions.value,
    [c.id]: {
      seq,
      avail: dragItems.value.filter((i) => !seqIds.has(i.id)),
    },
  };
  flushType3Answers(c);
}

function onType3BankMove(evt: {
  draggedContext: { list: unknown };
  relatedContext: { list: unknown };
}): boolean {
  const c = primaryMultiSlotDragTarget.value;
  return c ? type3DragMove(evt, c) : false;
}

function onType3BankAvailUpdate(v: PBQDragItem[]) {
  const c = primaryMultiSlotDragTarget.value;
  if (c) onType3AvailUpdate(c, v);
}

function type3DragMove(
  evt: { draggedContext: { list: unknown }; relatedContext: { list: unknown } },
  c: PBQComponent,
): boolean {
  const max = typeof c.slots === 'number' ? c.slots : 99;
  const { draggedContext, relatedContext } = evt;
  if (draggedContext.list === relatedContext.list) return true;
  const dest = relatedContext.list as PBQDragItem[];
  const srcSeq = dragPartitions.value[c.id]?.seq ?? [];
  if (dest === srcSeq && srcSeq.length >= max) return false;
  return true;
}

function type3SequenceChipVisual(c: PBQComponent, index: number): string {
  if (isSubmitted.value || isReviewMode.value) {
    const exp = c.correct_answers?.[index];
    const got = type3PartitionSeq(c.id)[index]?.id;
    if (exp === undefined) {
      return 'bg-slate-600 text-white border-slate-500';
    }
    const ok = exp === got;
    return ok
      ? 'bg-green-600 text-white border-green-700'
      : 'bg-red-500 text-white border-red-700';
  }
  return isThemeDark.value
    ? 'bg-blue-900/50 text-white border-blue-500'
    : 'bg-blue-50 text-gray-900 border-blue-500';
}

/** Item id currently being dragged (null when not dragging) */
const draggingItem = ref<string | null>(null);
/** Component id the drag originated from (null = from the bank or a drop zone) */
const draggingFrom = ref<string | null>(null);
/** Source slot when dragging from a multi-slot drag_target */
const draggingFromSlot = ref<number | null>(null);
/** Drop target key (single-slot native drag): component id */
const dragOverTarget = ref<string | null>(null);

const dragItemMaxPlacements = computed<Record<string, number>>(() => {
  const raw = props.pbq.metadata?.drag_item_max_placements;
  if (raw && typeof raw === 'object' && !Array.isArray(raw)) {
    return raw as Record<string, number>;
  }
  return {};
});

const placementCountByDragItemId = computed<Record<string, number>>(() => {
  const counts: Record<string, number> = {};
  for (const c of props.pbq.components) {
    if (c.type !== 'drag_target') continue;
    const vals = answers.value.get(c.id) ?? [];
    for (const v of vals) {
      if (typeof v === 'string' && v !== '') {
        counts[v] = (counts[v] ?? 0) + 1;
      }
    }
  }
  return counts;
});

/**
 * Drag item ids no longer available in the bank: placed at least as many times as
 * `metadata.drag_item_max_placements[id]` (default 1) across all drag_target slots.
 */
const placedDragItemIds = computed<Set<string>>(() => {
  const maxMap = dragItemMaxPlacements.value;
  const counts = placementCountByDragItemId.value;
  const exhausted = new Set<string>();
  for (const item of dragItems.value) {
    const maxP = maxMap[item.id] ?? 1;
    if ((counts[item.id] ?? 0) >= maxP) {
      exhausted.add(item.id);
    }
  }
  return exhausted;
});

const dragBankInfinite = computed(() => props.pbq.metadata?.drag_bank_infinite === true);

/** Ids hidden / grayed in the bank; empty when chips never deplete (`drag_bank_infinite`). */
const bankDepletedDragItemIds = computed<Set<string>>(() =>
  dragBankInfinite.value ? new Set<string>() : placedDragItemIds.value,
);

/** Items not yet placed anywhere — shown as draggable chips in the bank */
const bankItems = computed<PBQDragItem[]>(() =>
  dragItems.value.filter((i) => !bankDepletedDragItemIds.value.has(i.id)),
);

/** The drag item placed in a given drag_target slot (null if empty) */
const getPlacedDragItemAt = (componentId: string, slotIndex: number): PBQDragItem | null => {
  const itemId = answers.value.get(componentId)?.[slotIndex];
  return itemId ? (dragItems.value.find((i) => i.id === itemId) ?? null) : null;
};

const handleDragStart = (
  itemId: string,
  fromComponentId: string | null,
  event: DragEvent,
  fromSlotIndex?: number,
) => {
  draggingItem.value = itemId;
  draggingFrom.value = fromComponentId;
  draggingFromSlot.value =
    fromComponentId != null && fromSlotIndex !== undefined ? fromSlotIndex : null;
  if (event.dataTransfer) {
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', itemId);
  }
};

const handleDragEnd = () => {
  draggingItem.value = null;
  draggingFrom.value = null;
  draggingFromSlot.value = null;
  dragOverTarget.value = null;
};

const handleDrop = (targetComponentId: string, targetSlotIndex = 0) => {
  if (!draggingItem.value || isInputsDisabled.value) return;

  if (draggingFrom.value != null) {
    const sameTarget = draggingFrom.value === targetComponentId;
    const fromSlot = draggingFromSlot.value ?? 0;
    const sameSlot = sameTarget && fromSlot === targetSlotIndex;
    if (!sameSlot) {
      handleAnswerChange(draggingFrom.value, fromSlot, '');
    }
  }

  handleAnswerChange(targetComponentId, targetSlotIndex, draggingItem.value);
  draggingItem.value = null;
  draggingFrom.value = null;
  draggingFromSlot.value = null;
  dragOverTarget.value = null;
};

const handleDropOnBank = () => {
  if (draggingFrom.value != null) {
    handleAnswerChange(draggingFrom.value, draggingFromSlot.value ?? 0, '');
  }
  draggingItem.value = null;
  draggingFrom.value = null;
  draggingFromSlot.value = null;
  dragOverTarget.value = null;
};

/** Border + bg classes for an empty or hovered single-slot native drop zone */
const dragTargetBorderClasses = (dropKey: string) => {
  const isOver = dragOverTarget.value === dropKey && !isInputsDisabled.value;
  if (isOver) return 'border-blue-500 bg-blue-50';
  return 'border-blue-300 border-dashed bg-white/80';
};

/** Chip colour for a placed item (teal interactive; green/red in results, per slot) */
const dragItemChipClasses = (component: PBQComponent, slotIndex = 0): string => {
  if (isSubmitted.value || isReviewMode.value) {
    const placed = answers.value.get(component.id)?.[slotIndex] ?? '';
    const expected = component.correct_answers?.[slotIndex];
    const correct = expected !== undefined && placed === expected;
    return correct ? 'bg-green-600' : 'bg-red-500';
  }
  return 'bg-teal-600 cursor-grab active:cursor-grabbing';
};

// ── Radio-group / zoomable helpers ────────────────────────────────────────────

/** Position style for one radio_group circle (btn overrides parent component size if set) */
const radioButtonStyle = (btn: PBQRadioButton, component: PBQComponent) => {
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  const w = btn.size?.width ?? component.size.width;
  const h = btn.size?.height ?? component.size.height;
  return {
    left: pos(btn.position.x),
    top: pos(btn.position.y),
    width: pos(w),
    height: h > 0 ? pos(h) : pos(w), // default to square when height unset
  };
};

/** Border colour for a radio circle */
const radioCircleClasses = (component: PBQComponent, value: string) => {
  const selected = componentAnswers(component.id)[0] === value;
  if (isSubmitted.value || isReviewMode.value) {
    if (selected) return component.correct_answers?.includes(value) ? 'border-green-500' : 'border-red-500';
    return 'border-gray-400';
  }
  return selected ? 'border-blue-600' : 'border-gray-400 hover:border-blue-400';
};

/** Filled dot colour */
const radioInnerClasses = (component: PBQComponent, value: string) => {
  if (isSubmitted.value || isReviewMode.value) {
    return component.correct_answers?.includes(value) ? 'bg-green-500' : 'bg-red-500';
  }
  return 'bg-blue-600';
};

/** SVG fill colour for the square-style checkmark */
const radioCheckmarkColor = (component: PBQComponent, value: string): string => {
  if (isSubmitted.value || isReviewMode.value) {
    return component.correct_answers?.includes(value) ? '#16a34a' : '#dc2626';
  }
  return '#1e3a5f';
};

// ── Checkbox-group helpers ────────────────────────────────────────────────────

/** Position style for one checkbox_group item (mirrors radioButtonStyle) */
const checkboxItemStyle = (cb: PBQCheckboxItem, component: PBQComponent) => {
  const u = usingPixels.value;
  const pos = (v: number) => (u ? `${v}px` : `${v}%`);
  const w = cb.size?.width  ?? component.size?.width  ?? 16;
  const h = cb.size?.height ?? component.size?.height ?? 16;
  return {
    position: 'absolute' as const,
    left:   pos(cb.position.x),
    top:    pos(cb.position.y),
    width:  pos(w),
    height: pos(h),
  };
};

const isCheckboxGroupItemSelected = (componentId: string, cbId: string): boolean =>
  answers.value.get(componentId)?.includes(cbId) ?? false;

/** Border + fill for a checkbox_group box */
const checkboxGroupItemClasses = (component: PBQComponent, cbId: string): string => {
  const selected = isCheckboxGroupItemSelected(component.id, cbId);
  if (isSubmitted.value || isReviewMode.value) {
    const shouldBeTicked = component.correct_answers?.includes(cbId) ?? false;
    if (selected && shouldBeTicked)  return 'border-green-500 bg-green-100';
    if (selected && !shouldBeTicked) return 'border-red-500   bg-red-100';
    if (!selected && shouldBeTicked) return 'border-orange-400 bg-orange-50'; // missed
    return 'border-gray-300 bg-white';
  }
  return selected
    ? 'border-blue-600 bg-blue-50'
    : 'border-gray-400 bg-white hover:border-blue-400';
};

/** Toggle a single checkbox within a checkbox_group */
const handleCheckboxGroupChange = (componentId: string, cbId: string) => {
  const current = answers.value.get(componentId) ?? [];
  const updated = current.includes(cbId)
    ? current.filter((id) => id !== cbId)
    : [...current, cbId];
  answers.value.set(componentId, updated);
  answers.value = new Map(answers.value);
};

// ── Text-input helpers ────────────────────────────────────────────────────────

/** Border + bg for a text_input in review/submitted mode */
const textInputResultClasses = (component: PBQComponent): string => {
  const userAnswer = (componentAnswers(component.id)[0] ?? '').trim().toLowerCase();
  const expected   = (component.correct_answers?.[0] ?? '').trim().toLowerCase();
  if (!expected) return 'border-gray-300 bg-white text-gray-700';
  return userAnswer === expected
    ? 'border-green-500 bg-green-50 text-green-800'
    : 'border-red-400 bg-red-50 text-red-700';
};

// ── Styling ───────────────────────────────────────────────────────────────────

const timerClasses = computed(() => {
  if (timer.isDanger.value)
    return 'bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 animate-pulse';
  if (timer.isWarning.value)
    return 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300';
  return 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300';
});

/**
 * Backend may still return legacy rows for non-scorable components; only show scorable rows here.
 * Summary counts and % are derived from this list so they match the breakdown.
 */
const scorableBreakdown = computed((): PBQComponentDetail[] => {
  if (!results.value?.breakdown?.length) return [];
  return results.value.breakdown.filter((d) => {
    const c = props.pbq.components.find((x) => x.id === d.component_id);
    if (!c) return true;
    return isComponentScorable(c);
  });
});

const scorableResultSummary = computed(() => {
  const rows = scorableBreakdown.value;
  let correct = 0;
  let incorrect = 0;
  for (const d of rows) {
    if (d.is_skipped) continue;
    if (d.is_correct) correct++;
    else incorrect++;
  }
  const denom = correct + incorrect;
  const score = denom > 0 ? Math.round((correct / denom) * 100) : 0;
  return { correct, incorrect, score };
});

const scorableResultMessage = computed(() => {
  const pct = scorableResultSummary.value.score;
  return pct >= 80 ? 'Excellent understanding!' : pct >= 60 ? 'Good effort!' : 'Keep practicing!';
});

const scoreClasses = computed(() => {
  const s = scorableResultSummary.value.score;
  if (s >= 80) return 'text-green-600 dark:text-green-400';
  if (s >= 60) return 'text-yellow-600 dark:text-yellow-400';
  return 'text-red-600 dark:text-red-400';
});

const stepButtonClasses = (i: number) => {
  if (i === currentStep.value)
    return 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300';
  if (isStepComplete(i))
    return 'bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400';
  return 'bg-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700';
};

const stepNumberClasses = (i: number) => {
  if (i === currentStep.value) return 'bg-blue-600 text-white';
  if (isStepComplete(i)) return 'bg-green-500 text-white';
  return 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400';
};

const detailBadgeClasses = (detail: {
  is_correct: boolean;
  is_skipped?: boolean;
  is_not_scored?: boolean;
  score: number;
}) => {
  if (detail.is_not_scored)
    return 'bg-slate-100 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400';
  if (detail.is_skipped)
    return 'bg-gray-100 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400';
  if (detail.is_correct)
    return 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300';
  if (detail.score > 0)
    return 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300';
  return 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300';
};

// ── Options ───────────────────────────────────────────────────────────────────

const componentAnswers = (componentId: string): string[] =>
  answers.value.get(componentId) ?? [];

const isFirewallDropdownCorrect = (componentId: string): boolean => {
  const comp = props.pbq.components.find((x) => x.id === componentId);
  if (!comp?.correct_answers?.length) return false;
  const u = (componentAnswers(componentId)[0] ?? '').trim();
  return u === (comp.correct_answers[0] ?? '').trim();
};

const firewallSelectedLabel = (ruleId: string, colKey: string): string => {
  const prefix = activeFirewallPrefix.value;
  if (!prefix) return '';
  const cid = firewallCellId(prefix, ruleId, colKey);
  const v = componentAnswers(cid)[0] ?? '';
  const opts = firewallColumnOptions(colKey);
  return (opts.find((o) => o.value === v)?.label ?? v) || '—';
};

/**
 * Returns the option pool for a given slot, filtering out values already used
 * by other slots/components (when unique_options is enabled).
 * The current slot's own value is NOT filtered so the user can change it.
 */
const getAvailableOptions = (component: PBQComponent, slotIndex: number): PBQOption[] => {
  const groups = props.pbq.metadata?.option_groups;
  const pool: PBQOption[] =
    component.option_group && groups?.[component.option_group]
      ? groups[component.option_group]!
      : component.options?.length
        ? component.options
        : (props.pbq.options ?? []);

  if (!props.pbq.constraints?.unique_options) return pool;

  const used = new Set<string>();
  answers.value.forEach((vals, compId) => {
    vals.forEach((val, idx) => {
      if (val && !(compId === component.id && idx === slotIndex)) {
        used.add(val);
      }
    });
  });

  return pool.filter((o) => !used.has(o.value));
};

// ── Answer management ─────────────────────────────────────────────────────────

/** Apply `default_answer` on components (e.g. firewall matrix initial state). */
const applyDefaultAnswersFromPbq = () => {
  const m = new Map(answers.value);
  for (const c of props.pbq.components) {
    if (c.default_answer !== undefined && c.default_answer !== null && c.default_answer !== '') {
      m.set(c.id, [c.default_answer]);
    }
  }
  answers.value = new Map(m);
};

function textInputValidationRule(component: PBQComponent): PbqInputValidationRule | undefined {
  const r = component.input_validation;
  if (r === 'ipv4' || r === 'ipv6' || r === 'ipv4_or_ipv6') {
    return r;
  }
  return undefined;
}

function syncTextInputFormatError(componentId: string) {
  const c = props.pbq.components.find((x) => x.id === componentId);
  if (!c || c.type !== 'text_input') {
    return;
  }
  const rule = textInputValidationRule(c);
  if (!rule) {
    delete textInputFormatErrors[componentId];
    return;
  }
  const raw = componentAnswers(componentId)[0] ?? '';
  const msg = validatePbqTextInput(raw, rule);
  if (msg) {
    textInputFormatErrors[componentId] = msg;
  } else {
    delete textInputFormatErrors[componentId];
  }
}

function clearTextInputFormatErrors() {
  for (const k of Object.keys(textInputFormatErrors)) {
    delete textInputFormatErrors[k];
  }
}

/** Hide inline format error while the user is editing (validate again on blur / submit). */
function clearSingleTextInputFormatError(componentId: string) {
  if (textInputFormatErrors[componentId]) {
    delete textInputFormatErrors[componentId];
  }
}

function validateAllTextInputsForSubmit(): boolean {
  let ok = true;
  for (const c of props.pbq.components) {
    if (c.type !== 'text_input' || !textInputValidationRule(c)) {
      continue;
    }
    syncTextInputFormatError(c.id);
    if (textInputFormatErrors[c.id]) {
      ok = false;
    }
  }
  return ok;
}

const handleAnswerChange = (componentId: string, slotIndex: number, value: string) => {
  const component = props.pbq.components.find((c) => c.id === componentId);
  if (!component) return;

  if (!answers.value.has(componentId)) {
    answers.value.set(componentId, new Array(component.slots).fill(''));
  }
  const vals = [...(answers.value.get(componentId)!)];
  vals[slotIndex] = value;
  answers.value.set(componentId, vals);

  // Force reactivity
  answers.value = new Map(answers.value);

  if (activeSessionId.value) {
    session.scheduleAutoSave(
      activeSessionId.value,
      answers.value,
      currentStep.value,
      timer.remaining.value > 0 ? timer.remaining.value : undefined,
    );
  }
};

// ── Step navigation ───────────────────────────────────────────────────────────

const navigateToStep = (index: number) => {
  if (isExamMode.value && index > currentStep.value) return;
  currentStep.value = index;
  emit('step-changed', index);
};

const handleNext = () => {
  if (!canGoNext.value) {
    error.value = 'Complete all slots in this step before continuing.';
    return;
  }
  error.value = null;
  currentStep.value++;
  emit('step-changed', currentStep.value);
};

const handlePrev = () => {
  if (currentStep.value > 0) {
    currentStep.value--;
    emit('step-changed', currentStep.value);
  }
};

// ── Submission ────────────────────────────────────────────────────────────────

const handleSubmit = async () => {
  error.value = null;

  if (!validateAllTextInputsForSubmit()) {
    error.value = 'Fix invalid IP or text field(s) before submitting.';
    return;
  }

  if (!props.pbq.constraints?.allow_partial_submission && completedSlots.value < requiredSlots.value) {
    error.value = `Please answer at least ${requiredSlots.value} component(s) before submitting.`;
    return;
  }

  lastAction.value = handleSubmit;
  isSubmitting.value = true;
  timer.pause();

  const timeTaken = Math.round((Date.now() - startedAt.value.getTime()) / 1000);

  try {
    let responseData: { result: PBQDetailedResult };

    if (activeSessionId.value) {
      responseData = await session.submit(activeSessionId.value, answers.value, timeTaken);
    } else {
      const { data } = await axios.post(`/api/pbqs/${props.pbq.id}/submit`, {
        answers: Object.fromEntries(answers.value),
        time_taken: timeTaken,
      });
      responseData = data;
    }

    results.value = responseData.result;
    isSubmitted.value = true;
    emit('submit-success', responseData.result, activeSessionId.value ?? '');
  } catch (err: unknown) {
    let msg = 'Submission failed. Please try again.';
    if (isAxiosError(err) && err.response?.status === 422) {
      const data = err.response.data as { details?: string[]; error?: string };
      if (Array.isArray(data.details) && data.details.length > 0) {
        msg = data.details.join(' ');
      } else if (typeof data.error === 'string' && data.error.length > 0) {
        msg = data.error;
      }
    } else if (err instanceof Error) {
      msg = err.message;
    }
    error.value = msg;
    emit('submit-error', msg);
    timer.resume();
  } finally {
    isSubmitting.value = false;
  }
};

const handleAutoSubmit = () => {
  if (!isSubmitted.value) handleSubmit();
};

const handleReset = () => {
  answers.value = new Map();
  isSubmitted.value = false;
  isSubmitting.value = false;
  results.value = null;
  error.value = null;
  currentStep.value = 0;
  startedAt.value = new Date();
  if (props.timeLimit) timer.reset();
  clearTerminalLogs();
  clearTextInputFormatErrors();
  activeZoomId.value = null;
  applyDefaultAnswersFromPbq();
  void nextTick(() => rebuildDragPartitions());
  if (props.pbq.scenario) {
    showScenario.value = true;
  }
};

const retryLastAction = async () => {
  if (lastAction.value) {
    error.value = null;
    await lastAction.value();
  }
};

// ── Utilities ─────────────────────────────────────────────────────────────────

const formatTimeTaken = (seconds: number): string => {
  const m = Math.floor(seconds / 60);
  const s = seconds % 60;
  return m > 0 ? `${m}m ${s}s` : `${s}s`;
};

const handleImageError = () => {
  error.value = 'Background diagram image failed to load.';
};

// ── Initialisation ────────────────────────────────────────────────────────────

/**
 * Builds a local scoring result for review mode (mirrors backend logic).
 * When the backend result is available it should be passed via a prop instead.
 */
const buildReviewResults = (): PBQDetailedResult => {
  let correct = 0;
  let incorrect = 0;
  let skipped = 0;

  const minAnswers = props.pbq.constraints?.min_answers;

  // Only scorable components appear in the breakdown and affect the score (see PBQComponent.scorable)
  const breakdown = props.pbq.components
    .filter((c) => c.correct_answers?.length > 0 && isComponentScorable(c))
    .map((component) => {
    const userAnswers = answers.value.get(component.id) ?? [];
    const correctAnswers = component.correct_answers ?? [];

    // When min_answers is set and this scorable component was left unanswered, mark as skipped
    // (not scored as incorrect — only answered scorable items count toward the total)
    if (minAnswers !== undefined && userAnswers.length === 0) {
      skipped++;
      return {
        component_id: component.id,
        component_label: component.label,
        correct_answers: correctAnswers,
        user_answers: userAnswers,
        is_correct: false,
        is_skipped: true,
        is_not_scored: false,
        score: 0,
        justification: component.justification,
      };
    }

    // Scoring logic varies by component type
    const allCorrect =
      component.type === 'text_input'
        // trimmed, case-insensitive match for free-text fields
        ? correctAnswers.length > 0
            && (userAnswers[0] ?? '').trim().toLowerCase() === correctAnswers[0].trim().toLowerCase()
        : component.type === 'checkbox_group'
        // set-equality (order-independent, exact set match)
        ? correctAnswers.length > 0
            && correctAnswers.length === userAnswers.length
            && correctAnswers.every((c) => userAnswers.includes(c))
        // default: positional slot match
        : correctAnswers.length > 0
            && correctAnswers.every((c, i) => userAnswers[i] === c);

    const score =
      correctAnswers.length > 0
        ? component.type === 'text_input'
          ? (allCorrect ? 1 : 0)
          : component.type === 'checkbox_group'
          ? (correctAnswers.filter((c) => userAnswers.includes(c)).length / correctAnswers.length)
          : correctAnswers.filter((c, i) => userAnswers[i] === c).length / correctAnswers.length
        : 0;

    if (allCorrect) correct++;
    else incorrect++;

    return {
      component_id: component.id,
      component_label: component.label,
      correct_answers: correctAnswers,
      user_answers: userAnswers,
      is_correct: allCorrect,
      is_skipped: false,
      is_not_scored: false,
      score,
      justification: component.justification,
    };
  });

  // Only count answered components toward the total (skipped are excluded from scoring)
  const total = correct + incorrect;
  const pct = total > 0 ? Math.round((correct / total) * 100) : 0;

  return {
    score: pct,
    total,
    correct,
    incorrect,
    skipped,
    breakdown,
    message:
      pct >= 80 ? 'Excellent understanding!' : pct >= 60 ? 'Good effort!' : 'Keep practicing!',
  };
};

onMounted(async () => {
  // Review mode: hydrate answers and display results immediately
  if (isReviewMode.value && Object.keys(props.savedAnswers).length) {
    Object.entries(props.savedAnswers).forEach(([id, vals]) => {
      answers.value.set(id, vals);
    });
    results.value = buildReviewResults();
    void nextTick(() => rebuildDragPartitions());
    return;
  }

  // Resume an existing session
  if (activeSessionId.value) {
    const saved = await session.load(activeSessionId.value);
    if (saved && saved.status === 'active') {
      Object.entries(saved.answers ?? {}).forEach(([id, vals]) => {
        answers.value.set(id, vals);
      });
      currentStep.value = saved.current_step ?? 0;

      if (props.timeLimit) {
        saved.time_remaining != null
          ? timer.restore(saved.time_remaining)
          : timer.start();
      }
      void nextTick(() => rebuildDragPartitions());
      return;
    }
  }

  applyDefaultAnswersFromPbq();
  void nextTick(() => rebuildDragPartitions());

  // Start a fresh session (non-blocking)
  if (!isReviewMode.value && !isPreviewMode.value) {
    try {
      const newId = await session.start(props.pbq.id, props.mode);
      activeSessionId.value = newId;
      emit('session-started', newId);
    } catch {
      // Session creation failed — submission falls back to direct API
    }
    if (props.timeLimit) timer.start();
  }
});

watch(
  () => props.pbq.id,
  () => {
    activeZoomId.value = null;
    clearTerminalLogs();
    clearTextInputFormatErrors();
    answers.value = new Map();
    results.value = null;
    isSubmitted.value = false;
    isSubmitting.value = false;
    error.value = null;
    currentStep.value = 0;
    startedAt.value = new Date();
    applyDefaultAnswersFromPbq();
    void nextTick(() => rebuildDragPartitions());
    showScenario.value = Boolean(props.pbq.scenario);
  },
);

// Sync when parent switches to review mode after an exam submission
watch(
  () => props.mode,
  (mode) => {
    if (mode === 'review' && Object.keys(props.savedAnswers).length) {
      Object.entries(props.savedAnswers).forEach(([id, vals]) => {
        answers.value.set(id, vals);
      });
      results.value = buildReviewResults();
      void nextTick(() => rebuildDragPartitions());
    }
  },
);
</script>

<style scoped>
.slide-down-enter-active, .slide-down-leave-active { transition: all 0.2s ease; }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-8px); }

.slide-up-enter-active, .slide-up-leave-active { transition: all 0.25s ease; }
.slide-up-enter-from, .slide-up-leave-to { opacity: 0; transform: translateY(8px); }

.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.slide-scenario-enter-active, .slide-scenario-leave-active { transition: all 0.25s ease; }
.slide-scenario-enter-from, .slide-scenario-leave-to { opacity: 0; transform: translateX(-16px); }

.zoom-modal-enter-active, .zoom-modal-leave-active { transition: all 0.2s ease; }
.zoom-modal-enter-from, .zoom-modal-leave-to { opacity: 0; }
.zoom-modal-enter-active .bg-white, .zoom-modal-leave-active .bg-white { transition: transform 0.2s ease; }
.zoom-modal-enter-from .bg-white, .zoom-modal-leave-to .bg-white { transform: scale(0.95); }

/* Plain CSS: @apply in scoped SFCs needs @reference in Tailwind v4; use tokens instead */
.pbq-content::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
.pbq-content::-webkit-scrollbar-track {
  background-color: #f3f4f6;
}
.dark .pbq-content::-webkit-scrollbar-track {
  background-color: #1f2937;
}
.pbq-content::-webkit-scrollbar-thumb {
  background-color: #d1d5db;
  border-radius: 9999px;
}
.dark .pbq-content::-webkit-scrollbar-thumb {
  background-color: #4b5563;
}

/* Force all selects inside the PBQ canvas to always render light,
   regardless of the page dark-theme class hierarchy.
   :deep() is required because the <select> lives inside PBQComponentBox (child component). */
.pbq-content :deep(select),
.pbq-content :deep(select:focus),
.pbq-content :deep(select:hover),
.pbq-content :deep(select option) {
  background-color: #ffffff !important;
  color: #111827 !important;
  color-scheme: light !important;
  border-color: #9ca3af !important; /* gray-400 */
}

/* Diagram text_input: beat global `.dark input[type="text"]` from app.css */
.pbq-content :deep(.pbq-text-input-wrap) {
  background-color: #ffffff !important;
  color-scheme: light !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:disabled) {
  background-color: #ffffff !important;
  color: #111827 !important;
  -webkit-text-fill-color: #111827 !important;
  color-scheme: light !important;
  border-color: #9ca3af !important; /* gray-400 — diagram selects */
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:hover:not(:disabled)) {
  border-color: #3b82f6 !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:focus) {
  outline: none !important;
  border-color: #3b82f6 !important;
  box-shadow: 0 0 0 1px rgb(59 130 246 / 0.25) !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill:hover),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill:focus) {
  -webkit-text-fill-color: #111827 !important;
  -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
  transition: background-color 5000s ease-in-out 0s !important;
}
</style>
