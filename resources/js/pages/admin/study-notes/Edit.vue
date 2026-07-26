<template>
    <AdminLayout page-title="Edit Study Note">
        <div :class="['p-6', isDarkMode ? 'bg-gray-900 text-white' : 'bg-white text-gray-900']">
            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li>
                            <Link
                                :href="route('admin.content.study-notes.index')"
                                :class="['transition-colors', isDarkMode ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']"
                            >
                                Study Notes
                            </Link>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg :class="['h-6 w-6', isDarkMode ? 'text-gray-500' : 'text-gray-400']" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"
                                    ></path>
                                </svg>
                                <span :class="['ml-1 text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Edit Study Note</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center justify-between">
                    <div>
                        <h1 :class="['mt-4 text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Edit Study Note</h1>
                        <p :class="['mt-1 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Topic: {{ studyNote.topic?.name }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            @click="togglePreview"
                            :class="[
                                'inline-flex items-center rounded-md border px-4 py-2 text-sm font-medium focus:ring-2 focus:ring-offset-2 focus:outline-none',
                                isDarkMode
                                    ? 'border-gray-600 bg-gray-800 text-gray-300 hover:bg-gray-700 focus:ring-gray-500'
                                    : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus:ring-gray-500',
                            ]"
                        >
                            <Eye v-if="!showPreview" class="mr-2 h-4 w-4" />
                            <EyeOff v-else class="mr-2 h-4 w-4" />
                            {{ showPreview ? 'Edit Mode' : 'Preview' }}
                        </button>
                    </div>
                </div>
            </div>

            <div :class="['rounded-lg shadow-sm', isDarkMode ? 'bg-gray-800' : 'bg-white']">
                <!-- Preview Mode -->
                <div v-if="showPreview" :class="['p-6', isDarkMode ? 'bg-gray-800' : 'bg-white']">
                    <div v-if="previewHtml" :class="['prose prose-md max-w-none', isDarkMode ? 'prose-invert' : '']" v-html="previewHtml"></div>
                    <p v-else :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                        No previewable content yet. Add markdown or study note blocks to see a preview.
                    </p>
                </div>

                <!-- Edit Mode -->
                <form v-else @submit.prevent="submit" :class="['space-y-6 p-6', isDarkMode ? 'bg-gray-800' : 'bg-white']">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label for="title" :class="labelClass">Title *</label>
                            <input id="title" v-model="form.title" type="text" :class="inputClass(form.errors.title)" required />
                            <div v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</div>
                        </div>

                        <div>
                            <label for="level" :class="labelClass">Level *</label>
                            <select id="level" v-model="form.level" :class="inputClass(form.errors.level)" required>
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                            <div v-if="form.errors.level" class="mt-2 text-sm text-red-600">{{ form.errors.level }}</div>
                        </div>
                    </div>

                    <!-- Status and Reading Time -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    :class="[
                                        'h-4 w-4 rounded text-indigo-600 focus:ring-indigo-500',
                                        isDarkMode ? 'border-gray-600 bg-gray-700' : 'border-gray-300 bg-white',
                                    ]"
                                />
                                <span :class="['ml-2 text-sm font-medium', isDarkMode ? 'text-gray-200' : 'text-gray-700']">Active</span>
                            </label>
                            <p :class="['mt-1 text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                Inactive study notes won't be shown to students
                            </p>
                        </div>

                        <div>
                            <label for="estimated_read_time" :class="labelClass"> Estimated Read Time (seconds) </label>
                            <input
                                id="estimated_read_time"
                                v-model.number="form.estimated_read_time"
                                type="number"
                                min="60"
                                step="60"
                                :class="inputClass(form.errors.estimated_read_time)"
                            />
                            <p :class="['mt-1 text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                {{ Math.round(form.estimated_read_time / 60) }} minutes
                            </p>
                        </div>
                    </div>

                    <!-- AI Prompt -->
                    <div>
                        <label for="ai_prompt" :class="labelClass"> AI Prompt (for regeneration) </label>
                        <textarea
                            id="ai_prompt"
                            v-model="form.ai_prompt"
                            rows="3"
                            :class="inputClass(form.errors.ai_prompt)"
                            placeholder="Custom prompt for AI content regeneration"
                        ></textarea>
                        <div v-if="form.errors.ai_prompt" class="mt-2 text-sm text-red-600">{{ form.errors.ai_prompt }}</div>
                    </div>

                    <!-- Learn objectives -->
                    <div>
                        <label :class="labelClass">Learn objectives</label>
                        <div class="space-y-2">
                            <div v-for="(objective, index) in form.learn_objectives" :key="index" class="flex gap-2">
                                <input
                                    v-model="form.learn_objectives[index]"
                                    type="text"
                                    :class="['flex-1', ...inputClass()]"
                                    placeholder="Enter a learn objective"
                                />
                                <button
                                    @click="removeObjective(index)"
                                    type="button"
                                    :class="['hover:text-red-800', isDarkMode ? 'text-red-400' : 'text-red-600']"
                                >
                                    <X class="h-5 w-5" />
                                </button>
                            </div>
                            <button
                                @click="addObjective"
                                type="button"
                                :class="[
                                    'inline-flex items-center rounded-md border px-3 py-1 text-sm font-medium shadow-sm focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none',
                                    isDarkMode
                                        ? 'border-gray-600 bg-gray-700 text-gray-300 hover:bg-gray-600'
                                        : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                                ]"
                            >
                                <Plus class="mr-1 h-4 w-4" />
                                Add Objective
                            </button>
                        </div>
                    </div>

                    <div>
                        <label :class="['mb-2 block text-sm font-medium', isDarkMode ? 'text-gray-200' : 'text-gray-700']">Content Blocks</label>
                        <BlockEditor :blocks="blocks" :study-note-id="studyNote.id" @update:blocks="(nextBlocks) => (blocks = nextBlocks)" />
                    </div>

                    <!-- Form Actions -->
                    <div :class="['flex justify-end space-x-3 border-t pt-6', isDarkMode ? 'border-gray-600' : 'border-gray-200']">
                        <Link
                            :href="route('admin.content.study-notes.index')"
                            :class="[
                                'inline-flex items-center rounded-md border px-4 py-2 text-sm font-medium shadow-sm focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none',
                                isDarkMode
                                    ? 'border-gray-600 bg-gray-700 text-gray-300 hover:bg-gray-600'
                                    : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            :class="[
                                'inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white shadow-sm focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50',
                                isDarkMode ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-indigo-600 hover:bg-indigo-700',
                            ]"
                        >
                            <svg
                                v-if="form.processing"
                                class="mr-3 -ml-1 h-5 w-5 animate-spin text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                            {{ form.processing ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import BlockEditor from '@/components/study-notes/BlockEditor.vue';
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import DOMPurify from 'dompurify';
import { Eye, EyeOff, Plus, X } from 'lucide-vue-next';
import { marked } from 'marked';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    studyNote: Object,
    levels: Array,
});

