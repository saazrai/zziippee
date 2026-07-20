<template>
    <AdminLayout pageTitle="Preview Question">
        <div class="container mx-auto px-4 py-8">
            <InlineFlashMessage />

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Preview Question</h1>
                    <p :class="[isDark ? 'text-gray-300' : 'text-gray-600']">Try this question as a learner. This does not save any attempt.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Button variant="outline" @click="navigateTo(`/admin/content/questions/${question.id}`)">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back to Details
                    </Button>
                    <Button variant="outline" @click="navigateTo('/admin/content/questions')"> Back to Questions </Button>
                </div>
            </div>

            <Card :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                <CardHeader>
                    <div class="flex items-center justify-between gap-3">
                        <CardTitle :class="[isDark ? 'text-white' : 'text-gray-900']">
                            #{{ question.id }} - {{ question.type?.name ?? `Type ${question.type_id}` }}
                        </CardTitle>
                        <Badge
                            :class="[
                                isSubmitted
                                    ? isCorrect
                                        ? 'border-green-300 bg-green-100 text-green-700'
                                        : 'border-red-300 bg-red-100 text-red-700'
                                    : 'border-blue-300 bg-blue-100 text-blue-700',
                            ]"
                        >
                            {{ isSubmitted ? (isCorrect ? 'Correct' : 'Incorrect') : 'Attempt Mode' }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <component
                        :is="activeComponent"
                        :key="componentRenderKey"
                        :question="normalizedQuestion"
                        :answer="reviewAnswer"
                        :is-dark="isDark"
                        @selected="selected"
                    />

                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-t pt-4"
                        :class="[isDark ? 'border-gray-700' : 'border-gray-200']"
                    >
                        <div class="flex flex-wrap items-center gap-2">
                            <Button variant="outline" :disabled="!previousQuestionId" @click="goToPreview(previousQuestionId)">
                                <ArrowLeft class="mr-2 h-4 w-4" />
                                Prev
                            </Button>
                            <Button variant="outline" :disabled="!nextQuestionId" @click="goToPreview(nextQuestionId)">
                                Next
                                <ArrowRight class="ml-2 h-4 w-4" />
                            </Button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <Button
                                v-if="!isSubmitted"
                                :disabled="!hasSelection"
                                @click="submitPreview"
                                class="min-w-36 bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md transition-all hover:from-blue-700 hover:to-indigo-700 hover:shadow-lg disabled:from-gray-300 disabled:to-gray-400 disabled:text-gray-600"
                            >
                                <CheckCircle2 class="mr-2 h-4 w-4" />
                                Submit Answer
                            </Button>
                            <template v-else>
                                <Button variant="outline" @click="retake">Try Again</Button>
                                <Button @click="navigateTo(`/admin/content/questions/${question.id}/edit`)">Edit Question</Button>
                            </template>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import InlineFlashMessage from '@/components/InlineFlashMessage.vue';
import { Badge } from '@/components/shadcn/ui/badge';
import { Button } from '@/components/shadcn/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/shadcn/ui/card';
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, CheckCircle2 } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

import Type1 from '@/components/quiz-types/Type1.vue';
import Type1Review from '@/components/quiz-types/Type1Review.vue';
import Type2 from '@/components/quiz-types/Type2.vue';
import Type2Review from '@/components/quiz-types/Type2Review.vue';
import Type3 from '@/components/quiz-types/Type3.vue';
import Type3Review from '@/components/quiz-types/Type3Review.vue';
import Type4 from '@/components/quiz-types/Type4.vue';
import Type4Review from '@/components/quiz-types/Type4Review.vue';
import Type5 from '@/components/quiz-types/Type5.vue';
import Type5Review from '@/components/quiz-types/Type5Review.vue';
import Type6 from '@/components/quiz-types/Type6.vue';
import Type6Review from '@/components/quiz-types/Type6Review.vue';
import Type7 from '@/components/quiz-types/Type7.vue';
import Type7Review from '@/components/quiz-types/Type7Review.vue';

type QuestionLike = {
    id: number;
    type_id: number;
    options?: unknown[];
    correct_options?: unknown[];
    [key: string]: unknown;
};

const props = defineProps<{
    question: QuestionLike;
    previousQuestionId?: number | string | null;
    nextQuestionId?: number | string | null;
}>();

const { isDark } = useTheme();

const typeComponents: Record<number, unknown> = {
    1: Type1,
    2: Type2,
    3: Type3,
    4: Type4,
    5: Type5,
    6: Type6,
    7: Type7,
};

const reviewComponents: Record<number, unknown> = {
    1: Type1Review,
    2: Type2Review,
    3: Type3Review,
    4: Type4Review,
    5: Type5Review,
    6: Type6Review,
    7: Type7Review,
};

const selectedOptions = ref<unknown[]>([]);
const isSubmitted = ref(false);
const isCorrect = ref(false);
const componentRenderKey = ref(0);

