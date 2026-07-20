<template>
    <AdminLayout page-title="Course levels">
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Course levels</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Manage certification course levels.</p>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';

defineProps<{
    levels: unknown;
}>();
</script>