const blocks = ref(props.studyNote.blocks || []);
const { isDark } = useTheme();
const isDarkMode = computed(() => isDark.value);

const form = useForm({
    title: props.studyNote.title || '',
    level: props.studyNote.level || 'beginner',
    is_active: props.studyNote.is_active ?? true,
    ai_prompt: props.studyNote.ai_prompt || '',
    learn_objectives: props.studyNote.learn_objectives || [],
    estimated_read_time: props.studyNote.estimated_read_time || 300,
});

const showPreview = ref(false);

const inputClass = (error = '') => [
    'mt-1 block w-full px-3 py-2 rounded-lg border text-sm transition-colors focus:ring-indigo-500 focus:border-indigo-500',
    isDarkMode.value ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
    error ? 'border-red-500' : '',
];

const labelClass = computed(() => ['block text-sm font-medium mb-1', isDarkMode.value ? 'text-gray-200' : 'text-gray-700']);

const togglePreview = () => {
    showPreview.value = !showPreview.value;
};

const markdownToHtml = (markdown) => DOMPurify.sanitize(marked(markdown));

const previewMarkdown = computed(() => {
    if (!blocks.value.length) return '';

    return blocks.value
        .map((block, index) => {
            const content = block.content || {};
            const sectionTitle = content.subtopic_id || content.subtopic_title || content.title || `Block ${index + 1}`;
            const lines = [`### ${sectionTitle}`];

            if (block.type === 'image' && content.src) {
                lines.push('', `![${content.alt || 'Study image'}](${content.src})`);
                if (content.caption) {
                    lines.push('', `*${content.caption}*`);
                }
                return lines.join('\n');
            }

            if (typeof content.markdown === 'string' && content.markdown.trim()) {
                lines.push('', content.markdown.trim());
                return lines.join('\n');
            }

            if (content.opening) {
                lines.push('', content.opening);
            }

            if (Array.isArray(content.key_points) && content.key_points.length) {
                lines.push('', '**Key Points**', ...content.key_points.map((point) => `- ${point}`));
            }

            if (Array.isArray(content.exam_focus) && content.exam_focus.length) {
                lines.push('', '**Exam Focus**', ...content.exam_focus.map((item) => `- ${item}`));
            }

            if (content.must_know) {
                lines.push('', '**Must Know**', `> ${content.must_know}`);
            }

            if (content.formula) {
                lines.push('', '**Formula**', `\`${content.formula}\``);
            }

            if (content.mnemonic) {
                lines.push('', '**Mnemonic**', `> ${content.mnemonic}`);
            }

            if (Array.isArray(content.process) && content.process.length) {
                lines.push('', '**Process**', ...content.process.map((step, processIndex) => `${processIndex + 1}. ${step}`));
            }

            if (Array.isArray(content.comparison) && content.comparison.length) {
                lines.push('', '**Comparison**');
                content.comparison.forEach((row) => {
                    const left = row.concept_a || 'N/A';
                    const right = row.concept_b || 'N/A';
                    const attribute = row.attribute || 'No attribute provided';
                    lines.push(`- ${left} vs ${right}: ${attribute}`);
                });
            }

            if (Array.isArray(content.table) && content.table.length) {
                lines.push('', '**Table**');
                content.table.forEach((tableItem) => {
                    if (Array.isArray(tableItem.headers) && tableItem.headers.length) {
                        lines.push(`- Headers: ${tableItem.headers.join(' | ')}`);
                    }
                    if (Array.isArray(tableItem.rows) && tableItem.rows.length) {
                        tableItem.rows.forEach((row) => {
                            if (Array.isArray(row)) {
                                lines.push(`  - ${row.join(' | ')}`);
                            }
                        });
                    }
                });
            }

            if (content.example) {
                lines.push('', '**Example**', content.example);
            }

            if (content.cross_reference) {
                lines.push('', '**Related**', content.cross_reference);
            }

            if (content.caution) {
                lines.push('', '**Caution**', `> ${content.caution}`);
            }

            if (content.exam_tip) {
                lines.push('', '**Exam Tip**', content.exam_tip);
            }

            return lines.join('\n');
        })
        .join('\n\n---\n\n');
});

