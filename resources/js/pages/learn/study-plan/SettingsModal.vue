<template>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="border-b px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold">Study Plan Settings</h2>
                    <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Settings Form -->
            <form @submit.prevent="saveSettings" class="px-6 py-4 space-y-6">
                <!-- Study Goals -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-4">Study Goals</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Daily Goal (minutes)
                            </label>
                            <select v-model="form.daily_goal_minutes" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="15">15 minutes</option>
                                <option value="30">30 minutes</option>
                                <option value="45">45 minutes</option>
                                <option value="60">1 hour</option>
                                <option value="90">1.5 hours</option>
                                <option value="120">2 hours</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Weekly Sessions
                            </label>
                            <select v-model="form.weekly_goal_sessions" 
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="3">3 days per week</option>
                                <option value="4">4 days per week</option>
                                <option value="5">5 days per week</option>
                                <option value="6">6 days per week</option>
                                <option value="7">Every day</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Difficulty Preference -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-4">Learn preferences</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Difficulty Level
                            </label>
                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-600">Easy</span>
                                <input v-model.number="form.difficulty_preference" 
                                       type="range" min="1" max="5" 
                                       class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                <span class="text-sm text-gray-600">Hard</span>
                            </div>
                            <div class="text-center text-sm font-medium mt-2">
                                Level {{ form.difficulty_preference }}/5
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Target Completion Date
                            </label>
                            <input v-model="form.target_completion_date" 
                                   type="date" 
                                   :min="minDate"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Schedule Preferences -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-4">Schedule Preferences</h3>
                    <div class="space-y-3">
                        <div v-for="day in daysOfWeek" :key="day.value"
                             class="flex items-center justify-between p-3 border rounded-lg">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       v-model="form.schedule_preferences.availability[day.value].available"
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="ml-3 font-medium">{{ day.label }}</span>
                            </div>
                            <div v-if="form.schedule_preferences.availability[day.value].available" 
                                 class="flex space-x-1">
                                <label v-for="time in ['morning', 'afternoon', 'evening']" 
                                       :key="time"
                                       class="flex items-center text-xs">
                                    <input type="checkbox" 
                                           v-model="form.schedule_preferences.availability[day.value].preferred_times"
                                           :value="time"
                                           class="w-3 h-3 text-blue-600 border-gray-300 rounded">
                                    <span class="ml-1 capitalize">{{ time.substring(0, 3) }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Adaptive Settings -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-4">Adaptive study</h3>
                    <div class="space-y-4">
                        <label class="flex items-center">
                            <input v-model="form.adaptive_settings.auto_adapt" 
                                   type="checkbox" 
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">
                                Enable automatic plan adaptation based on performance
                            </span>
                        </label>

                        <label class="flex items-center">
                            <input v-model="form.adaptive_settings.difficulty_auto_adjust" 
                                   type="checkbox" 
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">
                                Automatically adjust difficulty level
                            </span>
                        </label>

                        <label class="flex items-center">
                            <input v-model="form.adaptive_settings.schedule_flexibility" 
                                   type="checkbox" 
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">
                                Allow flexible schedule adjustments
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Notification Preferences -->
                <div>
                    <h3 class="font-medium text-gray-900 mb-4">Notifications</h3>
                    <div class="space-y-4">
                        <label class="flex items-center">
                            <input v-model="form.schedule_preferences.daily_reminders" 
                                   type="checkbox" 
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">
                                Send daily study reminders
                            </span>
                        </label>

                        <label class="flex items-center">
                            <input v-model="form.schedule_preferences.adaptation_alerts" 
                                   type="checkbox" 
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">
                                Alert me when plan adaptations are available
                            </span>
                        </label>
                    </div>
                </div>
            </form>

            <!-- Footer Actions -->
            <div class="border-t px-6 py-4 bg-gray-50">
                <div class="flex justify-between">
                    <button @click="deactivatePlan" 
                            class="px-4 py-2 text-red-600 border border-red-600 rounded-lg hover:bg-red-50">
                        Deactivate Plan
                    </button>
                    <div class="flex space-x-3">
                        <button type="button" 
                                @click="$emit('close')" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button @click="saveSettings"
                                :disabled="isSubmitting"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
                            {{ isSubmitting ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    studyPlan: Object,
    product: Object
})

const emit = defineEmits(['close', 'updated'])

const isSubmitting = ref(false)

const form = reactive({
    daily_goal_minutes: props.studyPlan.daily_goal_minutes,
    weekly_goal_sessions: props.studyPlan.weekly_goal_sessions,
    target_completion_date: props.studyPlan.target_completion_date,
    difficulty_preference: props.studyPlan.current_difficulty_preference,
    schedule_preferences: {
        availability: {},
        daily_reminders: true,
        adaptation_alerts: true,
        ...props.studyPlan.schedule_preferences
    },
    adaptive_settings: {
        auto_adapt: true,
        difficulty_auto_adjust: true,
        schedule_flexibility: true,
        ...props.studyPlan.adaptive_settings
    }
})

const daysOfWeek = [
    { value: 'Monday', label: 'Monday' },
    { value: 'Tuesday', label: 'Tuesday' },
    { value: 'Wednesday', label: 'Wednesday' },
    { value: 'Thursday', label: 'Thursday' },
    { value: 'Friday', label: 'Friday' },
    { value: 'Saturday', label: 'Saturday' },
    { value: 'Sunday', label: 'Sunday' }
]

const minDate = computed(() => {
    return new Date().toISOString().split('T')[0]
})

const saveSettings = () => {
    isSubmitting.value = true
    
    router.put(route('learn.study-plan.update', { product: props.product.slug }), form, {
        preserveState: true,
        onSuccess: () => {
            isSubmitting.value = false
            emit('updated')
        },
        onError: () => {
            isSubmitting.value = false
        }
    })
}

const deactivatePlan = () => {
    if (confirm('Are you sure you want to deactivate this study plan? You can create a new one later.')) {
        router.delete(route('learn.study-plan.destroy', { product: props.product.slug }), {
            onSuccess: () => {
                emit('close')
                router.reload()
            }
        })
    }
}

// Initialize default availability if not set
onMounted(() => {
    if (!form.schedule_preferences.availability || Object.keys(form.schedule_preferences.availability).length === 0) {
        form.schedule_preferences.availability = {
            Monday: { available: true, preferred_times: ['morning', 'evening'] },
            Tuesday: { available: true, preferred_times: ['morning', 'evening'] },
            Wednesday: { available: true, preferred_times: ['morning', 'evening'] },
            Thursday: { available: true, preferred_times: ['morning', 'evening'] },
            Friday: { available: true, preferred_times: ['morning', 'evening'] },
            Saturday: { available: true, preferred_times: ['morning', 'afternoon'] },
            Sunday: { available: false, preferred_times: [] }
        }
    }
})
</script> 