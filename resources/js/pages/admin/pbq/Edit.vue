<template>
    <AdminLayout page-title="Edit PBQ">
        <!-- Pull content edge-to-edge by negating AdminLayout's px-6 pb-6 -->
        <div class="-mx-6 -mb-6 flex flex-col">
            <!-- ── Header bar ─────────────────────────────────────────────── -->
            <div class="flex-shrink-0 border-b" :class="isDark ? 'border-gray-700 bg-gray-900' : 'border-gray-200 bg-white'">
                <!-- Row 1: breadcrumb + actions -->
                <div class="flex items-center justify-between gap-3 px-6 py-2.5">
                    <div class="flex min-w-0 items-center gap-2">
                        <Link
                            :href="route('admin.catalog.pbqs.show', pbq)"
                            class="flex flex-shrink-0 items-center gap-1 text-sm transition-colors"
                            :class="isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700'"
                        >
                            <ArrowLeft class="h-4 w-4" />
                            Back
                        </Link>
                        <ChevronRight class="h-3.5 w-3.5 flex-shrink-0" :class="isDark ? 'text-gray-600' : 'text-gray-400'" />
                        <span class="truncate text-sm font-medium" :class="isDark ? 'text-gray-100' : 'text-gray-800'">
                            {{ meta.title || 'Untitled PBQ' }}
                        </span>
                    </div>

                    <div class="flex flex-shrink-0 items-center gap-2">
                        <span v-if="jsonError" class="hidden rounded bg-red-900/20 px-2 py-0.5 font-mono text-xs text-red-400 sm:inline">
                            Invalid JSON
                        </span>
                        <button
                            @click="formatJson"
                            type="button"
                            class="rounded border px-3 py-1.5 text-xs transition-colors"
                            :class="isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50'"
                        >
                            Format
                        </button>
                        <button
                            @click="openPreviewWindow"
                            type="button"
                            :title="previewDetached ? 'Preview is open in a separate window' : 'Open preview in a separate window'"
                            class="rounded border px-3 py-1.5 text-xs transition-colors"
                            :class="
                                previewDetached
                                    ? isDark
                                        ? 'border-indigo-500 bg-indigo-900/30 text-indigo-300'
                                        : 'border-indigo-400 bg-indigo-50 text-indigo-600'
                                    : isDark
                                      ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                                      : 'border-gray-300 text-gray-600 hover:bg-gray-50'
                            "
                        >
                            {{ previewDetached ? '↗ Detached' : '↗ Preview' }}
                        </button>
                        <button
                            @click="openDesigner"
                            type="button"
                            class="rounded border px-3 py-1.5 text-xs transition-colors"
                            :class="isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50'"
                            title="Open visual designer (new tab)"
                        >
                            ↗ Designer
                        </button>
                        <button
                            @click="submit"
                            type="button"
                            :disabled="!!jsonError || saving"
                            class="rounded px-4 py-1.5 text-sm font-medium text-white transition-colors disabled:cursor-not-allowed disabled:opacity-50"
                            :class="saving ? 'bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700'"
                        >
                            {{ saving ? 'Saving…' : 'Save Changes' }}
                        </button>
                    </div>
                </div>

                <!-- Row 2: DB meta fields -->
                <div class="flex flex-wrap items-center gap-2 px-6 pb-2.5">
                    <input
                        v-model="meta.title"
                        type="text"
                        placeholder="Title *"
                        class="h-8 min-w-[180px] flex-1 rounded border px-2.5 text-sm transition-colors"
                        :class="
                            isDark
                                ? 'border-gray-600 bg-gray-800 text-white placeholder-gray-500 focus:border-indigo-500'
                                : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-indigo-500'
                        "
                    />
                    <select
                        v-model="meta.type"
                        class="h-8 rounded border px-2 text-sm transition-colors"
                        :class="isDark ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-300 bg-white text-gray-900'"
                    >
                        <option v-for="t in pbqTypes" :key="t" :value="t">{{ t }}</option>
                    </select>
                    <select
                        v-model="meta.status"
                        class="h-8 rounded border px-2 text-sm transition-colors"
                        :class="isDark ? 'border-gray-600 bg-gray-800 text-white' : 'border-gray-300 bg-white text-gray-900'"
                    >
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="archived">Archived</option>
                    </select>
                    <label class="flex h-8 cursor-pointer items-center gap-1.5 select-none">
                        <input
                            type="checkbox"
                            v-model="meta.is_published"
                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        />
                        <span class="text-sm" :class="isDark ? 'text-gray-300' : 'text-gray-700'">Published</span>
                    </label>
                    <button
                        @click="showCourses = !showCourses"
                        type="button"
                        class="h-8 rounded border px-3 text-sm transition-colors"
                        :class="[
                            isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50',
                            showCourses ? (isDark ? '!bg-gray-700' : '!bg-gray-100') : '',
                        ]"
                    >
                        Courses ({{ meta.course_ids.length }})
                    </button>
                </div>

                <!-- Courses collapsible panel -->
                <div v-if="showCourses" class="px-6 pb-3">
                    <div
                        class="max-h-36 overflow-y-auto rounded border p-2.5"
                        :class="isDark ? 'border-gray-600 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <p v-if="courses.length === 0" class="text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">No courses available.</p>
                        <label
                            v-for="course in courses"
                            :key="course.id"
                            class="flex cursor-pointer items-center gap-2 rounded px-1 py-1"
                            :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-100'"
                        >
                            <input
                                type="checkbox"
                                :value="course.id"
                                v-model="meta.course_ids"
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            <span class="text-sm" :class="isDark ? 'text-gray-300' : 'text-gray-700'"> {{ course.code }} — {{ course.name }} </span>
                        </label>
                    </div>
                </div>

                <!-- Server validation errors -->
                <div v-if="Object.keys(saveErrors).length > 0" class="flex flex-wrap gap-2 px-6 pb-2.5">
                    <span
                        v-for="(msg, field) in saveErrors"
                        :key="field"
                        class="rounded px-2 py-0.5 text-xs"
                        :class="isDark ? 'bg-red-900/30 text-red-400' : 'bg-red-50 text-red-600'"
                    >
                        {{ field }}: {{ msg }}
                    </span>
                </div>
            </div>

            <!-- ── Split panel ─────────────────────────────────────────────── -->
            <div class="flex overflow-hidden" style="height: calc(100vh - 160px)">
                <!-- Left: JSON editor -->
                <div
                    class="flex flex-col border-r"
                    :style="previewDetached ? 'width: 100%' : 'width: 44%'"
                    :class="isDark ? 'border-gray-700' : 'border-gray-200'"
                >
                    <!-- Editor status bar -->
                    <div
                        class="flex flex-shrink-0 items-center justify-between border-b px-3 py-1 font-mono text-xs"
                        :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <span :class="isDark ? 'text-gray-500' : 'text-gray-400'">pbq.json</span>
                        <span v-if="jsonError" class="max-w-xs truncate text-red-400" :title="jsonError">
                            {{ jsonError }}
                        </span>
                        <span v-else class="text-green-500">✓ valid</span>
                    </div>

                    <!-- Textarea editor -->
                    <textarea
                        ref="editorRef"
                        v-model="jsonText"
                        @keydown.tab.prevent="onTab"
                        @keydown="onEditorKeydown"
                        @blur="formatJson"
                        spellcheck="false"
                        autocomplete="off"
                        autocorrect="off"
                        autocapitalize="off"
                        class="flex-1 resize-none border-0 p-3 font-mono text-xs leading-relaxed outline-none focus:ring-0"
                        :class="isDark ? 'bg-gray-900 text-gray-100' : 'bg-white text-gray-900'"
                    />
                </div>

                <!-- Right: Live PBQRenderer preview (hidden when preview is detached) -->
                <div v-if="!previewDetached" class="flex-1 overflow-auto" :class="isDark ? 'bg-gray-800' : 'bg-gray-100'">
                    <!-- Invalid JSON placeholder -->
                    <div v-if="!previewPbq" class="flex h-full items-center justify-center">
                        <div class="max-w-xs px-4 text-center">
                            <div class="mb-3 text-3xl opacity-50">{ }</div>
                            <p class="mb-2 text-sm font-medium" :class="isDark ? 'text-gray-400' : 'text-gray-500'">Preview paused</p>
                            <p class="font-mono text-xs break-all" :class="isDark ? 'text-red-400' : 'text-red-500'">
                                {{ jsonError }}
                            </p>
                        </div>
                    </div>

                    <!-- PBQRenderer -->
                    <div v-else class="h-full">
                        <PBQRenderer :key="previewKey" :pbq="previewPbq" mode="practice" :is-theme-dark="isDark" />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import PBQRenderer from '@/components/pbq/PBQRenderer.vue';
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { PBQ, PBQComponent, PBQConstraints, PBQMetadata, PBQScoring, PBQType, PBQZoomableImage } from '@/types/pbq';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, ChevronRight } from 'lucide-vue-next';
import { onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { route } from 'ziggy-js';

// ── Props ─────────────────────────────────────────────────────────────────────

interface PBQProp {
    id: string;
    type: string;
    title: string;
    instructions?: string;
    status: string;
    is_published: boolean;
    background_image?: string;
    scenario?: string;
    constraints?: Record<string, unknown>;
    components?: unknown[];
    modals?: unknown[];
    scoring?: Record<string, unknown>;
    metadata?: Record<string, unknown>;
    courses?: { id: number }[];
}

interface CourseOption {
    id: number;
    name: string;
    code: string;
}

interface Props {
    pbq: PBQProp;
    pbqTypes: string[];
    courses: CourseOption[];
}

const props = defineProps<Props>();

// ── Theme ─────────────────────────────────────────────────────────────────────

const { isDark } = useTheme();

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
});

