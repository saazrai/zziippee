<script setup>
import { ref } from 'vue'

defineProps({
    topicId: {
        type: [Number, String],
        default: null,
    },
    studyNoteId: {
        type: [Number, String],
        default: null,
    },
    productSlug: {
        type: String,
        default: '',
    },
    blockNumber: {
        type: Number,
        default: 0,
    },
    isDarkMode: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['completed', 'navigate'])

const started = ref(false)

function beginCheckpoint() {
    started.value = true
}

function completeCheckpoint() {
    emit('completed', {
        completion_data: {
            topic_completed: false,
        },
    })
}

function goNextTopic() {
    emit('navigate', 'next_topic', {})
}

function reviewTopic() {
    emit('navigate', 'review_topic', {})
}
</script>

<template>
    <div
        class="rounded-2xl border p-8"
        :class="isDarkMode ? 'border-slate-700 bg-slate-900/60' : 'border-slate-200 bg-white'"
    >
        <div class="flex items-start gap-4">
            <div
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-sm font-semibold tabular-nums"
                :class="isDarkMode ? 'bg-blue-950 text-blue-300' : 'bg-blue-100 text-blue-800'"
            >
                {{ blockNumber > 0 ? blockNumber : 'KC' }}
            </div>
            <div class="min-w-0 flex-1">
                <h2 :class="['text-xl font-semibold', isDarkMode ? 'text-white' : 'text-slate-900']">
                    Knowledge checkpoint
                </h2>
                <p :class="['mt-1 text-sm leading-relaxed', isDarkMode ? 'text-slate-400' : 'text-slate-600']">
                    Pause here to confirm you are ready to move on. When adaptive questions are connected to the
                    backend, they will load in this block.
                </p>
            </div>
        </div>

        <div v-if="!started" class="mt-8">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                @click="beginCheckpoint"
            >
                Begin checkpoint
            </button>
        </div>

        <div v-else class="mt-8 space-y-6">
            <ol
                :class="[
                    'list-decimal space-y-3 pl-5 text-sm leading-relaxed',
                    isDarkMode ? 'text-slate-300' : 'text-slate-700',
                ]"
            >
                <li>Can you summarize the main idea of this topic in one or two sentences?</li>
                <li>What would you still want to review or practice?</li>
            </ol>

            <div class="flex flex-wrap gap-3">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-emerald-700"
                    @click="completeCheckpoint"
                >
                    Mark checkpoint complete
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border px-5 py-2.5 text-sm font-medium transition-colors"
                    :class="
                        isDarkMode
                            ? 'border-slate-600 text-slate-200 hover:bg-slate-800'
                            : 'border-slate-300 text-slate-800 hover:bg-slate-50'
                    "
                    @click="reviewTopic"
                >
                    Review topic from start
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-medium text-blue-600 transition-colors hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                    @click="goNextTopic"
                >
                    Next topic
                </button>
            </div>
        </div>
    </div>
</template>
