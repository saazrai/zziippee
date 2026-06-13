<template>
    <AdminLayout pageTitle="Edit Domain">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center gap-4 mb-4">
                    <Link
                        :href="route('admin.catalog.courses.show', domain.course ?? domain.course_id)"
                        class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Course
                    </Link>
                    <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">
                        Edit Domain
                    </h1>
                </div>
            </div>

            <!-- Form -->
            <div :class="isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm'" class="rounded-lg border p-6">
                <form @submit.prevent="updateDomain">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Domain Name -->
                        <div class="col-span-2">
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Domain Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="formData.name"
                                type="text"
                                required
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>

                        <!-- Description -->
                        <div class="col-span-2">
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Description
                            </label>
                            <textarea
                                v-model="formData.description"
                                rows="4"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="Domain description (optional)"
                            ></textarea>
                        </div>

                        <!-- Course -->
                        <div>
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Course <span class="text-red-500">*</span>
                            </label>
                            <select
                                v-model="formData.course_id"
                                required
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="" disabled>Select a course</option>
                                <option v-for="course in courses" :key="course.id" :value="course.id">
                                    {{ course.code }} - {{ course.name }}
                                </option>
                            </select>
                        </div>

                        <!-- Domain Number -->
                        <div>
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Domain Number
                            </label>
                            <input
                                v-model.number="formData.number"
                                type="number"
                                min="1"
                                required
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                            <p :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs mt-1">
                                The number prefix for this domain (e.g., 1 for "1. Security Concepts")
                            </p>
                        </div>

                        <!-- Weight Percentage -->
                        <div>
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Weight Percentage (0-100%)
                            </label>
                            <input
                                v-model.number="formData.weight_percentage"
                                type="number"
                                min="0"
                                max="100"
                                step="0.1"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900'"
                                class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                            <p :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs mt-1">
                                This domain's weight in the exam
                            </p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label :class="isDark ? 'text-gray-300' : 'text-gray-700'" class="block text-sm font-medium mb-2">
                                Status
                            </label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input
                                    v-model="formData.is_active"
                                    type="checkbox"
                                    :checked="formData.is_active"
                                    class="sr-only peer"
                                />
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 dark:peer-checked:bg-indigo-500"></div>
                            </label>
                            <p :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs mt-1">
                                {{ formData.is_active ? 'Active' : 'Inactive' }}
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex items-center gap-3">
                        <Link
                            :href="route('admin.catalog.courses.show', domain.course ?? domain.course_id)"
                            :class="isDark ? 'text-gray-300 hover:text-gray-200' : 'text-gray-700 hover:text-gray-900'"
                            class="px-4 py-2 text-sm font-medium rounded-md"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :class="isDark ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="px-4 py-2 rounded-md text-sm font-medium text-white"
                        >
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Topics Section -->
            <div :class="isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm'" class="rounded-lg border p-6 mt-6">
                <h2 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-semibold mb-4">
                    Topics ({{ domain.topics?.length || 0 }})
                </h2>

                <div v-if="domain.topics && domain.topics.length > 0" :class="isDark ? 'divide-gray-700' : 'divide-gray-200'" class="divide-y">
                    <div
                        v-for="topic in domain.topics"
                        :key="topic.id"
                        :class="[isDark ? 'bg-gray-900/30' : 'bg-gray-50']"
                        class="py-3 px-4 rounded-lg flex items-center justify-between"
                    >
                        <div class="flex items-center gap-3">
                            <span :class="['font-mono text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                                {{ domain.number }}.{{ topic.sort_order }}.
                            </span>
                            <span :class="isDark ? 'text-gray-300' : 'text-gray-700'">
                                {{ topic.name }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link
                                :href="route('admin.catalog.topics.edit', topic.id)"
                                class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                            >
                                Edit
                            </Link>
                            <button
                                @click="deleteTopic(topic)"
                                :class="isDark ? 'text-red-400 hover:text-red-300' : 'text-red-600 hover:text-red-800'"
                                class="text-sm"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-center py-4">
                    <p>No topics yet</p>
                </div>

                <!-- Add Topic Form -->
                <form @submit.prevent="addTopic" class="mt-4 flex gap-2 items-center">
                    <input
                        v-model="newTopicName"
                        type="text"
                        placeholder="New topic name..."
                        :class="isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'"
                        class="flex-1 rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        required
                    />
                    <button
                        type="submit"
                        :class="isDark ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                        class="px-4 py-2 rounded-md text-sm font-medium text-white"
                    >
                        Add Topic
                    </button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useTheme } from '@/composables/useTheme'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { ArrowLeft } from 'lucide-vue-next'

interface Topic {
    id: number
    name: string
    sort_order: number
}

interface Domain {
    id: number
    name: string
    description?: string
    weight_percentage?: number
    number?: number
    is_active: boolean
    course_id: number
    topics?: Topic[]
    course?: {
        code?: string
        vendor?: {
            name: string
        }
    }
}

interface Course {
    id: number
    code: string
    name: string
}

interface Props {
    domain: Domain
    courses: Course[]
}

const props = defineProps<Props>()

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)
const newTopicName = ref('')

const formData = ref({
    name: props.domain.name,
    description: props.domain.description || '',
    course_id: props.domain.course_id,
    number: props.domain.number ?? 1,
    weight_percentage: props.domain.weight_percentage,
    is_active: props.domain.is_active,
})


const updateDomain = () => {
    router.put(
        route('admin.catalog.domains.update', props.domain.id),
        formData.value,
        {
            preserveScroll: true,
            onSuccess: () => {
                // Success handled by Inertia
            },
            onError: (errors) => {
                alert(errors.name || 'Failed to update domain')
            }
        }
    )
}

const addTopic = () => {
    if (!newTopicName.value.trim()) return

    router.post(route('admin.catalog.topics.store'), {
        domain_id: props.domain.id,
        name: newTopicName.value.trim(),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            newTopicName.value = ''
        },
        onError: (errors) => {
            alert(errors.name || 'Failed to add topic')
        }
    })
}

const deleteTopic = (topic: Topic) => {
    if (!confirm(`Delete topic "${topic.name}"?`)) return

    router.delete(route('admin.catalog.topics.destroy', topic.id), {
        preserveScroll: true,
    })
}
</script>
