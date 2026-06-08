<script setup lang="ts">
import { ref, computed, onUnmounted } from 'vue'
import { route } from 'ziggy-js'
import { Head } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'
import { CheckCircle, XCircle, Loader2, Clock, MinusCircle, RefreshCw } from 'lucide-vue-next'
import axios from 'axios'

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

type EntityStatus = 'idle' | 'pending' | 'running' | 'done' | 'error' | 'skipped'

interface EntityState {
    key: string
    label: string
    description: string
    defaultSheet: string
    sheetName: string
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
        defaultSheet: 'Vendors',
        sheetName: 'Vendors',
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
        defaultSheet: 'Courses',
        sheetName: 'Courses',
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
        defaultSheet: 'Products',
        sheetName: 'Products',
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
}

const running = ref(false)
const activeStreams: EventSource[] = []
const activePolls: ReturnType<typeof setInterval>[] = []

const selectedCount = computed(() => entities.value.filter(e => e.checked).length)
const anyRunning = computed(() => entities.value.some(e => e.status === 'running' || e.status === 'pending'))

function resetAll() {
    activeStreams.forEach(s => s.close())
    activeStreams.length = 0
    activePolls.forEach(p => clearInterval(p))
    activePolls.length = 0
    entities.value.forEach(e => {
        e.status = 'idle'
        e.progress = 0
        e.message = ''
        e.stats = {}
        e.errors = []
        e.importId = ''
    })
    running.value = false
}

function applySnapshot(entity: EntityState, data: Record<string, unknown>) {
    entity.progress = (data.progress as number) ?? 0
    entity.message = (data.message as string) ?? ''
    const d = (data.data as Record<string, unknown>) ?? {}
    entity.stats = Object.fromEntries(
        Object.entries(d).filter(([, v]) => typeof v === 'number') as [string, number][]
    )
    entity.errors = (d.errorMessages as string[]) ?? []
    if (data.status === 'completed') entity.status = 'done'
    else if (data.status === 'failed') entity.status = 'error'
}

