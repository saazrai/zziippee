<template>
    <StudyLayout
        :page-title="`Study Note: ${studyNote.title}`"
        :back-url="route('admin.content.study-notes.index')"
        back-text="Back to List"
        :show-navigation="false"
        :show-blocks-sidebar="false"
        :is-focus-mode="true"
    >
        <!-- Header -->
        <div class="mb-6 rounded-lg bg-gray-800 px-8 py-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">{{ studyNote.title }}</h1>
                    <div class="mt-2 flex items-center gap-4 text-sm text-gray-300">
                        <span>Topic: {{ studyNote.topic?.name }}</span>
                        <span>•</span>
                        <span>Level: {{ studyNote.level }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Link
                        :href="route('admin.content.study-notes.edit', studyNote.id)"
                        class="flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-white transition-colors hover:bg-green-700"
                    >
                        <Edit class="h-4 w-4" />
                        Edit Content
                    </Link>
                    <Link
                        :href="route('admin.content.study-notes.index')"
                        class="rounded-md bg-gray-600 px-4 py-2 text-white transition-colors hover:bg-gray-700"
                    >
                        Back to List
                    </Link>
                </div>
            </div>
        </div>

        <!-- Metadata Card -->
        <div :class="['mb-6 rounded-lg p-6 shadow-sm', isDarkMode ? 'border border-gray-700 bg-gray-800' : 'bg-white']">
            <h2 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Details</h2>
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Course</dt>
                    <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">{{ getCourseInfo(studyNote) }}</dd>
                </div>
                <div>
                    <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Status</dt>
                    <dd class="mt-1">
                        <span
                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                            :class="
                                studyNote.is_active
                                    ? isDarkMode
                                        ? 'bg-green-900/30 text-green-400'
                                        : 'bg-green-100 text-green-800'
                                    : isDarkMode
                                      ? 'bg-red-900/30 text-red-400'
                                      : 'bg-red-100 text-red-800'
                            "
                        >
                            {{ studyNote.is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Estimated Read Time</dt>
                    <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
                        {{ studyNote.estimated_read_time ? Math.ceil(studyNote.estimated_read_time / 60) + ' minutes' : 'N/A' }}
                    </dd>
                </div>
                <div>
                    <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Created At</dt>
                    <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
                        {{ new Date(studyNote.created_at).toLocaleDateString() }}
                    </dd>
                </div>
                <div>
                    <dt :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Last Updated</dt>
                    <dd :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
                        {{ new Date(studyNote.updated_at).toLocaleDateString() }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Learn objectives -->
        <div
            v-if="studyNote.learn_objectives?.length > 0"
            :class="['mb-6 rounded-lg p-6 shadow-sm', isDarkMode ? 'border border-gray-700 bg-gray-800' : 'bg-white']"
        >
            <h2 :class="['mb-4 flex items-center gap-2 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">
                <Target :class="['h-5 w-5', isDarkMode ? 'text-blue-400' : 'text-blue-600']" />
                Learn objectives
            </h2>
            <ul class="list-inside list-disc space-y-2">
                <li v-for="(objective, index) in studyNote.learn_objectives" :key="index" :class="[isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                    {{ objective }}
                </li>
            </ul>
        </div>

        <!-- Content Preview -->
        <div :class="['mb-6 rounded-lg p-6 shadow-sm', isDarkMode ? 'border border-gray-700 bg-gray-800' : 'bg-white']">
            <h2 :class="['mb-4 flex items-center gap-2 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">
                <FileText :class="['h-5 w-5', isDarkMode ? 'text-gray-400' : 'text-gray-600']" />
                Content Preview
            </h2>
            <div v-if="hasBlocks" class="space-y-4">
                <article
                    v-for="(block, index) in studyNote.blocks"
                    :key="block.id || index"
                    :class="[
                        'rounded-lg border p-4',
                        isDarkMode ? 'border-gray-600 bg-gray-900 text-gray-300' : 'border-gray-300 bg-white text-gray-900',
                    ]"
                >
                    <h3 v-if="block.title" class="mb-2 text-base font-semibold">{{ block.title }}</h3>
                    <figure v-if="block.type === 'image' && imageBlockSrc(block)" class="space-y-2">
                        <img
                            :src="imageBlockSrc(block)"
                            :alt="imageBlockContent(block)?.alt || ''"
                            class="mx-auto max-h-96 rounded"
                            loading="lazy"
                            decoding="async"
                        />
                        <figcaption v-if="imageBlockContent(block)?.caption" class="text-center text-xs text-gray-500">
                            {{ imageBlockContent(block).caption }}
                        </figcaption>
                    </figure>
                    <StudyNoteBlockRenderer
                        v-else-if="getStructuredContent(block.content)"
                        :content="getStructuredContent(block.content)"
                        :is-dark-mode="isDarkMode"
                    />
                    <div
                        v-else-if="renderMarkdown(block.content?.markdown || block.content)"
                        v-html="renderMarkdown(block.content?.markdown || block.content)"
                        :class="['sn-study-prose prose prose-md max-w-none', isDarkMode ? 'prose-invert' : '']"
                    ></div>
                    <pre
                        v-else
                        :class="[
                            'overflow-x-auto rounded-md p-3 text-xs',
                            isDarkMode ? 'border border-gray-700 bg-gray-950 text-gray-200' : 'border border-gray-200 bg-gray-50 text-gray-800',
                        ]"
                        >{{ stringifyContent(block.content) }}</pre
                    >
                </article>
            </div>
            <div
                v-else
                :class="[
                    'rounded-lg border p-6 text-center text-sm',
                    isDarkMode ? 'border-gray-600 bg-gray-900 text-gray-500' : 'border-gray-200 bg-gray-50 text-gray-400',
                ]"
            >
                No content blocks yet.
            </div>
        </div>

        <!-- Actions -->
        <div :class="['rounded-lg p-6 shadow-sm', isDarkMode ? 'border border-gray-700 bg-gray-800' : 'bg-white']">
            <h2 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Actions</h2>
            <div class="flex gap-3">
                <button
                    @click="toggleStatus"
                    class="flex items-center gap-2 rounded-md px-4 py-2 transition-colors"
                    :class="studyNote.is_active ? 'bg-red-600 text-white hover:bg-red-700' : 'bg-green-600 text-white hover:bg-green-700'"
                >
                    <Power class="h-4 w-4" />
                    {{ studyNote.is_active ? 'Deactivate' : 'Activate' }}
                </button>
                <button
                    @click="confirmDelete"
                    class="flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-white transition-colors hover:bg-red-700"
                >
                    <Trash2 class="h-4 w-4" />
                    Delete
                </button>
            </div>
        </div>
    </StudyLayout>
</template>

<script setup>
import StudyNoteBlockRenderer from '@/components/learn/StudyNoteBlockRenderer.vue';
import StudyLayout from '@/layouts/StudyLayout.vue';
import { renderStudyNoteMarkdown } from '@/utils/studyNoteMarkdown';
import { Link, router } from '@inertiajs/vue3';
import { Edit, FileText, Power, Target, Trash2 } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const props = defineProps({
    studyNote: Object,
});

const isDarkMode = ref(false);

onMounted(() => {
    isDarkMode.value = localStorage.getItem('adminDarkMode') === 'true';

    const handleStorageChange = () => {
        isDarkMode.value = localStorage.getItem('adminDarkMode') === 'true';
    };
    window.addEventListener('storage', handleStorageChange);
    window.addEventListener('adminDarkModeChanged', handleStorageChange);
});

const getCourseInfo = (studyNote) => {
    return studyNote.topic?.domain?.course?.name || 'N/A';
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

const renderMarkdown = (content) => {
    const markdown = extractMarkdownString(content);
    if (!markdown) return '';
    return renderStudyNoteMarkdown(markdown);
};

const safeImageSrc = (src) => {
    if (typeof src !== 'string' || !src.trim()) return '';
    try {
        const url = new URL(src.trim(), typeof window !== 'undefined' ? window.location.origin : undefined);
        if (!['http:', 'https:'].includes(url.protocol)) return '';
        if (typeof window !== 'undefined' && url.pathname.startsWith('/images/study-notes/')) {
            return new URL(`${url.pathname}${url.search}${url.hash}`, window.location.origin).toString();
        }
        return url.toString();
    } catch {
        return '';
    }
};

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

const hasBlocks = Array.isArray(props.studyNote?.blocks) && props.studyNote.blocks.length > 0;

const toggleStatus = () => {
    router.patch(route('admin.content.study-notes.status.toggle', props.studyNote.id), {}, { preserveScroll: true });
};

const confirmDelete = () => {
    if (confirm('Are you sure you want to delete this study note? This action cannot be undone.')) {
        router.delete(route('admin.content.study-notes.destroy', props.studyNote.id));
    }
};
</script>
