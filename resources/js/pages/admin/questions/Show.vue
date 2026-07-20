<template>
    <AdminLayout pageTitle="Question Details">
        <div class="container mx-auto px-4 py-8">
            <!-- Inline Flash Messages -->
            <InlineFlashMessage />

            <!-- Header -->
            <div class="mb-8 flex flex-col items-start justify-between md:flex-row md:items-center">
                <div>
                    <h1 :class="['text-3xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Question Details</h1>
                    <p :class="[isDark ? 'text-gray-300' : 'text-gray-600']">Question ID: #{{ question.id }}</p>
                </div>
                <div class="mt-4 flex flex-wrap gap-2 md:mt-0">
                    <Button variant="outline" :disabled="!props.previousQuestionId" @click="goToQuestion(props.previousQuestionId)">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Prev Question
                    </Button>
                    <Button variant="outline" :disabled="!props.nextQuestionId" @click="goToQuestion(props.nextQuestionId)">
                        Next Question
                        <ArrowRight class="ml-2 h-4 w-4" />
                    </Button>
                    <Button @click="navigateTo('/admin/content/questions')" variant="outline">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back to Questions
                    </Button>
                    <Button @click="navigateTo(`/admin/content/questions/${question.id}/edit`)">
                        <Edit class="mr-2 h-4 w-4" />
                        Edit Question
                    </Button>
                    <Button @click="navigateTo(`/admin/content/questions/${question.id}/preview`)" variant="secondary">
                        <Eye class="mr-2 h-4 w-4" />
                        Preview Question
                    </Button>
                </div>
            </div>

            <!-- Question Overview Card -->
            <Card :class="['mb-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle :class="[isDark ? 'text-white' : 'text-gray-900']">Question Overview</CardTitle>
                        <Badge :class="getStatusBadgeClass(question.status)">
                            {{ question.status ? question.status.charAt(0).toUpperCase() + question.status.slice(1) : 'N/A' }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-6">
                    <!-- Question Content -->
                    <div>
                        <h3 :class="['mb-3 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Question Content</h3>
                        <div
                            :class="[
                                'prose max-w-none rounded-lg border p-4',
                                isDark ? 'prose-invert border-gray-600 bg-gray-900 text-gray-300' : 'border-gray-200 bg-gray-50 text-gray-900',
                            ]"
                            v-html="renderContent(question.content)"
                        ></div>
                    </div>

                    <!-- Answer Options -->
                    <div v-if="question.options && question.options.length > 0">
                        <h3 :class="['mb-3 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Answer Options</h3>
                        <div class="space-y-2">
                            <div
                                v-for="(option, index) in question.options"
                                :key="index"
                                :class="[
                                    'flex items-center gap-3 rounded-lg border p-3',
                                    isCorrectOption(index)
                                        ? isDark
                                            ? 'border-green-700 bg-green-900/20 text-green-300'
                                            : 'border-green-200 bg-green-50 text-green-800'
                                        : isDark
                                          ? 'border-gray-600 bg-gray-900 text-gray-300'
                                          : 'border-gray-200 bg-gray-50 text-gray-900',
                                ]"
                            >
                                <div
                                    :class="[
                                        'flex h-6 w-6 items-center justify-center rounded-full border-2 text-sm font-bold',
                                        isCorrectOption(index)
                                            ? isDark
                                                ? 'border-green-500 bg-green-500 text-white'
                                                : 'border-green-600 bg-green-600 text-white'
                                            : isDark
                                              ? 'border-gray-500 text-gray-400'
                                              : 'border-gray-400 text-gray-600',
                                    ]"
                                >
                                    {{ String.fromCharCode(65 + index) }}
                                </div>
                                <div class="flex-1" v-html="renderContent(option)"></div>
                                <CheckCircle v-if="isCorrectOption(index)" :class="['h-5 w-5', isDark ? 'text-green-400' : 'text-green-600']" />
                            </div>
                        </div>
                    </div>

                    <!-- Justifications -->
                    <div v-if="question.justifications && question.justifications.length > 0">
                        <h3 :class="['mb-3 text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">Justifications</h3>
                        <div class="space-y-2">
                            <div
                                v-for="(justification, index) in question.justifications"
                                :key="index"
                                :class="[
                                    'rounded-lg border p-3',
                                    isDark ? 'border-gray-600 bg-gray-900 text-gray-300' : 'border-gray-200 bg-gray-50 text-gray-900',
                                ]"
                            >
                                <div class="flex items-start gap-3">
                                    <div
                                        :class="[
                                            'mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full border-2 text-sm font-bold',
                                            isDark ? 'border-gray-500 text-gray-400' : 'border-gray-400 text-gray-600',
                                        ]"
                                    >
                                        {{ String.fromCharCode(65 + index) }}
                                    </div>
                                    <div class="flex-1" v-html="renderContent(justification)"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Question Metadata -->
            <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Classification Info -->
                <Card :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <CardHeader>
                        <CardTitle :class="[isDark ? 'text-white' : 'text-gray-900']">Classification</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span :class="['font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Type:</span>
                            <Badge :class="[isDark ? 'border-blue-700 bg-blue-900 text-blue-100' : 'border-blue-300 bg-blue-100 text-blue-800']">
                                {{ question.type?.code || 'N/A' }}
                            </Badge>
                        </div>
                        <div class="flex items-center justify-between">
                            <span :class="['font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Difficulty:</span>
                            <Badge :class="getDifficultyBadgeClass(question.difficulty?.name)">
                                {{ question.difficulty?.name || 'N/A' }}
                            </Badge>
                        </div>
                    </CardContent>
                </Card>

                <!-- Courses -->
                <Card :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <CardHeader>
                        <CardTitle :class="[isDark ? 'text-white' : 'text-gray-900']">Courses</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div v-if="question.courses && question.courses.length > 0" class="flex flex-wrap gap-2">
                            <Badge
                                v-for="course in question.courses"
                                :key="course.id"
                                :class="[isDark ? 'border-gray-600 bg-gray-700 text-gray-300' : 'border-gray-300 bg-gray-100 text-gray-700']"
                            >
                                {{ course.code }}
                            </Badge>
                        </div>
                        <p v-else :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">No courses assigned</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Additional Information -->
            <Card :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                <CardHeader>
                    <CardTitle :class="[isDark ? 'text-white' : 'text-gray-900']">Additional Information</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <span :class="['mb-1 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Created</span>
                            <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">{{ formatDate(question.created_at) }}</span>
                        </div>
                        <div>
                            <span :class="['mb-1 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Last Updated</span>
                            <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">{{ formatDate(question.updated_at) }}</span>
                        </div>
                        <div>
                            <span :class="['mb-1 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Answer Options</span>
                            <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-600']"
                                >{{ question.options ? question.options.length : 0 }} options</span
                            >
                        </div>
                        <div>
                            <span :class="['mb-1 block text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">Justifications</span>
                            <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-600']"
                                >{{ question.justifications ? question.justifications.length : 0 }} items</span
                            >
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AdminLayout>
</template>

