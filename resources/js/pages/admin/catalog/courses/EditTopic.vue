<template>
    <AdminLayout pageTitle="Edit Topic">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-4 flex items-center gap-4">
                    <Link
                        :href="route('admin.catalog.courses.show', course)"
                        class="flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Course
                    </Link>
                    <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">Edit Topic</h1>
                </div>
            </div>

            <!-- Edit Form -->
            <div :class="[isDark ? 'bg-gray-800' : 'bg-white']" class="rounded-lg border p-6">
                <form @submit.prevent="updateTopic">
                    <div class="space-y-4">
                        <div>
                            <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="mb-1 block text-sm font-medium"> Topic Name </label>
                            <input
                                v-model="formData.name"
                                type="text"
                                required
                                class="[ isDark ? 'bg-gray-700 placeholder-gray-400' : 'bg-white placeholder-gray-400', 'w-full text-sm' ] rounded-md border border-gray-300 border-gray-600 px-3 py-2 text-gray-900 text-white"
                                placeholder="Topic name"
                            />
                        </div>

                        <div>
                            <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="mb-1 block text-sm font-medium"> Description </label>
                            <textarea
                                v-model="formData.description"
                                class="[ isDark ? 'bg-gray-700 placeholder-gray-400' : 'bg-white placeholder-gray-400', 'w-full text-sm' ] rounded-md border border-gray-300 border-gray-600 px-3 py-2 text-gray-900 text-white"
                                rows="3"
                                placeholder="Topic description"
                            ></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="mb-1 block text-sm font-medium">
                                    Sort Order
                                </label>
                                <input
                                    v-model.number="formData.sort_order"
                                    type="number"
                                    min="0"
                                    class="[ isDark ? 'bg-gray-700 text-white' : 'bg-white text-gray-900', 'w-full text-sm' ] rounded-md border border-gray-300 border-gray-600 px-3 py-2"
                                    placeholder="0"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2">
                                <input
                                    v-model="formData.is_active"
                                    type="checkbox"
                                    class="[ isDark ? 'bg-gray-700 text-indigo-600' : 'bg-white rounded', 'rounded' ] border-gray-300 border-gray-600 text-indigo-600"
                                />
                                <span :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm font-medium"> Active </span>
                            </label>
                        </div>

                        <div class="flex gap-2 pt-4">
                            <button
                                type="submit"
                                class="[ isDark ? 'bg-indigo-600 text-white' : 'bg-indigo-600 text-white', 'px-4 font-medium' ] rounded-md py-2 text-sm hover:bg-indigo-700"
                            >
                                Save Changes
                            </button>
                            <Link
                                :href="route('admin.catalog.courses.show', course)"
                                class="[ isDark ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-800', 'px-4 font-medium' ] rounded-md py-2 text-sm hover:bg-gray-300 hover:bg-gray-600"
                            >
                                Cancel
                            </Link>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Course {
    id: number;
    code: string;
    name: string;
}

interface Topic {
    id: number;
    domain_id: number;
    name: string;
    slug: string;
    description: string | null;
    sort_order: number;
    is_active: boolean;
}

const props = defineProps<{
    course: Course;
    topic: Topic;
}>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);
const formData = ref({
    name: props.topic.name,
    description: props.topic.description ?? '',
    sort_order: props.topic.sort_order,
    is_active: props.topic.is_active,
});

const updateTopic = () => {
    router.put(route('admin.catalog.topics.update', props.topic.id), formData.value, {
        onSuccess: () => {
            router.get(route('admin.catalog.courses.show', props.course));
        },
        onError: (errors) => {
            alert(errors.name || 'Failed to update topic');
        },
    });
};
</script>
