<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    courses: {
        type: Object,
        required: true,
    },
    vendors: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div>
        <Head title="Courses" />
        <h1>Courses</h1>
        <p>Courses page placeholder</p>
    </div>
</template>