// ── DB meta fields (header bar) ───────────────────────────────────────────────

const meta = reactive({
    title: props.pbq.title,
    type: props.pbq.type ?? 'diagram_control_mapping',
    status: props.pbq.status ?? 'draft',
    is_published: props.pbq.is_published ?? false,
    course_ids: props.pbq.courses?.map((c) => c.id) ?? ([] as number[]),
});

const showCourses = ref(false);

// ── JSON editor ───────────────────────────────────────────────────────────────

const editorRef = ref<HTMLTextAreaElement | null>(null);
const jsonText = ref('');
const jsonError = ref('');

function buildInitialJson(): string {
    const p = props.pbq;
    const content: Record<string, unknown> = {
        instructions: p.instructions ?? '',
        background_image: p.background_image ?? '',
        scenario: p.scenario ?? null,
        constraints: p.constraints ?? {
            unique_options: true,
            options_per_component: 1,
            allow_partial_submission: false,
        },
        components: p.components ?? [],
        modals: p.modals ?? [],
        scoring: p.scoring ?? {},
        metadata: p.metadata ?? {},
    };
    return JSON.stringify(content, null, 2);
}

onMounted(() => {
    jsonText.value = buildInitialJson();
});

function formatJson() {
    try {
        const parsed = JSON.parse(jsonText.value);
        jsonText.value = JSON.stringify(parsed, null, 2);
        jsonError.value = '';
    } catch (e: unknown) {
        if (e instanceof SyntaxError) {
            jsonError.value = e.message;
        }
    }
}

