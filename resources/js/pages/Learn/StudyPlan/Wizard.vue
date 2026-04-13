<template>
    <div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-100">
        <!-- Navigation Banner -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-4">
                    <div class="flex items-center space-x-4">
                        <Link :href="route('learn.home', product.slug)" 
                              class="text-gray-600 hover:text-gray-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </Link>
                        <Link :href="route('learn.courses.index', product.slug)" 
                              class="text-blue-600 hover:text-blue-800 transition-colors font-medium">
                            My Courses
                        </Link>
                        <span class="text-gray-400">›</span>
                        <h1 class="text-xl font-semibold text-gray-900">{{ course.name }}</h1>
                    </div>
                    <div class="text-sm text-gray-500">
                        Step 2 of 3: Study Plan Creation
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="bg-white border-b">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="py-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-sm font-medium text-gray-900">Setup Progress</div>
                        <div class="text-sm text-gray-500">{{ currentStep + 1 }} of {{ steps.length }}</div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                             :style="{ width: ((currentStep + 1) / steps.length) * 100 + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Assessment Results Summary (if available) -->
            <div v-if="assessmentAnalysis && currentStep === 0" class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Your Initial Assessment Results</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">{{ Math.round(assessmentAnalysis.overall_score) }}%</div>
                        <div class="text-sm text-gray-600">Overall Score</div>
                        <div class="text-sm font-medium" :class="getProficiencyColor(assessmentAnalysis.proficiency_level)">
                            {{ assessmentAnalysis.proficiency_level }}
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">{{ assessmentAnalysis.strong_areas.length }}</div>
                        <div class="text-sm text-gray-600">Strong Areas</div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ assessmentAnalysis.strong_areas.slice(0, 2).join(', ') }}
                            <span v-if="assessmentAnalysis.strong_areas.length > 2">...</span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-600 mb-2">{{ assessmentAnalysis.weak_areas.length }}</div>
                        <div class="text-sm text-gray-600">Focus Areas</div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ assessmentAnalysis.weak_areas.slice(0, 2).join(', ') }}
                            <span v-if="assessmentAnalysis.weak_areas.length > 2">...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step Content -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <!-- Step 1: Goals & Timeline -->
                <div v-if="currentStep === 0" class="space-y-6">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">Let's Create Your Study Plan</h1>
                        <p class="text-lg text-gray-600">
                            Based on your assessment results, we'll create a personalized study plan that focuses on your needs.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Target Timeline -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">When do you want to take your exam?</label>
                            <div class="space-y-3">
                                <div v-for="option in timelineOptions" :key="option.weeks" 
                                     class="relative">
                                    <input type="radio" 
                                           :id="`timeline-${option.weeks}`"
                                           v-model="form.target_weeks" 
                                           :value="option.weeks"
                                           class="sr-only">
                                    <label :for="`timeline-${option.weeks}`"
                                           class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all"
                                           :class="form.target_weeks === option.weeks ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">{{ option.label }}</div>
                                            <div class="text-sm text-gray-500">{{ option.description }}</div>
                                        </div>
                                        <div v-if="option.weeks === recommendedSettings.target_weeks" 
                                             class="ml-4 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">
                                            Recommended
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Study Commitment -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">How much time can you commit daily?</label>
                            <div class="space-y-3">
                                <div v-for="option in commitmentOptions" :key="option.minutes" 
                                     class="relative">
                                    <input type="radio" 
                                           :id="`commitment-${option.minutes}`"
                                           v-model="form.daily_minutes" 
                                           :value="option.minutes"
                                           class="sr-only">
                                    <label :for="`commitment-${option.minutes}`"
                                           class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all"
                                           :class="form.daily_minutes === option.minutes ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">{{ option.label }}</div>
                                            <div class="text-sm text-gray-500">{{ option.description }}</div>
                                        </div>
                                        <div v-if="option.minutes === recommendedSettings.daily_minutes" 
                                             class="ml-4 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">
                                            Recommended
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Study Plan Type</label>
                        <div class="flex gap-2">
                            <button type="button"
                                @click="form.target_type = 'flexible'"
                                :class="form.target_type === 'flexible' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                                class="px-3 py-2 rounded border border-gray-300 focus:outline-none">
                                Flexible
                            </button>
                            <button type="button"
                                @click="form.target_type = 'fixed'"
                                :class="form.target_type === 'fixed' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                                class="px-3 py-2 rounded border border-gray-300 focus:outline-none">
                                Fixed
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Flexible: Adjusts as you go. Fixed: Strict deadline.</p>
                    </div>
                </div>

                <!-- Step 2: Learn preferences -->
                <div v-if="currentStep === 1" class="space-y-6">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">Learn preferences</h1>
                        <p class="text-lg text-gray-600">
                            Help us understand how you learn best so we can optimize your study sessions.
                        </p>
                    </div>

                    <!-- Combined Study Schedule -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-3">When would you like to study? (Select your preferred days)</label>
                        <div class="grid grid-cols-2 md:grid-cols-7 gap-3 mb-4">
                            <div v-for="day in daysOfWeek" :key="day.value" class="relative">
                                <input type="checkbox" 
                                       :id="`day-${day.value}`"
                                       v-model="form.study_days" 
                                       :value="day.value"
                                       class="sr-only">
                                <label :for="`day-${day.value}`"
                                       class="flex items-center justify-center p-3 border-2 rounded-lg cursor-pointer transition-all text-sm font-medium"
                                       :class="form.study_days.includes(day.value) ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                    {{ day.label }}
                                </label>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600">
                            Selected: {{ form.study_days.length }} days per week
                            <span v-if="form.study_days.length >= 5" class="text-green-600 font-medium"> • Excellent consistency!</span>
                            <span v-else-if="form.study_days.length >= 3" class="text-blue-600 font-medium"> • Good balance</span>
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">What's your preferred way to learn?</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label v-for="option in learnStyleOptions" :key="option.value" class="relative">
                                <input type="checkbox"
                                       v-model="form.learn_styles"
                                       :value="option.value"
                                       class="sr-only">
                                <div class="border-2 rounded-lg p-4 cursor-pointer transition-all"
                                     :class="form.learn_styles.includes(option.value)
                                            ? 'border-blue-500 bg-blue-50'
                                            : 'border-gray-200 hover:border-gray-300'">
                                    <div class="text-center">
                                        <div class="font-medium text-sm">{{ option.label }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ option.description }}</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Review & Confirm -->
                <div v-if="currentStep === 2" class="space-y-6">
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">Review Your Study Plan</h1>
                        <p class="text-lg text-gray-600">
                            Here's a preview of your personalized study plan. You can always adjust these settings later.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Plan Summary -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900">Plan Summary</h3>
                            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Target Timeline:</span>
                                    <span class="font-medium">{{ form.target_weeks }} weeks</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Daily Study Time:</span>
                                    <span class="font-medium">{{ form.daily_minutes }} minutes</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Weekly Frequency:</span>
                                    <span class="font-medium">{{ form.study_days.length }} days</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Learn style:</span>
                                    <span class="font-medium">{{ form.learn_styles.map(s => getLearnStyleLabel(s)).join(', ') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Focus Areas -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900">Focus Areas</h3>
                            <div v-if="assessmentAnalysis && assessmentAnalysis.weak_areas.length > 0" class="space-y-2">
                                <div v-for="area in assessmentAnalysis.weak_areas" :key="area" 
                                     class="flex items-center p-3 bg-orange-50 border border-orange-200 rounded-lg">
                                    <svg class="w-5 h-5 text-orange-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-orange-800 font-medium">{{ area }}</span>
                                </div>
                            </div>
                            <div v-else class="text-center p-4 bg-green-50 border border-green-200 rounded-lg">
                                <svg class="w-6 h-6 text-green-500 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-green-800 font-medium">All areas covered evenly</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between mt-8 pt-6 border-t">
                    <button v-if="currentStep > 0" 
                            @click="previousStep"
                            class="flex items-center px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Previous
                    </button>
                    <div v-else></div>

                    <button v-if="currentStep < steps.length - 1" 
                            @click="nextStep"
                            :disabled="!canProceed"
                            class="flex items-center px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Next
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                    
                    <button v-else 
                            @click="createStudyPlan"
                            :disabled="isCreating"
                            class="flex items-center px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg v-if="isCreating" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ isCreating ? 'Creating Plan...' : 'Create Study Plan' }}
                        <svg v-if="!isCreating" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
    product: Object,
    course: Object,
    journeyStatus: Object,
    initialAssessment: Object,
    assessmentAnalysis: Object,
    professionalProfile: Object,
    recommendedSettings: Object
})

