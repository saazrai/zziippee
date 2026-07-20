<template>
    <AdminLayout pageTitle="Create Course">
        <div class="container mx-auto px-4 py-8">
            <div class="mx-auto max-w-2xl">
                <!-- Header -->
                <div class="mb-6">
                    <Link
                        :href="route('admin.catalog.courses.index')"
                        class="mb-4 flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Courses
                    </Link>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Create New Course</h1>
                    <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">Add a new certification course to the catalog</p>
                </div>

                <!-- Form -->
                <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                    <form @submit.prevent="submit">
                        <div class="space-y-6">
                            <!-- Vendor -->
                            <div>
                                <label
                                    :for="`course-vendor`"
                                    class="mb-2 block text-sm font-medium"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Vendor <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="course-vendor"
                                    v-model="form.vendor_id"
                                    required
                                    :class="[
                                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                >
                                    <option value="">Select a vendor...</option>
                                    <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
                                        {{ vendor.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.vendor_id" :class="['mt-1 text-sm text-red-500']">{{ form.errors.vendor_id }}</p>
                            </div>

                            <!-- Course Name -->
                            <div>
                                <label
                                    :for="`course-name`"
                                    class="mb-2 block text-sm font-medium"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Course Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="course-name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="e.g., AWS Solutions Architect"
                                />
                                <p v-if="form.errors.name" :class="['mt-1 text-sm text-red-500']">{{ form.errors.name || '' }}</p>
                            </div>

                            <!-- Course Code -->
                            <div>
                                <label
                                    :for="`course-code`"
                                    class="mb-2 block text-sm font-medium"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Course Code <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="course-code"
                                    v-model="form.code"
                                    type="text"
                                    required
                                    uppercase
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="e.g., AWS-SAA"
                                />
                                <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="mt-1 text-xs">
                                    Short code identifier (max 20 characters)
                                </p>
                                <p v-if="form.errors.code" :class="['mt-1 text-sm text-red-500']">{{ form.errors.code || '' }}</p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label
                                    :for="`course-description`"
                                    class="mb-2 block text-sm font-medium"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Description
                                </label>
                                <textarea
                                    id="course-description"
                                    v-model="form.description"
                                    rows="4"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="Brief description of the course..."
                                ></textarea>
                                <p v-if="form.errors.description" :class="['mt-1 text-sm text-red-500']">{{ form.errors.description || '' }}</p>

                                <!-- Course Image -->
                                <div>
                                    <label
                                        :for="`course-image`"
                                        class="mb-2 block text-sm font-medium"
                                        :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    >
                                        Course Image URL
                                    </label>
                                    <input
                                        id="course-image"
                                        v-model="form.logo_path"
                                        type="url"
                                        :class="[
                                            isDark
                                                ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                                : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                            'w-full rounded-md border px-3 py-2',
                                        ]"
                                        placeholder="https://example.com/course-image.jpg"
                                    />
                                    <p v-if="form.errors.logo_path" :class="['mt-1 text-sm text-red-500']">{{ form.errors.logo_path || '' }}</p>
                                    <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="mt-1 text-xs">
                                        Enter a URL for the course image. Leave empty for default placeholder.
                                    </p>
                                </div>
                            </div>

                            <!-- Course Level -->
                            <div>
                                <label
                                    :for="`course-level`"
                                    class="mb-2 block text-sm font-medium"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Course Level <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="course-level"
                                    v-model="form.course_level_id"
                                    required
                                    :class="[
                                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                >
                                    <option value="">Select level...</option>
                                    <option v-for="level in course_levels" :key="level.id" :value="level.id">
                                        {{ level.name }} - {{ level.code }}
                                    </option>
                                </select>
                                <p v-if="form.errors.course_level_id" :class="['mt-1 text-sm text-red-500']">
                                    {{ form.errors.course_level_id || '' }}
                                </p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="mb-2 block text-sm font-medium"> Status </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        id="course-active"
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                    />
                                    <label for="course-active" :class="[isDark ? 'text-gray-300' : 'text-gray-700']"> Active </label>
                                </div>
                                <p v-if="form.errors.is_active" :class="['mt-1 text-sm text-red-500']">{{ form.errors.is_active || '' }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                            <Link
                                :href="route('admin.catalog.courses.index')"
                                :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :class="[
                                    form.processing ? 'cursor-not-allowed bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700',
                                    'rounded-md px-6 py-2 font-medium text-white',
                                ]"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Creating...' : 'Create Course' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

interface Vendor {
    id: number;
    name: string;
    code: string;
}

interface CourseLevel {
    id: number;
    name: string;
    code: string;
}

interface VendorsResponse {
    data: Vendor[];
}

const props = defineProps<{
    vendors: VendorsResponse;
    course_levels: CourseLevel[];
}>();

const form = useForm({
    vendor_id: '',
    name: '',
    code: '',
    description: '',
    logo_path: '',
    level: '',
    course_level_id: '',
    is_active: true,
});

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

const submit = () => {
    form.post(route('admin.catalog.courses.store'), {
        onSuccess: () => {
            // Redirect to courses list
        },
        onError: (errors) => {
            // Errors are handled by the form object
        },
    });
};
</script>