function onTab(e: KeyboardEvent) {
    const ta = e.target as HTMLTextAreaElement;
    const start = ta.selectionStart;
    const end = ta.selectionEnd;
    const val = ta.value;
    ta.value = val.substring(0, start) + '  ' + val.substring(end);
    ta.selectionStart = ta.selectionEnd = start + 2;
    jsonText.value = ta.value;
}

function onEditorKeydown(e: KeyboardEvent) {
    if (e.key === 'f' && e.shiftKey && (e.ctrlKey || e.metaKey)) {
        e.preventDefault();
        formatJson();
    }
}

// ── Live preview ──────────────────────────────────────────────────────────────

const previewPbq = ref<PBQ | null>(null);
const previewKey = ref(0);

let debounceTimer: ReturnType<typeof setTimeout> | null = null;

function buildPreviewPbq(content: Record<string, unknown>): PBQ {
    return {
        id: String(props.pbq.id),
        type: meta.type as PBQType,
        title: meta.title || 'Untitled',
        instructions: String(content.instructions ?? ''),
        background_image: String(content.background_image ?? ''),
        constraints: (content.constraints as PBQConstraints) ?? {
            unique_options: true,
            options_per_component: 1,
            allow_partial_submission: false,
        },
        components: (content.components as PBQComponent[]) ?? [],
        scenario: (content.scenario as string) || undefined,
        modals: content.modals as PBQZoomableImage[] | undefined,
        scoring: (content.scoring as PBQScoring) ?? {},
        metadata: (content.metadata as PBQMetadata) ?? {},
    };
}

