<template>
    <AdminLayout pageTitle="Vendor Details">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-4 flex items-center gap-4">
                    <Link
                        :href="route('admin.catalog.vendors.index')"
                        class="flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Vendors
                    </Link>
                    <h1 :class="['text-3xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ vendor.name }}
                    </h1>
                </div>
                <div class="flex items-center gap-4">
                    <span
                        :class="[
                            vendor.is_active
                                ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                            'inline-flex items-center rounded-full px-3 py-1 text-sm font-medium',
                        ]"
                    >
                        {{ vendor.is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <Link
                        :href="route('admin.catalog.vendors.edit', vendor.id)"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Edit Vendor
                    </Link>
                </div>
            </div>

            <!-- Vendor Info Card -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="mb-6 rounded-lg border p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Vendor Code</dt>
                        <dd :class="['font-mono text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ vendor.code }}</dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Sort Order</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ vendor.sort_order }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Description</dt>
                        <dd :class="['text-base', isDark ? 'text-gray-300' : 'text-gray-700']">
                            {{ vendor.description || 'No description provided' }}
                        </dd>
                    </div>
                    <div v-if="vendor.website">
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Website</dt>
                        <dd>
                            <a
                                :href="vendor.website"
                                target="_blank"
                                :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                                class="underline"
                            >
                                {{ vendor.website }}
                            </a>
                        </dd>
                    </div>
                    <div v-if="vendor.logo_url">
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Logo</dt>
                        <dd>
                            <img :src="vendor.logo_url" :alt="vendor.name" class="h-16 w-auto" @error="$event.target.style.display = 'none'" />
                        </dd>
                    </div>
                </div>
            </div>

            <!-- Vendor Courses -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                <h3 :class="['mb-4 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Courses ({{ vendor.courses?.length || 0 }})</h3>
                <div v-if="vendor.courses?.length > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="divide-y">
                    <div v-for="course in vendor.courses" :key="course.id" class="flex items-center justify-between py-4">
                        <div class="flex-1">
                            <Link
                                :href="route('admin.catalog.courses.show', course)"
                                :class="[isDark ? 'text-white hover:underline' : 'text-gray-900 hover:underline']"
                                class="font-medium"
                            >
                                {{ course.name }}
                            </Link>
                            <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                <span :class="['font-mono', isDark ? 'text-gray-500' : 'text-gray-600']">{{ course.code }}</span>
                                <span> · </span>
                                <span :class="['uppercase', 'text-xs', isDark ? 'text-gray-500' : 'text-gray-600']">{{ course.level }}</span>
                                <span v-if="course.total_questions"> · {{ course.total_questions }} questions</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                :class="[
                                    course.is_active
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                        : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                ]"
                            >
                                {{ course.is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <Link
                                :href="route('admin.catalog.courses.edit', course)"
                                :class="[isDark ? 'text-indigo-400 hover:text-indigo-300' : 'text-indigo-600 hover:text-indigo-800']"
                                class="text-sm"
                            >
                                Edit
                            </Link>
                        </div>
                    </div>
                </div>
                <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="py-8 text-center">
                    <Building2 class="mx-auto mb-2 h-12 w-12 opacity-50" />
                    <p>No courses for this vendor yet</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Building2 } from 'lucide-vue-next';
import { computed } from 'vue';

interface Course {
    id: number;
    name: string;
    code: string;
    level: string;
    total_questions?: number;
    is_active: boolean;
}

interface Vendor {
    id: number;
    name: string;
    code: string;
    description?: string;
    website?: string;
    logo_url?: string;
    sort_order: number;
    is_active: boolean;
    courses: Course[];
    courses_count: number;
}

defineProps<{
    vendor: Vendor;
}>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);
</script>
