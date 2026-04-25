<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import Type1 from '@/components/quiz-types/Type1.vue'
import Type1Review from '@/components/quiz-types/Type1Review.vue'
import { showError, showInfo } from '@/utils/dialogService'

const props = defineProps({
    block: {
        type: Object,
        required: true,
    },
    blockId: {
        type: [Number, String],
        required: true,
    },
    checkpointNumber: {
        type: Number,
        default: 0,
    },
    isDarkMode: {
        type: Boolean,
        default: false,
    },
    productSlug: {
        type: String,
        default: '',
    },
})

const emit = defineEmits(['quiz-started', 'quiz-completed', 'quiz-error'])

function optionLabel(o) {
    if (typeof o === 'string') {
        return o
    }
    if (o && typeof o === 'object') {
        return o.text ?? o.label ?? o.option ?? o.content ?? String(o.id ?? '')
    }
    return String(o ?? '')
}

function resolveCorrectIndex(raw, optionStrings) {
    const n = optionStrings.length
    let idx =
        raw.correct_index ??
        raw.correct_answer_index ??
        (typeof raw.correct_answer === 'number' ? raw.correct_answer : undefined)

    if (typeof idx === 'string' && /^\d+$/.test(idx)) {
        idx = Number.parseInt(idx, 10)
    }

    if (typeof idx === 'string' && /^[A-H]$/i.test(idx.trim())) {
        idx = idx.trim().toUpperCase().charCodeAt(0) - 65
    }

    if (typeof idx === 'number' && idx >= 0 && idx < n) {
        return idx
    }

    const fromMarked = (raw.options ?? []).findIndex(
        (o) => typeof o === 'object' && o && (o.is_correct === true || o.correct === true),
    )
    if (fromMarked >= 0) {
        return fromMarked
    }

    if (typeof raw.correct_answer === 'string' && raw.correct_answer.trim()) {
        const ca = raw.correct_answer.trim()
        const byText = optionStrings.findIndex((s) => s === ca)
        if (byText >= 0) {
            return byText
        }
    }

    if (Array.isArray(raw.correct_options) && raw.correct_options.length) {
        const byText = optionStrings.findIndex((s) => s === String(raw.correct_options[0]).trim())
        if (byText >= 0) {
            return byText
        }
    }

    return -1
}

function resolveCorrectIndices(raw, optionStrings) {
    if (Array.isArray(raw.correct_indices) && raw.correct_indices.length) {
        return raw.correct_indices
            .map((i) => (typeof i === 'string' && /^[A-H]$/i.test(i.trim()) ? i.trim().toUpperCase().charCodeAt(0) - 65 : i))
            .filter((i) => typeof i === 'number' && i >= 0 && i < optionStrings.length)
    }
    const single = resolveCorrectIndex(raw, optionStrings)
    return single >= 0 ? [single] : []
}

function normalizeRawQuestion(raw) {
    const rawOpts = raw?.options ?? []
    const options = rawOpts.map(optionLabel).filter((s) => s.length > 0)
    const settings = raw?.settings && typeof raw.settings === 'object' ? raw.settings : {}
    const stem =
        raw?.content ??
        raw?.stem ??
        raw?.text ??
        raw?.title ??
        raw?.question ??
        raw?.prompt ??
        ''

    const isMulti = settings.isMultiSelect === true
    const correctIndices = isMulti ? resolveCorrectIndices(raw, options) : []
    const correctIndex = isMulti ? -1 : resolveCorrectIndex(raw, options)

    return {
        type1: {
            content: stem || 'Question',
            options,
            settings,
        },
        correctIndex,
        correctIndices,
        isMulti,
        hasAnswerKey: isMulti ? correctIndices.length > 0 : correctIndex >= 0,
    }
}

const rawQuestions = computed(() => {
    const c = props.block?.content ?? {}
    if (Array.isArray(c.questions) && c.questions.length) return c.questions
    if (c.question && typeof c.question === 'object') return [c.question]
    return []
})

const normalizedQuestions = computed(() =>
    rawQuestions.value.map(normalizeRawQuestion).filter((q) => q.type1.options.length > 0),
)

const step = ref(0)
const lastSelected = ref([])
const resultRevealed = ref(false)
const resultAnswer = ref(null)

function resetState() {
    step.value = 0
    lastSelected.value = []
    resultRevealed.value = false
    resultAnswer.value = null
}

watch(() => props.blockId, resetState)

watch(step, () => {
    lastSelected.value = []
    resultRevealed.value = false
    resultAnswer.value = null
})

const currentQuestion = computed(() => normalizedQuestions.value[step.value] ?? null)

const type1Question = computed(() => currentQuestion.value?.type1 ?? { content: '', options: [], settings: {} })

// Question shaped for Type1Review: includes correct_options (string array) and justifications.
// Type1Review resolves correct_options by matching option text, so passing [correct_answer] works.
const reviewQuestion = computed(() => {
    const raw = rawQuestions.value[step.value]
    if (!raw) return type1Question.value
    return {
        ...type1Question.value,
        correct_options: raw.correct_options ?? (raw.correct_answer ? [raw.correct_answer] : []),
        justifications: Array.isArray(raw.justifications) ? raw.justifications : [],
    }
})