const normalizedQuestion = computed(() => ({
    ...props.question,
    options: Array.isArray(props.question.options) ? props.question.options : [],
    correct_options: normalizeToValues(props.question.correct_options, props.question.options),
}));

const reviewAnswer = computed(() => ({
    question_id: props.question.id,
    selected_options: normalizeToValues(selectedOptions.value, props.question.options),
    duration: 0,
    is_correct: isCorrect.value,
}));

const activeComponent = computed(() => {
    const map = isSubmitted.value ? reviewComponents : typeComponents;
    return map[props.question.type_id] ?? (isSubmitted.value ? Type1Review : Type1);
});

const hasSelection = computed(() => normalizeToValues(selectedOptions.value, props.question.options).length > 0);
const isMultiSelectQuestion = computed(() => {
    const settings = props.question.settings as { isMultiSelect?: boolean } | undefined;
    if (settings?.isMultiSelect === true) return true;

    return Array.isArray(props.question.correct_options) && props.question.correct_options.length > 1;
});

function selected(options: unknown[] | unknown) {
    if (Array.isArray(options)) {
        selectedOptions.value = options;
        return;
    }

    if (options === null || options === undefined || options === '') {
        selectedOptions.value = [];
        return;
    }

    selectedOptions.value = [options];
}

function submitPreview() {
    const selectedNormalized = normalizeSet(normalizeToValues(selectedOptions.value, props.question.options));
    const correctNormalized = normalizeSet(normalizedQuestion.value.correct_options ?? []);

    isCorrect.value = selectedNormalized.size === correctNormalized.size && [...selectedNormalized].every((item) => correctNormalized.has(item));
    isSubmitted.value = true;
}

function retake() {
    selectedOptions.value = [];
    isSubmitted.value = false;
    isCorrect.value = false;
}

function normalizeToValues(values: unknown, options?: unknown): string[] {
    const optionsList = Array.isArray(options) ? options.map((option) => String(option)) : [];
    const input = Array.isArray(values) ? values : values === null || values === undefined ? [] : [values];

    return input
        .map((item) => {
            if (typeof item === 'number' && optionsList[item] !== undefined) {
                return optionsList[item];
            }

            if (typeof item === 'string' && /^\d+$/.test(item)) {
                const numericIndex = Number(item);
                if (optionsList[numericIndex] !== undefined) {
                    return optionsList[numericIndex];
                }
            }

            return String(item);
        })
        .filter((item) => item !== '');
}

function normalizeSet(values: string[]): Set<string> {
    return new Set(values.map((value) => value.trim().toLowerCase()));
}

function navigateTo(url: string) {
    router.visit(url);
}

function goToPreview(questionId?: number | string | null) {
    if (!questionId) return;
    navigateTo(`/admin/content/questions/${questionId}/preview`);
}

function getNavigableOptions(): string[] {
    if (Array.isArray(props.question.options) && props.question.options.length > 0) {
        return props.question.options.map((option) => String(option));
    }

    if (props.question.type_id === 2) {
        return ['True', 'False'];
    }

    return [];
}

function isTypingTarget(target: EventTarget | null): boolean {
    if (!(target instanceof HTMLElement)) return false;
    const tag = target.tagName.toLowerCase();
    return tag === 'input' || tag === 'textarea' || tag === 'select' || target.isContentEditable;
}

function handleArrowNavigation(event: KeyboardEvent) {
    if (isTypingTarget(event.target)) return;

    if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && !isSubmitted.value && !isMultiSelectQuestion.value) {
        const options = getNavigableOptions();
        if (options.length > 0) {
            event.preventDefault();
            const currentSelection = normalizeToValues(selectedOptions.value, props.question.options)[0];
            const currentIndex = options.findIndex((option) => option === currentSelection);
            const hasCurrent = currentIndex >= 0;

            let nextIndex = 0;
            if (hasCurrent) {
                if (event.key === 'ArrowDown') {
                    nextIndex = (currentIndex + 1) % options.length;
                } else {
                    nextIndex = (currentIndex - 1 + options.length) % options.length;
                }
            } // First up/down key always selects option A (index 0)

            selectedOptions.value = [options[nextIndex]];
            componentRenderKey.value += 1;
        }
        return;
    }

    if (event.key === 'Enter' && !isSubmitted.value && hasSelection.value) {
        event.preventDefault();
        submitPreview();
        return;
    }

    if (event.key === 'ArrowLeft' && props.previousQuestionId) {
        event.preventDefault();
        goToPreview(props.previousQuestionId);
        return;
    }

    if (event.key === 'ArrowRight' && props.nextQuestionId) {
        event.preventDefault();
        goToPreview(props.nextQuestionId);
    }
}

onMounted(() => {
    window.addEventListener('keydown', handleArrowNavigation);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleArrowNavigation);
});
</script>
