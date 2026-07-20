<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-sm">
        <div
            class="relative flex max-h-[90vh] w-full max-w-3xl flex-col rounded-2xl border border-gray-200 bg-white p-6 text-gray-900 shadow-2xl dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
        >
            <!-- Header -->
            <div class="flex items-start justify-between border-b border-gray-100 pb-4 dark:border-gray-700">
                <div>
                    <div class="flex items-center gap-2">
                        <span
                            class="rounded-full px-2.5 py-0.5 text-xs font-bold tracking-wide uppercase"
                            :class="{
                                'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': task.status === 'completed',
                                'animate-pulse bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300':
                                    task.status === 'running' || task.status === 'assigned',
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
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Worksheet:
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{
                            task.worksheet_title || task.worksheet?.title || 'Unknown Worksheet'
                        }}</span>
                    </p>
                </div>
                <button @click="emit('close')" class="rounded-lg p-1 text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-300">✕</button>
            </div>

            <div class="space-y-6 overflow-y-auto py-4">
                <!-- Metadata Grid -->
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-700/40">
                        <p class="text-xs font-medium text-gray-500">Assigned Agent</p>
                        <p class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-white">
                            {{ task.agent_name || task.agent?.name || 'Unassigned' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-700/40">
                        <p class="text-xs font-medium text-gray-500">Priority</p>
                        <p class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-white">
                            {{ task.priority ?? 0 }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-700/40">
                        <p class="text-xs font-medium text-gray-500">Attempts</p>
                        <p class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-white">
                            {{ task.attempt_count ?? 0 }} / {{ task.max_attempts ?? 3 }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-700/40">
                        <p class="text-xs font-medium text-gray-500">Updated At</p>
                        <p class="mt-0.5 text-sm font-semibold text-gray-900 dark:text-white">
                            {{ task.completed_at || task.started_at || task.assigned_at || task.created_at || 'Just now' }}
                        </p>
                    </div>
                </div>

                <!-- Error Alert if failed -->
                <div
                    v-if="task.error"
                    class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200"
                >
                    <p class="mb-1 font-bold">Execution Error:</p>
                    <p class="font-mono text-xs">{{ task.error }}</p>
                </div>

                <!-- Live Progress Events Timeline -->
                <div class="space-y-2">
                    <h4 class="text-xs font-bold tracking-wider text-gray-500 uppercase">Live Execution Progress Log</h4>
                    <div
                        v-if="task.events && task.events.length > 0"
                        class="max-h-48 space-y-2 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900/50"
                    >
                        <div v-for="(ev, idx) in task.events" :key="idx" class="flex items-center justify-between font-mono text-xs">
                            <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ ev.stage || ev.type }}</span>
                            <span v-if="ev.percentage !== undefined" class="text-gray-500">{{ ev.percentage }}%</span>
                            <span class="text-[10px] text-gray-400">{{ ev.timestamp || '' }}</span>
                        </div>
                    </div>
                    <div
                        v-else
                        class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-center text-xs text-gray-400 dark:border-gray-700 dark:bg-gray-700/30"
                    >
                        No real-time execution events reported yet.
                    </div>
                </div>

                <!-- Required Capabilities & Payload -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold tracking-wider text-gray-500 uppercase">Required Capabilities</h4>
                        <pre class="overflow-x-auto rounded-xl bg-gray-900 p-3 font-mono text-xs text-gray-200">{{
                            JSON.stringify(task.required_capabilities || [], null, 2)
                        }}</pre>
                    </div>
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-bold tracking-wider text-gray-500 uppercase">Task Payload / Parameters</h4>
                        <pre class="overflow-x-auto rounded-xl bg-gray-900 p-3 font-mono text-xs text-gray-200">{{
                            JSON.stringify(task.payload || {}, null, 2)
                        }}</pre>
                    </div>
                </div>

                <!-- Result Summary (if completed) -->
                <div v-if="task.result_summary && Object.keys(task.result_summary).length > 0" class="space-y-1.5">
                    <h4 class="text-xs font-bold tracking-wider text-emerald-600 uppercase dark:text-emerald-400">Execution Result Summary</h4>
                    <pre class="overflow-x-auto rounded-xl border border-emerald-800 bg-emerald-950/60 p-3 font-mono text-xs text-emerald-200">{{
                        JSON.stringify(task.result_summary, null, 2)
                    }}</pre>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-end border-t border-gray-100 pt-4 dark:border-gray-700">
                <button
                    @click="emit('close')"
                    class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-800 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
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
