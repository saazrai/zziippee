<template>
    <AdminLayout page-title="Create course level">
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create course level</h1>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';

defineProps<{
    level: unknown;
}>();
</script>
