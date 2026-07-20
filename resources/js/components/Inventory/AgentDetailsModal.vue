<script setup lang="ts">
import Modal from '@/Components/Modal.vue';
import { computed, ref } from 'vue';

interface AgentItem {
    id: number;
    name: string;
    status: string;
    capabilities: any;
    metadata?: Record<string, any> | null;
    last_seen_at: string | null;
}

const props = defineProps<{
    show: boolean;
    agent: AgentItem | null;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();

const showRawJson = ref(false);

const hardwareChip = computed(() => {
    if (!props.agent?.capabilities) return null;
    if (typeof props.agent.capabilities === 'object') {
        return props.agent.capabilities.hardware?.chip || null;
    }
    return null;
});

const hardwareRam = computed(() => {
    if (!props.agent?.capabilities) return null;
    if (typeof props.agent.capabilities === 'object') {
        return props.agent.capabilities.hardware?.ram_gb || null;
    }
    return null;
});

const runtimeWorkers = computed(() => {
    if (!props.agent?.capabilities) return null;
    if (typeof props.agent.capabilities === 'object') {
        return props.agent.capabilities.runtime?.workers || null;
    }
    return null;
});

const cpuCores = computed(() => {
    if (!props.agent?.capabilities || typeof props.agent.capabilities !== 'object') return null;
    return props.agent.capabilities.hardware?.cpu_cores || null;
});

const gpuCores = computed(() => {
    if (!props.agent?.capabilities || typeof props.agent.capabilities !== 'object') return null;
    return props.agent.capabilities.hardware?.gpu_cores || null;
});

const diskTotal = computed(() => {
    if (!props.agent?.capabilities || typeof props.agent.capabilities !== 'object') return null;
    return props.agent.capabilities.hardware?.disk_gb || null;
});

const diskFree = computed(() => {
    if (!props.agent?.capabilities || typeof props.agent.capabilities !== 'object') return null;
    return props.agent.capabilities.hardware?.disk_free_gb || null;
});

const diskUsed = computed(() => {
    if (!props.agent?.capabilities || typeof props.agent.capabilities !== 'object') return null;
    const hw = props.agent.capabilities.hardware;
    if (hw?.disk_used_gb != null) return hw.disk_used_gb;
    if (hw?.disk_gb != null && hw?.disk_free_gb != null) return hw.disk_gb - hw.disk_free_gb;
    return null;
});

function formatStorage(gb: number | null | undefined): string {
    if (gb == null || isNaN(gb)) return '—';
    const decimalGB = gb * 1.073741824;
    if (decimalGB >= 950) {
        const tb = decimalGB / 1000;
        const rounded = Math.round(tb * 10) / 10;
        return `${Number.isInteger(rounded) ? rounded : rounded.toFixed(1)} TB`;
    }
    return `${Math.round(decimalGB)} GB`;
}

const taskList = computed<string[]>(() => {
    if (!props.agent?.capabilities) return [];
    if (Array.isArray(props.agent.capabilities)) {
        return props.agent.capabilities.filter((c: any) => typeof c === 'string');
    }
    if (typeof props.agent.capabilities === 'object' && Array.isArray(props.agent.capabilities.tasks)) {
        return props.agent.capabilities.tasks;
    }
    return [];
});
</script>

<template>
    <Modal :show="show" max-width="2xl" @close="emit('close')">
        <div v-if="agent" class="bg-white p-6 text-gray-900 dark:bg-gray-800 dark:text-gray-100">
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-600 dark:bg-indigo-900/40 dark:text-indigo-400"
                    >
                        💻
                    </div>
                    <div>
                        <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                            {{ agent.name }}
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-medium tracking-wider uppercase"
                                :class="{
                                    'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': agent.status === 'online',
                                    'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': agent.status === 'busy',
                                    'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': agent.status === 'pending',
                                    'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300': agent.status === 'offline',
                                }"
                            >
                                {{ agent.status }}
                            </span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Agent ID: #{{ agent.id }} • Last Seen: {{ agent.last_seen_at || 'Never' }}
                        </p>
                    </div>
                </div>
                <button @click="emit('close')" class="text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-300">✕</button>
            </div>

            <!-- Hardware & System Stats Grid -->
            <div class="my-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Platform / OS</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ agent.metadata?.platform || 'Unknown OS' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Hardware Chip</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ hardwareChip || '—' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Memory (RAM)</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ hardwareRam ? `${hardwareRam} GB` : '—' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Disk Storage</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ diskTotal ? `${formatStorage(diskTotal)} Total (${formatStorage(diskUsed ?? 0)} Used)` : '—' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">CPU Cores</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ cpuCores ? `${cpuCores} cores` : '—' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">GPU Cores</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ gpuCores ? `${gpuCores} cores` : '—' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-700 dark:bg-gray-700/50">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Workers</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        {{ runtimeWorkers ? `${runtimeWorkers} worker(s)` : '1 worker' }}
                    </p>
                </div>
            </div>

            <!-- Software Metadata & Versions -->
            <div
                class="mb-6 flex flex-wrap gap-6 rounded-xl border border-indigo-100 bg-indigo-50/50 p-4 text-xs dark:border-indigo-900/40 dark:bg-indigo-950/20"
            >
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Daemon Version:</span>
                    <span class="ml-1 font-semibold text-indigo-700 dark:text-indigo-300"> v{{ agent.metadata?.agent_version || '1.0.0' }} </span>
                </div>
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Protocol Version:</span>
                    <span class="ml-1 font-semibold text-indigo-700 dark:text-indigo-300">
                        {{ agent.metadata?.protocol_version || '1' }}
                    </span>
                </div>
            </div>

            <!-- Supported Tasks Section -->
            <div class="mb-6">
                <h4 class="mb-2.5 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                    Supported Execution Capabilities
                </h4>
                <div v-if="taskList.length > 0" class="flex flex-wrap gap-2">
                    <span
                        v-for="task in taskList"
                        :key="task"
                        class="rounded-lg border border-gray-200 bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"
                    >
                        ⚡ {{ task }}
                    </span>
                </div>
                <p v-else class="text-sm text-gray-500 italic dark:text-gray-400">No task capabilities reported.</p>
            </div>

            <!-- Toggle Raw JSON Inspection -->
            <div class="border-t border-gray-200 pt-4 dark:border-gray-700">
                <button
                    @click="showRawJson = !showRawJson"
                    class="flex items-center gap-1 text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    {{ showRawJson ? 'Hide' : 'View' }} Raw Capabilities & Metadata JSON
                </button>
                <div v-if="showRawJson" class="mt-3 space-y-3">
                    <div>
                        <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400">Capabilities JSON:</p>
                        <pre class="overflow-x-auto rounded-lg bg-gray-900 p-3 font-mono text-xs text-emerald-400">{{
                            JSON.stringify(agent.capabilities, null, 2)
                        }}</pre>
                    </div>
                    <div>
                        <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400">Metadata JSON:</p>
                        <pre class="overflow-x-auto rounded-lg bg-gray-900 p-3 font-mono text-xs text-blue-400">{{
                            JSON.stringify(agent.metadata || {}, null, 2)
                        }}</pre>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 flex justify-end">
                <button
                    @click="emit('close')"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                >
                    Close
                </button>
            </div>
        </div>
    </Modal>
</template>
