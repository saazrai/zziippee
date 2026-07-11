<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ref, watch } from 'vue';

interface AgentItem {
    id: number;
    name: string;
    status: string;
    capabilities: string[];
    last_seen_at: string | null;
}

interface PendingTask {
    id: number;
    type: string;
    priority: number;
    required_capabilities: string[];
    attempt_count: number;
    max_attempts: number;
    created_at: string | null;
    worksheet: {
        id: number;
        title: string;
        course: {
            name: string;
            vendor: string | null;
        } | null;
    } | null;
}

const props = defineProps<{
    agents: AgentItem[];
    pending_tasks: PendingTask[];
}>();

const page = usePage();
const flashSuccess = ref<string | null>((page.props.flash as any)?.success ?? null);
const flashError = ref<string | null>((page.props.flash as any)?.error ?? null);
const dismissFlash = () => {
    flashSuccess.value = null;
    flashError.value = null;
};
watch(
    () => (page.props.flash as any),
    (flash) => {
        flashSuccess.value = flash?.success ?? null;
        flashError.value = flash?.error ?? null;
    },
);

const selectedAgentId = ref<Record<number, number | null>>({});
const assigningTaskId = ref<number | null>(null);

function assignTask(task: PendingTask) {
    const agentId = selectedAgentId.value[task.id];
    if (!agentId || assigningTaskId.value !== null) return;

    assigningTaskId.value = task.id;
    router.post(route('admin.inventory.tasks.assign', task.id), { agent_id: agentId }, {
        onFinish: () => {
            assigningTaskId.value = null;
        },
    });
}
</script>

<template>
    <Head title="Content Agents - Management Plane" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Flash Message -->
            <div
                v-if="flashSuccess"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-800 dark:text-emerald-400"
            >
                <span>{{ flashSuccess }}</span>
                <button @click="dismissFlash" class="ml-4 text-emerald-500 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-lg leading-none">&times;</button>
            </div>
            <div
                v-if="flashError"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-800 dark:text-rose-400"
            >
                <span>{{ flashError }}</span>
                <button @click="dismissFlash" class="ml-4 text-rose-500 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 text-lg leading-none">&times;</button>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Content Agents</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Registered execution-plane agents and tasks awaiting assignment
                </p>
            </div>

            <!-- Agents Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Agents</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Capabilities</th>
                                <th class="py-3 px-4">Last Seen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="agent in agents" :key="agent.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">{{ agent.name }}</td>
                                <td class="py-3 px-4">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': agent.status === 'online',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': agent.status === 'busy',
                                            'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300': agent.status === 'offline',
                                        }"
                                    >
                                        {{ agent.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ agent.capabilities.join(', ') || '—' }}
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ agent.last_seen_at || 'Never' }}
                                </td>
                            </tr>
                            <tr v-if="agents.length === 0">
                                <td colspan="4" class="py-6 text-center text-gray-400">No agents registered yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Tasks Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pending Tasks</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Worksheet</th>
                                <th class="py-3 px-4">Priority</th>
                                <th class="py-3 px-4">Attempts</th>
                                <th class="py-3 px-4 text-right">Assign</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="task in pending_tasks" :key="task.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 capitalize font-medium text-gray-900 dark:text-white">{{ task.type }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">
                                    <span v-if="task.worksheet">
                                        {{ task.worksheet.course?.vendor }} — {{ task.worksheet.course?.name }} / {{ task.worksheet.title }}
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ task.priority }}</td>
                                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">{{ task.attempt_count }} / {{ task.max_attempts }}</td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <select
                                            v-model="selectedAgentId[task.id]"
                                            class="text-xs rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-2 py-1.5"
                                        >
                                            <option :value="null">Select agent...</option>
                                            <option v-for="agent in agents" :key="agent.id" :value="agent.id">
                                                {{ agent.name }} ({{ agent.status }})
                                            </option>
                                        </select>
                                        <button
                                            @click="assignTask(task)"
                                            :disabled="assigningTaskId === task.id || !selectedAgentId[task.id]"
                                            class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="assigningTaskId === task.id" class="animate-spin mr-1">↻</span>
                                            Assign
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="pending_tasks.length === 0">
                                <td colspan="5" class="py-6 text-center text-gray-400">No pending tasks.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
