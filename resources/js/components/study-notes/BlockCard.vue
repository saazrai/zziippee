<template>
    <div
        class="space-y-4 rounded-lg border p-4"
        :class="[
            isDark ? 'bg-gray-800' : 'bg-white',
            !block.is_active
                ? isDark
                    ? 'border-gray-600 opacity-70'
                    : 'border-gray-300 opacity-70'
                : isDark
                  ? 'border-gray-700'
                  : 'border-gray-200',
        ]"
    >
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-sm">
                <span class="rounded bg-indigo-100 px-2 py-1 text-indigo-700">{{ block.type || 'text' }}</span>
                <span class="rounded bg-indigo-100 px-2 py-1 text-indigo-700">{{ block.content?.subtopic_id || 'N/A' }}</span>
            </div>
            <div class="flex items-center gap-2">
                <button :class="buttonClass" @click="$emit('duplicate')">Duplicate</button>
                <button
                    :class="buttonClass + (block.is_active ? ' border-green-300 text-green-700' : ' border-red-300 text-red-700')"
                    @click="$emit('toggleActive')"
                >
                    {{ block.is_active ? 'Inactive' : 'Active' }}
                </button>
                <button class="rounded border border-red-300 px-2 py-1 text-xs text-red-600" @click="$emit('delete')">Delete</button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Block Type</label>
                <select :class="inputClass" :value="block.type || 'text'" @change="updateType($event.target.value)">
                    <option value="text">text</option>
                    <option value="image">image</option>
                    <option value="quiz">quiz</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button :class="buttonClass" type="button" @click="$emit('insertAbove', block)">Add above</button>
                <button :class="buttonClass" type="button" @click="$emit('insertBelow', block)">Add below</button>
            </div>
        </div>

        <!-- Image block -->
        <template v-if="block.type === 'image'">
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Image URL</label>
                <input
                    :class="inputClass"
                    type="url"
                    :value="block.content?.src || ''"
                    @input="updateContent('src', $event.target.value)"
                    placeholder="https://..."
                />
            </div>
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Upload image</label>
                <input type="file" accept="image/*" @change="onImageSelected" :class="inputClass" />
            </div>
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Alt text</label>
                <input :class="inputClass" type="text" :value="block.content?.alt || ''" @input="updateContent('alt', $event.target.value)" />
            </div>
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Caption</label>
                <input :class="inputClass" type="text" :value="block.content?.caption || ''" @input="updateContent('caption', $event.target.value)" />
            </div>
            <div v-if="block.content?.src" class="rounded border p-2" :class="isDark ? 'border-gray-700' : 'border-gray-200'">
                <img :src="block.content.src" :alt="block.content.alt || ''" class="mx-auto max-h-64 rounded" />
                <p v-if="block.content?.caption" class="mt-2 text-center text-xs text-gray-500">{{ block.content.caption }}</p>
            </div>
            <p v-if="uploadError" class="text-xs text-red-500">{{ uploadError }}</p>
        </template>

        <!-- Quiz block -->
        <template v-else-if="block.type === 'quiz'">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <span :class="['text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Knowledge Check</span>
                    <span
                        :class="['rounded-full px-2 py-0.5 text-xs', isDark ? 'bg-indigo-900/40 text-indigo-300' : 'bg-indigo-100 text-indigo-700']"
                    >
                        {{ quizQuestionCount }} question{{ quizQuestionCount === 1 ? '' : 's' }}
                    </span>
                </div>

                <div
                    v-if="quizQuestionCount === 0"
                    :class="['rounded p-3 text-xs', isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-50 text-gray-500']"
                >
                    No questions found in content.questions
                </div>

                <div
                    v-for="(q, qi) in block.content?.questions || []"
                    :key="qi"
                    :class="['space-y-2 rounded-lg border p-3', isDark ? 'border-gray-600 bg-gray-700/50' : 'border-gray-200 bg-gray-50']"
                >
                    <p :class="['text-sm leading-snug font-medium', isDark ? 'text-white' : 'text-gray-900']">
                        {{ q.content || q.question || '(no question text)' }}
                    </p>
                    <ul class="space-y-1">
                        <li
                            v-for="(opt, oi) in q.options || []"
                            :key="oi"
                            :class="[
                                'flex items-start gap-2 rounded px-2 py-1.5 text-xs',
                                isCorrectOption(q, opt)
                                    ? isDark
                                        ? 'border border-green-700/50 bg-green-900/30 text-green-300'
                                        : 'border border-green-200 bg-green-50 text-green-800'
                                    : isDark
                                      ? 'text-gray-300'
                                      : 'text-gray-600',
                            ]"
                        >
                            <span :class="['shrink-0 font-bold', isDark ? 'text-gray-400' : 'text-gray-400']"
                                >{{ String.fromCharCode(65 + oi) }}.</span
                            >
                            <span class="flex-1">{{ opt }}</span>
                            <span v-if="isCorrectOption(q, opt)" class="shrink-0 text-green-500">✓</span>
                        </li>
                    </ul>
                    <div
                        v-if="q.justifications?.length"
                        :class="['rounded border-l-2 p-2 text-xs', isDark ? 'border-indigo-500 text-gray-400' : 'border-indigo-300 text-gray-500']"
                    >
                        <span class="font-medium">Justifications: </span>{{ q.justifications.length }} provided
                    </div>
                </div>
            </div>
        </template>

        <!-- Text block (default) -->
        <template v-else>
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Subtopic ID (optional)</label>
                <input
                    :class="inputClass"
                    type="text"
                    :value="block.content?.subtopic_id || ''"
                    @input="updateContent('subtopic_id', $event.target.value)"
                    placeholder="e.g. D1L1T1.1"
                />
            </div>
            <div>
                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Markdown</label>
                <textarea
                    :class="inputClass"
                    rows="14"
                    :value="textMarkdownBody"
                    @input="updateContent('markdown', $event.target.value)"
                    placeholder="Use ## Key Points, ## Exam Focus, etc."
                />
            </div>
        </template>

        <div class="border-t pt-2" :class="isDark ? 'border-gray-700' : 'border-gray-200'">
            <button :class="buttonClass" type="button" @click="$emit('insertBelow', block)">Add block after this card</button>
        </div>
    </div>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme';
