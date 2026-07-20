<script setup>
import StudyNoteBlockRenderer from '@/components/learn/StudyNoteBlockRenderer.vue';
import StudyLayout from '@/layouts/StudyLayout.vue';
import { renderStudyNoteMarkdown } from '@/utils/studyNoteMarkdown';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { Minus, Plus } from 'lucide-vue-next';
import { computed, inject, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    productSlug: { type: String, required: true },
    course: { type: Object, required: true },
    selectedTopic: { type: Object, default: null },
    studyNote: { type: Object, default: null },
    blocks: { type: Array, default: () => [] },
});
const isDarkMode = inject('isDarkMode', { value: false });
const effectiveDarkMode = computed(() => {
    if (Boolean(isDarkMode?.value)) return true;
    if (typeof document !== 'undefined') {
        return document.documentElement.classList.contains('dark');
    }
    return false;
});

const productBridge = computed(() => ({
    name: props.course?.name || 'Course',
    slug: props.productSlug || '',
}));

const normalizedBlocks = computed(() =>
    (props.blocks || []).map((block) => ({
        ...block,
        is_completed: false,
        is_accessible: true,
    })),
);

const editingBlockId = ref(null);
const editForm = ref(null);
const editError = ref('');
const imageDrafts = ref({});
const imageUploading = ref(false);

const handleTopicSelect = (topicId, topic) => {
    if (!topic) return;
    router.visit(
        route('admin.learn.study-notes.workspace.topic', {
            product: props.productSlug,
            topicSlug: topic.slug,
        }),
    );
};

const toggleBlockActive = async (block) => {
    if (!props.studyNote?.id || !block?.id) return;
    await axios.patch(
        route('admin.content.study-notes.blocks.update', {
            studyNote: props.studyNote.id,
            block: block.id,
        }),
        { is_active: !block.is_active },
    );
    router.reload({ only: ['blocks', 'studyNote'] });
};

const deleteBlock = async (block) => {
    if (!props.studyNote?.id || !block?.id) return;
    if (!window.confirm('Delete this block? This cannot be undone.')) return;
    await axios.delete(
        route('admin.content.study-notes.blocks.destroy', {
            studyNote: props.studyNote.id,
            block: block.id,
        }),
    );
    router.reload({ only: ['blocks', 'studyNote'] });
};

const toString = (value) => (typeof value === 'string' ? value : '');
const toArray = (value) => (Array.isArray(value) ? value.map((item) => String(item ?? '')).filter((item) => item.trim() !== '') : []);
const titleizeKey = (key) => key.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());
const keyFromTitle = (title) =>
    toString(title)
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '');

const buildEditForm = (block) => {
    const content = block?.content;
    const emptyForm = {
        mode: 'structured',
        subtopic_id: '',
        key_points: [''],
        key_points_title: 'Key Points',
        exam_focus: [''],
        exam_focus_title: 'Exam Focus',
        custom_sections: [],
        markdown: '',
        image: { src: '', alt: '', caption: '' },
        extra: {},
    };

    if (block?.type === 'image') {
        emptyForm.mode = 'image';
        emptyForm.image = {
            src: toString(content?.src),
            alt: toString(content?.alt),
            caption: toString(content?.caption),
        };
        return emptyForm;
    }

    if (block?.type === 'quiz' && Array.isArray(content?.questions)) {
        emptyForm.mode = 'quiz';
        const questions = [];
        for (const q of content.questions) {
            questions.push({
                content: toString(q.content ?? q.question ?? ''),
                options: Array.isArray(q.options) ? [...q.options] : [],
                correct_options: Array.isArray(q.correct_options) ? [...q.correct_options] : q.correct_answer ? [q.correct_answer] : [],
                justifications: Array.isArray(q.justifications) ? [...q.justifications] : [],
            });
        }
        emptyForm.questions = questions;
        return emptyForm;
    }

    const structured = getStructuredContent(content);
    if (structured) {
        emptyForm.mode = 'structured';
        emptyForm.subtopic_id = toString(structured.subtopic_id);
        emptyForm.key_points = toArray(structured.key_points);
        emptyForm.key_points_title = toString(structured.key_points_title) || 'Key Points';
        emptyForm.exam_focus = toArray(structured.exam_focus);
        emptyForm.exam_focus_title = toString(structured.exam_focus_title) || 'Exam Focus';

        const knownKeys = new Set(['subtopic_id', 'opening', 'key_points', 'exam_focus', 'key_points_title', 'exam_focus_title']);

        const dynamicSectionMap = {};
        Object.entries(structured).forEach(([key, value]) => {
            if (knownKeys.has(key) || key.endsWith('_title')) return;
            if (!Array.isArray(value)) return;
            dynamicSectionMap[key] = {
                key,
                title: toString(structured[`${key}_title`]) || titleizeKey(key),
                items: toArray(value),
            };
        });

        emptyForm.custom_sections = Object.values(dynamicSectionMap);
        return emptyForm;
    }

    emptyForm.mode = 'markdown';
    emptyForm.markdown = extractMarkdownString(content);
    emptyForm.subtopic_id = typeof content === 'object' && content && !Array.isArray(content) ? toString(content.subtopic_id) : '';
    return emptyForm;
};