watch(jsonText, (text) => {
    try {
        const parsed = JSON.parse(text) as Record<string, unknown>;
        jsonError.value = '';
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            previewPbq.value = buildPreviewPbq(parsed);
            previewKey.value++;
        }, 600);
    } catch (e: unknown) {
        if (e instanceof SyntaxError) {
            jsonError.value = e.message;
        }
        if (debounceTimer) clearTimeout(debounceTimer);
    }
});

// Send to popup whenever previewPbq is set/updated — handles all timing scenarios
watch(previewPbq, (pbq) => {
    if (!pbq || !previewDetached.value || !previewWindowHandle.value || previewWindowHandle.value.closed) return;
    previewWindowHandle.value.postMessage({ type: 'pbq_update', pbq: JSON.parse(JSON.stringify(pbq)) }, window.location.origin);
});

onUnmounted(() => {
    if (debounceTimer) clearTimeout(debounceTimer);
    if (pollTimer) clearInterval(pollTimer);
    previewWindowHandle.value?.close();
    window.removeEventListener('message', onPreviewMessage);
});

// ── Detached preview window ───────────────────────────────────────────────────

const previewWindowHandle = ref<Window | null>(null);
const previewDetached = ref(false);
let pollTimer: ReturnType<typeof setInterval> | null = null;

function openPreviewWindow() {
    // If already open, focus it
    if (previewWindowHandle.value && !previewWindowHandle.value.closed) {
        previewWindowHandle.value.focus();
        return;
    }

    const url = route('admin.catalog.pbqs.preview-window');
    const handle = window.open(url, 'pbq-preview-window', 'width=1400,height=900,menubar=no,toolbar=no,status=no,scrollbars=yes');
    if (!handle) return;

    previewWindowHandle.value = handle;
    previewDetached.value = true;

    // Poll to detect window close (fallback when beforeunload doesn't fire in popup)
    pollTimer = setInterval(() => {
        if (handle.closed) {
            previewDetached.value = false;
            previewWindowHandle.value = null;
            if (pollTimer) clearInterval(pollTimer);
            pollTimer = null;
        }
    }, 800);
}

function openDesigner() {
    const url = route('admin.pbq-builder', { pbq: props.pbq.id });
    window.open(url, '_blank');
}

function onPreviewMessage(e: MessageEvent) {
    // ASVS V3.5.5: Discard messages from untrusted origins
    if (e.origin !== window.location.origin) return;

    if (e.data?.type === 'preview_ready') {
        // Send immediately if data is ready; otherwise watch(previewPbq) will send when it arrives
        if (previewPbq.value && previewWindowHandle.value && !previewWindowHandle.value.closed) {
            previewWindowHandle.value.postMessage({ type: 'pbq_update', pbq: JSON.parse(JSON.stringify(previewPbq.value)) }, window.location.origin);
        }
    } else if (e.data?.type === 'preview_closed') {
        previewDetached.value = false;
        previewWindowHandle.value = null;
        if (pollTimer) clearInterval(pollTimer);
        pollTimer = null;
    }
}

onMounted(() => {
    window.addEventListener('message', onPreviewMessage);
});

// ── Save ──────────────────────────────────────────────────────────────────────

const saving = ref(false);
const saveErrors = ref<Record<string, string>>({});

function submit() {
    if (jsonError.value) return;

    let content: Record<string, unknown>;
    try {
        content = JSON.parse(jsonText.value) as Record<string, unknown>;
    } catch {
        return;
    }

    saving.value = true;
    saveErrors.value = {};

    router.put(
        route('admin.catalog.pbqs.update', props.pbq),
        {
            title: meta.title,
            type: meta.type,
            status: meta.status,
            is_published: meta.is_published,
            course_ids: meta.course_ids,
            ...content,
        },
        {
            onError: (errors) => {
                saveErrors.value = errors as Record<string, string>;
            },
            onFinish: () => {
                saving.value = false;
            },
        },
    );
}
</script>