const previewHtml = computed(() => {
    if (!previewMarkdown.value) return '';
    return markdownToHtml(previewMarkdown.value);
});

const addObjective = () => {
    form.learn_objectives.push('');
};
const removeObjective = (index) => {
    form.learn_objectives.splice(index, 1);
};

function submit() {
    form.patch(route('admin.content.study-notes.update', props.studyNote.id));
}
</script>

<style scoped>
.prose {
    max-width: none;
}
.prose h1 {
    font-size: 1.875rem;
    font-weight: 700;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}
.prose h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-top: 1.25rem;
    margin-bottom: 0.75rem;
}
.prose h3 {
    font-size: 1.25rem;
    font-weight: 500;
    margin-top: 1rem;
    margin-bottom: 0.5rem;
}
.prose p {
    margin-bottom: 1rem;
}
.prose ul {
    list-style-type: disc;
    list-style-position: inside;
    margin-bottom: 1rem;
}
.prose ol {
    list-style-type: decimal;
    list-style-position: inside;
    margin-bottom: 1rem;
}
.prose li {
    margin-bottom: 0.5rem;
}
.prose code {
    background-color: #f3f4f6;
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
}
.prose pre {
    background-color: #1f2937;
    color: #f9fafb;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin-bottom: 1rem;
}
.prose pre code {
    background-color: transparent;
    padding: 0;
}
.prose blockquote {
    border-left: 4px solid #d1d5db;
    padding-left: 1rem;
    font-style: italic;
    margin: 1rem 0;
}
.prose-invert h1,
.prose-invert h2,
.prose-invert h3,
.prose-invert p,
.prose-invert ul,
.prose-invert ol,
.prose-invert li {
    color: #f9fafb;
}
.prose-invert code {
    background-color: #374151;
    color: #f9fafb;
}
.prose-invert blockquote {
    border-left-color: #6b7280;
    color: #d1d5db;
}
</style>