function selectionsMatch(normalized, selected) {
    if (!selected?.length) {
        return false
    }

    if (normalized.isMulti) {
        const expected = [...new Set(normalized.correctIndices)].sort((a, b) => a - b)
        if (!expected.length) {
            return true
        }
        const picked = [
            ...new Set(
                selected
                    .map((s) => normalized.type1.options.findIndex((opt) => opt === s))
                    .filter((i) => i >= 0),
            ),
        ].sort((a, b) => a - b)
        if (picked.length !== expected.length) {
            return false
        }
        return expected.every((v, i) => picked[i] === v)
    }

    const pick = selected[0]
    if (!normalized.hasAnswerKey) {
        return true
    }
    if (normalized.correctIndex >= 0 && normalized.correctIndex < normalized.type1.options.length) {
        return pick === normalized.type1.options[normalized.correctIndex]
    }
    return true
}

function onSelected(opts) {
    lastSelected.value = Array.isArray(opts) ? opts : []
}

function submitAnswer() {
    const nq = normalizedQuestions.value
    if (!nq.length) {
        showInfo('No questions in this block.')
        emit('quiz-completed', { blockId: props.blockId, isCorrect: true })
        return
    }

    const q = nq[step.value]
    if (!q) return

    const selected = lastSelected.value
    if (!selected.length) {
        showInfo('Select an answer first.')
        return
    }

    try {
        const ok = selectionsMatch(q, selected)
        resultAnswer.value = {
            selected_options: Array.isArray(selected) ? selected : [selected],
            is_correct: ok,
            duration: 0,
            question_id: null,
        }
        resultRevealed.value = true
    } catch (e) {
        console.error(e)
        showError('Something went wrong checking your answer.')
        emit('quiz-error', props.blockId, e)
    }
}

function continueFromResult() {
    const ok = resultAnswer.value?.is_correct ?? false
    const nq = normalizedQuestions.value

    if (step.value >= nq.length - 1) {
        emit('quiz-completed', { blockId: props.blockId, isCorrect: ok })
    } else {
        step.value += 1
    }
}

onMounted(() => {
    emit('quiz-started', props.blockId)
})
</script>

<template>
    <div class="quiz-block-component space-y-4">
        <div
            v-if="checkpointNumber > 0"
            class="text-sm font-semibold text-slate-700 dark:text-slate-200 mb-1"
        >
            Question {{ step + 1 }} <span class="font-normal text-slate-500 dark:text-slate-400">of {{ normalizedQuestions.length || 1 }}</span>
        </div>

        <div v-if="normalizedQuestions.length">
            <!-- Selection state -->
            <Type1
                v-if="!resultRevealed"
                :key="`q-${blockId}-${step}`"
                :question="type1Question"
                :is-dark="isDarkMode"
                :answer="{ question_id: null, selected_options: [], duration: 0, is_correct: false }"
                @selected="onSelected"
            />

            <!-- Result state: show correct/incorrect with justifications -->
            <Type1Review
                v-else
                :key="`r-${blockId}-${step}`"
                :question="reviewQuestion"
                :answer="resultAnswer"
                :is-dark="isDarkMode"
                :show-explanations="true"
            />

            <!-- Result banner -->
            <div
                v-if="resultRevealed"
                class="mt-3 flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium"
                :class="resultAnswer?.is_correct
                    ? (isDarkMode ? 'bg-green-900/30 text-green-300' : 'bg-green-50 text-green-700')
                    : (isDarkMode ? 'bg-red-900/30 text-red-300' : 'bg-red-50 text-red-700')"
            >
                <svg v-if="resultAnswer?.is_correct" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
                <svg v-else class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>{{ resultAnswer?.is_correct ? 'Correct' : 'Incorrect — see the correct answer above' }}</span>
            </div>

            <div class="flex items-center justify-between pt-3">
                <!-- Dot pagination -->
                <div v-if="normalizedQuestions.length > 1" class="flex items-center gap-1.5">
                    <span
                        v-for="(_, i) in normalizedQuestions"
                        :key="i"
                        class="inline-block rounded-full transition-all duration-200"
                        :class="i === step
                            ? 'w-5 h-2 bg-blue-500'
                            : 'w-2 h-2 bg-gray-300 dark:bg-gray-600'"
                    />
                </div>
                <div v-else />
                <!-- Action button -->
                <button
                    v-if="!resultRevealed"
                    type="button"
                    :disabled="lastSelected.length === 0"
                    class="inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-medium text-white transition-colors"
                    :class="lastSelected.length === 0
                        ? 'bg-blue-600/40 cursor-not-allowed'
                        : 'bg-blue-600 hover:bg-blue-700'"
                    @click="submitAnswer"
                >
                    Check answer
                </button>
                <button
                    v-else
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-medium text-white transition-colors"
                    :class="resultAnswer?.is_correct ? 'bg-green-600 hover:bg-green-700' : 'bg-slate-600 hover:bg-slate-700'"
                    @click="continueFromResult"
                >
                    {{ step >= normalizedQuestions.length - 1 ? 'Finish' : 'Next question' }}
                </button>
            </div>
        </div>

        <div
            v-else
            class="rounded-xl border p-6 text-sm"
            :class="isDarkMode ? 'border-slate-700 text-slate-300' : 'border-slate-200 text-slate-600'"
        >
            This quiz has no usable multiple-choice questions in <code class="text-xs">content.questions</code> yet.
        </div>
    </div>
</template>