const currentStep = ref(0)
const isCreating = ref(false)

const steps = ['Goals & Timeline', 'Learn preferences', 'Review & Confirm']

const form = reactive({
    target_weeks: props.recommendedSettings?.target_weeks || 12,
    daily_minutes: props.recommendedSettings?.daily_minutes || 45,
    study_days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
    learn_styles: Array.isArray(props.recommendedSettings?.learn_styles) && props.recommendedSettings.learn_styles.length > 0
        ? props.recommendedSettings.learn_styles
        : [
            ['visual', 'auditory', 'kinesthetic', 'reading'].includes(props.recommendedSettings?.learn_style)
                ? props.recommendedSettings.learn_style
                : 'visual'
        ],
    target_type: 'flexible'
})

const timelineOptions = [
    { weeks: 6, label: '6 weeks', description: 'Intensive pace - for experienced professionals' },
    { weeks: 8, label: '8 weeks', description: 'Accelerated schedule' },
    { weeks: 12, label: '12 weeks', description: 'Balanced approach (most popular)' },
    { weeks: 16, label: '16 weeks', description: 'Comprehensive preparation' },
    { weeks: 24, label: '24 weeks', description: 'Relaxed schedule' }
]

const commitmentOptions = [
    { minutes: 30, label: '30 minutes', description: 'Light commitment' },
    { minutes: 45, label: '45 minutes', description: 'Balanced approach' },
    { minutes: 60, label: '1 hour', description: 'Focused sessions' },
    { minutes: 90, label: '1.5 hours', description: 'Deep dive sessions' },
    { minutes: 120, label: '2 hours', description: 'Intensive study' }
]