const startEditBlock = (block) => {
    if (!block?.id) return;
    editingBlockId.value = block.id;
    editError.value = '';
    editForm.value = buildEditForm(block);
};

const cancelEditBlock = () => {
    editingBlockId.value = null;
    editError.value = '';
    editForm.value = null;
};

const addListItem = (field) => {
    if (!editForm.value) return;
    editForm.value[field].push('');
};

const removeListItem = (field, index) => {
    if (!editForm.value) return;
    editForm.value[field].splice(index, 1);
    if (editForm.value[field].length === 0) editForm.value[field].push('');
};

const addCustomSection = () => {
    if (!editForm.value) return;
    editForm.value.custom_sections.push({
        key: '',
        title: '',
        items: [''],
    });
};

const removeCustomSection = (index) => {
    if (!editForm.value) return;
    editForm.value.custom_sections.splice(index, 1);
};

const addCustomSectionItem = (sectionIndex) => {
    if (!editForm.value) return;
    editForm.value.custom_sections[sectionIndex].items.push('');
};

const removeCustomSectionItem = (sectionIndex, itemIndex) => {
    if (!editForm.value) return;
    const section = editForm.value.custom_sections[sectionIndex];
    section.items.splice(itemIndex, 1);
    if (section.items.length === 0) section.items.push('');
};

// Quiz editing helpers
const addQuizQuestion = () => {
    if (!editForm.value) return;
    editForm.value.questions.push({
        content: '',
        options: ['', '', '', ''],
        correct_options: [],
        justifications: ['', '', '', ''],
    });
};

const removeQuizQuestion = (index) => {
    if (!editForm.value) return;
    editForm.value.questions.splice(index, 1);
};

const addQuizOption = (questionIndex) => {
    if (!editForm.value) return;
    const q = editForm.value.questions[questionIndex];
    if (!q) return;
    q.options.push('');
    q.correct_options.push('');
    q.justifications.push('');
};

const removeQuizOption = (questionIndex, optionIndex) => {
    if (!editForm.value) return;
    const q = editForm.value.questions[questionIndex];
    if (!q || q.options.length <= 2) return;
    q.options.splice(optionIndex, 1);
    q.correct_options.splice(optionIndex, 1);
    q.justifications.splice(optionIndex, 1);
};

const addQuizJustification = (questionIndex) => {
    if (!editForm.value) return;
    const q = editForm.value.questions[questionIndex];
    if (!q) return;
    q.justifications.push('');
};

const removeQuizJustification = (questionIndex, justIndex) => {
    if (!editForm.value) return;
    const q = editForm.value.questions[questionIndex];
    if (!q) return;
    q.justifications.splice(justIndex, 1);
};

const onOptionCorrect = (question, optionIndex, event) => {
    if (!question.correct_options) return;
    const value = question.options[optionIndex];
    if (event.target.checked) {
        if (!question.correct_options.includes(value)) {
            question.correct_options.push(value);
        }
    } else {
        question.correct_options = question.correct_options.filter((v) => v !== value);
    }
};

const cleanedList = (field) => {
    if (!editForm.value) return [];
    return editForm.value[field].map((item) => item.trim()).filter(Boolean);
};

