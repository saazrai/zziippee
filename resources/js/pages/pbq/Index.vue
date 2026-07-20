<template>
    <Head>
        <title>PBQ assessments — {{ appName }}</title>
        <meta
            name="description"
            content="Browse performance-based diagram assessments. Practice interactive PBQs aligned with certification-style exams."
        />
    </Head>

    <AppLayout>
        <div class="mx-auto max-w-4xl px-4 py-10">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">PBQ assessments</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Performance-based questions use diagrams, terminals, and controls like real exam PBQs.
                </p>
            </div>

            <div
                v-if="loadError"
                class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200"
            >
                {{ loadError }}
            </div>

            <div
                v-else-if="isLoading"
                class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400"
            >
                Loading assessments…
            </div>

            <ul v-else-if="items.length" class="space-y-3">
                <li
                    v-for="pbq in items"
                    :key="pbq.pbq_id"
                    class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-gray-900 dark:text-white">{{ pbq.title }}</h2>
                            <p v-if="pbq.description" class="mt-1 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
                                {{ pbq.description }}
                            </p>
                            <p class="mt-2 text-xs text-gray-400 dark:text-gray-500">Slug: {{ pbq.slug }}</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <Link
                                :href="route('pbq.demo')"
                                class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                            >
                                Interactive demo
                            </Link>
                        </div>
                    </div>
                </li>
            </ul>

            <p
                v-else
                class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400"
            >
                No published PBQs are available yet.
            </p>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { getPbqs, type PbqListItem } from '@/services/pbqService';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const items = ref<PbqListItem[]>([]);
const isLoading = ref(true);
const loadError = ref<string | null>(null);

const fetchList = async () => {
    isLoading.value = true;
    loadError.value = null;
    try {
        items.value = await getPbqs({ per_page: 50 });
    } catch {
        loadError.value = 'Unable to load PBQs. Please try again later.';
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => {
    void fetchList();
});
</script>
