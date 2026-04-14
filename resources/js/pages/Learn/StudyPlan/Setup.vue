<template>
    <Head :title="`Study Plan Setup - ${course.name}`" />
    
    <LearnLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Header -->
                        <div class="mb-8 text-center">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                Create Your Personalized Study Plan
                            </h1>
                            <p class="text-gray-600 dark:text-gray-400">
                                Let's build a study schedule that adapts to your pace and goals for {{ course.name }}
                            </p>
                        </div>

                        <!-- Progress Indicator -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-4">
                                <div v-for="(step, index) in steps" :key="index"
                                     class="flex items-center"
                                     :class="{ 'flex-1': index < steps.length - 1 }">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full border-2"
                                         :class="currentStep > index ? 'bg-blue-600 border-blue-600 text-white' : 
                                                currentStep === index ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 
                                                'border-gray-300 dark:border-gray-600 text-gray-300 dark:text-gray-600'">
                                        <span class="text-sm font-medium">{{ index + 1 }}</span>
                                    </div>
                                    <span class="ml-2 text-sm font-medium"
                                          :class="currentStep >= index ? 'text-gray-900 dark:text-gray-100' : 'text-gray-500 dark:text-gray-400'">
                                        {{ step }}
                                    </span>
                                    <div v-if="index < steps.length - 1" 
                                         class="flex-1 h-0.5 mx-4"
                                         :class="currentStep > index ? 'bg-blue-600' : 'bg-gray-300 dark:bg-gray-600'"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submitPlan">
                            <!-- Step 1: Timeline & Goals -->
                            <div v-show="currentStep === 0" class="space-y-6">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Timeline & Study Goals</h2>
                                
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Target Completion
                                            </label>
                                        <select v-model="form.target_weeks" 
                                                class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="4">4 weeks (Intensive)</option>
                                            <option value="8">8 weeks (Standard)</option>
                                            <option value="12">12 weeks (Comfortable)</option>
                                            <option value="16">16 weeks (Relaxed)</option>
                                            <option value="24">24 weeks (Very Flexible)</option>
                                        </select>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">How long do you want to take to complete this course?</p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Daily Study Time
                                        </label>
                                        <select v-model="form.daily_minutes" 
                                                class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="15">15 minutes</option>
                                            <option value="30">30 minutes</option>
                                            <option value="45">45 minutes</option>
                                            <option value="60">1 hour</option>
                                            <option value="90">1.5 hours</option>
                                            <option value="120">2 hours</option>
                                        </select>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">How much time can you dedicate daily?</p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Study Plan Type
                                        </label>
                                        <div class="flex gap-2">
                                            <button type="button"
                                                @click="form.target_type = 'flexible'"
                                                :class="form.target_type === 'flexible' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                                                class="px-4 py-2 rounded-md border-2 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                Flexible
                                            </button>
                                            <button type="button"
                                                @click="form.target_type = 'fixed'"
                                                :class="form.target_type === 'fixed' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                                                class="px-4 py-2 rounded-md border-2 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                Fixed
                                            </button>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Flexible: Adjusts as you go. Fixed: Strict deadline.</p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                            Starting Difficulty Level
                                        </label>
                                        <div class="px-4">
                                            <input type="range" 
                                                   v-model="form.difficulty_preference" 
                                                   min="1" 
                                                   max="5" 
                                                   step="1"
                                                   class="w-full h-2 bg-gray-200 dark:bg-gray-600 rounded-lg appearance-none cursor-pointer slider">
                                            <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
                                                <span>Easier</span>
                                                <span>Balanced</span>
                                                <span>Challenging</span>
                                            </div>
                                            <div class="text-center mt-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                                                Current Level: <span class="text-blue-600 dark:text-blue-400">{{ getDifficultyLabel(form.difficulty_preference) }}</span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">Adjust based on your current knowledge and comfort level</p>
                                    </div>
                                    </div>
                                </div>

                                <!-- Existing Progress Alert -->
                                <div v-if="hasExistingProgress" class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                    <div class="flex">
                                        <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                                Existing Progress Detected
                                            </h3>
                                            <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                                                We'll use your existing progress to customize your study plan and recommend the best path forward.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 2: Learn style & preferences -->
                            <div v-show="currentStep === 1" class="space-y-6">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Learn preferences</h2>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                        Learn style
                                    </label>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                        <label v-for="style in learnStyles" :key="style.value"
                                               class="relative">
                                            <input type="radio" 
                                                   v-model="form.learn_style" 
                                                   :value="style.value"
                                                   class="sr-only">
                                            <div class="border-2 rounded-lg p-4 cursor-pointer transition-all"
                                                 :class="form.learn_style === style.value 
                                                        ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' 
                                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'">
                                                <div class="text-center">
                                                    <div class="text-2xl mb-2">{{ style.icon }}</div>
                                                    <div class="font-medium text-sm dark:text-gray-100">{{ style.label }}</div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ style.description }}</div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                        Preferred Study Times
                                    </label>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                        <label v-for="time in studyTimes" :key="time.value"
                                               class="relative">
                                            <input type="checkbox" 
                                                   v-model="form.preferred_times" 
                                                   :value="time.value"
                                                   class="sr-only">
                                            <div class="border-2 rounded-lg p-3 cursor-pointer transition-all text-center"
                                                 :class="form.preferred_times.includes(time.value) 
                                                        ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' 
                                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'">
                                                <div class="font-medium text-sm dark:text-gray-100">{{ time.label }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ time.time }}</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Schedule & Availability -->
                            <div v-show="currentStep === 2" class="space-y-6">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Weekly Schedule</h2>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                        Select your available days
                                    </label>
                                    <div class="space-y-3">
                                        <div v-for="day in daysOfWeek" :key="day.value"
                                             class="flex items-center justify-between p-3 border border-gray-200 dark:border-gray-600 rounded-lg dark:bg-gray-700/50">
                                            <div class="flex items-center">
                                                <input type="checkbox" 
                                                       v-model="form.availability[day.value].available"
                                                       class="w-4 h-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500">
                                                <span class="ml-3 font-medium dark:text-gray-100">{{ day.label }}</span>
                                            </div>
                                            <div v-if="form.availability[day.value].available" 
                                                 class="flex space-x-2">
                                                <select v-model="form.availability[day.value].preferred_times" 
                                                        multiple
                                                        class="text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 rounded px-2 py-1">
                                                    <option value="morning">Morning</option>
                                                    <option value="afternoon">Afternoon</option>
                                                    <option value="evening">Evening</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="mt-8 flex justify-between">
                                <div>
                                    <button type="button" 
                                            @click="previousStep"
                                            v-show="currentStep > 0"
                                            class="px-6 py-3 text-base font-medium border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        Previous
                                    </button>
                                </div>
                                
                                <div>
                                    <button type="button" 
                                            @click="nextStep"
                                            v-show="currentStep < steps.length - 1"
                                            class="px-8 py-3 text-base font-medium bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        Next
                                    </button>
                                    
                                    <button type="submit" 
                                            v-show="currentStep === steps.length - 1"
                                            :disabled="isSubmitting"
                                            class="px-8 py-3 text-base font-medium bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-50">
                                        {{ isSubmitting ? 'Creating Plan...' : 'Create Study Plan' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import LearnLayout from '@/Layouts/LearnLayout.vue'
import { showError, showSuccess, showConfirm, showLoading } from '@/Utils/dialog-service'

const props = defineProps({
    product: Object,
    course: Object,
    hasExistingProgress: Boolean
})

const currentStep = ref(0)
const isSubmitting = ref(false)

const steps = ['Goals & Timeline', 'Learn style', 'Schedule']

const form = reactive({
    target_weeks: 8,
    daily_minutes: 30,
    weekly_frequency: 5,
    difficulty_preference: 3,
    learn_style: 'visual',
    target_type: 'flexible',
    preferred_times: ['morning'],
    availability: {
        Monday: { available: true, preferred_times: ['morning', 'evening'] },
        Tuesday: { available: true, preferred_times: ['morning', 'evening'] },
        Wednesday: { available: true, preferred_times: ['morning', 'evening'] },
        Thursday: { available: true, preferred_times: ['morning', 'evening'] },
        Friday: { available: true, preferred_times: ['morning', 'evening'] },
        Saturday: { available: true, preferred_times: ['morning', 'afternoon'] },
        Sunday: { available: false, preferred_times: [] }
    }
})

const learnStyles = [
    { value: 'visual', label: 'Visual', icon: '👁️', description: 'Charts, diagrams' },
    { value: 'auditory', label: 'Auditory', icon: '👂', description: 'Listening, discussion' },
    { value: 'reading', label: 'Reading/Writing', icon: '📖', description: 'Text, notes' },
    { value: 'kinesthetic', label: 'Hands-on', icon: '✋', description: 'Practice, interaction' }
]

const studyTimes = [
    { value: 'early_morning', label: 'Early Morning', time: '6-8 AM' },
    { value: 'morning', label: 'Morning', time: '8-12 PM' },
    { value: 'afternoon', label: 'Afternoon', time: '12-5 PM' },
    { value: 'evening', label: 'Evening', time: '5-8 PM' },
    { value: 'night', label: 'Night', time: '8-11 PM' },
    { value: 'late_night', label: 'Late Night', time: '11 PM+' }
]

const daysOfWeek = [
    { value: 'Monday', label: 'Monday' },
    { value: 'Tuesday', label: 'Tuesday' },
    { value: 'Wednesday', label: 'Wednesday' },
    { value: 'Thursday', label: 'Thursday' },
    { value: 'Friday', label: 'Friday' },
    { value: 'Saturday', label: 'Saturday' },
    { value: 'Sunday', label: 'Sunday' }
]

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

const submitPlan = () => {
    console.log('Starting study plan submission...')
    isSubmitting.value = true
    
    // Transform form data to match backend expectations
    const availableDays = Object.entries(form.availability)
        .filter(([day, data]) => data.available)
        .map(([day]) => day)
    
    console.log('Available days:', availableDays)
    
    const startDate = new Date().toISOString().split('T')[0];
    const targetCompletionDate = new Date();
    targetCompletionDate.setDate(targetCompletionDate.getDate() + (form.target_weeks * 7));
    const targetCompletionDateStr = targetCompletionDate.toISOString().split('T')[0];

    const transformedData = {
        name: `Study Plan ${props.course.code}`,
        target_weeks: parseInt(form.target_weeks),
        weekly_frequency: parseInt(form.weekly_frequency),
        daily_minutes: parseInt(form.daily_minutes),
        study_days: availableDays,
        preferred_time: form.preferred_times[0] || 'evening',
        learn_styles: [form.learn_style],
        primary_goal: `Complete ${props.course.name} certification`,
        target_type: form.target_type,
        starts_at: startDate, // Changed from start_date
        target_completion_date: targetCompletionDateStr
    }
    
    console.log('Transformed data:', transformedData)
    console.log('Product slug:', props.product.slug)
    
    // Try using the URL directly
    const storeUrl = `/learn/${props.product.slug}/study-plan`
    console.log('Posting to URL:', storeUrl)
    
    router.post(storeUrl, transformedData, {
        onSuccess: (page) => {
            console.log('Study plan created successfully!')
            showSuccess(
                'Study Plan Created',
                'Your personalized study plan has been created! Redirecting...'
            )
            setTimeout(() => {
                window.location.href = `/learn/${props.product.slug}/study-plan`
            }, 1500)
        },
        onError: (errors) => {
            console.error('Study plan creation errors:', errors)
            isSubmitting.value = false
            let errorMsg = 'Failed to create study plan. Please check the form and try again.'
            if (errors && errors.learn_styles) {
                errorMsg = errors.learn_styles[0]
            }
            showError('Error', errorMsg)
        }
    })
}
</script>

<style scoped>
/* Slider styling */
.slider {
    -webkit-appearance: none;
    appearance: none;
    background: transparent;
    cursor: pointer;
}

/* Slider track */
.slider::-webkit-slider-track {
    background: #e5e7eb;
    height: 8px;
    border-radius: 4px;
}

.slider::-moz-range-track {
    background: #e5e7eb;
    height: 8px;
    border-radius: 4px;
}

/* Dark mode slider track */
@media (prefers-color-scheme: dark) {
    .slider::-webkit-slider-track {
        background: #4b5563;
    }
    
    .slider::-moz-range-track {
        background: #4b5563;
    }
}

/* Active track styling */
.slider::-webkit-slider-runnable-track {
    background: #e5e7eb;
    height: 8px;
    border-radius: 4px;
}

.slider::-moz-range-progress {
    background: #3b82f6;
    height: 8px;
    border-radius: 4px;
}

/* Dark mode active track */
@media (prefers-color-scheme: dark) {
    .slider::-webkit-slider-runnable-track {
        background: #4b5563;
    }
}

/* Slider thumb */
.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    background: #3b82f6;
    height: 20px;
    width: 20px;
    border-radius: 50%;
    margin-top: -6px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    transition: all 0.15s ease-in-out;
}

.slider::-moz-range-thumb {
    border: none;
    background: #3b82f6;
    height: 20px;
    width: 20px;
    border-radius: 50%;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    transition: all 0.15s ease-in-out;
}

/* Hover state */
.slider::-webkit-slider-thumb:hover {
    background: #2563eb;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.slider::-moz-range-thumb:hover {
    background: #2563eb;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Focus state */
.slider:focus {
    outline: none;
}

.slider:focus::-webkit-slider-thumb {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
}

.slider:focus::-moz-range-thumb {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
}
</style> 