import axios from 'axios';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    block: { type: Object, required: true },
    studyNoteId: { type: String, default: null },
});

const emit = defineEmits(['update:block', 'duplicate', 'toggleActive', 'delete', 'insertAbove', 'insertBelow']);
const { isDark } = useTheme();
const uploadError = ref('');

const isCorrectOption = (question, option) => {
    if (Array.isArray(question.correct_options)) return question.correct_options.includes(option);
    if (typeof question.correct_answer === 'string') return question.correct_answer === option;
    return false;
};

const textMarkdownBody = computed(() => {
    const c = props.block.content || {};
    if (typeof c.markdown === 'string' && c.markdown.trim() !== '') return c.markdown;
    if (typeof c.body === 'string' && c.body.trim() !== '') return c.body;
    const parts = [];
    if (typeof c.opening === 'string' && c.opening.trim() !== '') {
        parts.push(c.opening.trim(), '');
    }
    if (Array.isArray(c.key_points) && c.key_points.length) {
        parts.push('## Key Points', ...c.key_points.map((p) => `- ${String(p ?? '').trim()}`).filter(Boolean), '');
    }
    if (Array.isArray(c.exam_focus) && c.exam_focus.length) {
        parts.push('## Exam Focus', ...c.exam_focus.map((p) => `- ${String(p ?? '').trim()}`).filter(Boolean), '');
    }
    if (typeof c.must_know === 'string' && c.must_know.trim() !== '') {
        parts.push('## Must Know', `> ${c.must_know.trim()}`, '');
    }
    if (typeof c.exam_tip === 'string' && c.exam_tip.trim() !== '') {
        parts.push('## Exam Tip', c.exam_tip.trim(), '');
    }
    if (typeof c.caution === 'string' && c.caution.trim() !== '') {
        parts.push('## Caution', c.caution.trim(), '');
    }
    return parts.join('\n').trim();
});

const quizQuestionCount = computed(() => {
    const questions = props.block.content?.questions;
    return Array.isArray(questions) ? questions.length : 0;
});

const inputClass = computed(() => [
    'w-full border rounded p-2 text-sm',
    isDark.value ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900',
]);

const buttonClass = computed(() => [
    'text-xs px-2 py-1 border rounded',
    isDark.value ? 'border-gray-600 text-gray-200 hover:bg-gray-700' : 'border-gray-300 text-gray-700 hover:bg-gray-50',
]);

const updateContent = (key, value) => {
    emit('update:block', {
        ...props.block,
        content: {
            ...(props.block.content || {}),
            [key]: value,
        },
    });
};

const updateType = (nextType) => {
    const nextContent =
        nextType === 'image'
            ? {
                  src: props.block.content?.src || '',
                  alt: props.block.content?.alt || '',
                  caption: props.block.content?.caption || '',
              }
            : nextType === 'quiz'
              ? {
                    questions: Array.isArray(props.block.content?.questions) ? props.block.content.questions : [],
                }
              : {
                    subtopic_id: props.block.content?.subtopic_id || '',
                    markdown: textMarkdownBody.value || '',
                };

    emit('update:block', {
        ...props.block,
        type: nextType,
        content: nextContent,
    });
};

const onImageSelected = async (event) => {
    uploadError.value = '';
    const file = event.target?.files?.[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('image', file);

    try {
        const uploadRoute = props.studyNoteId
            ? route('admin.content.study-notes.blocks.upload-image', { studyNote: props.studyNoteId })
            : route('admin.content.study-notes.upload-image');

        const { data } = await axios.post(uploadRoute, formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        updateContent('src', data.url);
    } catch (error) {
        uploadError.value = error?.response?.data?.message || 'Upload failed.';
    } finally {
        event.target.value = '';
    }
};
</script>
