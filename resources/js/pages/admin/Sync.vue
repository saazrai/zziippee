<script setup lang="ts">
import { ref, computed, watch, onUnmounted } from 'vue'
import { route } from 'ziggy-js'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'
import { CheckCircle, XCircle, Loader2, Clock, MinusCircle, RefreshCw } from 'lucide-vue-next'
import axios from 'axios'

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

interface Course {
    id: number
    name: string
    code: string
}

const props = defineProps<{ courses?: Course[] }>()

type EntityStatus = 'idle' | 'pending' | 'running' | 'done' | 'error' | 'skipped'

interface EntityState {
    key: string
    label: string
    description: string
    spreadsheetName: string
    sheetName: string
    courseId: number | null
    checked: boolean
    status: EntityStatus
    progress: number
    message: string
    stats: Record<string, number>
    errors: string[]
    importId: string
}

const entities = ref<EntityState[]>([
    {
        key: 'vendors',
        label: 'Vendors',
        description: 'Certification bodies & training providers',
        spreadsheetName: 'Vendors',
        sheetName: '',
        courseId: null,
        checked: true,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'courses',
        label: 'Courses',
        description: 'Certification exam courses (requires Vendors)',
        spreadsheetName: 'Courses',
        sheetName: '',
        courseId: null,
        checked: true,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'products',
        label: 'Products & Prices',
        description: 'Products + pricing plans (requires Courses)',
        spreadsheetName: 'Products',
        sheetName: '',
        courseId: null,
        checked: true,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'curriculum',
        label: 'Curriculum',
        description: 'Domains, Objectives, Lessons, Topics, Concepts',
        spreadsheetName: 'Curriculum',
        sheetName: '',
        courseId: null,
        checked: true,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'questions',
        label: 'Questions',
        description: 'MCQ question bank (requires Curriculum)',
        spreadsheetName: 'Questions',
        sheetName: 'MCQs',
        courseId: null,
        checked: true,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
])

const SYNC_CONFIG: Record<string, { post: string; stream: string; status: string }> = {
    vendors: {
        post: 'admin.catalog.vendors.sync-from-sheets',
        stream: 'admin.catalog.vendors.import-stream',
        status: 'admin.catalog.vendors.import-status',
    },
    courses: {
        post: 'admin.catalog.courses.sync-catalog',
        stream: 'admin.catalog.courses.sync-catalog-stream',
        status: 'admin.catalog.courses.sync-catalog-status',
    },
    products: {
        post: 'admin.products.sync-catalog',
        stream: 'admin.products.sync-catalog-stream',
        status: 'admin.products.sync-catalog-status',
    },
    curriculum: {
        post: 'admin.catalog.curriculum.sync-from-sheets',
        stream: 'admin.catalog.curriculum.import-stream',
        status: 'admin.catalog.curriculum.import-status',
    },
    questions: {
        post: 'admin.content.questions.sync-from-sheets',
        stream: 'admin.content.questions.import-stream',
        status: 'admin.content.questions.import-status',
    },
}

const masterRunning = ref(false)
const contentRunning = ref(false)
const anyRunning = computed(() => masterRunning.value || contentRunning.value)

const allStreams: EventSource[] = []
const allPolls: ReturnType<typeof setInterval>[] = []

const masterEntities = computed(() => entities.value.filter(e => ['vendors', 'courses', 'products'].includes(e.key)))
const contentEntities = computed(() => entities.value.filter(e => ['curriculum', 'questions'].includes(e.key)))

const masterSelectedCount = computed(() => masterEntities.value.filter(e => e.checked).length)
const contentSelectedCount = computed(() => contentEntities.value.filter(e => e.checked).length)

watch(
    () => entities.value.find(e => e.key === 'courses')?.status,
    (status) => {
        if (status === 'done') router.reload({ only: ['courses'] })
    },
)

function resetSection(sectionEntities: EntityState[]) {
    sectionEntities.forEach(e => {
        e.status = 'idle'
        e.progress = 0
        e.message = ''
        e.stats = {}
        e.errors = []
        e.importId = ''
    })
}

function applySnapshot(entity: EntityState, data: Record<string, unknown>) {
    entity.progress = (data.progress as number) ?? 0
    entity.message = (data.message as string) ?? ''
    const d = (data.data as Record<string, unknown>) ?? {}
    entity.stats = Object.fromEntries(
        Object.entries(d).filter(([, v]) => typeof v === 'number') as [string, number][],
    )
    entity.errors = (d.errorMessages as string[]) ?? []
    if (data.status === 'completed') entity.status = 'done'
    else if (data.status === 'failed') entity.status = 'error'
}

function syncOneEntity(entity: EntityState): Promise<boolean> {
    return new Promise((resolve) => {
        const cfg = SYNC_CONFIG[entity.key]
        const params: Record<string, string | number> = {}

        if (entity.key === 'questions') {
            params.spreadsheet_name = entity.spreadsheetName
            if (entity.sheetName) params.sheet_name = entity.sheetName
        } else {
            params.sheet_name = entity.spreadsheetName
        }

        if (entity.courseId) params.course_id = entity.courseId

        axios.post(route(cfg.post), params)
            .then(res => {
                entity.importId = res.data.importId

                const stream = new EventSource(route(cfg.stream, { importId: entity.importId }))
                allStreams.push(stream)

                stream.addEventListener('progress', (e: MessageEvent) => {
                    try {
                        const data = JSON.parse(e.data)
                        applySnapshot(entity, data)
                        if (data.status === 'completed' || data.status === 'failed') {
                            stream.close()
                            resolve(data.status === 'completed')
                        }
                    } catch { /* ignore */ }
                })

                stream.onerror = () => {
                    stream.close()
                    const poll = setInterval(async () => {
                        try {
                            const r = await axios.get(route(cfg.status, { importId: entity.importId }))
                            applySnapshot(entity, r.data)
                            if (r.data.status === 'completed' || r.data.status === 'failed') {
                                clearInterval(poll)
                                resolve(r.data.status === 'completed')
                            }
                        } catch { /* ignore */ }
                    }, 2000)
                    allPolls.push(poll)
                }
            })
            .catch(err => {
                entity.status = 'error'
                entity.message = axios.isAxiosError(err)
                    ? (err.response?.data?.message ?? 'Failed to start sync.')
                    : 'Failed to start sync.'
                resolve(false)
            })
    })
}

async function runSync(sectionEntities: EntityState[], setRunning: (v: boolean) => void) {
    resetSection(sectionEntities)
    setRunning(true)

    const selected = sectionEntities.filter(e => e.checked)
    const unselected = sectionEntities.filter(e => !e.checked)
    unselected.forEach(e => { e.status = 'skipped' })

    const missingCourse = selected.find(
        e => (e.key === 'curriculum' || e.key === 'questions') && !e.courseId,
    )
    if (missingCourse) {
        missingCourse.status = 'error'
        missingCourse.message = 'Select a course before syncing.'
        selected.filter(e => e !== missingCourse).forEach(e => { e.status = 'skipped' })
        setRunning(false)
        return
    }

    selected.forEach(e => { e.status = 'pending' })

    for (const entity of selected) {
        entity.status = 'running'
        entity.progress = 0

        const success = await syncOneEntity(entity)
        entity.checked = false

        if (!success) {
            selected
                .filter(e => e.status === 'pending')
                .forEach(e => { e.status = 'skipped' })
            break
        }
    }

    setRunning(false)
}

function startMasterSync() {
    runSync(masterEntities.value, (v) => { masterRunning.value = v })
}

function startContentSync() {
    runSync(contentEntities.value, (v) => { contentRunning.value = v })
}

function resetMaster() {
    resetSection(masterEntities.value)
    masterEntities.value.forEach(e => { e.checked = true })
}

function resetContent() {
    resetSection(contentEntities.value)
    contentEntities.value.forEach(e => { e.checked = true })
}

function onCourseSelect(entity: EntityState) {
    const course = (props.courses ?? []).find(c => c.id === entity.courseId)
    if (course) entity.spreadsheetName = course.code
}

onUnmounted(() => {
    allStreams.forEach(s => s.close())
    allPolls.forEach(p => clearInterval(p))
})

// ── Helpers ────────────────────────────────────────────────────────────────

function statusIcon(status: EntityStatus) {
    return {
        idle: null,
        pending: Clock,
        running: Loader2,
        done: CheckCircle,
        error: XCircle,
        skipped: MinusCircle,
    }[status]
}

function statusColor(status: EntityStatus): string {
    return {
        idle: isDark.value ? 'text-gray-500' : 'text-gray-400',
        pending: 'text-blue-400',
        running: 'text-blue-500',
        done: 'text-green-500',
        error: 'text-red-500',
        skipped: isDark.value ? 'text-gray-600' : 'text-gray-400',
    }[status]
}

function statusLabel(entity: EntityState): string {
    return {
        idle: 'Not started',
        pending: 'Waiting…',
        running: `${entity.progress}%`,
        done: 'Complete',
        error: 'Failed',
        skipped: 'Skipped',
    }[entity.status]
}

function statLabel(key: string): string {
    const map: Record<string, string> = {
        created: 'Created',
        updated: 'Updated',
        price_created: 'Prices created',
        price_updated: 'Prices updated',
        type_synced: 'Types synced',
        deleted: 'Deleted',
        skipped: 'Skipped',
        errors: 'Errors',
    }
    return map[key] ?? key
}

function statColor(key: string): string {
    if (key === 'errors') return 'text-red-500'
    if (key === 'type_synced') return 'text-purple-500'
    if (key.includes('created')) return 'text-green-500'
    if (key.includes('updated')) return 'text-blue-500'
    if (key === 'deleted') return 'text-orange-500'
    if (key === 'skipped') return 'text-gray-500'
    return isDark.value ? 'text-gray-300' : 'text-gray-700'
}
</script>

<template>
    <AdminLayout>
        <Head title="Data Sync" />

        <div class="p-6 max-w-4xl mx-auto space-y-8">

            <!-- Header -->
            <div>
                <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Data Sync</h1>
                <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
                    Sync catalog data from Google Sheets. Within each section, entities run in order and stop on first failure.
                </p>
            </div>

            <!-- ── Section 1: Masters ─────────────────────────────────────── -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Master Data</h2>
                        <p :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">Vendors → Courses → Products & Prices</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            v-if="masterEntities.some(e => e.status !== 'idle')"
                            @click="resetMaster"
                            :disabled="masterRunning"
                            :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors disabled:opacity-40', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                        >Reset</button>
                        <button
                            @click="startMasterSync"
                            :disabled="anyRunning || masterSelectedCount === 0"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-lg text-xs font-semibold transition-colors"
                        >
                            <RefreshCw :class="['w-3.5 h-3.5', masterRunning ? 'animate-spin' : '']" />
                            {{ masterRunning ? 'Syncing…' : `Sync${masterSelectedCount > 0 ? ` ${masterSelectedCount}` : ''} Selected` }}
                        </button>
                    </div>
                </div>

                <div :class="['rounded-2xl divide-y overflow-hidden', isDark ? 'bg-gray-800 border border-gray-700 divide-gray-700' : 'bg-white border border-gray-200 divide-gray-100 shadow-sm']">
                    <div
                        v-for="entity in masterEntities"
                        :key="entity.key"
                        :class="['p-5 transition-colors', entity.status === 'running' ? (isDark ? 'bg-blue-950/30' : 'bg-blue-50/60') : '']"
                    >
                        <div class="flex items-start gap-4">
                            <input
                                type="checkbox"
                                v-model="entity.checked"
                                :disabled="anyRunning"
                                class="mt-1 h-4 w-4 rounded border-gray-400 text-blue-600 cursor-pointer disabled:cursor-not-allowed"
                            />
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                    <div class="flex-1">
                                        <span :class="['font-semibold text-sm', isDark ? 'text-white' : 'text-gray-900', !entity.checked ? 'opacity-40' : '']">
                                            {{ entity.label }}
                                        </span>
                                        <span :class="['ml-2 text-xs', isDark ? 'text-gray-500' : 'text-gray-400', !entity.checked ? 'opacity-40' : '']">
                                            {{ entity.description }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">File:</span>
                                        <input
                                            v-model="entity.spreadsheetName"
                                            type="text"
                                            :disabled="anyRunning || !entity.checked"
                                            :class="['text-xs px-2 py-1 rounded border w-36 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || anyRunning ? 'opacity-40' : '']"
                                        />
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0 min-w-[90px] justify-end">
                                        <component
                                            :is="statusIcon(entity.status)"
                                            v-if="statusIcon(entity.status)"
                                            :class="['w-4 h-4 shrink-0', statusColor(entity.status), entity.status === 'running' ? 'animate-spin' : '']"
                                        />
                                        <span :class="['text-xs font-medium', statusColor(entity.status)]">
                                            {{ statusLabel(entity) }}
                                        </span>
                                    </div>
                                </div>

                                <div v-if="entity.status === 'running'" class="mt-3">
                                    <div :class="['h-1.5 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                        <div class="h-full bg-blue-500 transition-all duration-500" :style="{ width: entity.progress + '%' }" />
                                    </div>
                                    <p v-if="entity.message" :class="['text-xs mt-1.5', isDark ? 'text-gray-400' : 'text-gray-500']">{{ entity.message }}</p>
                                </div>

                                <div v-if="entity.status === 'done' && Object.keys(entity.stats).length" class="mt-3 flex flex-wrap gap-3">
                                    <template v-for="(val, key) in entity.stats" :key="key">
                                        <span
                                            v-if="['created','updated','price_created','price_updated','type_synced','deleted','skipped','errors'].includes(key as string)"
                                            class="text-xs"
                                        >
                                            <span :class="['font-semibold', statColor(key as string)]">{{ val }}</span>
                                            <span :class="isDark ? 'text-gray-500' : 'text-gray-400'"> {{ statLabel(key as string) }}</span>
                                        </span>
                                    </template>
                                </div>

                                <p v-if="entity.status === 'error' && entity.message" class="mt-2 text-xs text-red-400">{{ entity.message }}</p>

                                <div v-if="entity.errors.length" class="mt-2 space-y-1 max-h-24 overflow-y-auto">
                                    <p v-for="(msg, i) in entity.errors" :key="i" class="text-xs text-red-400 bg-red-900/20 rounded px-2 py-0.5">{{ msg }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Section 2: Curriculum & Questions ─────────────────────── -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Curriculum & Questions</h2>
                        <p :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">Course-specific content — select a course for each item</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            v-if="contentEntities.some(e => e.status !== 'idle')"
                            @click="resetContent"
                            :disabled="contentRunning"
                            :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors disabled:opacity-40', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                        >Reset</button>
                        <button
                            @click="startContentSync"
                            :disabled="anyRunning || contentSelectedCount === 0"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-lg text-xs font-semibold transition-colors"
                        >
                            <RefreshCw :class="['w-3.5 h-3.5', contentRunning ? 'animate-spin' : '']" />
                            {{ contentRunning ? 'Syncing…' : `Sync${contentSelectedCount > 0 ? ` ${contentSelectedCount}` : ''} Selected` }}
                        </button>
                    </div>
                </div>

                <div :class="['rounded-2xl divide-y overflow-hidden', isDark ? 'bg-gray-800 border border-gray-700 divide-gray-700' : 'bg-white border border-gray-200 divide-gray-100 shadow-sm']">
                    <div
                        v-for="entity in contentEntities"
                        :key="entity.key"
                        :class="['p-5 transition-colors', entity.status === 'running' ? (isDark ? 'bg-indigo-950/30' : 'bg-indigo-50/60') : '']"
                    >
                        <div class="flex items-start gap-4">
                            <input
                                type="checkbox"
                                v-model="entity.checked"
                                :disabled="anyRunning"
                                class="mt-1 h-4 w-4 rounded border-gray-400 text-indigo-600 cursor-pointer disabled:cursor-not-allowed"
                            />
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 flex-wrap">
                                    <div class="flex-1">
                                        <span :class="['font-semibold text-sm', isDark ? 'text-white' : 'text-gray-900', !entity.checked ? 'opacity-40' : '']">
                                            {{ entity.label }}
                                        </span>
                                        <span :class="['ml-2 text-xs', isDark ? 'text-gray-500' : 'text-gray-400', !entity.checked ? 'opacity-40' : '']">
                                            {{ entity.description }}
                                        </span>
                                    </div>

                                    <!-- File input (non-questions) -->
                                    <div v-if="entity.key !== 'questions'" class="flex items-center gap-1.5 shrink-0">
                                        <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">File:</span>
                                        <input
                                            v-model="entity.spreadsheetName"
                                            type="text"
                                            :disabled="anyRunning || !entity.checked"
                                            :class="['text-xs px-2 py-1 rounded border w-36 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || anyRunning ? 'opacity-40' : '']"
                                        />
                                    </div>

                                    <!-- File + Sheet inputs (Questions) -->
                                    <template v-if="entity.key === 'questions'">
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">File:</span>
                                            <input
                                                v-model="entity.spreadsheetName"
                                                type="text"
                                                :disabled="anyRunning || !entity.checked"
                                                :class="['text-xs px-2 py-1 rounded border w-32 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || anyRunning ? 'opacity-40' : '']"
                                            />
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">Sheet:</span>
                                            <input
                                                v-model="entity.sheetName"
                                                type="text"
                                                placeholder="MCQs"
                                                :disabled="anyRunning || !entity.checked"
                                                :class="['text-xs px-2 py-1 rounded border w-28 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || anyRunning ? 'opacity-40' : '']"
                                            />
                                        </div>
                                    </template>

                                    <!-- Course dropdown -->
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">Course:</span>
                                        <select
                                            v-model="entity.courseId"
                                            @change="onCourseSelect(entity)"
                                            :disabled="anyRunning || !entity.checked"
                                            :class="['text-xs px-2 py-1 rounded border w-48 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || anyRunning ? 'opacity-40' : '']"
                                        >
                                            <option :value="null" disabled>Select a course</option>
                                            <option v-for="course in props.courses ?? []" :key="course.id" :value="course.id">
                                                {{ course.code }} – {{ course.name }}
                                            </option>
                                        </select>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0 min-w-[90px] justify-end">
                                        <component
                                            :is="statusIcon(entity.status)"
                                            v-if="statusIcon(entity.status)"
                                            :class="['w-4 h-4 shrink-0', statusColor(entity.status), entity.status === 'running' ? 'animate-spin' : '']"
                                        />
                                        <span :class="['text-xs font-medium', statusColor(entity.status)]">
                                            {{ statusLabel(entity) }}
                                        </span>
                                    </div>
                                </div>

                                <div v-if="entity.status === 'running'" class="mt-3">
                                    <div :class="['h-1.5 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                        <div class="h-full bg-indigo-500 transition-all duration-500" :style="{ width: entity.progress + '%' }" />
                                    </div>
                                    <p v-if="entity.message" :class="['text-xs mt-1.5', isDark ? 'text-gray-400' : 'text-gray-500']">{{ entity.message }}</p>
                                </div>

                                <div v-if="entity.status === 'done' && Object.keys(entity.stats).length" class="mt-3 flex flex-wrap gap-3">
                                    <template v-for="(val, key) in entity.stats" :key="key">
                                        <span
                                            v-if="['created','updated','price_created','price_updated','type_synced','deleted','skipped','errors'].includes(key as string)"
                                            class="text-xs"
                                        >
                                            <span :class="['font-semibold', statColor(key as string)]">{{ val }}</span>
                                            <span :class="isDark ? 'text-gray-500' : 'text-gray-400'"> {{ statLabel(key as string) }}</span>
                                        </span>
                                    </template>
                                </div>

                                <p v-if="entity.status === 'error' && entity.message" class="mt-2 text-xs text-red-400">{{ entity.message }}</p>

                                <div v-if="entity.errors.length" class="mt-2 space-y-1 max-h-24 overflow-y-auto">
                                    <p v-for="(msg, i) in entity.errors" :key="i" class="text-xs text-red-400 bg-red-900/20 rounded px-2 py-0.5">{{ msg }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>