const learnStyleOptions = [
    { value: 'visual', label: 'Visual', description: 'Charts, diagrams, and visual aids' },
    { value: 'auditory', label: 'Auditory', description: 'Lectures, discussions, and explanations' },
    { value: 'kinesthetic', label: 'Hands-on', description: 'Practice exercises and simulations' },
    { value: 'reading', label: 'Reading/Writing', description: 'Text, notes' }
]

const studyTimes = [
    { value: 'early_morning', label: 'Early Morning' },
    { value: 'morning', label: 'Morning' },
    { value: 'afternoon', label: 'Afternoon' },
    { value: 'evening', label: 'Evening' }
]

const daysOfWeek = [
    { value: 'Monday', label: 'Mon' },
    { value: 'Tuesday', label: 'Tue' },
    { value: 'Wednesday', label: 'Wed' },
    { value: 'Thursday', label: 'Thu' },
    { value: 'Friday', label: 'Fri' },
    { value: 'Saturday', label: 'Sat' },
    { value: 'Sunday', label: 'Sun' }
]

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 0:
            return form.target_weeks && form.daily_minutes
        case 1:
            return form.learn_styles.length > 0 && form.study_days.length > 0
        default:
            return true
    }
})

const nextStep = () => {
    if (currentStep.value < steps.length - 1) {
        currentStep.value++
    }
}

const previousStep = () => {
    if (currentStep.value > 0) {
        currentStep.value--
    }
}

const createStudyPlan = () => {
    isCreating.value = true

    // Calculate target_completion_date
    const startDate = new Date();
    const targetCompletionDate = new Date(startDate);
    targetCompletionDate.setDate(startDate.getDate() + (form.target_weeks * 7));
    const targetCompletionDateStr = targetCompletionDate.toISOString().split('T')[0];

    // Prepare the data in the format expected by the backend
    const formData = {
        target_weeks: form.target_weeks,
        daily_minutes: form.daily_minutes,
        study_days: form.study_days,
        learn_styles: form.learn_styles,
        target_type: form.target_type,
        target_completion_date: targetCompletionDateStr,
        starts_at: startDate.toISOString().split('T')[0]
    }

    router.post(route('learn.study-plan.store', { product: props.product.slug }), formData, {
        onFinish: () => {
            isCreating.value = false
        },
        onError: (errors) => {
            isCreating.value = false
        }
    })
}

const getProficiencyColor = (level) => {
    switch (level) {
        case 'Advanced': return 'text-green-600'
        case 'Intermediate': return 'text-blue-600'
        case 'Beginner': return 'text-yellow-600'
        default: return 'text-red-600'
    }
}

const getDifficultyLabel = (level) => {
    const labels = {
        1: 'Very Easy',
        2: 'Easy', 
        3: 'Balanced',
        4: 'Challenging',
        5: 'Very Challenging'
    }
    return labels[level] || 'Balanced'
}

const getLearnStyleLabel = (style) => {
    const option = learnStyleOptions.find(opt => opt.value === style)
    return option ? option.label : 'Mixed'
}
</script>

<style scoped>
/* Custom styles for range slider */
input[type="range"]::-webkit-slider-thumb {
    appearance: none;
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: #2563eb;
    cursor: pointer;
}

input[type="range"]::-moz-range-thumb {
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: #2563eb;
    cursor: pointer;
    border: none;
}
</style> 