const saveBlockEdit = async (block) => {
    if (!props.studyNote?.id || !block?.id) return;

    if (!editForm.value) {
        editError.value = 'Nothing to save.';
        return;
    }

    let content = {};
    if (editForm.value.mode === 'quiz') {
        const questions = (editForm.value.questions || [])
            .filter((q) => (q.content || '').trim() !== '' && (q.options || []).some((o) => (o || '').trim() !== ''))
            .map((q) => {
                const options = (q.options || []).map((o) => (o || '').trim()).filter(Boolean);
                const correct_options = (q.correct_options || []).map((c) => (c || '').trim()).filter((c) => options.includes(c));
                const justifications = (q.justifications || []).map((j) => (j || '').trim()).filter(Boolean);
                return {
                    content: (q.content || '').trim(),
                    options,
                    correct_options,
                    justifications: justifications.length > 0 ? justifications : undefined,
                };
            });
        content = { questions };
    } else if (editForm.value.mode === 'image') {
        const draft = getImageDraft(block);
        content = {
            src: toString(draft.src).trim(),
            alt: toString(draft.alt).trim(),
            caption: toString(draft.caption).trim(),
        };
    } else if (editForm.value.mode === 'markdown') {
        content = {
            subtopic_id: toString(editForm.value.subtopic_id).trim(),
            markdown: toString(editForm.value.markdown).trim(),
        };
    } else {
        const existing = getStructuredContent(block.content) || {};
        content = {
            ...existing,
            subtopic_id: toString(editForm.value.subtopic_id).trim(),
            key_points: cleanedList('key_points'),
            key_points_title: toString(editForm.value.key_points_title).trim(),
            exam_focus: cleanedList('exam_focus'),
            exam_focus_title: toString(editForm.value.exam_focus_title).trim(),
        };

        editForm.value.custom_sections.forEach((section, idx) => {
            const normalizedTitle = toString(section.title).trim();
            const fallbackKey = `section_${idx + 1}`;
            const normalizedKey = keyFromTitle(section.key) || keyFromTitle(normalizedTitle) || fallbackKey;
            const items = (section.items || []).map((item) => toString(item).trim()).filter(Boolean);
            if (items.length) {
                content[normalizedKey] = items;
                if (normalizedTitle) content[`${normalizedKey}_title`] = normalizedTitle;
            }
        });
    }

    const cleanedContent = Object.fromEntries(
        Object.entries(content).filter(([, value]) => {
            if (typeof value === 'string') return value.trim() !== '';
            if (Array.isArray(value)) return value.length > 0;
            if (value && typeof value === 'object') return Object.keys(value).length > 0;
            return value != null;
        }),
    );

    editError.value = '';
    await axios.patch(
        route('admin.content.study-notes.blocks.update', {
            studyNote: props.studyNote.id,
            block: block.id,
        }),
        {
            content: cleanedContent,
        },
    );

    cancelEditBlock();
    router.reload({ only: ['blocks', 'studyNote'] });
};

const getImageDraft = (block) => {
    const key = String(block.id);
    if (!imageDrafts.value[key]) {
        imageDrafts.value[key] = {
            src: toString(block.content?.src),
            alt: toString(block.content?.alt),
            caption: toString(block.content?.caption),
        };
    }
    return imageDrafts.value[key];
};

const saveImageBlock = async (block) => {
    if (!props.studyNote?.id || !block?.id) return;
    const draft = getImageDraft(block);
    await axios.patch(
        route('admin.content.study-notes.blocks.update', {
            studyNote: props.studyNote.id,
            block: block.id,
        }),
        {
            content: {
                src: toString(draft.src).trim(),
                alt: toString(draft.alt).trim(),
                caption: toString(draft.caption).trim(),
            },
        },
    );
    router.reload({ only: ['blocks', 'studyNote'] });
};

