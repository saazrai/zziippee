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
        <div v-if="agent" class="p-6 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-lg">
                        💻
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            {{ agent.name }}
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-medium uppercase tracking-wider"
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
                <button
                    @click="emit('close')"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition"
                >
                    ✕
                </button>
            </div>

            <!-- Hardware & System Stats Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 my-6">
                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Platform / OS</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ agent.metadata?.platform || 'Unknown OS' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Hardware Chip</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ hardwareChip || '—' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Memory (RAM)</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ hardwareRam ? `${hardwareRam} GB` : '—' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Disk Storage</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ diskTotal ? `${formatStorage(diskTotal)} Total (${formatStorage(diskUsed ?? 0)} Used)` : '—' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">CPU Cores</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ cpuCores ? `${cpuCores} cores` : '—' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">GPU Cores</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ gpuCores ? `${gpuCores} cores` : '—' }}
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Workers</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white mt-1">
                        {{ runtimeWorkers ? `${runtimeWorkers} worker(s)` : '1 worker' }}
                    </p>
                </div>
            </div>

            <!-- Software Metadata & Versions -->
            <div class="mb-6 p-4 rounded-xl bg-indigo-50/50 dark:bg-indigo-950/20 border border-indigo-100 dark:border-indigo-900/40 flex flex-wrap gap-6 text-xs">
                <div>
                    <span class="text-gray-500 dark:text-gray-400">Daemon Version:</span>
                    <span class="ml-1 font-semibold text-indigo-700 dark:text-indigo-300">
                        v{{ agent.metadata?.agent_version || '1.0.0' }}
                    </span>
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
                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2.5">
                    Supported Execution Capabilities
                </h4>
                <div v-if="taskList.length > 0" class="flex flex-wrap gap-2">
                    <span
                        v-for="task in taskList"
                        :key="task"
                        class="px-3 py-1 rounded-lg text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600"
                    >
                        ⚡ {{ task }}
                    </span>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 italic">
                    No task capabilities reported.
                </p>
            </div>

            <!-- Toggle Raw JSON Inspection -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                <button
                    @click="showRawJson = !showRawJson"
                    class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1"
                >
                    {{ showRawJson ? 'Hide' : 'View' }} Raw Capabilities & Metadata JSON
                </button>
                <div v-if="showRawJson" class="mt-3 space-y-3">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Capabilities JSON:</p>
                        <pre class="p-3 rounded-lg bg-gray-900 text-emerald-400 text-xs overflow-x-auto font-mono">{{ JSON.stringify(agent.capabilities, null, 2) }}</pre>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Metadata JSON:</p>
                        <pre class="p-3 rounded-lg bg-gray-900 text-blue-400 text-xs overflow-x-auto font-mono">{{ JSON.stringify(agent.metadata || {}, null, 2) }}</pre>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 flex justify-end">
                <button
                    @click="emit('close')"
                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition"
                >
                    Close
                </button>
            </div>
        </div>
    </Modal>
</template>
