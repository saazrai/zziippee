<template>
    <div :class="[
        'rounded-xl p-6 border transition-all duration-300',
        isDarkMode 
            ? 'bg-gray-800/50 border-gray-700' 
            : 'bg-white border-gray-200'
    ]">
        <!-- Question Text -->
        <div class="mb-6">
            <h5 :class="[
                'text-lg font-semibold mb-4',
                isDarkMode ? 'text-white' : 'text-gray-900'
            ]">{{ questionText }}</h5>
        </div>

        <!-- Options -->
        <div class="space-y-3 mb-6">
            <label
                v-for="(option, key) in parsedOptions"
                :key="key"
                :class="[
                    'flex items-center p-4 rounded-lg border cursor-pointer transition-all duration-200',
                    selectedAnswer === key
                        ? isDarkMode
                            ? 'bg-blue-500/20 border-blue-500'
                            : 'bg-blue-50 border-blue-500'
                        : isDarkMode
                            ? 'bg-gray-700/50 border-gray-600 hover:bg-gray-700'
                            : 'bg-gray-50 border-gray-200 hover:bg-gray-100',
                    showResult && key === correctAnswer
                        ? 'ring-2 ring-green-500'
                        : showResult && selectedAnswer === key && key !== correctAnswer
                        ? 'ring-2 ring-red-500'
                        : ''
                ]"
            >
                <input
                    type="radio"
                    :name="`quiz-${_uid}`"
                    :value="key"
                    v-model="selectedAnswer"
                    :disabled="showResult"
                    class="sr-only"
                />
                <div class="flex items-center gap-3 flex-1">
                    <div :class="[
                        'w-8 h-8 rounded-full border-2 flex items-center justify-center font-semibold text-sm',
                        selectedAnswer === key
                            ? 'bg-blue-500 border-blue-500 text-white'
                            : isDarkMode
                                ? 'border-gray-500 text-gray-400'
                                : 'border-gray-300 text-gray-600'
                    ]">{{ key }}</div>
                    <span :class="[
                        'text-sm',
                        isDarkMode ? 'text-gray-200' : 'text-gray-700'
                    ]">{{ option }}</span>
                </div>
                <div v-if="showResult" class="ml-auto">
                    <svg v-if="key === correctAnswer" class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <svg v-else-if="selectedAnswer === key" class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </label>
        </div>

        <!-- Check Answer Button -->
        <div class="flex justify-end gap-3">
            <button
                v-if="!showResult"
                @click="checkAnswer"
                :disabled="!selectedAnswer"
                :class="[
                    'px-5 py-2.5 rounded-lg font-medium transition-all duration-200',
                    !selectedAnswer
                        ? isDarkMode
                            ? 'bg-gray-700 text-gray-500 cursor-not-allowed'
                            : 'bg-gray-200 text-gray-400 cursor-not-allowed'
                        : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white shadow-md hover:shadow-lg transform hover:scale-105'
                ]"
            >
                Check Answer
            </button>
            <button
                v-else
                @click="resetQuiz"
                class="px-5 py-2.5 rounded-lg font-medium bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white shadow-md hover:shadow-lg transition-all duration-200"
            >
                Try Again
            </button>
        </div>

        <!-- Explanation -->
        <div v-if="showResult && explanations[correctAnswer]" :class="[
            'mt-6 p-4 rounded-lg border',
            isDarkMode 
                ? 'bg-green-500/10 border-green-500/20' 
                : 'bg-green-50 border-green-200'
        ]">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div>
                    <h6 :class="[
                        'font-semibold mb-1',
                        isDarkMode ? 'text-green-400' : 'text-green-900'
                    ]">Explanation</h6>
                    <p :class="[
                        'text-sm',
                        isDarkMode ? 'text-green-200' : 'text-green-800'
                    ]">{{ explanations[correctAnswer] }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    question: {
        type: [String, Object],
        required: true
    },
    correctAnswer: String,
    explanations: {
        type: Object,
        default: () => ({})
    },
    isDarkMode: Boolean
});

// Generate a unique ID for this quiz instance
const _uid = Math.random().toString(36).substr(2, 9);

// Handle both string questions and object questions
const questionText = computed(() => {
    if (typeof props.question === 'string') {
        // Extract just the question text (before options)
        const firstOptionIndex = props.question.search(/\b[A-E]\.\s/);
        return firstOptionIndex > -1 ? props.question.substring(0, firstOptionIndex).trim() : props.question;
    } else if (props.question?.text) {
        return props.question.text;
    }
    return '';
});

// Parse options from either string or object format
const parsedOptions = computed(() => {
    if (typeof props.question === 'string') {
        // Parse options from string format
        const optionMatches = props.question.match(/[A-E]\.\s[^A-E]+/g);
        if (!optionMatches) return {};
        
        const opts = {};
        optionMatches.forEach(match => {
            const [key, ...valueParts] = match.split('. ');
            opts[key] = valueParts.join('. ').trim();
        });
        return opts;
    } else if (props.question?.options) {
        // Use options from object format
        return props.question.options;
    }
    return {};
});

const selectedAnswer = ref('');
const showResult = ref(false);

const checkAnswer = () => {
    if (selectedAnswer.value) {
        showResult.value = true;
    }
};

const resetQuiz = () => {
    selectedAnswer.value = '';
    showResult.value = false;
};
</script>