const uploadImageForDraft = async (event, block) => {
    const file = event?.target?.files?.[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('image', file);
    if (props.course?.id) {
        formData.append('course_id', String(props.course.id));
    }

    imageUploading.value = true;
    try {
        const { data } = await axios.post(route('admin.content.study-notes.upload-image'), formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        const draft = getImageDraft(block);
        draft.src = data?.url || '';
    } catch (error) {
        const message = error?.response?.data?.message || 'Image upload failed.';
        window.alert(message);
    } finally {
        imageUploading.value = false;
        if (event?.target) event.target.value = '';
    }
};

const insertManualBlock = async (sortOrder, type = 'text') => {
    if (!props.studyNote?.id) return;
    const payload =
        type === 'image'
            ? {
                  type: 'image',
                  content: { src: '', alt: '', caption: '' },
                  sort_order: sortOrder,
                  difficulty_levels: ['advanced'],
              }
            : {
                  type: 'text',
                  content: { subtopic_id: '', markdown: '' },
                  sort_order: sortOrder,
                  difficulty_levels: ['advanced'],
              };

    try {
        const { data } = await axios.post(
            route('admin.content.study-notes.blocks.store', {
                studyNote: props.studyNote.id,
            }),
            payload,
        );
        if (type === 'image' && data?.id) {
            editingBlockId.value = data.id;
            editForm.value = buildEditForm(data);
        }
        router.reload({ only: ['blocks', 'studyNote'] });
    } catch (error) {
        const message = error?.response?.data?.message || 'Unable to add block right now.';
        window.alert(message);
    }
};

const renderMarkdown = (raw) => {
    if (!raw) return '';
    const markdown = extractMarkdownString(raw);
    if (!markdown) return '';
    return renderStudyNoteMarkdown(markdown);
};

const extractMarkdownString = (raw) => {
    if (raw == null) return '';
    let current = raw;
    for (let depth = 0; depth < 4; depth++) {
        if (typeof current === 'string') {
            const trimmed = current.trim();
            if (trimmed.startsWith('{') && /"markdown"\s*:/.test(trimmed)) {
                try {
                    current = JSON.parse(trimmed);
                    continue;
                } catch {
                    return current;
                }
            }
            return current;
        }
        if (typeof current === 'object') {
            if (typeof current.markdown === 'string') return current.markdown;
            if (typeof current.body === 'string') return current.body;
            if (typeof current.text === 'string') return current.text;
            return '';
        }
        return '';
    }
    return typeof current === 'string' ? current : '';
};

const hasMarkdownBody = (content) => {
    if (!content || typeof content !== 'object' || Array.isArray(content)) return false;
    const md = content.markdown ?? content.body;
    return typeof md === 'string' && md.trim().length > 0;
};

const isLegacyStructuredContent = (content) => {
    if (!content || typeof content !== 'object' || Array.isArray(content)) return false;
    if (hasMarkdownBody(content)) return false;
    if (typeof content.opening === 'string' && content.opening.trim() !== '') return true;
    if (Array.isArray(content.key_points) && content.key_points.some((item) => String(item ?? '').trim() !== '')) return true;
    if (Array.isArray(content.exam_focus) && content.exam_focus.some((item) => String(item ?? '').trim() !== '')) return true;
    if (typeof content.must_know === 'string' && content.must_know.trim() !== '') return true;
    if (typeof content.formula === 'string' && content.formula.trim() !== '') return true;
    if (typeof content.mnemonic === 'string' && content.mnemonic.trim() !== '') return true;
    if (Array.isArray(content.comparison) && content.comparison.length > 0) return true;
    if (Array.isArray(content.process) && content.process.some((item) => String(item ?? '').trim() !== '')) return true;
    if (Array.isArray(content.table) && content.table.length > 0) return true;
    if (typeof content.example === 'string' && content.example.trim() !== '') return true;
    if (typeof content.cross_reference === 'string' && content.cross_reference.trim() !== '') return true;
    if (typeof content.caution === 'string' && content.caution.trim() !== '') return true;
    if (typeof content.exam_tip === 'string' && content.exam_tip.trim() !== '') return true;
    return false;
};

const getStructuredContent = (raw) => {
    if (raw && typeof raw === 'object' && !Array.isArray(raw) && isLegacyStructuredContent(raw)) {
        return raw;
    }
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (trimmed.startsWith('{')) {
            try {
                const parsed = JSON.parse(trimmed);
                if (parsed && typeof parsed === 'object' && !Array.isArray(parsed) && isLegacyStructuredContent(parsed)) {
                    return parsed;
                }
            } catch {
                return null;
            }
        }
    }
    return null;
};

const stringifyContent = (content) => {
    if (content == null) return 'No content available.';
    if (typeof content === 'string') return content;
    try {
        return JSON.stringify(content, null, 2);
    } catch {
        return String(content);
    }
};

const safeImageSrc = (src) => {
    if (typeof src !== 'string' || !src.trim()) return '';
    try {
        const url = new URL(src.trim(), typeof window !== 'undefined' ? window.location.origin : undefined);
        if (!['http:', 'https:'].includes(url.protocol)) return '';
        // APP_URL may omit :8000 while the app runs on another origin; these files always live under our public/.
        if (typeof window !== 'undefined' && url.pathname.startsWith('/images/study-notes/')) {
            return new URL(`${url.pathname}${url.search}${url.hash}`, window.location.origin).toString();
        }
        return url.toString();
    } catch {
        return '';
    }
};

/** Image blocks may include stray structured keys (e.g. key_points); still read src for display. */
const imageBlockContent = (block) => {
    if (!block || block.type !== 'image') return null;
    let raw = block.content;
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (trimmed.startsWith('{')) {
            try {
                raw = JSON.parse(trimmed);
            } catch {
                return null;
            }
        }
    }
    return raw && typeof raw === 'object' && !Array.isArray(raw) ? raw : null;
};

