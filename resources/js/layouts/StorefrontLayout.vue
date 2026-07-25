<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import MainLayout from '@/layouts/MainLayout.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Storefront shell that adapts to auth state:
 *  - Signed-in users get the dashboard shell (left sidebar) so the catalog
 *    feels like part of the app.
 *  - Guests get the clean public layout with no side menu.
 */
const page = usePage();
const isAuthed = computed(() => !!page.props.auth?.user);
</script>

<template>
    <MainLayout v-if="isAuthed" page-title="Catalog">
        <slot />
    </MainLayout>
    <AppLayout v-else>
        <slot />
    </AppLayout>
</template>
