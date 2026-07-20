<script setup lang="ts">
import AgentDetailsModal from '@/components/Inventory/AgentDetailsModal.vue';
import TaskDetailsModal from '@/components/Inventory/TaskDetailsModal.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { route } from 'ziggy-js';

interface AgentItem {
    id: number;
    name: string;
    status: string;
    capabilities: any;
    metadata?: Record<string, any> | null;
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
    assigned_tasks?: any[];
}>();

const page = usePage();
const flashSuccess = ref<string | null>((page.props.flash as any)?.success ?? null);
const flashError = ref<string | null>((page.props.flash as any)?.error ?? null);
const flashEnrollmentCode = ref<string | null>((page.props.flash as any)?.enrollment_code ?? null);
const codeCopied = ref(false);

const dismissFlash = () => {
    flashSuccess.value = null;
    flashError.value = null;
};
watch(
    () => page.props.flash as any,
    (flash) => {
        flashSuccess.value = flash?.success ?? null;
        flashError.value = flash?.error ?? null;
        flashEnrollmentCode.value = flash?.enrollment_code ?? null;
    },
);

const newAgentName = ref('');
const isCreating = ref(false);
const selectedTaskForDetails = ref<any | null>(null);

function createAgent() {
    if (!newAgentName.value.trim() || isCreating.value) return;
    isCreating.value = true;
    router.post(
        route('admin.inventory.agents.store'),
        { name: newAgentName.value.trim() },
        {
            onSuccess: () => {
                newAgentName.value = '';
            },
            onFinish: () => {
                isCreating.value = false;
            },
        },
    );
}

function resetEnrollment(agent: AgentItem) {
    if (!confirm(`Reset enrollment for ${agent.name}? This revokes any existing token immediately and releases in-flight tasks.`)) return;
    router.post(route('admin.inventory.agents.reset-enrollment', agent.id));
}

function copyEnrollmentCode() {
    if (!flashEnrollmentCode.value) return;
    navigator.clipboard.writeText(flashEnrollmentCode.value);
    codeCopied.value = true;
    setTimeout(() => {
        codeCopied.value = false;
    }, 2000);
}

function formatCapabilities(caps: any): string {
    if (!caps) return '—';
    if (Array.isArray(caps)) {
        return caps.length > 0 ? caps.join(', ') : '—';
    }
    if (typeof caps === 'object' && Array.isArray(caps.tasks)) {
        return caps.tasks.length > 0 ? caps.tasks.join(', ') : '—';
    }
    return '—';
}

const selectedAgentForDetails = ref<AgentItem | null>(null);
const selectedAgentId = ref<Record<number, number | null>>({});
const assigningTaskId = ref<number | null>(null);

function assignTask(task: PendingTask) {
    const agentId = selectedAgentId.value[task.id];
    if (!agentId || assigningTaskId.value !== null) return;

    assigningTaskId.value = task.id;
    router.post(
        route('admin.inventory.tasks.assign', task.id),
        { agent_id: agentId },
        {
            onFinish: () => {
                assigningTaskId.value = null;
            },
        },
    );
}
</script>