const imageBlockSrc = (block) => {
    const content = imageBlockContent(block);
    const src = content && typeof content.src === 'string' ? content.src : '';
    return safeImageSrc(src);
};
</script>

<template>
    <StudyLayout
        :course="course"
        :product="productBridge"
        :current-topic-id="selectedTopic?.id || null"
        :topic-name="selectedTopic?.name || 'Study Notes Workspace'"
        :blocks="normalizedBlocks"
        :show-blocks-sidebar="!!selectedTopic"
        :show-blocks-progress-header="false"
        index-route-name="admin.learn.study-notes.workspace"
        :back-url="route('admin.content.study-notes.index')"
        back-text="All Courses"
        :on-topic-navigate="handleTopicSelect"
    >
        <div class="p-6">
            <div v-if="!selectedTopic" class="rounded-xl border border-dashed border-gray-300 p-8 text-center dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Select a topic from the left sidebar</h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Choose any topic to view or edit study notes.</p>
            </div>

            <div v-else>
                <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ selectedTopic.name }}</h1>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ studyNote ? `Latest note: ${studyNote.title}` : 'No study note exists for this topic yet.' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <Link
                                v-if="studyNote"
                                :href="route('admin.content.study-notes.edit', studyNote.id)"
                                class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700"
                            >
                                Edit Full Note
                            </Link>
                            <Link
                                v-if="!studyNote"
                                :href="route('admin.content.study-notes.create', { topic_id: selectedTopic.id })"
                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white hover:bg-indigo-700"
                            >
                                Create
                            </Link>
                        </div>
                    </div>
                </div>

                <div id="workspace-note-content" v-if="studyNote && normalizedBlocks.length" class="space-y-4">
                    <article
                        v-for="(block, index) in normalizedBlocks"
                        :key="block.id || index"
                        class="rounded-lg border border-gray-200 bg-white p-5 text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
                        :class="!block.is_active ? 'opacity-60' : ''"
                        :id="`block-${block.id}`"
                    >
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h3 v-if="block.title" class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ block.title }}</h3>
                            <div class="flex items-center gap-2">
                                <span
                                    v-if="block.is_active === false"
                                    class="rounded-full bg-amber-100 px-2 py-1 text-xs text-amber-800 dark:bg-amber-900/30 dark:text-amber-300"
                                >
                                    Inactive
                                </span>
                                <button
                                    class="rounded px-2 py-1 text-xs text-white"
                                    :class="editingBlockId === block.id ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700'"
                                    @click="editingBlockId === block.id ? cancelEditBlock() : startEditBlock(block)"
                                >
                                    {{ editingBlockId === block.id ? 'Cancel Edit' : 'Edit' }}
                                </button>
                                <button
                                    v-if="editingBlockId !== block.id"
                                    class="rounded bg-gray-600 px-2 py-1 text-xs text-white hover:bg-gray-700"
                                    @click="toggleBlockActive(block)"
                                >
                                    {{ block.is_active ? 'Inactive' : 'Activate' }}
                                </button>
                                <button
                                    v-if="editingBlockId !== block.id"
                                    class="rounded bg-red-600 px-2 py-1 text-xs text-white hover:bg-red-700"
                                    @click="deleteBlock(block)"
                                >
                                    Delete
                                </button>
                                <button
                                    v-if="editingBlockId !== block.id"
                                    class="rounded bg-emerald-600 px-2 py-1 text-xs text-white hover:bg-emerald-700"
                                    @click="insertManualBlock((block.sort_order ?? index) + 1, 'text')"
                                >
                                    Add Text Below
                                </button>
                                <button
                                    v-if="editingBlockId !== block.id"
                                    class="rounded bg-teal-600 px-2 py-1 text-xs text-white hover:bg-teal-700"
                                    @click="insertManualBlock((block.sort_order ?? index) + 1, 'image')"
                                >
                                    Add Image Below
                                </button>
                            </div>
                        </div>
                        <div v-if="editingBlockId === block.id && (editForm?.mode || editForm?.value?.mode) === 'quiz'" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Questions</span>
                                <button
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                    title="Add question"
                                    aria-label="Add question"
                                    @click="addQuizQuestion"
                                >
                                    <Plus class="h-4 w-4" />
                                </button>
                            </div>

                            <div
                                v-for="(q, qi) in editForm.questions"
                                :key="`quiz-q-${qi}`"
                                class="space-y-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">Question {{ qi + 1 }}</span>
                                    <button
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                        title="Remove question"
                                        aria-label="Remove question"
                                        @click="removeQuizQuestion(qi)"
                                    >
                                        <Minus class="h-4 w-4" />
                                    </button>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Question Text</label>
                                    <textarea
                                        v-model="q.content"
                                        rows="3"
                                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        placeholder="Enter the question text..."
                                    />
                                </div>

                                <div>
                                    <div class="mb-1 flex items-center justify-between">
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400"
                                            >Options <span class="font-normal text-gray-400">(check correct answers)</span></label
                                        >
                                        <button
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                            title="Add option"
                                            @click="addQuizOption(qi)"
                                        >
                                            <Plus class="h-3 w-3" />
                                        </button>
                                    </div>
                                    <div class="space-y-2">
                                        <div v-for="(opt, oi) in q.options" :key="`quiz-opt-${qi}-${oi}`" class="flex items-start gap-2">
                                            <div class="mt-5 flex items-center">
                                                <input
                                                    type="checkbox"
                                                    :checked="(q.correct_options || []).includes(opt)"
                                                    @change="onOptionCorrect(q, oi, $event)"
                                                    class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500"
                                                    title="Mark as correct answer"
                                                />
                                            </div>
                                            <input
                                                v-model="q.options[oi]"
                                                type="text"
                                                class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                :placeholder="`Option ${String.fromCharCode(65 + oi)}`"
                                            />
                                            <button
                                                v-if="q.options.length > 2"
                                                class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                title="Remove option"
                                                @click="removeQuizOption(qi, oi)"
                                            >
                                                <Minus class="h-3 w-3" />
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-1 flex items-center justify-between">
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400"
                                            >Option Justifications <span class="font-normal text-gray-400">(one per option)</span></label
                                        >
                                        <button
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                            title="Add justification"
                                            @click="addQuizJustification(qi)"
                                        >
                                            <Plus class="h-3 w-3" />
                                        </button>
                                    </div>
                                    <div class="space-y-2">
                                        <div
                                            v-for="(just, jji) in q.justifications || []"
                                            :key="`quiz-just-${qi}-${jji}`"
                                            class="flex items-start gap-2"
                                        >
                                            <span class="mt-3 shrink-0 text-xs font-bold text-gray-400">{{ String.fromCharCode(65 + jji) }}.</span>
                                            <textarea
                                                v-model="q.justifications[jji]"
                                                rows="2"
                                                class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                :placeholder="`Justification for option ${String.fromCharCode(65 + jji)}`"
                                            />
                                            <button
                                                v-if="(q.justifications || []).length > 1"
                                                class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                title="Remove justification"
                                                @click="removeQuizJustification(qi, jji)"
                                            >
                                                <Minus class="h-3 w-3" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p v-if="editError" class="text-sm text-red-600 dark:text-red-400">{{ editError }}</p>
                            <div class="flex items-center gap-2">
                                <button class="rounded bg-blue-600 px-3 py-1.5 text-xs text-white hover:bg-blue-700" @click="saveBlockEdit(block)">
                                    Save
                                </button>
                                <button class="rounded bg-gray-600 px-3 py-1.5 text-xs text-white hover:bg-gray-700" @click="cancelEditBlock">
                                    Cancel
                                </button>
                            </div>
                        </div>
                        <div v-else-if="editingBlockId === block.id" class="space-y-3">
                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                <template v-if="editForm.mode === 'image'">
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Image URL</label>
                                        <input
                                            v-model="getImageDraft(block).src"
                                            type="text"
                                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Upload Image</label>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            class="w-full text-sm text-gray-700 dark:text-gray-300"
                                            @change="uploadImageForDraft($event, block)"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Alt Text</label>
                                        <input
                                            v-model="getImageDraft(block).alt"
                                            type="text"
                                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Caption</label>
                                        <input
                                            v-model="getImageDraft(block).caption"
                                            type="text"
                                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <button
                                            class="rounded bg-blue-600 px-3 py-1.5 text-xs text-white hover:bg-blue-700 disabled:opacity-60"
                                            :disabled="imageUploading"
                                            @click="saveImageBlock(block)"
                                        >
                                            {{ imageUploading ? 'Uploading…' : 'Save Image' }}
                                        </button>
                                    </div>
                                </template>

                                <template v-else-if="editForm.mode === 'markdown'">
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Subtopic ID (optional)</label>
                                        <input
                                            v-model="editForm.subtopic_id"
                                            type="text"
                                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            placeholder="e.g. D1L1T1.1"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Markdown Content</label>
                                        <textarea
                                            v-model="editForm.markdown"
                                            rows="10"
                                            class="w-full rounded-md border border-gray-300 bg-white p-3 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        />
                                    </div>
                                </template>

                                <template v-else>
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Subtopic ID (optional)</label>
                                        <input
                                            v-model="editForm.subtopic_id"
                                            type="text"
                                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            placeholder="e.g. D1L1T1.1"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <div class="mb-1 flex items-center justify-end">
                                            <button
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                                title="Add key point"
                                                aria-label="Add key point"
                                                @click="addListItem('key_points')"
                                            >
                                                <Plus class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            v-model="editForm.key_points_title"
                                            type="text"
                                            class="mb-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            :placeholder="titleizeKey('key_points')"
                                        />
                                        <div class="space-y-2">
                                            <div
                                                v-for="(item, itemIndex) in editForm.key_points"
                                                :key="`kp-edit-${itemIndex}`"
                                                class="flex items-center gap-2"
                                            >
                                                <input
                                                    v-model="editForm.key_points[itemIndex]"
                                                    type="text"
                                                    class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                />
                                                <button
                                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                    title="Remove key point"
                                                    aria-label="Remove key point"
                                                    @click="removeListItem('key_points', itemIndex)"
                                                >
                                                    <Minus class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="md:col-span-2">
                                        <div class="mb-1 flex items-center justify-end">
                                            <button
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                                title="Add exam focus item"
                                                aria-label="Add exam focus item"
                                                @click="addListItem('exam_focus')"
                                            >
                                                <Plus class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            v-model="editForm.exam_focus_title"
                                            type="text"
                                            class="mb-2 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            :placeholder="titleizeKey('exam_focus')"
                                        />
                                        <div class="space-y-2">
                                            <div
                                                v-for="(item, itemIndex) in editForm.exam_focus"
                                                :key="`ef-edit-${itemIndex}`"
                                                class="flex items-center gap-2"
                                            >
                                                <input
                                                    v-model="editForm.exam_focus[itemIndex]"
                                                    type="text"
                                                    class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                />
                                                <button
                                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                    title="Remove exam focus item"
                                                    aria-label="Remove exam focus item"
                                                    @click="removeListItem('exam_focus', itemIndex)"
                                                >
                                                    <Minus class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="md:col-span-2">
                                        <div class="mb-2 flex items-center justify-between">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Custom Sections</span>
                                            <button
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                                title="Add section"
                                                aria-label="Add section"
                                                @click="addCustomSection"
                                            >
                                                <Plus class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <div class="space-y-4">
                                            <div
                                                v-for="(section, sectionIndex) in editForm.custom_sections"
                                                :key="`custom-section-${sectionIndex}`"
                                                class="rounded-lg border border-gray-200 p-3 dark:border-gray-700"
                                            >
                                                <div class="mb-2 flex items-center gap-2">
                                                    <input
                                                        v-model="section.title"
                                                        type="text"
                                                        class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                        placeholder="Section title"
                                                    />
                                                    <button
                                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                        title="Remove section"
                                                        aria-label="Remove section"
                                                        @click="removeCustomSection(sectionIndex)"
                                                    >
                                                        <Minus class="h-4 w-4" />
                                                    </button>
                                                </div>
                                                <div class="space-y-2">
                                                    <div
                                                        v-for="(item, itemIndex) in section.items"
                                                        :key="`custom-item-${sectionIndex}-${itemIndex}`"
                                                        class="flex items-center gap-2"
                                                    >
                                                        <input
                                                            v-model="section.items[itemIndex]"
                                                            type="text"
                                                            class="flex-1 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                        />
                                                        <button
                                                            class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 bg-rose-50/90 text-rose-700 transition-colors hover:bg-rose-100 dark:border-rose-700 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/50"
                                                            title="Remove item"
                                                            aria-label="Remove item"
                                                            @click="removeCustomSectionItem(sectionIndex, itemIndex)"
                                                        >
                                                            <Minus class="h-4 w-4" />
                                                        </button>
                                                    </div>
                                                    <button
                                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 bg-emerald-50/90 text-emerald-700 transition-colors hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 dark:hover:bg-emerald-900/50"
                                                        title="Add item"
                                                        aria-label="Add item"
                                                        @click="addCustomSectionItem(sectionIndex)"
                                                    >
                                                        <Plus class="h-4 w-4" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <p v-if="editError" class="text-sm text-red-600 dark:text-red-400">{{ editError }}</p>
                            <div class="flex items-center gap-2">
                                <button class="rounded bg-blue-600 px-3 py-1.5 text-xs text-white hover:bg-blue-700" @click="saveBlockEdit(block)">
                                    Save
                                </button>
                                <button class="rounded bg-gray-600 px-3 py-1.5 text-xs text-white hover:bg-gray-700" @click="cancelEditBlock">
                                    Cancel
                                </button>
                            </div>
                        </div>
                        <figure v-else-if="block.type === 'image' && imageBlockSrc(block)" class="space-y-2">
                            <img
                                :src="imageBlockSrc(block)"
                                :alt="imageBlockContent(block)?.alt || ''"
                                class="mx-auto max-h-96 rounded"
                                loading="lazy"
                                decoding="async"
                            />
                            <figcaption v-if="imageBlockContent(block)?.caption" class="text-center text-xs text-gray-500 dark:text-gray-400">
                                {{ imageBlockContent(block).caption }}
                            </figcaption>
                        </figure>
                        <StudyNoteBlockRenderer
                            v-else-if="getStructuredContent(block.content)"
                            :content="getStructuredContent(block.content)"
                            :is-dark-mode="effectiveDarkMode"
                        />
                        <div
                            v-else-if="renderMarkdown(block.content?.markdown || block.content)"
                            class="sn-study-prose prose prose-base dark:prose-invert max-w-none text-gray-800 dark:text-gray-100"
                            v-html="renderMarkdown(block.content?.markdown || block.content)"
                        />
                        <pre
                            v-else
                            class="overflow-x-auto rounded-md border border-gray-200 bg-gray-50 p-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                            >{{ stringifyContent(block.content) }}</pre
                        >
                    </article>
                </div>

                <div
                    id="workspace-note-content"
                    v-else-if="studyNote"
                    class="rounded-lg border border-gray-200 bg-white p-6 text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
                >
                    <StudyNoteBlockRenderer
                        v-if="getStructuredContent(studyNote.content)"
                        :content="getStructuredContent(studyNote.content)"
                        :is-dark-mode="effectiveDarkMode"
                    />
                    <div
                        v-else-if="renderMarkdown(studyNote.content)"
                        class="sn-study-prose prose prose-base dark:prose-invert max-w-none text-gray-800 dark:text-gray-100"
                        v-html="renderMarkdown(studyNote.content)"
                    />
                    <pre
                        v-else
                        class="overflow-x-auto rounded-md border border-gray-200 bg-gray-50 p-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                        >{{ stringifyContent(studyNote.content) }}</pre
                    >
                </div>
            </div>
        </div>
    </StudyLayout>
</template>
