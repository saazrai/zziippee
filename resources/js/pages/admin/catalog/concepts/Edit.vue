<template>
    <AdminLayout :pageTitle="props.concept ? 'Edit Concept' : 'New Concept'">
        <div class="container mx-auto px-4 py-8">
            <div class="mx-auto max-w-3xl">
                <!-- Header -->
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div>
                        <Link
                            :href="route('admin.catalog.concepts.index')"
                            class="mb-4 flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                        >
                            <ArrowLeft class="h-4 w-4" />
                            Back to Concepts
                        </Link>
                        <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                            {{ props.concept ? 'Edit Concept' : 'New Concept' }}
                        </h1>
                    </div>
                    <!-- Auto-save status (edit mode only) -->
                    <div v-if="props.concept" class="mt-10 min-w-[120px] text-right">
                        <span v-if="saving > 0" class="text-xs text-gray-400">Saving…</span>
                        <span v-else-if="lastSaved" class="text-xs text-gray-400">All changes saved</span>
                    </div>
                </div>

                <!-- CREATE MODE: form with Save button -->
                <template v-if="!props.concept">
                    <div :class="['rounded-lg border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']">
                        <form @submit.prevent="submitCreate">
                            <div class="space-y-6">
                                <!-- Name -->
                                <div>
                                    <label for="concept-name" :class="['mb-2 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">
                                        Name <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="concept-name"
                                        v-model="createForm.name"
                                        type="text"
                                        required
                                        :class="[
                                            'w-full rounded-md border px-3 py-2 text-sm',
                                            isDark
                                                ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                                : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        ]"
                                        placeholder="e.g., Access Control Models"
                                    />
                                    <p v-if="createForm.errors.name" class="mt-1 text-sm text-red-500">{{ createForm.errors.name }}</p>
                                </div>
                                <!-- Canonical Concept -->
                                <div>
                                    <label for="concept-canonical" class="mb-2 block text-sm font-medium"> Canonical Concept </label>
                                    <input
                                        id="concept-canonical"
                                        v-model="createForm.canonical_concept"
                                        type="text"
                                        class="w-full rounded-md border px-3 py-2 text-sm"
                                        placeholder="e.g., NIST-800-53-AC-1"
                                    />
                                </div>

                                <!-- Active toggle -->
                                <div>
                                    <label :class="['mb-2 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']"> Status </label>
                                    <div class="flex items-center">
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input type="checkbox" v-model="createForm.is_active" class="peer sr-only" id="concept-active-create" />
                                            <div
                                                :class="[
                                                    createForm.is_active ? 'bg-green-500' : isDark ? 'bg-gray-600' : 'bg-gray-300',
                                                    'peer rounded-full transition-all duration-300 ease-in-out peer-focus:ring-2 peer-focus:ring-green-300/50',
                                                    'h-7 w-12',
                                                ]"
                                            >
                                                <span
                                                    :class="[
                                                        createForm.is_active ? 'translate-x-5' : 'translate-x-0.5',
                                                        'absolute top-0.5 left-0.5 flex h-6 w-6 items-center justify-center rounded-full bg-white shadow-sm transition-transform duration-300 ease-in-out',
                                                    ]"
                                                >
                                                    <svg
                                                        v-if="createForm.is_active"
                                                        class="h-4 w-4 text-green-500"
                                                        fill="currentColor"
                                                        viewBox="0 0 20 20"
                                                    >
                                                        <path
                                                            fill-rule="evenodd"
                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                            clip-rule="evenodd"
                                                        />
                                                    </svg>
                                                </span>
                                            </div>
                                        </label>
                                        <span :class="['ml-3 text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                                            {{ createForm.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div :class="['mt-8 flex items-center justify-end gap-3 border-t pt-6', isDark ? 'border-gray-700' : 'border-gray-200']">
                                <Link
                                    :href="route('admin.catalog.concepts.index')"
                                    :class="['text-sm', isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :class="[
                                        'rounded-md px-6 py-2 text-sm font-medium text-white',
                                        createForm.processing ? 'cursor-not-allowed bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700',
                                    ]"
                                    :disabled="createForm.processing"
                                >
                                    {{ createForm.processing ? 'Saving…' : 'Create Concept' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </template>

                <!-- EDIT MODE: auto-save, no save button -->
                <template v-else>
                    <!-- Details card -->
                    <div :class="['mb-6 rounded-lg border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']">
                        <div class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label
                                    for="concept-name-edit"
                                    :class="['mb-2 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="concept-name-edit"
                                    v-model="name"
                                    type="text"
                                    @blur="saveName"
                                    :class="[
                                        'w-full rounded-md border px-3 py-2 text-sm',
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                    ]"
                                    placeholder="e.g., Access Control Models"
                                />
                            </div>

                            <!-- Slug preview -->
                            <div>
                                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    URL slug (auto-generated)
                                </label>
                                <code
                                    :class="[
                                        'rounded px-2 py-0.5 font-mono text-xs',
                                        isDark ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700',
                                    ]"
                                >
                                    {{ slug || '—' }}
                                </code>
                            </div>

                            <!-- Canonical Concept -->
                            <div>
                                <label for="concept-canonical-edit" class="mb-2 block text-sm font-medium"> Canonical Concept </label>
                                <input
                                    id="concept-canonical-edit"
                                    v-model="canonicalConcept"
                                    type="text"
                                    @blur="saveCanonical"
                                    class="w-full rounded-md border px-3 py-2 text-sm"
                                    placeholder="e.g., NIST-800-53-AC-1"
                                />
                            </div>

                            <!-- Active toggle -->
                            <div>
                                <label :class="['mb-2 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']"> Status </label>
                                <div class="flex items-center">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input
                                            type="checkbox"
                                            v-model="isActive"
                                            class="peer sr-only"
                                            id="concept-active-edit"
                                            @change="saveActive"
                                        />
                                        <div
                                            :class="[
                                                isActive ? 'bg-green-500' : isDark ? 'bg-gray-600' : 'bg-gray-300',
                                                'peer rounded-full transition-all duration-300 ease-in-out peer-focus:ring-2 peer-focus:ring-green-300/50',
                                                'h-7 w-12',
                                            ]"
                                        >
                                            <span
                                                :class="[
                                                    isActive ? 'translate-x-5' : 'translate-x-0.5',
                                                    'absolute top-0.5 left-0.5 flex h-6 w-6 items-center justify-center rounded-full bg-white shadow-sm transition-transform duration-300 ease-in-out',
                                                ]"
                                            >
                                                <svg v-if="isActive" class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </span>
                                        </div>
                                    </label>
                                    <span :class="['ml-3 text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                                        {{ isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Topic Assignments card -->
                    <div :class="['rounded-lg border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']">
                        <h2 :class="['mb-4 text-base font-semibold', isDark ? 'text-gray-200' : 'text-gray-800']">Topic Assignments</h2>
                        <TopicRadioAssignment
                            :concept-id="props.concept.id"
                            :topics-tree="props.topicsTree"
                            :selected-by-course="props.selectedByCourse"
                            @saving="saving++"
                            @saved="
                                saving--;
                                lastSaved = new Date();
                            "
                        />
                    </div>
                </template>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import TopicRadioAssignment from '@/components/Admin/TopicRadioAssignment.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { ArrowLeft } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

