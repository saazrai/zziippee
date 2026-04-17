<template>
  <div v-if="showMessage" class="fixed bottom-4 right-4 z-50">
    <div class="bg-blue-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3">
      <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <div>
        <p class="font-medium">Generating Knowledge Check Questions</p>
        <p class="text-sm text-blue-100">This may take 15-30 seconds...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { usePage } from '@inertiajs/vue3'

const showMessage = ref(false)
const page = usePage()
let checkInterval = null

onMounted(() => {
  // Check if KC generation is in progress
  if (page.props.flash?.kcGenerationInProgress) {
    showMessage.value = true
    
    // Poll every 5 seconds to check if questions are ready
    checkInterval = setInterval(() => {
      checkIfQuestionsReady()
    }, 5000)
    
    // Auto-hide after 30 seconds
    setTimeout(() => {
      showMessage.value = false
      if (checkInterval) {
        clearInterval(checkInterval)
      }
    }, 30000)
  }
})

onUnmounted(() => {
  if (checkInterval) {
    clearInterval(checkInterval)
  }
})

const checkIfQuestionsReady = async () => {
  try {
    // You could make an API call here to check if questions are ready
    // For now, we'll just let the user manually retry
    console.log('Checking if KC questions are ready...')
  } catch (error) {
    console.error('Error checking KC status:', error)
  }
}
</script>