function syncOneEntity(entity: EntityState): Promise<boolean> {
    return new Promise((resolve) => {
        const cfg = SYNC_CONFIG[entity.key]

        axios.post(route(cfg.post), { sheet_name: entity.sheetName })
            .then(res => {
                entity.importId = res.data.importId

                const stream = new EventSource(route(cfg.stream, { importId: entity.importId }))
                activeStreams.push(stream)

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
                    // Fall back to polling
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
                    activePolls.push(poll)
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

async function startSync() {
    resetAll()
    running.value = true

    const selected = entities.value.filter(e => e.checked)
    const unselected = entities.value.filter(e => !e.checked)
    unselected.forEach(e => { e.status = 'skipped' })

    // Mark all selected as pending first
    selected.forEach(e => { e.status = 'pending' })

    for (const entity of selected) {
        entity.status = 'running'
        entity.progress = 0

        const success = await syncOneEntity(entity)

        if (!success) {
            // Stop on failure — mark remaining pending as skipped
            selected
                .filter(e => e.status === 'pending')
                .forEach(e => { e.status = 'skipped' })
            break
        }
    }

    running.value = false
}

onUnmounted(() => {
    activeStreams.forEach(s => s.close())
    activePolls.forEach(p => clearInterval(p))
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
        errors: 'Errors',
    }
    return map[key] ?? key
}

function statColor(key: string): string {
    if (key === 'errors') return 'text-red-500'
    if (key === 'type_synced') return 'text-purple-500'
    if (key.includes('created')) return 'text-green-500'
    if (key.includes('updated')) return 'text-blue-500'
    return isDark.value ? 'text-gray-300' : 'text-gray-700'
}
</script>

<template>
    <AdminLayout>
        <Head title="Data Sync" />

        <div class="p-6 max-w-3xl mx-auto space-y-6">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Data Sync</h1>
                    <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">
                        Sync catalog data from Google Sheets. Entities run in order and stop on first failure.
                    </p>
                </div>
                <div class="flex gap-2">
                    <button
                        v-if="entities.some(e => e.status !== 'idle')"
                        @click="resetAll"
                        :disabled="anyRunning"
                        :class="['px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-40', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                    >Reset</button>
                    <button
                        @click="startSync"
                        :disabled="running || selectedCount === 0"
                        class="inline-flex items-center gap-2 px-5 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-lg text-sm font-semibold transition-colors"
                    >
                        <RefreshCw :class="['w-4 h-4', running ? 'animate-spin' : '']" />
                        {{ running ? 'Syncing…' : `Sync ${selectedCount > 0 ? selectedCount : ''} Selected` }}
                    </button>
                </div>
            </div>

            <!-- Entity list -->
            <div :class="['rounded-2xl divide-y overflow-hidden', isDark ? 'bg-gray-800 border border-gray-700 divide-gray-700' : 'bg-white border border-gray-200 divide-gray-100 shadow-sm']">
                <div
                    v-for="entity in entities"
                    :key="entity.key"
                    :class="['p-5 transition-colors', entity.status === 'running' ? (isDark ? 'bg-blue-950/30' : 'bg-blue-50/60') : '']"
                >
                    <!-- Row: checkbox + label + sheet input + status -->
                    <div class="flex items-start gap-4">
                        <!-- Checkbox -->
                        <input
                            type="checkbox"
                            v-model="entity.checked"
                            :disabled="running"
                            class="mt-1 h-4 w-4 rounded border-gray-400 text-blue-600 cursor-pointer disabled:cursor-not-allowed"
                        />

                        <!-- Label + description -->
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

                                <!-- Sheet name input -->
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">Sheet:</span>
                                    <input
                                        v-model="entity.sheetName"
                                        type="text"
                                        :disabled="running || !entity.checked"
                                        :class="['text-xs px-2 py-1 rounded border w-32 transition-opacity', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-gray-50 border-gray-300 text-gray-900', !entity.checked || running ? 'opacity-40' : '']"
                                    />
                                </div>

                                <!-- Status badge -->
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

                            <!-- Progress bar (running only) -->
                            <div v-if="entity.status === 'running'" class="mt-3">
                                <div :class="['h-1.5 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                    <div
                                        class="h-full bg-blue-500 transition-all duration-500"
                                        :style="{ width: entity.progress + '%' }"
                                    />
                                </div>
                                <p v-if="entity.message" :class="['text-xs mt-1.5', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    {{ entity.message }}
                                </p>
                            </div>

                            <!-- Stats (done) -->
                            <div v-if="entity.status === 'done' && Object.keys(entity.stats).length" class="mt-3 flex flex-wrap gap-3">
                                <template v-for="(val, key) in entity.stats" :key="key">
                                    <span
                                        v-if="['created','updated','price_created','price_updated','type_synced','errors'].includes(key as string)"
                                        class="text-xs"
                                    >
                                        <span :class="['font-semibold', statColor(key as string)]">{{ val }}</span>
                                        <span :class="isDark ? 'text-gray-500' : 'text-gray-400'"> {{ statLabel(key as string) }}</span>
                                    </span>
                                </template>
                            </div>

                            <!-- Error message (error state) -->
                            <p v-if="entity.status === 'error' && entity.message" class="mt-2 text-xs text-red-400">
                                {{ entity.message }}
                            </p>

                            <!-- Row-level errors -->
                            <div v-if="entity.errors.length" class="mt-2 space-y-1 max-h-24 overflow-y-auto">
                                <p v-for="(msg, i) in entity.errors" :key="i" class="text-xs text-red-400 bg-red-900/20 rounded px-2 py-0.5">
                                    {{ msg }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dependency note -->
            <p :class="['text-xs text-center', isDark ? 'text-gray-600' : 'text-gray-400']">
                Syncs run sequentially in the order shown. Courses depend on Vendors; Products depend on Courses.
            </p>
        </div>
    </AdminLayout>
</template>