interface Topic {
    id: number;
    name: string;
}

interface Objective {
    id: number;
    label: string;
    topics: Topic[];
}

interface Domain {
    id: number;
    name: string;
    objectives: Objective[];
}

interface CourseTree {
    id: number;
    name: string;
    domains: Domain[];
}

const props = defineProps<{
    concept: { id: number; name: string; slug: string; canonical_concept: string | null; is_active: boolean } | null;
    topicsTree: CourseTree[];
    selectedByCourse: Record<string, number | null>;
}>();

// ── Dark mode ───────────────────────────────────────────────────────────────
const isDark = ref(false);
const updateDark = () => {
    isDark.value = document.documentElement.classList.contains('dark');
};
let observer: MutationObserver | null = null;
onMounted(() => {
    updateDark();
    observer = new MutationObserver(updateDark);
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});
onUnmounted(() => observer?.disconnect());

// ── Create mode ─────────────────────────────────────────────────────────────
const createForm = useForm({
    name: '',
    canonical_concept: '',
    is_active: true,
});

const submitCreate = () => {
    createForm.post(route('admin.catalog.concepts.store'));
};

// ── Edit mode — auto-save ────────────────────────────────────────────────────
const saving = ref(0);
const lastSaved = ref<Date | null>(null);

const savedName = ref(props.concept?.name ?? '');
const savedCanonical = ref(props.concept?.canonical_concept ?? '');
const name = ref(props.concept?.name ?? '');
const slug = ref(props.concept?.slug ?? '');
const canonicalConcept = ref(props.concept?.canonical_concept ?? '');
const isActive = ref(props.concept?.is_active ?? true);

const saveName = async () => {
    if (name.value === savedName.value || !name.value.trim()) return;
    saving.value++;
    try {
        const res = await axios.patch(route('admin.catalog.concepts.update-details', props.concept!.id), { name: name.value });
        savedName.value = name.value;
        slug.value = res.data.slug;
        lastSaved.value = new Date();
    } finally {
        saving.value--;
    }
};

const saveCanonical = async () => {
    if (canonicalConcept.value === savedCanonical.value || !canonicalConcept.value.trim()) return;
    saving.value++;
    try {
        await axios.patch(route('admin.catalog.concepts.update-details', props.concept!.id), { canonical_concept: canonicalConcept.value });
        savedCanonical.value = canonicalConcept.value;
        lastSaved.value = new Date();
    } finally {
        saving.value--;
    }
};

const saveActive = async () => {
    saving.value++;
    try {
        await axios.patch(route('admin.catalog.concepts.update-details', props.concept!.id), { is_active: isActive.value });
        lastSaved.value = new Date();
    } finally {
        saving.value--;
    }
};
</script>
