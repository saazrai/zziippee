<template>
    <div class="space-y-3">
        <!-- Search input -->
        <input
            v-model="search"
            type="text"
            placeholder="Search topics…"
            :class="[
                'w-full rounded-md border px-3 py-2 text-sm',
                isDark
                    ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                    : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
            ]"
        />

        <!-- Selected chips -->
        <div v-if="modelValue.length > 0" class="flex flex-wrap gap-1.5">
            <span
                v-for="id in modelValue"
                :key="id"
                class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300"
            >
                <span>{{ chipLabel(id) }}</span>
                <button
                    type="button"
                    @click="deselect(id)"
                    class="ml-0.5 leading-none text-indigo-500 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-200"
                    aria-label="Remove"
                >
                    &times;
                </button>
            </span>
        </div>

        <!-- Topic panel -->
        <div :class="['max-h-96 overflow-y-auto rounded-md border', isDark ? 'border-gray-600' : 'border-gray-300']">
            <!-- Search results (flat list) -->
            <template v-if="search.trim()">
                <div v-if="filteredTopics.length === 0" :class="['px-4 py-6 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                    No topics match your search.
                </div>
                <div v-else>
                    <label
                        v-for="topic in filteredTopics"
                        :key="topic.id"
                        :class="[
                            'flex cursor-pointer flex-col px-4 py-2 text-sm',
                            isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
                            isSelected(topic.id) ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : '',
                        ]"
                    >
                        <span :class="['mb-0.5 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ topic.breadcrumb }}</span>
                        <div class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                :checked="isSelected(topic.id)"
                                @change="toggle(topic.id)"
                                class="cursor-pointer rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            <span :class="[isDark ? 'text-gray-200' : 'text-gray-800']">{{ topic.name }}</span>
                        </div>
                    </label>
                </div>
            </template>

            <!-- Tree view (no search) -->
            <template v-else>
                <div v-if="topicsTree.length === 0" :class="['px-4 py-6 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                    No topics available.
                </div>
                <template v-else>
                    <div v-for="course in topicsTree" :key="course.id">
                        <!-- Course header -->
                        <div
                            :class="[
                                'sticky top-0 z-10 px-3 py-2 text-sm font-bold',
                                isDark ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700',
                            ]"
                        >
                            {{ course.name }}
                        </div>

                        <template v-for="domain in course.domains" :key="domain.id">
                            <!-- Domain sub-header -->
                            <div
                                :class="[
                                    'px-5 py-1.5 text-xs font-medium tracking-wider uppercase',
                                    isDark ? 'bg-gray-800 text-gray-500' : 'border-t border-gray-100 bg-white text-gray-500',
                                ]"
                            >
                                {{ domain.name }}
                            </div>

                            <template v-for="objective in domain.objectives" :key="objective.id">
                                <!-- Objective label -->
                                <div :class="['px-7 py-1 text-xs italic', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ objective.label }}
                                </div>

                                <!-- Topics -->
                                <label
                                    v-for="topic in objective.topics"
                                    :key="topic.id"
                                    :class="[
                                        'flex cursor-pointer items-center gap-2 px-9 py-1.5 text-sm',
                                        isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
                                        isSelected(topic.id) ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : '',
                                    ]"
                                >
                                    <input
                                        type="checkbox"
                                        :checked="isSelected(topic.id)"
                                        @change="toggle(topic.id)"
                                        class="cursor-pointer rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span :class="[isDark ? 'text-gray-200' : 'text-gray-800']">{{ topic.name }}</span>
                                </label>
                            </template>
                        </template>
                    </div>
                </template>
            </template>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import { computed, ref } from 'vue';

interface Topic {
    id: number;
    name: string;
}

interface Objective {
    id: number;
    label: string;
    topics: Topic[];
}

interface Domain {
    id: number;
    name: string;
    objectives: Objective[];
}

interface CourseTree {
    id: number;
    name: string;
    domains: Domain[];
}

interface FlatTopic {
    id: number;
    name: string;
    breadcrumb: string;
}

const props = defineProps<{
    modelValue: number[];
    topicsTree: CourseTree[];
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: number[]): void;
}>();

const search = ref('');

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

const flatTopics = computed<FlatTopic[]>(() => {
    const result: FlatTopic[] = [];
    for (const course of props.topicsTree) {
        for (const domain of course.domains) {
            for (const obj of domain.objectives) {
                for (const topic of obj.topics) {
                    result.push({
                        id: topic.id,
                        name: topic.name,
                        breadcrumb: `${course.name} › ${domain.name} › ${obj.label}`,
                    });
                }
            }
        }
    }
    return result;
});

const topicById = computed<Record<number, FlatTopic>>(() => Object.fromEntries(flatTopics.value.map((t) => [t.id, t])));

const filteredTopics = computed<FlatTopic[]>(() => {
    if (!search.value.trim()) return flatTopics.value;
    const q = search.value.toLowerCase();
    return flatTopics.value.filter((t) => t.name.toLowerCase().includes(q) || t.breadcrumb.toLowerCase().includes(q));
});

const isSelected = (id: number) => props.modelValue.includes(id);

const toggle = (id: number) => {
    const next = isSelected(id) ? props.modelValue.filter((x) => x !== id) : [...props.modelValue, id];
    emit('update:modelValue', next);
};

const deselect = (id: number) => {
    emit(
        'update:modelValue',
        props.modelValue.filter((x) => x !== id),
    );
};

const chipLabel = (id: number): string => {
    const t = topicById.value[id];
    if (!t) return `#${id}`;
    // Show just the last objective segment + topic name for brevity
    const parts = t.breadcrumb.split(' › ');
    const objLabel = parts[parts.length - 1] ?? '';
    return `${objLabel} — ${t.name}`;
};
</script>
