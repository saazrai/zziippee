<template>
    <AdminLayout pageTitle="Edit Course">
        <div class="container mx-auto px-4 py-8">
            <div class="max-w-2xl mx-auto">
                <!-- Header -->
                <div class="mb-6">
                    <Link
                        href="route('admin.catalog.courses.index')"
                        class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Courses
                    </Link>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        Edit Course
                    </h1>
                    <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
                        Update course information
                    </p>
                </div>

                <!-- Form -->
                <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                    <form @submit.prevent="submit">
                        <div class="space-y-6">
                            <!-- Vendor -->
                            <div>
                                <label
                                    :for="`course-vendor`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Vendor <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="course-vendor"
                                    v-model="form.vendor_id"
                                    required
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                >
                                    <option value="">Select a vendor...</option>
                                    <option
                                        v-for="vendor in vendors"
                                        :key="vendor.id"
                                        :value="vendor.id"
                                    >
                                        {{ vendor.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.vendor_id" :class="['text-red-500 text-sm mt-1']">{{ form.errors.vendor_id }}</p>
                            </div>

                            <!-- Course Name -->
                            <div>
                                <label
                                    :for="`course-name`"
                                    class="block text-sm font-medium mb-2"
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
                                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.name"
                                    placeholder="e.g., AWS Solutions Architect"
                                />
                                <p v-if="form.errors.name" :class="['text-red-500 text-sm mt-1']">{{ form.errors.name || "" }}</p>
                            </div>

                            <!-- Course Code -->
                            <div>
                                <label
                                    :for="`course-code`"
                                    class="block text-sm font-medium mb-2"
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
                                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.code"
                                    placeholder="e.g., AWS-SAA"
                                />
                                <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                                    Short code identifier (max 20 characters)
                                </p>
                                <p v-if="form.errors.code" :class="['text-red-500 text-sm mt-1']">{{ form.errors.code || "" }}</p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label
                                    :for="`course-description`"
                                    class="block text-sm font-medium mb-2"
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
                                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.description || ''"
                                    placeholder="Brief description of the course..."
                                ></textarea>
                                <p v-if="form.errors.description" :class="['text-red-500 text-sm mt-1']">{{ form.errors.description || "" }}</p>
                            </div>

                            <!-- Course Image -->
                            <div>
                                <label
                                    :for="`course-image`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Course Image URL
                                </label>
                                <input
                                    id="course-image"
                                    v-model="form.image_url"
                                    type="url"
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.image_url || ''"
                                    placeholder="https://example.com/course-image.jpg"
                                />
                                <p v-if="form.errors.image_url" :class="['text-red-500 text-sm mt-1']">{{ form.errors.image_url || "" }}</p>
                                <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                                    Enter a URL for the course image. Leave empty for default placeholder.
                                </p>
                            </div>

                            <!-- Course Level -->
                            <div>
                                <label
                                    :for="`course-level`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Course Level <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="course-level"
                                    v-model="form.course_level_id"
                                    required
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                >
                                    <option value="">Select level...</option>
                                    <option
                                        v-for="level in course_levels"
                                        :key="level.id"
                                        :value="level.id"
                                    >
                                        {{ level.name }} - {{ level.code }}
                                    </option>
                                </select>
                                <p v-if="form.errors.course_level_id" :class="['text-red-500 text-sm mt-1']">{{ form.errors.course_level_id || "" }}</p>
                            </div>

                            <!-- Exam Duration -->
                            <div>
                                <label
                                    :for="`course-duration`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Exam Duration (minutes)
                                </label>
                                <input
                                    id="course-duration"
                                    v-model.number="form.exam_duration_minutes"
                                    type="number"
                                    min="1"
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.exam_duration_minutes || null"
                                    placeholder="e.g., 90"
                                />
                                <p v-if="form.errors.exam_duration_minutes" :class="['text-red-500 text-sm mt-1']">{{ form.errors.exam_duration_minutes || "" }}</p>
                            </div>

                            <!-- Passing Score -->
                            <div>
                                <label
                                    :for="`course-passing-score`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Passing Score (%)
                                </label>
                                <input
                                    id="course-passing-score"
                                    v-model.number="form.passing_score"
                                    type="number"
                                    min="0"
                                    max="100"
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.passing_score || null"
                                    placeholder="e.g., 70"
                                />
                                <p v-if="form.errors.passing_score" :class="['text-red-500 text-sm mt-1']">{{ form.errors.passing_score || "" }}</p>
                            </div>

                            <!-- Total Questions -->
                            <div>
                                <label
                                    :for="`course-questions`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Total Questions
                                </label>
                                <input
                                    id="course-questions"
                                    v-model.number="form.total_questions"
                                    type="number"
                                    min="1"
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.total_questions || null"
                                    placeholder="e.g., 100"
                                />
                                <p v-if="form.errors.total_questions" :class="['text-red-500 text-sm mt-1']">{{ form.errors.total_questions || "" }}</p>
                            </div>

                            <!-- Sort Order -->
                            <div>
                                <label
                                    :for="`course-sort`"
                                    class="block text-sm font-medium mb-2"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Sort Order
                                </label>
                                <input
                                    id="course-sort"
                                    v-model.number="form.sort_order"
                                    type="number"
                                    min="0"
                                    :class="[
                                        isDark
                                            ? 'bg-gray-700 border-gray-600 text-white'
                                            : 'bg-white border-gray-300 text-gray-900',
                                        'w-full rounded-md border px-3 py-2'
                                    ]"
                                    :value="props.course.sort_order || 0"
                                />
                                <p v-if="form.errors.sort_order" :class="['text-red-500 text-sm mt-1']">{{ form.errors.sort_order || "" }}</p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-medium mb-2">
                                    Status
                                </label>
                                <div class="flex items-center gap-3">
                                    <button
                                        type="button"
                                        @click="form.is_active = !form.is_active"
                                        :class="[
                                            form.is_active
                                                ? 'bg-green-500'
                                                : 'bg-gray-300 dark:bg-gray-600',
                                            'relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2'
                                        ]"
                                        role="switch"
                                        :aria-checked="form.is_active"
                                    >
                                        <span
                                            :class="[
                                                form.is_active
                                                    ? 'translate-x-5'
                                                    : 'translate-x-0',
                                                'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out'
                                            ]"
                                        >
                                            <span
                                                v-if="form.is_active"
                                                class="inline-flex h-full w-full items-center justify-center"
                                            >
                                                <svg class="h-3.5 w-3.5 text-green-600" fill="currentColor" viewBox="0 0 12 12">
                                                    <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-1.414 1.414L5 10.828l4.242-4.242L5 8zm0 0l1.414-1.414L5 5.172 3.586 3.758 5 5.172z" />
                                                </svg>
                                            </span>
                                        </span>
                                    </button>
                                    <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                                        {{ form.is_active ? 'Active' : 'Inactive' }}
                                    </label>
                                </div>
                                <p v-if="form.errors.is_active" :class="['text-red-500 text-sm mt-1']">{{ form.errors.is_active || "" }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <Link
                                href="route('admin.catalog.courses.index')"
                                :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                                class="text-sm"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :class="[
                                    form.processing
                                        ? 'bg-indigo-400 cursor-not-allowed'
                                        : 'bg-indigo-600 hover:bg-indigo-700',
                                    'px-6 py-2 rounded-md text-white font-medium'
                                ]"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Saving...' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
    import { ref, onMounted } from 'vue'
    import { Link, router, useForm } from '@inertiajs/vue3'
    import AdminLayout from '@/Layouts/AdminLayout.vue'
    import { ArrowLeft } from 'lucide-vue-next'

    interface Vendor {
        id: number
        name: string
        code: string
    }

    interface Course {
        id: number
        name: string
        code: string
        description?: string
        image_url?: string | null
        level: string
        exam_duration_minutes?: number
        passing_score?: number
        total_questions?: number
        sort_order: number
        is_active: boolean
        course_level?: { id: number; name: string; code: string }
    }

    interface CourseLevel {
        id: number
        name: string
        code: string
    }

    interface VendorsResponse {
        data: Vendor[]
    }

    const props = defineProps<{
        course: Course
        vendors: VendorsResponse
        course_levels: CourseLevel[]
    }>()

    const form = useForm({
        vendor_id: '',
        name: '',
        code: '',
        description: '',
        image_url: '',
        course_level_id: '',
        exam_duration_minutes: null,
        passing_score: null,
        total_questions: null,
        sort_order: 0,
        is_active: true,
    })

    const isDark = ref(false)

    onMounted(() => {
        form.vendor_id = props.course.vendor?.id || ''
        form.name = props.course.name
        form.code = props.course.code
        form.description = props.course.description || ''
        form.image_url = props.course.image_url || ''
        form.course_level_id = props.course.course_level?.id || ''
        form.exam_duration_minutes = props.course.exam_duration_minutes || null
        form.passing_score = props.course.passing_score || null
        form.total_questions = props.course.total_questions || null
        form.sort_order = props.course.sort_order || 0
        form.is_active = Boolean(props.course.is_active)

        isDark.value = document.documentElement.classList.contains('dark')
    })

    const submit = () => {
        form.put(route('admin.catalog.courses.update', props.course.id), {
            onSuccess: () => {
                router.visit(route('admin.catalog.courses.show', props.course.id))
            },
            onError: (errors) => {
            }
        })
    }
</script>
