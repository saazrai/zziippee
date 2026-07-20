<template>
    <AdminLayout page-title="PBQ Details">
        <div class="container mx-auto px-4 py-8">
            <!-- Header with Actions -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <Link
                        href="route('admin.catalog.pbqs.index')"
                        class="mb-2 flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to PBQs
                    </Link>
                    <h1 :class="[isDark ? 'text-white' : 'text-gray-900']" class="mb-1 text-2xl font-bold">
                        {{ pbq.title }}
                    </h1>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.catalog.pbqs.edit', pbq)"
                        class="rounded-lg bg-yellow-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-yellow-700"
                    >
                        Edit PBQ
                    </Link>
                    <Link
                        :href="route('admin.catalog.pbqs.preview', pbq)"
                        :class="[pbq.is_published ? 'bg-green-600' : 'bg-gray-600']"
                        class="hover:bg-opacity-90 rounded-lg px-4 py-2 text-sm font-medium text-white transition-colors"
                    >
                        Preview
                    </Link>
                </div>
            </div>

            <!-- Status Indicators -->
            <div class="mb-6 flex gap-3">
                <span :class="getStatusCodeBadgeClass(pbq.status)" class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium">
                    {{ pbq.status.charAt(0).toUpperCase() + pbq.status.slice(1) }}
                </span>
                <span
                    :class="pbq.is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                    class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                >
                    {{ pbq.is_published ? 'Published' : 'Not Published' }}
                </span>
                <span :class="getTypeBadgeClass(pbq.type)" class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium">
                    {{ pbq.type }}
                </span>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Column: Basic Info -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Instructions -->
                    <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']" class="rounded-lg border">
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">Instructions</h2>
                        </div>
                        <div class="px-6 py-4">
                            <div :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="prose max-w-none">
                                <p v-if="pbq.instructions">{{ pbq.instructions }}</p>
                                <p v-else class="text-gray-500">No instructions provided</p>
                            </div>
                        </div>
                    </div>

                    <!-- Background Image Preview -->
                    <div
                        v-if="pbq.background_image"
                        :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']"
                        class="rounded-lg border"
                    >
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">Background Image</h2>
                        </div>
                        <div class="p-6">
                            <img :src="pbq.background_image" alt="Background" class="h-auto max-w-full rounded-lg border" />
                        </div>
                    </div>

                    <!-- JSON Preview -->
                    <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']" class="rounded-lg border">
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="flex items-center justify-between border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">PBQ Configuration</h2>
                            <button
                                @click="copyJSON"
                                :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-700']"
                                class="text-sm font-medium"
                            >
                                Copy JSON
                            </button>
                        </div>
                        <div class="p-6">
                            <pre
                                :class="[isDark ? 'bg-gray-900 text-gray-300' : 'bg-gray-50 text-gray-800']"
                                class="overflow-auto rounded-lg p-4 text-sm"
                            >
                 <code>{{ JSON.stringify(pbq, null, 2) }}</code>
               </pre>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Statistics & Actions -->
                <div class="space-y-6">
                    <!-- Metrics Card -->
                    <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']" class="rounded-lg border">
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">Overview</h2>
                        </div>
                        <div class="space-y-4 p-6">
                            <div>
                                <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="text-sm">Total Attempts</p>
                                <p :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-2xl font-bold">
                                    {{ pbq.attempts_count || 0 }}
                                </p>
                            </div>
                            <div>
                                <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="text-sm">PBQ ID</p>
                                <p :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="font-mono text-sm break-all">
                                    {{ pbq.id }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata Card -->
                    <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']" class="rounded-lg border">
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">Metadata</h2>
                        </div>
                        <div class="space-y-3 p-6">
                            <div>
                                <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="text-sm">Created</p>
                                <p :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm">
                                    {{ formatDate(pbq.created_at) }}
                                </p>
                            </div>
                            <div>
                                <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="text-sm">Last Updated</p>
                                <p :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm">
                                    {{ formatDate(pbq.updated_at) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Card -->
                    <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border bg-white shadow-sm']" class="rounded-lg border">
                        <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="border-b px-6 py-4">
                            <h2 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-lg font-semibold">Actions</h2>
                        </div>
                        <div class="space-y-3 p-6">
                            <!-- Toggle Published -->
                            <button
                                @click="togglePublished"
                                :class="[pbq.is_published ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700']"
                                class="w-full rounded-lg px-4 py-2 text-sm font-medium text-white transition-colors"
                            >
                                {{ pbq.is_published ? 'Unpublish PBQ' : 'Publish PBQ' }}
                            </button>

                            <!-- Duplicate -->
                            <Link
                                :href="route('admin.catalog.pbqs.duplicate', pbq)"
                                class="block w-full rounded-lg bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                Duplicate PBQ
                            </Link>

                            <!-- Preview -->
                            <Link
                                :href="route('admin.catalog.pbqs.preview', pbq)"
                                class="block w-full rounded-lg bg-gray-600 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-gray-700"
                            >
                                Preview PBQ
                            </Link>

                            <!-- Export JSON -->
                            <button
                                @click="exportJSON"
                                class="block w-full rounded-lg bg-gray-700 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-gray-800"
                            >
                                Export as JSON
                            </button>

                            <!-- Delete -->
                            <button
                                @click="deletePBQ"
                                class="block w-full rounded-lg bg-red-600 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-red-700"
                            >
                                Delete PBQ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

interface PBQ {
    id: string;
    type: string;
    title: string;
    status: string;
    is_published: boolean;
    attempts_count?: number;
    background_image?: string;
    background_containers?: any;
    components?: any;
    scoring?: any;
    constraints?: any;
    scenario?: any;
    metadata?: any;
    created_at: string;
    updated_at: string;
}

interface Props {
    pbq: PBQ;
}

const props = defineProps<Props>();

const isDark = ref(false);

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
});

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getStatusCodeBadgeClass = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-800',
        active: 'bg-blue-100 text-blue-800',
        archived: 'bg-red-100 text-red-800',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getTypeBadgeClass = (type: string) => {
    const colors: Record<string, string> = {
        diagram_control_mapping: 'bg-blue-100 text-blue-800',
        network_configuration: 'bg-green-100 text-green-800',
        architecture_fill_blank: 'bg-purple-100 text-purple-800',
        security_setup: 'bg-orange-100 text-orange-800',
        dragndrop: 'bg-pink-100 text-pink-800',
        hotspot: 'bg-yellow-100 text-yellow-800',
        matching: 'bg-cyan-100 text-cyan-800',
        ordering: 'bg-indigo-100 text-indigo-800',
    };
    return colors[type] || 'bg-gray-100 text-gray-800';
};

const togglePublished = () => {
    const { post } = router;
    post(route('admin.catalog.pbqs.toggle-published', props.pbq), {
        preserveState: true,
        onSuccess: () => {
            // Success handled by page reload
        },
        onError: () => {
            // Error handled by Laravel flash message
        },
    });
};

const copyJSON = () => {
    navigator.clipboard.writeText(JSON.stringify(props.pbq, null, 2));
};

const exportJSON = () => {
    const blob = new Blob([JSON.stringify(props.pbq, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${props.pbq.id}-pbq.json`;
    a.click();
    URL.revokeObjectURL(url);
};

const deletePBQ = () => {
    if (!confirm('Delete this PBQ? This cannot be undone.')) return;

    const { delete: destroy } = router;
    destroy(route('admin.catalog.pbqs.destroy', props.pbq), {
        preserveState: true,
        onSuccess: () => {
            // Redirect will happen after successful deletion
        },
        onError: () => {
            // Error will be shown by Laravel flash message
        },
    });
};
</script>
