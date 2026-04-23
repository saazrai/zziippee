<script setup>
import { Link } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { inject, ref } from 'vue'

defineProps({
    product: {
        type: Object,
        required: true,
    },
    topic: {
        type: Object,
        default: null,
    },
    courseId: {
        type: [String, Number],
        default: null,
    },
})

const isDarkMode = inject('isDarkMode', ref(false))
</script>

<template>
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div
            class="text-center py-16 rounded-2xl border"
            :class="isDarkMode ? 'border-gray-700 bg-gray-800/50' : 'border-gray-200 bg-gray-50'"
        >
            <h2 :class="['text-2xl font-semibold mb-2', isDarkMode ? 'text-white' : 'text-gray-900']">
                No study note yet
            </h2>
            <p :class="['text-base mb-2 max-w-lg mx-auto', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                <template v-if="topic?.name">
                    There is no published study note for
                    <span class="font-medium text-inherit">{{ topic.name }}</span>
                    right now.
                </template>
                <template v-else> There is no published study note for this topic yet. </template>
            </p>
            <p :class="['text-sm mb-8 max-w-md mx-auto', isDarkMode ? 'text-gray-500' : 'text-gray-500']">
                New notes appear here once they are published for this course. You can return to the list and try
                another topic.
            </p>
            <Link
                :href="route('learn.study-notes.index', { product: product.slug })"
                class="inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors"
            >
                Back to study notes
            </Link>
        </div>
    </div>
</template>
