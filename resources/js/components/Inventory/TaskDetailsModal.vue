<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm overflow-y-auto">
        <div class="relative w-full max-w-3xl rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-2xl p-6 text-gray-900 dark:text-gray-100 max-h-[90vh] flex flex-col">
            <!-- Header -->
            <div class="flex items-start justify-between pb-4 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide"
                              :class="{
                                  'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': task.status === 'completed',
                                  'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 animate-pulse': task.status === 'running' || task.status === 'assigned',
                                  'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': task.status === 'pending',
                                  'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300': task.status === 'failed',
                              }"
                        >
                            {{ task.status }}
                        </span>
                        <h3 class="text-xl font-bold">
                            Task #{{ task.id }} — <span class="capitalize">{{ task.type }}</span>
                        </h3>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Worksheet: <span class="font-medium text-gray-700 dark:text-gray-300">{{ task.worksheet_title || task.worksheet?.title || 'Unknown Worksheet' }}</span>
                    </p>
                </div>
                <button
                    @click="emit('close')"
                    class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg transition"
                >
                    ✕
                </button>
            </div>

            <div class="overflow-y-auto py-4 space-y-6">
                <!-- Metadata Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 font-medium">Assigned Agent</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            {{ task.agent_name || task.agent?.name || 'Unassigned' }}
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 font-medium">Priority</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            {{ task.priority ?? 0 }}
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 font-medium">Attempts</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            {{ task.attempt_count ?? 0 }} / {{ task.max_attempts ?? 3 }}
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 font-medium">Updated At</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white mt-0.5">
                            {{ task.completed_at || task.started_at || task.assigned_at || task.created_at || 'Just now' }}
                        </p>
                    </div>
                </div>

                <!-- Error Alert if failed -->
                <div v-if="task.error" class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm">
                    <p class="font-bold mb-1">Execution Error:</p>
                    <p class="font-mono text-xs">{{ task.error }}</p>
                </div>

                <!-- Live Progress Events Timeline -->
                <div class="space-y-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Live Execution Progress Log</h4>
                    <div v-if="task.events && task.events.length > 0" class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 space-y-2 max-h-48 overflow-y-auto">
                        <div v-for="(ev, idx) in task.events" :key="idx" class="flex items-center justify-between text-xs font-mono">
                            <span class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ ev.stage || ev.type }}</span>
                            <span v-if="ev.percentage !== undefined" class="text-gray-500">{{ ev.percentage }}%</span>
                            <span class="text-gray-400 text-[10px]">{{ ev.timestamp || '' }}</span>
                        </div>
                    </div>
                    <div v-else class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-100 dark:border-gray-700 text-xs text-gray-400 text-center">
                        No real-time execution events reported yet.
                    </div>
                </div>

                <!-- Required Capabilities & Payload -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Required Capabilities</h4>
                        <pre class="p-3 rounded-xl bg-gray-900 text-gray-200 font-mono text-xs overflow-x-auto">{{ JSON.stringify(task.required_capabilities || [], null, 2) }}</pre>
                    </div>
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Task Payload / Parameters</h4>
                        <pre class="p-3 rounded-xl bg-gray-900 text-gray-200 font-mono text-xs overflow-x-auto">{{ JSON.stringify(task.payload || {}, null, 2) }}</pre>
                    </div>
                </div>

                <!-- Result Summary (if completed) -->
                <div v-if="task.result_summary && Object.keys(task.result_summary).length > 0" class="space-y-1.5">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Execution Result Summary</h4>
                    <pre class="p-3 rounded-xl bg-emerald-950/60 text-emerald-200 border border-emerald-800 font-mono text-xs overflow-x-auto">{{ JSON.stringify(task.result_summary, null, 2) }}</pre>
                </div>
            </div>

            <!-- Footer -->
            <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                <button
                    @click="emit('close')"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 text-sm font-medium rounded-lg transition"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
const props = defineProps<{
    task: any;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();
</script>
