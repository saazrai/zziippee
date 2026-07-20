<template>
    <AdminLayout pageTitle="Concept Details">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-4 flex items-center gap-4">
                    <Link
                        :href="route('admin.catalog.concepts.index')"
                        class="flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Concepts
                    </Link>
                    <h1 :class="['text-3xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ concept.name }}
                    </h1>
                </div>
                <div class="flex items-center gap-4">
                    <span
                        :class="[
                            concept.is_active
                                ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            'inline-flex items-center rounded-full px-3 py-1 text-sm font-medium',
                        ]"
                    >
                        {{ concept.is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <Link
                        :href="route('admin.catalog.concepts.edit', concept.id)"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Edit Concept
                    </Link>
                </div>
            </div>

            <!-- Concept Info Card -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="mb-6 rounded-lg border p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Concept Name</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ concept.name }}</dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Code</dt>
                        <dd :class="['font-mono text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ concept.code || '—' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Canonical Concept</dt>
                        <dd :class="['text-base', isDark ? 'text-gray-300' : 'text-gray-700']">
                            {{ concept.canonical_concept || '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Topic</dt>
                        <dd :class="['text-base', isDark ? 'text-white' : 'text-gray-900']">
                            {{ concept.topic?.name || '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Category</dt>
                        <dd :class="['text-base', isDark ? 'text-white' : 'text-gray-900']">{{ concept.category || '—' }}</dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Order</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ concept.sort_order }}</dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Status</dt>
                        <dd>
                            <span
                                :class="[
                                    concept.is_active
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                        : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                ]"
                            >
                                {{ concept.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </div>
            </div>

            <!-- Related Data -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Related Questions -->
                <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                    <h3 :class="['mb-4 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                        Related Questions ({{ concept.questions?.length || 0 }})
                    </h3>
                    <div v-if="concept.questions?.length > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="divide-y">
                        <div v-for="question in concept.questions" :key="question.id" class="flex items-center justify-between py-3">
                            <div class="flex-1">
                                <Link
                                    :href="route('admin.catalog.questions.show', question.id)"
                                    :class="[isDark ? 'text-white hover:underline' : 'text-gray-900 hover:underline']"
                                    class="text-sm font-medium"
                                >
                                    {{ question.question_text || `Question #${question.id}` }}
                                </Link>
                            </div>
                            <div class="flex items-center gap-2">
                                <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-600']">
                                    Priority: {{ (question as any).pivot?.priority ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="py-8 text-center">
                        <p>No questions linked to this concept yet</p>
                    </div>
                </div>

                <!-- Related Study Notes -->
                <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                    <h3 :class="['mb-4 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                        Related Study Notes ({{ concept.study_notes?.length || 0 }})
                    </h3>
                    <div v-if="concept.study_notes?.length > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="divide-y">
                        <div v-for="note in concept.study_notes" :key="note.id" class="flex items-center justify-between py-3">
                            <div class="flex-1">
                                <Link
                                    :href="route('admin.catalog.study-notes.show', note.id)"
                                    :class="[isDark ? 'text-white hover:underline' : 'text-gray-900 hover:underline']"
                                    class="text-sm font-medium"
                                >
                                    {{ note.title || `Note #${note.id}` }}
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="py-8 text-center">
                        <p>No study notes linked to this concept yet</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

interface Question {
    id: number;
    question_text?: string;
    pivot?: {
        priority?: number | null;
        sort_order?: number;
        is_core?: boolean;
        notes?: string;
    };
}

interface StudyNote {
    id: number;
    title?: string;
}

interface Topic {
    id: number;
    name: string;
}

interface Concept {
    id: number;
    name: string;
    code?: string | null;
    canonical_concept?: string | null;
    category?: string | null;
    sort_order: number;
    is_active: boolean;
    topic_id?: number | null;
    topic?: Topic | null;
    questions?: Question[];
    study_notes?: StudyNote[];
}

defineProps<{
    concept: Concept;
}>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);
</script>
