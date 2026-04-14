<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import Type1 from '@/components/quiz-types/Type1.vue'
import { showError, showInfo, showSuccess } from '@/utils/dialogService'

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

const normalizedQuestions = computed(() => {
    const c = props.block?.content ?? {}
    let list = []
    if (Array.isArray(c.questions) && c.questions.length) {
        list = c.questions
    } else if (c.question && typeof c.question === 'object') {
        list = [c.question]
    } else {
        list = []
    }
    return list.map(normalizeRawQuestion).filter((q) => q.type1.options.length > 0)
})

const step = ref(0)
const lastSelected = ref([])

watch(
    () => props.blockId,
    () => {
        step.value = 0
        lastSelected.value = []
    },
)

watch(step, () => {
    lastSelected.value = []
})

const currentQuestion = computed(() => normalizedQuestions.value[step.value] ?? null)

const type1Question = computed(() => currentQuestion.value?.type1 ?? { content: '', options: [], settings: {} })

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
    if (!q) {
        return
    }

    const selected = lastSelected.value
    if (!selected.length) {
        showInfo('Select an answer first.')
        return
    }

    try {
        const ok = selectionsMatch(q, selected)
        if (!ok) {
            showError('Not quite — try again.')
            return
        }

        if (step.value >= nq.length - 1) {
            showSuccess('Correct! Great job!')
            emit('quiz-completed', { blockId: props.blockId, isCorrect: true })
        } else {
            showSuccess('Correct! Next question…')
            step.value += 1
        }
    } catch (e) {
        console.error(e)
        showError('Something went wrong checking your answer.')
        emit('quiz-error', props.blockId, e)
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
            class="text-xs font-medium uppercase tracking-wide"
            :class="isDarkMode ? 'text-slate-500' : 'text-slate-500'"
        >
            Question {{ step + 1 }} of {{ normalizedQuestions.length || 1 }}
        </div>

        <div v-if="normalizedQuestions.length">
            <Type1
                :key="`${blockId}-${step}`"
                :question="type1Question"
                :is-dark="isDarkMode"
                :answer="{ question_id: null, selected_options: [], duration: 0, is_correct: false }"
                @selected="onSelected"
            />

            <div class="flex justify-end pt-2">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    @click="submitAnswer"
                >
                    {{ step >= normalizedQuestions.length - 1 ? 'Submit' : 'Check & continue' }}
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