<template>
    <Head title="Content Agents - Management Plane" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Flash Message -->
            <div
                v-if="flashSuccess"
                class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700 dark:border-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-400"
            >
                <span>{{ flashSuccess }}</span>
                <button
                    @click="dismissFlash"
                    class="ml-4 text-lg leading-none text-emerald-500 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300"
                >
                    &times;
                </button>
            </div>
            <div
                v-if="flashError"
                class="flex items-center justify-between rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-700 dark:border-rose-800 dark:bg-rose-900/20 dark:text-rose-400"
            >
                <span>{{ flashError }}</span>
                <button
                    @click="dismissFlash"
                    class="ml-4 text-lg leading-none text-rose-500 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300"
                >
                    &times;
                </button>
            </div>

            <!-- Enrollment Code Banner -->
            <div
                v-if="flashEnrollmentCode"
                class="space-y-3 rounded-xl border-2 border-amber-300 bg-amber-50 p-5 dark:border-amber-700 dark:bg-amber-900/20"
            >
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-amber-900 dark:text-amber-200">One-Time Enrollment Code</h3>
                    <button @click="flashEnrollmentCode = null" class="text-lg leading-none text-amber-600 hover:text-amber-800 dark:text-amber-400">
                        &times;
                    </button>
                </div>
                <p class="text-xs text-amber-800 dark:text-amber-300">
                    Copy this enrollment code into your MacBook's configuration. It is only displayed once and will not be stored in plaintext.
                </p>
                <div class="flex items-center gap-2">
                    <code
                        class="flex-1 rounded-lg border border-amber-200 bg-white px-3 py-2 font-mono text-sm text-gray-900 select-all dark:border-amber-800 dark:bg-gray-900 dark:text-white"
                    >
                        {{ flashEnrollmentCode }}
                    </code>
                    <button
                        @click="copyEnrollmentCode"
                        class="rounded-lg bg-amber-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-amber-700"
                    >
                        {{ codeCopied ? 'Copied!' : 'Copy Code' }}
                    </button>
                </div>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Content Agents</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Registered execution-plane agents and tasks awaiting assignment</p>
            </div>

            <!-- Agents Table -->
            <div class="admin-panel overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Agents</h2>
                    <form @submit.prevent="createAgent" class="flex items-center gap-2">
                        <input
                            v-model="newAgentName"
                            type="text"
                            placeholder="New agent name..."
                            required
                            class="rounded-lg border-gray-300 bg-white px-3 py-1.5 text-xs text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        />
                        <button
                            type="submit"
                            :disabled="isCreating || !newAgentName.trim()"
                            class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-indigo-700 disabled:opacity-50"
                        >
                            + Add Agent
                        </button>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs font-medium tracking-wider text-gray-500 uppercase dark:border-gray-700">
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Capabilities</th>
                                <th class="px-4 py-3">Platform / Version</th>
                                <th class="px-4 py-3">Last Seen</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-gray-700">
                            <tr v-for="agent in agents" :key="agent.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    <button
                                        @click="selectedAgentForDetails = agent"
                                        class="text-left font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                                    >
                                        {{ agent.name }}
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': agent.status === 'online',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': agent.status === 'busy',
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': agent.status === 'pending',
                                            'bg-violet-100 text-violet-800 dark:bg-violet-900/40 dark:text-violet-300': agent.status === 'paused',
                                            'bg-orange-100 text-orange-800 dark:bg-orange-900/40 dark:text-orange-300': agent.status === 'throttled',
                                            'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300': agent.status === 'offline',
                                        }"
                                    >
                                        {{ agent.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                    {{ formatCapabilities(agent.capabilities) }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                    <span v-if="agent.metadata?.platform || agent.metadata?.agent_version">
                                        {{ agent.metadata?.platform || 'Unknown OS' }} (v{{ agent.metadata?.agent_version || '?' }})
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                    {{ agent.last_seen_at || 'Never' }}
                                </td>
                                <td class="space-x-2 px-4 py-3 text-right">
                                    <button
                                        @click="selectedAgentForDetails = agent"
                                        class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 transition hover:bg-indigo-100 hover:text-indigo-900 dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50"
                                    >
                                        View Details
                                    </button>
                                    <button
                                        @click="resetEnrollment(agent)"
                                        class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 transition hover:bg-amber-100 hover:text-amber-900 dark:bg-amber-900/30 dark:text-amber-300 dark:hover:bg-amber-900/50"
                                    >
                                        Reset Enrollment
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="agents.length === 0">
                                <td colspan="6" class="py-6 text-center text-gray-400">No agents registered yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Tasks Table -->
            <div class="admin-panel overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Pending Tasks</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs font-medium tracking-wider text-gray-500 uppercase dark:border-gray-700">
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Worksheet</th>
                                <th class="px-4 py-3">Priority</th>
                                <th class="px-4 py-3">Attempts</th>
                                <th class="px-4 py-3 text-right">Assign</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-gray-700">
                            <tr v-for="task in pending_tasks" :key="task.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-medium text-gray-900 capitalize dark:text-white">{{ task.type }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">
                                    <span v-if="task.worksheet">
                                        {{ task.worksheet.course?.vendor }} — {{ task.worksheet.course?.name }} / {{ task.worksheet.title }}
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ task.priority }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">{{ task.attempt_count }} / {{ task.max_attempts }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <select
                                            v-model="selectedAgentId[task.id]"
                                            class="rounded-lg border-gray-300 bg-white px-2 py-1.5 text-xs text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                        >
                                            <option :value="null">Select agent...</option>
                                            <option v-for="agent in agents" :key="agent.id" :value="agent.id">
                                                {{ agent.name }} ({{ agent.status }})
                                            </option>
                                        </select>
                                        <button
                                            @click="assignTask(task)"
                                            :disabled="assigningTaskId === task.id || !selectedAgentId[task.id]"
                                            class="rounded-lg bg-indigo-600 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-indigo-700 disabled:opacity-50"
                                        >
                                            <span v-if="assigningTaskId === task.id" class="mr-1 animate-spin">↻</span>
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

            <!-- Assigned & Active Execution Tasks Table -->
            <div
                v-if="assigned_tasks && assigned_tasks.length > 0"
                class="admin-panel overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Assigned & Active Tasks</h2>
                    <span class="text-xs text-gray-500">Live task execution across enrolled agents</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs font-medium tracking-wider text-gray-500 uppercase dark:border-gray-700">
                                <th class="px-4 py-3">Task ID & Type</th>
                                <th class="px-4 py-3">Worksheet</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Assigned Agent</th>
                                <th class="px-4 py-3 text-right">Time</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-gray-700">
                            <tr v-for="task in assigned_tasks" :key="task.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    #{{ task.id }} — <span class="capitalize">{{ task.type }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-300">
                                    {{ task.worksheet_title }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300':
                                                task.status === 'completed',
                                            'animate-pulse bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300':
                                                task.status === 'running' || task.status === 'assigned',
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': task.status === 'pending',
                                            'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300': task.status === 'failed',
                                        }"
                                    >
                                        {{ task.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs font-medium text-gray-700 dark:text-gray-300">
                                    {{ task.agent_name }}
                                </td>
                                <td class="px-4 py-3 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ task.completed_at || task.started_at || task.created_at || 'Just now' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button
                                        @click="selectedTaskForDetails = task"
                                        class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 transition hover:bg-indigo-100 hover:text-indigo-900 dark:bg-indigo-900/30 dark:text-indigo-300"
                                    >
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <AgentDetailsModal :show="selectedAgentForDetails !== null" :agent="selectedAgentForDetails" @close="selectedAgentForDetails = null" />

        <TaskDetailsModal v-if="selectedTaskForDetails" :task="selectedTaskForDetails" @close="selectedTaskForDetails = null" />
    </AdminLayout>
</template>
