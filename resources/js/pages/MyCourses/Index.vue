<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '@/layouts/MainLayout.vue'

interface EnrollmentView {
    id: number
    enrolled_at: string
    status: string
    course: {
        id: number
        name: string
        slug?: string
        description?: string
     }
    product?: {
        id: number
        slug: string
        name: string
    }
}

defineProps<{ enrollments: EnrollmentView[] }>()
</script>

<template>
    <Head title="Learn" />
    <MainLayout>
        <div class="mx-auto max-w-6xl px-6 py-10">
            <h1 class="mb-6 text-3xl font-bold">Learn</h1>

            <div v-if="enrollments.length === 0" class="rounded-xl border p-6">
                <p class="mb-4 text-sm text-gray-600">You are not enrolled in any certifications yet.</p>
                <Link :href="route('library.index')" class="rounded bg-indigo-600 px-4 py-2 text-white">Browse Certifications</Link>
            </div>

            <div v-else class="grid gap-4">
                <div v-for="enrollment in enrollments" :key="enrollment.id" class="rounded-xl border p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold">{{ enrollment.course.name }}</h2>
                            <p class="text-sm text-gray-600">{{ enrollment.course.description || 'No description available.' }}</p>
                        </div>
                        <Link :href="enrollment.product ? route('learn.product', enrollment.product.slug) : route('courses.progress', enrollment.course.id)" class="rounded bg-indigo-600 px-4 py-2 text-white">Continue</Link>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