<script setup>
import InlineFlashMessage from '@/components/InlineFlashMessage.vue';
import { Badge } from '@/components/shadcn/ui/badge';
import { Button } from '@/components/shadcn/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/shadcn/ui/card';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { renderMarkdown } from '@/utils/markdown';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, CheckCircle, Edit, Eye } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    question: Object,
    previousQuestionId: {
        type: [Number, String],
        default: null,
    },
    nextQuestionId: {
        type: [Number, String],
        default: null,
    },
});

// Dark mode detection
const isDark = computed(() => {
    return localStorage.getItem('adminDarkMode') === 'true' || (localStorage.getItem('adminDarkMode') === null && true);
});

const navigateTo = (url) => {
    router.visit(url);
};

const goToQuestion = (questionId) => {
    if (!questionId) return;
    navigateTo(`/admin/content/questions/${questionId}`);
};

const renderContent = (value) => {
    if (typeof value === 'string') {
        return renderMarkdown(value, isDark.value);
    }

    if (value && typeof value === 'object' && typeof value.content === 'string') {
        return renderMarkdown(value.content, isDark.value);
    }

    return renderMarkdown(String(value ?? ''), isDark.value);
};

const isCorrectOption = (index) => {
    if (!props.question.correct_options) return false;

    // Handle different formats of correct_options
    if (Array.isArray(props.question.correct_options)) {
        return props.question.correct_options.includes(index) || props.question.correct_options.includes(index.toString());
    }

    // Handle single correct option
    return props.question.correct_options == index;
};

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getDifficultyBadgeClass = (difficulty) => {
    if (!difficulty) {
        return isDark.value ? 'bg-gray-600 text-gray-300 border-gray-500' : 'bg-gray-100 text-gray-600 border-gray-300';
    }

    const variants = {
        Easy: isDark.value ? 'bg-green-700 text-green-100 border-green-600' : 'bg-green-100 text-green-700 border-green-300',
        Medium: isDark.value ? 'bg-yellow-700 text-yellow-100 border-yellow-600' : 'bg-yellow-100 text-yellow-700 border-yellow-300',
        Hard: isDark.value ? 'bg-red-700 text-red-100 border-red-600' : 'bg-red-100 text-red-700 border-red-300',
    };
    return variants[difficulty] || (isDark.value ? 'bg-gray-600 text-gray-300 border-gray-500' : 'bg-gray-100 text-gray-600 border-gray-300');
};

const getStatusBadgeClass = (status) => {
    if (!status) {
        return isDark.value ? 'bg-gray-600 text-gray-300 border-gray-500' : 'bg-gray-100 text-gray-600 border-gray-300';
    }

    const variants = {
        draft: isDark.value ? 'bg-gray-600 text-gray-300 border-gray-500' : 'bg-gray-100 text-gray-600 border-gray-300',
        published: isDark.value ? 'bg-green-700 text-green-100 border-green-600' : 'bg-green-100 text-green-700 border-green-300',
        retired: isDark.value ? 'bg-orange-700 text-orange-100 border-orange-600' : 'bg-orange-100 text-orange-700 border-orange-300',
    };
    return variants[status] || (isDark.value ? 'bg-gray-600 text-gray-300 border-gray-500' : 'bg-gray-100 text-gray-600 border-gray-300');
};
</script>
