<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    course: {
        type: Object,
        required: true,
    },
    userEnrollment: {
        type: Object,
        default: null,
    },
});
</script>

<template>
    <div>
        <Head title="Course Details" />
        <h1>Course Details</h1>
        <p>Course show page placeholder</p>
    </div>
</template>
