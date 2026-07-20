<template>
    <AdminLayout pageTitle="Course Details">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-4 flex items-center gap-4">
                    <Link
                        :href="route('admin.catalog.courses.index')"
                        class="flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Courses
                    </Link>
                    <h1 :class="['text-3xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ course.name }}
                    </h1>
                </div>
                <div class="flex items-center gap-4">
                    <Link
                        :href="route('admin.catalog.courses.edit', course)"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Edit Course
                    </Link>
                    <Link
                        :href="route('admin.catalog.courses.import-curriculum', course)"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        Import Curriculum
                    </Link>
                    <Link
                        :href="`${route('admin.sync.courses.index')}?course_id=${course.id}`"
                        class="flex items-center gap-1.5 rounded-md bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700"
                    >
                        <GitCompare class="h-4 w-4" />
                        Compare with Sheets
                    </Link>
                </div>
            </div>

            <!-- Course Info Card -->
            <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="mb-6 rounded-lg border p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Course Code</dt>
                        <dd :class="['font-mono text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ course.code }}</dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Level</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium uppercase',
                                    'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400',
                                ]"
                            >
                                {{ course.level }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Vendor</dt>
                        <dd>
                            <Link
                                :href="route('admin.catalog.vendors.show', course.vendor?.id)"
                                :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                                class="underline"
                            >
                                {{ course.vendor?.name || 'N/A' }}
                            </Link>
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Exam Duration</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                            {{ course.exam_duration_minutes ? `${course.exam_duration_minutes} min` : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Passing Score</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                            {{ course.passing_score ? `${course.passing_score}%` : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Total Questions</dt>
                        <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                            {{ course.total_questions || 0 }}
                        </dd>
                    </div>
                    <div>
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Status</dt>
                        <dd>
                            <label class="relative inline-flex cursor-pointer items-center">
                                <input type="checkbox" :checked="course.is_active" @change="toggleCourseStatus" class="peer sr-only" />
                                <div
                                    class="peer h-6 w-11 rounded-full bg-gray-200 peer-checked:bg-green-600 peer-focus:ring-4 peer-focus:ring-green-300 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white dark:bg-gray-700 dark:peer-checked:bg-green-500 dark:peer-focus:ring-green-800"
                                ></div>
                            </label>
                        </dd>
                    </div>
                    <div v-if="course.description" class="col-span-2">
                        <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Description</dt>
                        <dd :class="['text-base', isDark ? 'text-gray-300' : 'text-gray-700']">
                            {{ course.description }}
                        </dd>
                    </div>
                </div>
            </div>

            <!-- Domains -> Objectives -> Topics -->
            <details :open="true" :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="group mb-6 rounded-lg border p-6">
                <summary class="flex cursor-pointer list-none items-center justify-between">
                    <h3 :class="['text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Domains --> Objectives --> Topics</h3>
                    <ChevronRight
                        :class="[isDark ? 'text-gray-400' : 'text-gray-500']"
                        class="h-4 w-4 transition-transform duration-200 group-open:rotate-90"
                    />
                </summary>

                <div v-if="domainsObjectivesTopics.length > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="mt-4 divide-y">
                    <div v-for="group in domainsObjectivesTopics" :key="group.domain_id" class="py-4">
                        <div class="mb-3 flex items-center gap-3">
                            <span :class="['font-mono text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">{{ group.domain_number }}.</span>
                            <span :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']">{{ group.domain_name }}</span>
                        </div>

                        <div :class="[isDark ? 'bg-gray-900/30' : 'bg-gray-50']" class="ml-8 border-l pl-6">
                            <div v-for="objective in group.objectives" :key="objective.id" class="py-2">
                                <p :class="[isDark ? 'text-gray-200' : 'text-gray-800']" class="text-sm font-medium">
                                    {{ objective.code }} - {{ objective.name }}
                                </p>
                                <div v-if="objective.topics.length > 0" class="mt-1 ml-4">
                                    <ul class="space-y-0.5">
                                        <li
                                            v-for="topic in objective.topics"
                                            :key="`${objective.id}-${topic.id}`"
                                            :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                            class="text-xs"
                                        >
                                            {{ topic.name }}
                                        </li>
                                    </ul>
                                </div>
                                <p v-else :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="mt-1 text-xs">No mapped topics yet.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="py-8 text-center">
                    <BookOpen class="mx-auto mb-2 h-12 w-12 opacity-50" />
                    <p>No domain/objective mapping found yet.</p>
                </div>
            </details>

            <!-- Lessons -> Topics -->
            <details :open="true" :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="group rounded-lg border p-6">
                <summary class="flex cursor-pointer list-none items-center justify-between">
                    <h3 :class="['text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Lessons --> Topics</h3>
                    <ChevronRight
                        :class="[isDark ? 'text-gray-400' : 'text-gray-500']"
                        class="h-4 w-4 transition-transform duration-200 group-open:rotate-90"
                    />
                </summary>

                <div v-if="(course.lessons?.length ?? 0) > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="mt-4 divide-y">
                    <div v-for="lesson in course.lessons" :key="lesson.id" class="py-3">
                        <div class="flex items-center gap-2">
                            <span :class="['font-mono text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                {{ lesson.number ?? '-' }}
                            </span>
                            <span :class="[isDark ? 'text-gray-200' : 'text-gray-800']" class="text-sm font-medium">
                                {{ lesson.name }}
                            </span>
                        </div>
                        <div v-if="lesson.topics.length > 0" class="mt-2 ml-8">
                            <ul class="space-y-1">
                                <li
                                    v-for="topic in lesson.topics"
                                    :key="topic.id"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="text-xs"
                                >
                                    {{ topic.name }}
                                </li>
                            </ul>
                        </div>
                        <p v-else :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="mt-2 ml-8 text-xs">No topics in this lesson.</p>
                    </div>
                </div>

                <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="mt-4 text-sm">No lessons found for this course yet.</div>
            </details>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, BookOpen, ChevronRight, GitCompare } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface Topic {
    id: number;
    name: string;
    code?: string | null;
    objective_id?: number | null;
    objective_code?: string | null;
    objectives?: string | null;
    sort_order: number;
    is_active: boolean;
}

interface Domain {
    id: number;
    name: string;
    weight_percentage?: number;
    sort_order: number;
    is_active: boolean;
    topics: Topic[];
}

interface Objective {
    id: number;
    domain_id: number;
    domain_number: number;
    domain_name: string;
    code: string;
    name: string;
    sort_order: number;
}

interface Lesson {
    id: number;
    domain_id: number;
    domain_number: number;
    domain_name: string;
    name: string;
    code?: string | null;
    number?: number | null;
    topics: Topic[];
}

interface Course {
    id: number;
    name: string;
    code: string;
    description?: string;
    level: string;
    exam_duration_minutes?: number;
    passing_score?: number;
    total_questions?: number;
    is_active: boolean;
    vendor?: { id: number; name: string };
    domains?: Domain[];
    objectives?: Objective[];
    lessons?: Lesson[];
}

const props = defineProps<{
    course: Course;
}>();

const isDark = ref(false);
const groupedObjectivesByDomain = computed(() => {
    const grouped = new Map<number, { domain_id: number; domain_number: number; domain_name: string; objectives: Objective[] }>();
    for (const objective of props.course.objectives ?? []) {
        if (!grouped.has(objective.domain_id)) {
            grouped.set(objective.domain_id, {
                domain_id: objective.domain_id,
                domain_number: objective.domain_number,
                domain_name: objective.domain_name,
                objectives: [],
            });
        }
        grouped.get(objective.domain_id)?.objectives.push(objective);
    }

    return Array.from(grouped.values());
});
const domainsObjectivesTopics = computed(() => {
    return groupedObjectivesByDomain.value.map((group) => {
        const domain = (props.course.domains ?? []).find((item) => item.id === group.domain_id);
        const domainTopics = domain?.topics ?? [];
        const objectives = group.objectives.map((objective) => ({
            ...objective,
            topics: domainTopics.filter((topic) => {
                if (topic.objective_id != null) {
                    return topic.objective_id === objective.id;
                }
                const mappedCode = (topic.objective_code ?? '').trim().toLowerCase();
                return mappedCode !== '' && mappedCode === objective.code.trim().toLowerCase();
            }),
        }));

        return {
            ...group,
            objectives,
        };
    });
});

const updateDark = () => {
    isDark.value = document.documentElement.classList.contains('dark');
};
let observer: MutationObserver | null = null;
onMounted(() => {
    updateDark();
    observer = new MutationObserver(updateDark);
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});
onUnmounted(() => observer?.disconnect());

const toggleCourseStatus = () => {
    router.visit(route('admin.catalog.courses.toggle', props.course), {
        method: 'post',
        preserveScroll: true,
        onSuccess: () => {
            // Vue will automatically update the reactive data
        },
        onError: (errors) => {
            alert(errors.message || 'Failed to toggle course status');
        },
    });
};
</script>
