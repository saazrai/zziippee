<template>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="border-b px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold">{{ formatSessionType(session.type) }}</h2>
                        <p class="text-gray-600">{{ session.content_focus }}</p>
                    </div>
                    <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Timer Section -->
            <div class="px-6 py-4 bg-gray-50">
                <div class="text-center">
                    <div class="text-4xl font-bold text-gray-900 mb-2">
                        {{ formatTime(currentTime) }}
                    </div>
                    <div class="text-sm text-gray-600 mb-4">
                        Goal: {{ session.duration_minutes }} minutes | Level {{ session.difficulty_level }}/5
                    </div>
                    <div class="flex justify-center space-x-3">
                        <button v-if="!isActive && !isCompleted"
                                @click="startSession"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            ▶️ Start Session
                        </button>
                        <button v-if="isActive"
                                @click="pauseSession"
                                class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                            ⏸️ Pause
                        </button>
                        <button v-if="isActive"
                                @click="completeSession"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            ✅ Complete
                        </button>
                        <button v-if="isPaused"
                                @click="resumeSession"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            ▶️ Resume
                        </button>
                    </div>
                </div>
            </div>

            <!-- Progress Tracking -->
            <div class="px-6 py-4">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <!-- Questions Tracking -->
                    <div class="border rounded-lg p-4">
                        <h3 class="font-medium mb-3">Questions Progress</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Attempted:</span>
                                <div class="flex items-center space-x-2">
                                    <button @click="decrementQuestions('attempted')" 
                                            class="w-6 h-6 bg-gray-200 rounded text-sm hover:bg-gray-300">-</button>
                                    <span class="font-medium w-8 text-center">{{ sessionData.questions_attempted }}</span>
                                    <button @click="incrementQuestions('attempted')" 
                                            class="w-6 h-6 bg-gray-200 rounded text-sm hover:bg-gray-300">+</button>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Correct:</span>
                                <div class="flex items-center space-x-2">
                                    <button @click="decrementQuestions('correct')" 
                                            class="w-6 h-6 bg-gray-200 rounded text-sm hover:bg-gray-300">-</button>
                                    <span class="font-medium w-8 text-center">{{ sessionData.questions_correct }}</span>
                                    <button @click="incrementQuestions('correct')" 
                                            class="w-6 h-6 bg-gray-200 rounded text-sm hover:bg-gray-300">+</button>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="text-sm text-gray-600">Accuracy: 
                                    <span class="font-medium text-blue-600">{{ accuracy }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Rating -->
                    <div class="border rounded-lg p-4">
                        <h3 class="font-medium mb-3">Session Rating</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Performance (0-100)</label>
                                <input v-model.number="sessionData.performance_score"
                                       type="range" min="0" max="100" 
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                <div class="text-center text-sm font-medium mt-1">{{ sessionData.performance_score }}%</div>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Engagement (1-10)</label>
                                <input v-model.number="sessionData.engagement_score"
                                       type="range" min="1" max="10" 
                                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                <div class="text-center text-sm font-medium mt-1">{{ sessionData.engagement_score }}/10</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Topics Covered -->
                <div class="mb-6">
                    <h3 class="font-medium mb-3">Topics Covered</h3>
                    <div class="flex flex-wrap gap-2">
                        <div v-for="(topic, index) in sessionData.topics_covered" 
                             :key="index"
                             class="flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                            {{ topic }}
                            <button @click="removeTopic(index)" 
                                    class="ml-2 text-blue-600 hover:text-blue-800">×</button>
                        </div>
                        <div class="flex items-center">
                            <input v-model="newTopic" 
                                   @keyup.enter="addTopic"
                                   placeholder="Add topic..."
                                   class="px-3 py-1 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button @click="addTopic" 
                                    class="ml-2 px-3 py-1 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700">
                                Add
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Session Notes -->
                <div class="mb-6">
                    <h3 class="font-medium mb-3">Session Notes</h3>
                    <textarea v-model="sessionData.session_notes"
                              placeholder="How did the session go? Any insights or challenges?"
                              rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </textarea>
                </div>

                <!-- Goal Achievement -->
                <div class="mb-6">
                    <label class="flex items-center">
                        <input v-model="sessionData.met_session_goal" 
                               type="checkbox" 
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">I achieved my session goals</span>
                    </label>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="border-t px-6 py-4 bg-gray-50">
                <div class="flex justify-between">
                    <button @click="saveAndClose" 
                            v-if="isCompleted"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Save & Continue
                    </button>
                    <div class="flex space-x-3">
                        <button @click="$emit('close')" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button v-if="!isCompleted" 
                                @click="completeSession"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Complete Session
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue'

const props = defineProps({
    session: Object,
    product: Object
})

const emit = defineEmits(['complete', 'close'])

// Timer state
const startTime = ref(null)
const currentTime = ref(0)
const isActive = ref(false)
const isPaused = ref(false)
const isCompleted = ref(false)
const timer = ref(null)

// Form data
const sessionData = reactive({
    type: props.session.type,
    planned_duration: props.session.duration_minutes,
    actual_duration: 0,
    content_focus: props.session.content_focus,
    difficulty_level: props.session.difficulty_level,
    questions_attempted: 0,
    questions_correct: 0,
    topics_covered: [],
    performance_score: 70,
    engagement_score: 7,
    met_session_goal: false,
    session_notes: '',
    started_at: props.session.started_at
})

const newTopic = ref('')

// Computed values
const accuracy = computed(() => {
    if (sessionData.questions_attempted === 0) return 0
    return Math.round((sessionData.questions_correct / sessionData.questions_attempted) * 100)
})

// Timer functions
const startSession = () => {
    startTime.value = Date.now()
    isActive.value = true
    isPaused.value = false
    startTimer()
}

const pauseSession = () => {
    isActive.value = false
    isPaused.value = true
    stopTimer()
}

const resumeSession = () => {
    startTime.value = Date.now() - (currentTime.value * 1000)
    isActive.value = true
    isPaused.value = false
    startTimer()
}

const completeSession = () => {
    isActive.value = false
    isPaused.value = false
    isCompleted.value = true
    stopTimer()
    sessionData.actual_duration = Math.round(currentTime.value / 60) // Convert to minutes
}

const startTimer = () => {
    timer.value = setInterval(() => {
        currentTime.value = Math.floor((Date.now() - startTime.value) / 1000)
    }, 1000)
}

const stopTimer = () => {
    if (timer.value) {
        clearInterval(timer.value)
        timer.value = null
    }
}

// Question tracking
const incrementQuestions = (type) => {
    if (type === 'attempted') {
        sessionData.questions_attempted++
    } else if (type === 'correct' && sessionData.questions_correct < sessionData.questions_attempted) {
        sessionData.questions_correct++
    }
}

const decrementQuestions = (type) => {
    if (type === 'attempted' && sessionData.questions_attempted > 0) {
        sessionData.questions_attempted--
        // Adjust correct answers if necessary
        if (sessionData.questions_correct > sessionData.questions_attempted) {
            sessionData.questions_correct = sessionData.questions_attempted
        }
    } else if (type === 'correct' && sessionData.questions_correct > 0) {
        sessionData.questions_correct--
    }
}

// Topic management
const addTopic = () => {
    if (newTopic.value.trim()) {
        sessionData.topics_covered.push(newTopic.value.trim())
        newTopic.value = ''
    }
}

const removeTopic = (index) => {
    sessionData.topics_covered.splice(index, 1)
}

// Utility functions
const formatTime = (seconds) => {
    const mins = Math.floor(seconds / 60)
    const secs = seconds % 60
    return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
}

const formatSessionType = (type) => {
    const types = {
        practice: 'Practice Session',
        review: 'Review Session',
        exam_prep: 'Exam Preparation',
        diagnostic: 'Diagnostic Test'
    }
    return types[type] || type
}

const saveAndClose = () => {
    emit('complete', sessionData)
}

// Lifecycle
onMounted(() => {
    // Auto-start if session has a started_at time
    if (props.session.started_at) {
        const elapsed = Math.floor((Date.now() - new Date(props.session.started_at).getTime()) / 1000)
        if (elapsed < 7200) { // Less than 2 hours ago
            currentTime.value = elapsed
            startTime.value = Date.now() - (elapsed * 1000)
            isActive.value = true
            startTimer()
        }
    }
})

onUnmounted(() => {
    stopTimer()
})
</script> 