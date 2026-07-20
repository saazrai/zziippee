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

            <div class="flex flex-col gap-6 sm:flex-row">
                <!-- Source Items (Left Side) -->
                <div class="flex-1">
                    <h3 class="mb-4 text-sm font-semibold tracking-wider uppercase" :class="isThemeDark ? 'text-gray-400' : 'text-gray-600'">
                        Available Items
                    </h3>
                    <p class="mb-4 text-sm" :class="isThemeDark ? 'text-gray-500' : 'text-gray-500'">
                        Drag items to the right panel to order them ({{ sourceItems.length }} remaining)
                    </p>
                    <draggable
                        v-model="sourceItems"
                        class="min-h-[150px] space-y-2"
                        :group="{ name: 'sorting', pull: true, put: true }"
                        :sort="false"
                        :itemKey="getItemKey"
                    >
                        <template #item="{ element }">
                            <div
                                :key="element.id"
                                :class="[
                                    'cursor-move rounded-lg border px-4 py-3 text-base font-medium transition-all duration-200 hover:scale-[1.02]',
                                    isThemeDark
                                        ? 'border-gray-500 bg-gray-700 text-gray-200 hover:border-blue-500 hover:bg-gray-700/80'
                                        : 'border-gray-400 bg-gray-200 text-gray-900 shadow-lg hover:border-blue-500 hover:bg-blue-50 hover:shadow-blue-500/20',
                                ]"
                            >
                                {{ element.text }}
                            </div>
                        </template>
                        <template #footer>
                            <div v-if="sourceItems.length === 0" :class="['py-8 text-center', isThemeDark ? 'text-gray-500' : 'text-gray-400']">
                                All items have been moved
                            </div>
                        </template>
                    </draggable>
                </div>

                <!-- Drop Zone (Right Side) -->
                <div class="flex-1">
                    <h3 class="mb-4 text-sm font-semibold tracking-wider uppercase" :class="isThemeDark ? 'text-gray-400' : 'text-gray-600'">
                        Order Items
                    </h3>
                    <p class="mb-4 text-sm" :class="isThemeDark ? 'text-gray-500' : 'text-gray-500'">
                        Arrange items in the correct order ({{ orderedItems.length }} items placed)
                    </p>
                    <draggable
                        v-model="orderedItems"
                        class="min-h-[250px] rounded-xl border border-dashed p-4 transition-colors"
                        :class="getDropZoneClasses()"
                        :group="{ name: 'sorting', pull: true, put: true }"
                        :itemKey="getItemKey"
                    >
                        <template #item="{ element }">
                            <div
                                :key="element.id"
                                :class="[
                                    'mb-2 cursor-move rounded-lg border px-4 py-3 text-base font-medium transition-all duration-200 hover:scale-[1.02]',
                                    isThemeDark
                                        ? 'border-blue-500 bg-blue-600/30 text-white hover:bg-blue-600/40'
                                        : 'border-blue-600 bg-blue-500 text-white shadow-md hover:bg-blue-600',
                                ]"
                            >
                                {{ element.text }}
                            </div>
                        </template>
                        <template #footer>
                            <div
                                v-if="orderedItems.length === 0"
                                :class="[
                                    'pointer-events-none flex min-h-[200px] items-center justify-center text-base font-medium',
                                    isThemeDark ? 'text-gray-500' : 'text-gray-400',
                                ]"
                            >
                                Drop items here to order them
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
        totalItems() {
            return this.question.options ? this.question.options.length : 0;
        },
        hasItemsInTarget() {
            return this.orderedItems.length > 0;
        },
    },
    data() {
        return {
            sourceItems: [],
            orderedItems: [],
        };
    },
    mounted() {
        this.$nextTick(function () {
            this.initializeItems();
        });
    },
    methods: {
        initializeItems() {
            if (this.question.options) {
                // Check if there's a saved answer to restore
                if (this.answer?.selected_options && Array.isArray(this.answer.selected_options) && this.answer.selected_options.length > 0) {
                    // Create all items with unique IDs
                    const allItems = this.question.options.map((option, index) => ({
                        id: `item-${index}`,
                        text: option,
                        originalIndex: index,
                    }));

                    // Separate saved ordered items from remaining source items
                    this.orderedItems = [];
                    this.sourceItems = [];

                    // First, add saved items in their saved order
                    this.answer.selected_options.forEach((savedOption) => {
                        const item = allItems.find((i) => i.text === savedOption);
                        if (item) {
                            this.orderedItems.push(item);
                        }
                    });

                    // Then add remaining items to source
                    allItems.forEach((item) => {
                        if (!this.orderedItems.find((i) => i.id === item.id)) {
                            this.sourceItems.push(item);
                        }
                    });
                } else {
                    // No saved answer - all items start in source
                    this.sourceItems = this.question.options.map((option, index) => ({
                        id: `item-${index}`,
                        text: option,
                        originalIndex: index,
                    }));

                    // Initialize empty ordered items
                    this.orderedItems = [];
                }

                // Emit initial selection
                this.emitSelection();
            }
        },
        getItemKey(item) {
            return item.id;
        },
        getDropZoneClasses() {
            const hasItems = this.orderedItems.length > 0;

            if (this.isThemeDark) {
                return hasItems ? 'bg-gray-700/40 border-gray-600 hover:bg-gray-700/50' : 'bg-gray-700/30 border-gray-600 hover:bg-gray-700/40';
            } else {
                return hasItems ? 'bg-blue-100/50 border-blue-400 hover:bg-blue-100' : 'bg-blue-50/50 border-blue-300 hover:bg-blue-50';
            }
        },
        emitSelection() {
            // Emit the ordered text values - now only items in the target area
            // Filter out any null/undefined values that might have been introduced
            const selectedOptions = this.orderedItems
                .map((item) => (item ? item.text : null))
                .filter((text) => text !== null && text !== undefined && text !== '');
            this.$emit('selected', selectedOptions);
        },
    },
    watch: {
        question() {
            this.initializeItems();
        },
        orderedItems: {
            handler() {
                this.emitSelection();
            },
            deep: true,
        },
    },
};
</script>

<style>
blockquote {
    border-left: 4px solid #ccc;
    padding-left: 1em;
    margin-left: 0;
    margin-top: 1em;
    color: #333;
    font-style: italic;
}

/* Custom scrollbar for drag areas */
.min-h-\[200px\] {
    max-height: 400px;
    overflow-y: auto;
}

.min-h-\[200px\]::-webkit-scrollbar {
    width: 6px;
}

.min-h-\[200px\]::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.min-h-\[200px\]::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.min-h-\[200px\]::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
