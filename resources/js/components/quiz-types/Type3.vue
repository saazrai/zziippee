<template>
    <div
        :class="[
            'w-full rounded-2xl border p-3 font-medium shadow-xl backdrop-blur-md transition-all duration-300 lg:p-6',
            isThemeDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
        ]"
    >
        <div>
            <div
                class="mb-6 text-base leading-tight font-medium lg:text-lg lg:leading-normal"
                :class="isThemeDark ? 'text-white' : 'text-slate-900'"
                v-html="renderedQuestion"
            ></div>
            <div class="question-options flex flex-col gap-6 sm:flex-row">
                <div class="flex-1">
                    <h3 class="mb-4 text-sm font-semibold tracking-wider uppercase" :class="isThemeDark ? 'text-gray-400' : 'text-gray-600'">
                        Available Items
                    </h3>
                    <draggable
                        v-model="possibleOptions"
                        class="min-h-[150px] space-y-2"
                        :group="{ name: 'people', pull: true, put: true }"
                        :item-key="(item) => item.key"
                    >
                        <template #item="{ element }">
                            <div
                                :class="[
                                    'cursor-move rounded-lg border px-4 py-3 text-base font-medium transition-all duration-200 hover:scale-[1.02]',
                                    isThemeDark
                                        ? 'border-gray-500 bg-gray-700 text-gray-200 hover:border-blue-500 hover:bg-gray-700/80'
                                        : 'border-gray-400 bg-gray-200 text-gray-900 shadow-lg hover:border-blue-500 hover:bg-blue-50 hover:shadow-blue-500/20',
                                ]"
                            >
                                {{ element.label }}
                            </div>
                        </template>
                        <template #footer>
                            <div
                                v-if="possibleOptions.length === 0"
                                :class="['mt-4 text-center text-sm', isThemeDark ? 'text-gray-500' : 'text-gray-500']"
                            >
                                All items moved. Drag back to remove.
                            </div>
                        </template>
                    </draggable>
                </div>
                <div class="flex-1">
                    <h3 class="mb-4 text-sm font-semibold tracking-wider uppercase" :class="isThemeDark ? 'text-gray-400' : 'text-gray-600'">
                        Drop Zone
                    </h3>
                    <draggable
                        v-model="response"
                        :class="[
                            'relative min-h-[250px] rounded-xl border border-dashed p-4 transition-colors',
                            isThemeDark ? 'border-gray-600 bg-gray-700/30 hover:bg-gray-700/40' : 'border-blue-300 bg-blue-50/50 hover:bg-blue-50',
                        ]"
                        :group="{ name: 'people', pull: true, put: true }"
                        :item-key="(item) => item.key"
                        id="answers"
                    >
                        <template #item="{ element }">
                            <div
                                :class="[
                                    'mb-2 cursor-move rounded-lg border px-4 py-3 text-base font-medium transition-all duration-200 hover:scale-[1.02]',
                                    isThemeDark
                                        ? 'border-blue-400 bg-blue-900/40 text-white shadow-lg shadow-blue-400/20 hover:bg-blue-900/50'
                                        : 'border-blue-500 bg-blue-50 text-gray-900 shadow-md hover:bg-blue-100',
                                ]"
                            >
                                {{ element.label }}
                            </div>
                        </template>
                        <template #footer>
                            <div
                                v-if="response.length === 0"
                                :class="[
                                    'pointer-events-none absolute inset-0 flex items-center justify-center text-base font-medium',
                                    isThemeDark ? 'text-gray-500' : 'text-gray-400',
                                ]"
                            >
                                Drag items here
                            </div>
                        </template>
                    </draggable>
                </div>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
import { renderMarkdown } from '@/utils/markdown';
import draggable from 'vuedraggable';
export default {
    props: {
        question: {
            type: Object,
            required: true,
        },
        answer: {
            type: Object,
            default: () => ({
                question_id: null,
                selected_options: [],
                duration: 0,
                is_correct: false,
            }),
        },
        isDark: {
            type: Boolean,
            default: null,
        },
    },
    components: {
        draggable,
    },
    computed: {
        renderedQuestion() {
            return renderMarkdown(this.question?.content, this.isThemeDark);
        },
        isThemeDark() {
            return this.isDark === true;
        },
    },
    data() {
        return {
            response: [],
            possibleOptions: [],
        };
    },
    mounted() {
        this.$nextTick(() => {
            this.initializeOptions();
        });
    },
    methods: {
        submit() {
            this.$emit('submit', this.response);
        },
        initializeOptions() {
            // Clear both arrays first
            this.response = [];
            this.possibleOptions = [];

            if (this.question.options) {
                // Check if there's a saved answer to restore
                if (this.answer?.selected_options && Array.isArray(this.answer.selected_options) && this.answer.selected_options.length > 0) {
                    // Create items with unique keys
                    const allOptions = this.question.options.map((option, index) => ({
                        key: `option-${index}-${Date.now()}`,
                        label: option,
                    }));

                    // Separate saved options from remaining options
                    this.response = [];
                    this.possibleOptions = [];

                    allOptions.forEach((item) => {
                        if (this.answer.selected_options.includes(item.label)) {
                            this.response.push(item);
                        } else {
                            this.possibleOptions.push(item);
                        }
                    });
                } else {
                    // No saved answer, all options go to possibleOptions
                    this.possibleOptions = this.question.options.map((option, index) => ({
                        key: `option-${index}-${Date.now()}`,
                        label: option,
                    }));
                }
            }
        },
    },
    watch: {
        question() {
            this.initializeOptions();
        },
        response() {
            this.$emit(
                'selected',
                this.response.map((item) => item.label),
            );
        },
    },
};
</script>
