<template>
    <AdminLayout pageTitle="PBQ Management">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 :class="[isDark ? 'text-white' : 'text-gray-900']" class="text-2xl font-bold">Performance-Based Questions</h1>
                <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']" class="mt-1">Manage diagram-based, interactive assessments</p>
            </div>

            <!-- Filters -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-4">
                <div class="flex flex-col gap-4 lg:flex-row">
                    <!-- Search -->
                    <div class="flex-1">
                        <input
                            v-model="filters.search"
                            @input="applyFilters"
                            type="text"
                            :placeholder="`Search PBQs...`"
                            :class="[
                                isDark ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400' : 'border-gray-300 bg-white text-gray-900',
                                'w-full rounded-md border px-3 py-2',
                            ]"
                        />
                    </div>

                    <!-- Type Filter -->
                    <div class="md:w-48">
                        <select
                            v-model="filters.type"
                            @change="applyFilters"
                            :class="[
                                isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                'rounded-md border px-3 py-2',
                            ]"
                        >
                            <option value="">All Types</option>
                            <option v-for="type in pbqTypes" :key="type" :value="type">
                                {{ type }}
                            </option>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="md:w-48">
                        <select
                            v-model="filters.status"
                            @change="applyFilters"
                            :class="[
                                isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                'rounded-md border px-3 py-2',
                            ]"
                        >
                            <option value="">All Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Drafts</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>

                    <!-- Clear Filters -->
                    <div class="flex items-end">
                        <button
                            @click="clearFilters"
                            :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                            class="text-sm font-medium"
                        >
                            Clear Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- PBQ List -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="mt-6 rounded-lg border">
                <div v-if="pbqs.data.length === 0" :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="p-8 text-center">
                    <p>No PBQs found. Create your first one or adjust your filters.</p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']">
                        <thead :class="[isDark ? 'bg-gray-700' : 'bg-gray-50']">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase">Title</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase">Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase">Status</th>
                                <th
                                    :class="isDark ? 'text-gray-400' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Attempts
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase">Created</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium tracking-wider uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']">
                            <tr
                                v-for="pbq in pbqs.data"
                                :key="pbq.id"
                                :class="[isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-50', isDark ? 'text-white' : 'text-gray-900']"
                                class="transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <div class="font-medium">{{ pbq.title }}</div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">{{ pbq.id.substr(0, 8) }}...</div>
                                </td>
                                <td class="px-6 py-2">
                                    <span :class="getTypeBadgeClass(pbq.type)" class="inline-flex rounded-full px-2 text-xs font-semibold">
                                        {{ pbq.type }}
                                    </span>
                                </td>
                                <td class="px-6 py-2">
                                    <button
                                        @click="togglePublished(pbq)"
                                        :class="getPublicationBadgeClass(pbq)"
                                        class="inline-flex rounded-full px-2 text-xs font-semibold"
                                    >
                                        {{ pbq.is_published ? 'Published' : 'Draft' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    {{ pbq.attempts_count || 0 }}
                                </td>
                                <td class="px-6 py-4 text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                    {{ formatDate(pbq.created_at) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link
                                            :href="route('admin.catalog.pbqs.show', pbq)"
                                            class="rounded bg-blue-600 px-3 py-1 text-xs text-white transition-colors hover:bg-blue-700"
                                        >
                                            View
                                        </Link>
                                        <Link
                                            :href="route('admin.catalog.pbqs.edit', pbq)"
                                            class="rounded bg-yellow-600 px-3 py-1 text-xs text-white transition-colors hover:bg-yellow-700"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            @click="deletePBQ(pbq)"
                                            :disabled="isDeleting === pbq.id"
                                            :class="[isDark ? 'text-gray-400 hover:text-red-400' : 'text-gray-600 hover:text-red-600']"
                                            class="rounded px-3 py-1 text-xs transition-colors hover:underline"
                                        >
                                            {{ isDeleting === pbq.id ? '...' : 'Delete' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="pbqs.data.length > 0" class="border-t" :class="[isDark ? 'border-gray-700' : 'border-gray-200']">
                    <div class="flex items-center justify-between px-6 py-4">
                        <div :class="isDark ? 'text-gray-400' : 'text-gray-600'" class="text-sm">
                            Showing <span class="font-medium">{{ pbqs.from }}</span> to <span class="font-medium">{{ pbqs.to }}</span> of
                            <span class="font-medium">{{ pbqs.total }}</span> results
                        </div>
                        <div class="flex gap-2">
                            <template v-for="(link, key) in pbqs.links" :key="key">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    :class="[
                                        isDark
                                            ? link.active
                                                ? 'bg-gray-700 text-white'
                                                : 'bg-gray-600 text-gray-300 hover:bg-gray-500'
                                            : link.active
                                              ? 'bg-gray-100 text-gray-800'
                                              : 'bg-white text-gray-700 hover:bg-gray-50',
                                        'rounded px-3 py-1 text-sm transition-colors',
                                        'cursor-pointer',
                                    ]"
                                />
                                <button
                                    v-else
                                    v-html="link.label"
                                    :class="[
                                        isDark ? 'bg-gray-600 text-gray-500' : 'bg-gray-100 text-gray-400',
                                        'rounded px-3 py-1 text-sm',
                                        'cursor-not-allowed',
                                    ]"
                                    disabled
                                />
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create New PBQ Button -->
            <Link
                :href="route('admin.catalog.pbqs.create')"
                class="mt-6 inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
            >
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create New PBQ
            </Link>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

interface PBQ {
    id: string;
    type: string;
    title: string;
    status: string;
    is_published: boolean;
    attempts_count?: number;
    created_at: string;
    updated_at: string;
}

interface PBQsResponse {
    data: PBQ[];
    from: number;
    to: number;
    total: number;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
    current_page: number;
    last_page: number;
}

const props = defineProps<{
    pbqs: PBQsResponse;
    filters: {
        search: string;
        status: string;
        type: string;
    };
    pbqTypes: string[];
}>();

const emit = defineEmits(['update:filters']);

const isDark = ref(false);
const isDeleting = ref<number | null>(null);

const filters = ref({
    search: props.filters.search || '',
    status: props.filters.status || '',
    type: props.filters.type || '',
});

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
});

const applyFilters = () => {
    emit('update:filters', filters.value);
};

const clearFilters = () => {
    filters.value = {
        search: '',
        status: '',
        type: '',
    };
    applyFilters();
};

const togglePublished = async (pbq: PBQ) => {
    const newStatus = !pbq.is_published;
    const message = newStatus ? 'PBQ published successfully.' : 'PBQ unpublished.';

    const { post } = router;
    post(route('admin.catalog.pbqs.toggle-published', pbq), {
        preserveState: true,
        onSuccess: () => {
            // Success handled by page reload
        },
        onError: () => {
            // Error will be shown by Laravel flash message
        },
    });
};

const deletePBQ = async (pbq: PBQ) => {
    if (!confirm(`Delete "${pbq.title}"? This cannot be undone.`)) return;

    isDeleting.value = pbq.id;

    const { delete: destroy } = router;
    destroy(route('admin.catalog.pbqs.destroy', pbq), {
        preserveState: true,
        onSuccess: () => {
            isDeleting.value = null;
        },
        onError: () => {
            isDeleting.value = null;
            // Error handled by Laravel flash message
        },
    });
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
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

const getPublicationBadgeClass = (pbq: PBQ) => {
    return pbq.is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
};
</script>
