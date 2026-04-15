<template>
  <div class="study-flow-mobile">
    <!-- Status Bar (iOS style) -->
    <div class="status-bar" v-if="isMobile">
      <div class="time">{{ currentTime }}</div>
      <div class="indicators">
        <span class="signal">•••••</span>
        <span class="wifi">📶</span>
        <span class="battery">🔋</span>
      </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content" :class="{ 'has-notch': hasNotch }">
      <!-- Splash Screen -->
      <transition name="splash">
        <div v-if="showSplash" class="splash-screen">
          <div class="splash-content">
            <div class="app-icon">🛡️</div>
            <h1>CISSP Study</h1>
            <div class="loading-dots">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </transition>

      <!-- Welcome Screen -->
      <transition name="page">
        <div v-if="!showSplash && currentScreen === 'welcome'" class="welcome-screen">
          <div class="welcome-header">
            <h1>Welcome back!</h1>
            <p>Ready to continue your journey?</p>
          </div>

          <div class="progress-card" @click="continueStudying">
            <div class="progress-visual">
              <svg viewBox="0 0 100 100" class="progress-ring">
                <circle cx="50" cy="50" r="45" fill="none" stroke="#e5e7eb" stroke-width="6" />
                <circle 
                  cx="50" cy="50" r="45" 
                  fill="none" 
                  :stroke="progressColor" 
                  stroke-width="6"
                  stroke-linecap="round"
                  :stroke-dasharray="`${overallProgress * 2.827} 282.7`"
                  transform="rotate(-90 50 50)"
                />
              </svg>
              <div class="progress-percent">{{ Math.round(overallProgress) }}%</div>
            </div>
            <div class="progress-info">
              <h3>Overall Progress</h3>
              <p>{{ completedTopics }} of {{ totalTopics }} topics completed</p>
              <button class="continue-btn">
                Continue to learn
                <span class="arrow">→</span>
              </button>
            </div>
          </div>

          <div class="quick-actions">
            <button class="action-card" @click="startQuickQuiz">
              <span class="icon">⚡</span>
              <span class="label">Quick Quiz</span>
              <span class="time">5 min</span>
            </button>
            <button class="action-card" @click="reviewBookmarks">
              <span class="icon">🔖</span>
              <span class="label">Bookmarks</span>
              <span class="count">{{ bookmarkCount }}</span>
            </button>
            <button class="action-card" @click="showAchievements">
              <span class="icon">🏆</span>
              <span class="label">Achievements</span>
              <span class="new" v-if="newAchievements">{{ newAchievements }}</span>
            </button>
          </div>

          <div class="study-streak">
            <div class="streak-icon">🔥</div>
            <div class="streak-info">
              <strong>{{ studyStreak }} day streak!</strong>
              <p>Study today to keep it going</p>
            </div>
          </div>
        </div>
      </transition>

      <!-- Study Screen -->
      <transition name="page">
        <div v-if="currentScreen === 'study'" class="study-screen">
          <!-- Compact Header -->
          <header class="study-header">
            <button class="back-btn" @click="handleBack">
              <svg width="24" height="24" viewBox="0 0 24 24">
                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
              </svg>
            </button>
            <div class="header-info">
              <p class="topic-label">{{ currentTopicPath }}</p>
              <div class="reading-progress">
                <div class="progress-bar">
                  <div class="progress-fill" :style="{ width: readingProgress + '%' }"></div>
                </div>
                <span class="progress-text">{{ readingProgress }}%</span>
              </div>
            </div>
            <button class="menu-btn" @click="toggleMenu">
              <svg width="24" height="24" viewBox="0 0 24 24">
                <circle cx="12" cy="5" r="1" fill="currentColor" />
                <circle cx="12" cy="12" r="1" fill="currentColor" />
                <circle cx="12" cy="19" r="1" fill="currentColor" />
              </svg>
            </button>
          </header>

          <!-- Content Viewer -->
          <div 
            class="content-viewer" 
            ref="contentViewer"
            @scroll="handleContentScroll"
            @touchstart="handleTouchStart"
            @touchmove="handleTouchMove"
            @touchend="handleTouchEnd"
          >
            <div class="content-container">
              <transition-group name="content-slide">
                <div 
                  v-for="(block, index) in currentBlocks" 
                  :key="block.id"
                  class="content-card"
                  :class="{ 
                    'is-current': index === currentBlockIndex,
                    'is-previous': index < currentBlockIndex,
                    'is-next': index > currentBlockIndex
                  }"
                >
                  <!-- Text Content -->
                  <div v-if="block.type === 'text'" class="text-content">
                    <h2 v-if="block.title">{{ block.title }}</h2>
                    <div v-html="renderContent(block.content.markdown)" class="markdown-content"></div>
                  </div>

                  <!-- Interactive Quiz Card -->
                  <div v-else-if="block.type === 'quiz'" class="quiz-card">
                    <div class="quiz-intro">
                      <div class="quiz-badge">
                        <span class="icon">🎯</span>
                        <span class="type">Quiz Time!</span>
                      </div>
                      <h3>{{ block.title }}</h3>
                      <p>{{ block.content.questions.length }} questions • {{ estimatedQuizTime }} min</p>
                    </div>
                    <button class="start-quiz-btn" @click="startQuiz(block)">
                      Start Quiz
                    </button>
                  </div>

                  <!-- Case Study Card -->
                  <div v-else-if="block.type === 'case_study'" class="case-study-card">
                    <div class="case-header">
                      <span class="badge">Case Study</span>
                      <button class="bookmark-btn" @click="toggleBookmark(block)">
                        {{ isBookmarked(block) ? '🔖' : '📌' }}
                      </button>
                    </div>
                    <h3>{{ block.title }}</h3>
                    <div v-html="renderContent(block.content.markdown)" class="case-content"></div>
                  </div>
                </div>
              </transition-group>
            </div>

            <!-- Swipe Indicators -->
            <div class="swipe-indicators" v-if="currentBlocks.length > 1">
              <span 
                v-for="(block, index) in currentBlocks" 
                :key="index"
                class="indicator"
                :class="{ active: index === currentBlockIndex }"
                @click="goToBlock(index)"
              ></span>
            </div>
          </div>

          <!-- Smart Action Bar -->
          <div class="action-bar">
            <button 
              class="action-btn" 
              @click="previousBlock"
              :disabled="currentBlockIndex === 0"
            >
              <span class="icon">←</span>
              <span class="label">Previous</span>
            </button>
            
            <div class="action-center">
              <button class="bookmark-action" @click="bookmarkCurrent">
                {{ isCurrentBookmarked ? '🔖' : '📌' }}
              </button>
              <button class="notes-action" @click="showNotes">
                📝
              </button>
            </div>

            <button 
              class="action-btn primary" 
              @click="nextBlock"
              :disabled="currentBlockIndex === currentBlocks.length - 1"
            >
              <span class="label">Next</span>
              <span class="icon">→</span>
            </button>
          </div>
        </div>
      </transition>

      <!-- Interactive Quiz View -->
      <transition name="modal">
        <div v-if="currentScreen === 'quiz'" class="quiz-view">
          <header class="quiz-header">
            <button class="close-btn" @click="exitQuiz">✕</button>
            <div class="quiz-info">
              <h2>Quiz</h2>
              <p>Question {{ currentQuestionIndex + 1 }} of {{ totalQuestions }}</p>
            </div>
            <div class="timer" v-if="showTimer">
              {{ formatTime(remainingTime) }}
            </div>
          </header>

          <div class="quiz-body">
            <div class="question-card">
              <p class="question">{{ currentQuestion.content }}</p>
              
              <div class="answer-options">
                <button
                  v-for="(option, index) in currentQuestion.options"
                  :key="index"
                  class="answer-option"
                  :class="{
                    selected: selectedAnswer === index,
                    correct: showFeedback && currentQuestion.correct_options.includes(option),
                    incorrect: showFeedback && selectedAnswer === index && !currentQuestion.correct_options.includes(option)
                  }"
                  @click="selectAnswer(index)"
                  :disabled="showFeedback"
                >
                  <span class="option-letter">{{ String.fromCharCode(65 + index) }}</span>
                  <span class="option-text">{{ option }}</span>
                  <span class="feedback-icon" v-if="showFeedback">
                    {{ currentQuestion.correct_options.includes(option) ? '✓' : '✗' }}
                  </span>
                </button>
              </div>

              <transition name="slide-up">
                <div v-if="showFeedback" class="feedback-card">
                  <div class="feedback-header" :class="isAnswerCorrect ? 'correct' : 'incorrect'">
                    {{ isAnswerCorrect ? '🎉 Correct!' : '💡 Not quite right' }}
                  </div>
                  <p class="feedback-text">{{ currentQuestion.justifications[selectedAnswer] }}</p>
                </div>
              </transition>
            </div>
          </div>

          <div class="quiz-footer">
            <button 
              v-if="!showFeedback" 
              class="submit-btn"
              :disabled="selectedAnswer === null"
              @click="submitAnswer"
            >
              Submit Answer
            </button>
            <button 
              v-else 
              class="continue-btn"
              @click="nextQuestion"
            >
              {{ isLastQuestion ? 'See Results' : 'Next Question' }}
            </button>
          </div>
        </div>
      </transition>

      <!-- Menu Overlay -->
      <transition name="menu">
        <div v-if="showMenuOverlay" class="menu-overlay" @click.self="toggleMenu">
          <div class="menu-panel">
            <div class="menu-header">
              <h3>Study Options</h3>
              <button class="close-btn" @click="toggleMenu">✕</button>
            </div>
            
            <div class="menu-options">
              <button class="menu-item" @click="adjustTextSize">
                <span class="icon">🔤</span>
                <span class="label">Text Size</span>
                <span class="value">{{ textSizes[currentTextSize] }}</span>
              </button>
              
              <button class="menu-item" @click="toggleTheme">
                <span class="icon">{{ isDarkMode ? '🌙' : '☀️' }}</span>
                <span class="label">Theme</span>
                <span class="value">{{ isDarkMode ? 'Dark' : 'Light' }}</span>
              </button>
              
              <button class="menu-item" @click="toggleReadingMode">
                <span class="icon">📖</span>
                <span class="label">Focus Mode</span>
                <span class="value">{{ focusMode ? 'On' : 'Off' }}</span>
              </button>
              
              <button class="menu-item" @click="showProgress">
                <span class="icon">📊</span>
                <span class="label">Progress</span>
                <span class="value">{{ readingProgress }}%</span>
              </button>
            </div>
          </div>
        </div>
      </transition>
    </div>

    <!-- Bottom Safe Area -->
    <div class="bottom-safe-area" v-if="hasBottomSafeArea"></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue'
import { router } from '@inertiajs/vue3'
import { marked } from 'marked'
import DOMPurify from 'dompurify'
import studyData from '@/data/study.json'

// System
const isMobile = ref(true)
const hasNotch = ref(false)
const hasBottomSafeArea = ref(false)
const currentTime = ref('')

// UI State
const showSplash = ref(true)
const currentScreen = ref('welcome') // welcome, study, quiz
const showMenuOverlay = ref(false)
const isDarkMode = ref(false)
const focusMode = ref(false)
const currentTextSize = ref(1) // 0: small, 1: medium, 2: large
const textSizes = ['Small', 'Medium', 'Large']

// Study State
const currentDomain = ref(null)
const currentLesson = ref(null)
const currentTopic = ref(null)
const currentBlocks = ref([])
const currentBlockIndex = ref(0)
const readBlocks = ref(new Set())
const bookmarks = ref(new Set())

// Progress
const completedTopics = ref(12)
const totalTopics = ref(226)
const overallProgress = ref(15)
const readingProgress = ref(0)
const studyStreak = ref(7)
const bookmarkCount = ref(3)
const newAchievements = ref(2)

// Quiz State
const currentQuiz = ref(null)
const currentQuestionIndex = ref(0)
const totalQuestions = ref(0)
const selectedAnswer = ref(null)
const showFeedback = ref(false)
const showTimer = ref(false)
const remainingTime = ref(300) // 5 minutes
const quizResults = ref([])

// Touch handling
const touchStartX = ref(0)
const touchStartY = ref(0)
const swipeThreshold = 50

// Refs
const contentViewer = ref(null)

// Computed
const progressColor = computed(() => {
  if (overallProgress.value < 30) return '#ef4444'
  if (overallProgress.value < 70) return '#f59e0b'
  return '#22c55e'
})

const currentTopicPath = computed(() => {
  if (!currentTopic.value) return 'CISSP Study'
  return `D${currentDomain.value?.id || 1} → ${currentTopic.value.name.substring(0, 25)}...`
})

const isCurrentBookmarked = computed(() => {
  if (!currentBlocks.value[currentBlockIndex.value]) return false
  return bookmarks.value.has(currentBlocks.value[currentBlockIndex.value].id)
})

const currentQuestion = computed(() => {
  if (!currentQuiz.value) return null
  return currentQuiz.value.content.questions[currentQuestionIndex.value]
})

const isLastQuestion = computed(() => {
  return currentQuestionIndex.value >= totalQuestions.value - 1
})

const isAnswerCorrect = computed(() => {
  if (!currentQuestion.value || selectedAnswer.value === null) return false
  const selectedOption = currentQuestion.value.options[selectedAnswer.value]
  return currentQuestion.value.correct_options.includes(selectedOption)
})

const estimatedQuizTime = computed(() => {
  if (!currentQuiz.value) return 5
  return Math.ceil(currentQuiz.value.content.questions.length * 0.75)
})

// Methods
const detectDevice = () => {
  isMobile.value = window.innerWidth < 768
  hasNotch.value = window.navigator.userAgent.includes('iPhone') && window.screen.height >= 812
  hasBottomSafeArea.value = hasNotch.value
}

const updateTime = () => {
  const now = new Date()
  currentTime.value = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
}

const initializeApp = async () => {
  // Simulate loading
  await new Promise(resolve => setTimeout(resolve, 1500))
  showSplash.value = false
  
  // Load saved progress
  loadProgress()
  
  // Check for saved session
  const lastSession = localStorage.getItem('cissp_last_session')
  if (lastSession) {
    const session = JSON.parse(lastSession)
    if (Date.now() - session.timestamp < 3600000) { // 1 hour
      // Resume last session
      continueStudying()
    }
  }
}

const continueStudying = () => {
  currentScreen.value = 'study'
  loadLastTopic()
}

const loadLastTopic = () => {
  // Load last studied topic or first topic
  const lastTopicId = localStorage.getItem('cissp_last_topic') || 1
  
  // Find topic in study data
  let foundTopic = null
  let foundLesson = null
  let foundDomain = null
  
  studyData.domains.forEach(domain => {
    domain.lessons.forEach(lesson => {
      lesson.topics.forEach(topic => {
        if (topic.id === parseInt(lastTopicId)) {
          foundTopic = topic
          foundLesson = lesson
          foundDomain = domain
        }
      })
    })
  })
  
  if (foundTopic) {
    currentDomain.value = foundDomain
    currentLesson.value = foundLesson
    currentTopic.value = foundTopic
    loadTopicContent()
  } else {
    // Load first topic
    const firstDomain = studyData.domains[0]
    const firstLesson = firstDomain.lessons[0]
    const firstTopic = firstLesson.topics[0]
    
    currentDomain.value = firstDomain
    currentLesson.value = firstLesson
    currentTopic.value = firstTopic
    loadTopicContent()
  }
}

const loadTopicContent = () => {
  if (!currentTopic.value?.study_note?.blocks) {
    currentBlocks.value = []
    return
  }
  
  // Filter blocks by user level
  const userLevel = localStorage.getItem('cissp_user_level') || 'beginner'
  currentBlocks.value = currentTopic.value.study_note.blocks.filter(block => {
    if (!block.difficulty_levels) return true
    return block.difficulty_levels.includes(userLevel)
  })
  
  currentBlockIndex.value = 0
  updateReadingProgress()
}

const renderContent = (markdown) => {
  if (!markdown) return ''
  const html = marked(markdown)
  return DOMPurify.sanitize(html)
}

const handleContentScroll = (event) => {
  // Update reading progress based on scroll
  const scrollPercentage = (event.target.scrollTop / (event.target.scrollHeight - event.target.clientHeight)) * 100
  readingProgress.value = Math.round(scrollPercentage)
}

const handleTouchStart = (event) => {
  touchStartX.value = event.touches[0].clientX
  touchStartY.value = event.touches[0].clientY
}

const handleTouchMove = (event) => {
  // Prevent pull-to-refresh on iOS
  if (event.touches[0].clientY > touchStartY.value) {
    event.preventDefault()
  }
}

const handleTouchEnd = (event) => {
  const touchEndX = event.changedTouches[0].clientX
  const touchEndY = event.changedTouches[0].clientY
  
  const deltaX = touchEndX - touchStartX.value
  const deltaY = Math.abs(touchEndY - touchStartY.value)
  
  // Horizontal swipe detection
  if (Math.abs(deltaX) > swipeThreshold && deltaY < swipeThreshold) {
    if (deltaX > 0) {
      previousBlock()
    } else {
      nextBlock()
    }
  }
}

const nextBlock = () => {
  if (currentBlockIndex.value < currentBlocks.value.length - 1) {
    currentBlockIndex.value++
    scrollToTop()
    markBlockAsRead()
    updateReadingProgress()
  } else {
    // Topic complete
    completeCurrentTopic()
  }
}

const previousBlock = () => {
  if (currentBlockIndex.value > 0) {
    currentBlockIndex.value--
    scrollToTop()
    updateReadingProgress()
  }
}

const goToBlock = (index) => {
  currentBlockIndex.value = index
  scrollToTop()
  updateReadingProgress()
}

const scrollToTop = () => {
  nextTick(() => {
    if (contentViewer.value) {
      contentViewer.value.scrollTop = 0
    }
  })
}

const markBlockAsRead = () => {
  const currentBlock = currentBlocks.value[currentBlockIndex.value]
  if (currentBlock) {
    readBlocks.value.add(currentBlock.id)
    saveProgress()
  }
}

const updateReadingProgress = () => {
  if (currentBlocks.value.length === 0) {
    readingProgress.value = 0
    return
  }
  
  const readCount = currentBlocks.value.filter(block => readBlocks.value.has(block.id)).length
  readingProgress.value = Math.round((readCount / currentBlocks.value.length) * 100)
}

const completeCurrentTopic = () => {
  // Mark topic as complete
  const completedTopics = JSON.parse(localStorage.getItem('cissp_completed_topics') || '[]')
  if (!completedTopics.includes(currentTopic.value.id)) {
    completedTopics.push(currentTopic.value.id)
    localStorage.setItem('cissp_completed_topics', JSON.stringify(completedTopics))
  }
  
  // Show completion animation
  showCompletionAnimation()
  
  // Load next topic after delay
  setTimeout(() => {
    loadNextTopic()
  }, 2000)
}

const loadNextTopic = () => {
  // Find next topic
  const allTopics = []
  studyData.domains.forEach(domain => {
    domain.lessons.forEach(lesson => {
      lesson.topics.forEach(topic => {
        allTopics.push({ domain, lesson, topic })
      })
    })
  })
  
  const currentIndex = allTopics.findIndex(t => t.topic.id === currentTopic.value.id)
  if (currentIndex < allTopics.length - 1) {
    const next = allTopics[currentIndex + 1]
    currentDomain.value = next.domain
    currentLesson.value = next.lesson
    currentTopic.value = next.topic
    loadTopicContent()
  }
}

const showCompletionAnimation = () => {
  // TODO: Implement completion animation
  console.log('Topic completed!')
}

const startQuiz = (quizBlock) => {
  currentQuiz.value = quizBlock
  currentQuestionIndex.value = 0
  totalQuestions.value = quizBlock.content.questions.length
  selectedAnswer.value = null
  showFeedback.value = false
  quizResults.value = []
  currentScreen.value = 'quiz'
}

const selectAnswer = (index) => {
  if (!showFeedback.value) {
    selectedAnswer.value = index
  }
}

const submitAnswer = () => {
  showFeedback.value = true
  quizResults.value.push({
    questionIndex: currentQuestionIndex.value,
    selectedAnswer: selectedAnswer.value,
    isCorrect: isAnswerCorrect.value
  })
}

const nextQuestion = () => {
  if (isLastQuestion.value) {
    showQuizResults()
  } else {
    currentQuestionIndex.value++
    selectedAnswer.value = null
    showFeedback.value = false
  }
}

const showQuizResults = () => {
  const correctCount = quizResults.value.filter(r => r.isCorrect).length
  const score = Math.round((correctCount / totalQuestions.value) * 100)
  
  // Save quiz score
  const quizScores = JSON.parse(localStorage.getItem('cissp_quiz_scores') || '{}')
  if (!quizScores[currentQuiz.value.id]) {
    quizScores[currentQuiz.value.id] = []
  }
  quizScores[currentQuiz.value.id].push({
    score,
    date: new Date().toISOString()
  })
  localStorage.setItem('cissp_quiz_scores', JSON.stringify(quizScores))
  
  // Mark quiz block as complete
  markBlockAsRead()
  
  // Return to study screen
  exitQuiz()
  
  // Show score notification
  showScoreNotification(score)
}

const exitQuiz = () => {
  currentScreen.value = 'study'
  currentQuiz.value = null
}

const showScoreNotification = (score) => {
  // TODO: Implement score notification
  console.log(`Quiz score: ${score}%`)
}

const handleBack = () => {
  if (currentScreen.value === 'study') {
    currentScreen.value = 'welcome'
  } else {
    router.visit('/learn')
  }
}

const toggleMenu = () => {
  showMenuOverlay.value = !showMenuOverlay.value
}

const adjustTextSize = () => {
  currentTextSize.value = (currentTextSize.value + 1) % textSizes.length
  document.documentElement.style.fontSize = ['14px', '16px', '18px'][currentTextSize.value]
}

const toggleTheme = () => {
  isDarkMode.value = !isDarkMode.value
  document.documentElement.classList.toggle('dark', isDarkMode.value)
  localStorage.setItem('cissp_dark_mode', isDarkMode.value)
}

const toggleReadingMode = () => {
  focusMode.value = !focusMode.value
}

const showProgress = () => {
  // TODO: Show detailed progress view
  toggleMenu()
}

const toggleBookmark = (block) => {
  if (bookmarks.value.has(block.id)) {
    bookmarks.value.delete(block.id)
  } else {
    bookmarks.value.add(block.id)
  }
  saveBookmarks()
}

const bookmarkCurrent = () => {
  const currentBlock = currentBlocks.value[currentBlockIndex.value]
  if (currentBlock) {
    toggleBookmark(currentBlock)
  }
}

const isBookmarked = (block) => {
  return bookmarks.value.has(block.id)
}

const showNotes = () => {
  // TODO: Implement notes feature
  console.log('Show notes')
}

const startQuickQuiz = () => {
  // TODO: Implement quick quiz
  console.log('Start quick quiz')
}

const reviewBookmarks = () => {
  // TODO: Implement bookmarks review
  console.log('Review bookmarks')
}

const showAchievements = () => {
  // TODO: Implement achievements
  console.log('Show achievements')
}

const formatTime = (seconds) => {
  const mins = Math.floor(seconds / 60)
  const secs = seconds % 60
  return `${mins}:${secs.toString().padStart(2, '0')}`
}

const saveProgress = () => {
  const progress = {
    currentTopicId: currentTopic.value?.id,
    currentBlockIndex: currentBlockIndex.value,
    readBlocks: Array.from(readBlocks.value),
    timestamp: Date.now()
  }
  localStorage.setItem('cissp_progress', JSON.stringify(progress))
  localStorage.setItem('cissp_last_topic', currentTopic.value?.id)
  localStorage.setItem('cissp_last_session', JSON.stringify({
    topicId: currentTopic.value?.id,
    timestamp: Date.now()
  }))
}

const loadProgress = () => {
  const saved = localStorage.getItem('cissp_progress')
  if (saved) {
    const progress = JSON.parse(saved)
    readBlocks.value = new Set(progress.readBlocks || [])
  }
  
  const savedBookmarks = localStorage.getItem('cissp_bookmarks')
  if (savedBookmarks) {
    bookmarks.value = new Set(JSON.parse(savedBookmarks))
    bookmarkCount.value = bookmarks.value.size
  }
  
  const darkMode = localStorage.getItem('cissp_dark_mode')
  if (darkMode !== null) {
    isDarkMode.value = darkMode === 'true'
    document.documentElement.classList.toggle('dark', isDarkMode.value)
  }
}

const saveBookmarks = () => {
  localStorage.setItem('cissp_bookmarks', JSON.stringify(Array.from(bookmarks.value)))
  bookmarkCount.value = bookmarks.value.size
}

// Lifecycle
onMounted(() => {
  detectDevice()
  updateTime()
  setInterval(updateTime, 1000)
  initializeApp()
  
  // Prevent zoom on iOS
  document.addEventListener('gesturestart', e => e.preventDefault())
  document.addEventListener('dblclick', e => e.preventDefault())
  
  // Handle safe areas
  const viewport = document.querySelector('meta[name="viewport"]')
  if (viewport) {
    viewport.content = 'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover'
  }
})

onUnmounted(() => {
  saveProgress()
})

// Watch for changes
watch([currentBlockIndex, readBlocks], () => {
  saveProgress()
}, { deep: true })
</script>

<style lang="scss" scoped>
// Mobile-first design system
:root {
  // Colors
  --primary: #007AFF;
  --success: #34C759;
  --warning: #FF9500;
  --danger: #FF3B30;
  --background: #FFFFFF;
  --surface: #F2F2F7;
  --surface-2: #E5E5EA;
  --text-primary: #000000;
  --text-secondary: #3C3C43;
  --text-tertiary: #C7C7CC;
  --border: #C6C6C8;
  
  // Spacing
  --space-xs: 4px;
  --space-sm: 8px;
  --space-md: 16px;
  --space-lg: 24px;
  --space-xl: 32px;
  
  // Radius
  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-xl: 24px;
  
  // Shadows
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.15);
  --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.2);
}

// Dark mode
:root.dark {
  --background: #000000;
  --surface: #1C1C1E;
  --surface-2: #2C2C2E;
  --text-primary: #FFFFFF;
  --text-secondary: #EBEBF5;
  --text-tertiary: #48484A;
  --border: #38383A;
}

// Base styles
* {
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}

.study-flow-mobile {
  width: 100%;
  height: 100vh;
  overflow: hidden;
  background: var(--background);
  color: var(--text-primary);
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', sans-serif;
  position: relative;
  user-select: none;
  -webkit-user-select: none;
}

// Status Bar
.status-bar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 44px;
  background: var(--background);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 var(--space-md);
  font-size: 14px;
  font-weight: 600;
  z-index: 1000;
  
  .time {
    flex: 1;
  }
  
  .indicators {
    display: flex;
    gap: var(--space-xs);
    
    span {
      font-size: 12px;
    }
  }
}

// Main Content
.main-content {
  height: 100%;
  padding-top: env(safe-area-inset-top);
  
  &.has-notch {
    padding-top: 44px;
  }
}

// Animations
@keyframes splash-fade {
  0% { opacity: 0; transform: scale(0.9); }
  50% { opacity: 1; transform: scale(1.05); }
  100% { opacity: 1; transform: scale(1); }
}

@keyframes loading-dots {
  0%, 20% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.2); opacity: 0.5; }
  100% { transform: scale(1); opacity: 1; }
}

// Splash Screen
.splash-screen {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--primary);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2000;
  
  .splash-content {
    text-align: center;
    animation: splash-fade 0.6s ease-out;
    
    .app-icon {
      font-size: 80px;
      margin-bottom: var(--space-lg);
    }
    
    h1 {
      color: white;
      font-size: 32px;
      font-weight: 700;
      margin: 0 0 var(--space-xl);
    }
    
    .loading-dots {
      display: flex;
      gap: var(--space-sm);
      justify-content: center;
      
      span {
        width: 10px;
        height: 10px;
        background: white;
        border-radius: 50%;
        animation: loading-dots 1.4s infinite;
        
        &:nth-child(2) { animation-delay: 0.2s; }
        &:nth-child(3) { animation-delay: 0.4s; }
      }
    }
  }
}

// Welcome Screen
.welcome-screen {
  height: 100%;
  padding: var(--space-lg);
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
  
  .welcome-header {
    margin-bottom: var(--space-xl);
    
    h1 {
      font-size: 34px;
      font-weight: 700;
      margin: 0 0 var(--space-sm);
    }
    
    p {
      color: var(--text-secondary);
      font-size: 17px;
    }
  }
  
  .progress-card {
    background: var(--surface);
    border-radius: var(--radius-xl);
    padding: var(--space-lg);
    margin-bottom: var(--space-lg);
    display: flex;
    gap: var(--space-lg);
    align-items: center;
    cursor: pointer;
    transition: transform 0.2s ease;
    
    &:active {
      transform: scale(0.98);
    }
    
    .progress-visual {
      position: relative;
      width: 100px;
      height: 100px;
      flex-shrink: 0;
      
      .progress-ring {
        width: 100%;
        height: 100%;
      }
      
      .progress-percent {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 24px;
        font-weight: 700;
      }
    }
    
    .progress-info {
      flex: 1;
      
      h3 {
        font-size: 20px;
        font-weight: 600;
        margin: 0 0 var(--space-xs);
      }
      
      p {
        color: var(--text-secondary);
        margin: 0 0 var(--space-md);
      }
      
      .continue-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: var(--space-sm) var(--space-md);
        border-radius: var(--radius-md);
        font-size: 15px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: var(--space-xs);
        
        .arrow {
          transition: transform 0.2s ease;
        }
        
        &:hover .arrow {
          transform: translateX(2px);
        }
      }
    }
  }
  
  .quick-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--space-sm);
    margin-bottom: var(--space-lg);
    
    .action-card {
      background: var(--surface);
      border: none;
      border-radius: var(--radius-lg);
      padding: var(--space-md);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: var(--space-xs);
      cursor: pointer;
      transition: transform 0.2s ease;
      
      &:active {
        transform: scale(0.95);
      }
      
      .icon {
        font-size: 28px;
      }
      
      .label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
      }
      
      .time, .count {
        font-size: 11px;
        color: var(--text-secondary);
      }
      
      .new {
        background: var(--danger);
        color: white;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 10px;
      }
    }
  }
  
  .study-streak {
    background: linear-gradient(135deg, #FF9500, #FF6B35);
    color: white;
    border-radius: var(--radius-lg);
    padding: var(--space-md);
    display: flex;
    align-items: center;
    gap: var(--space-md);
    
    .streak-icon {
      font-size: 32px;
    }
    
    .streak-info {
      strong {
        display: block;
        font-size: 18px;
        margin-bottom: 2px;
      }
      
      p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
      }
    }
  }
}

// Study Screen
.study-screen {
  height: 100%;
  display: flex;
  flex-direction: column;
  
  .study-header {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
    padding: var(--space-sm) var(--space-md);
    background: var(--background);
    border-bottom: 1px solid var(--border);
    
    .back-btn, .menu-btn {
      width: 44px;
      height: 44px;
      border: none;
      background: none;
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border-radius: var(--radius-sm);
      flex-shrink: 0;
      
      &:active {
        background: var(--surface);
      }
    }
    
    .header-info {
      flex: 1;
      min-width: 0;
      
      .topic-label {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0 0 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      
      .reading-progress {
        display: flex;
        align-items: center;
        gap: var(--space-sm);
        
        .progress-bar {
          flex: 1;
          height: 4px;
          background: var(--surface-2);
          border-radius: 2px;
          overflow: hidden;
          
          .progress-fill {
            height: 100%;
            background: var(--success);
            transition: width 0.3s ease;
          }
        }
        
        .progress-text {
          font-size: 11px;
          color: var(--text-secondary);
          font-weight: 600;
        }
      }
    }
  }
  
  .content-viewer {
    flex: 1;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    scroll-snap-type: y mandatory;
    
    .content-container {
      padding: var(--space-md);
    }
    
    .content-card {
      background: var(--surface);
      border-radius: var(--radius-xl);
      padding: var(--space-lg);
      margin-bottom: var(--space-md);
      min-height: 400px;
      scroll-snap-align: start;
      transition: opacity 0.3s ease, transform 0.3s ease;
      
      &.is-previous {
        opacity: 0.5;
        transform: scale(0.95);
      }
      
      &.is-current {
        opacity: 1;
        transform: scale(1);
      }
      
      &.is-next {
        opacity: 0.5;
        transform: scale(0.95);
      }
      
      h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 var(--space-md);
        line-height: 1.2;
      }
      
      .markdown-content {
        font-size: 16px;
        line-height: 1.6;
        
        :deep(p) {
          margin: 0 0 var(--space-md);
        }
        
        :deep(ul), :deep(ol) {
          margin: 0 0 var(--space-md);
          padding-left: var(--space-lg);
        }
        
        :deep(li) {
          margin-bottom: var(--space-xs);
        }
        
        :deep(strong) {
          font-weight: 600;
          color: var(--text-primary);
        }
        
        :deep(blockquote) {
          margin: var(--space-md) 0;
          padding: var(--space-md);
          background: var(--surface-2);
          border-left: 4px solid var(--primary);
          border-radius: var(--radius-sm);
        }
      }
    }
    
    .quiz-card {
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      
      .quiz-intro {
        margin-bottom: var(--space-xl);
        
        .quiz-badge {
          display: inline-flex;
          align-items: center;
          gap: var(--space-xs);
          background: var(--primary);
          color: white;
          padding: var(--space-xs) var(--space-md);
          border-radius: var(--radius-xl);
          font-size: 14px;
          font-weight: 600;
          margin-bottom: var(--space-md);
          
          .icon {
            font-size: 20px;
          }
        }
        
        h3 {
          font-size: 22px;
          font-weight: 700;
          margin: 0 0 var(--space-sm);
        }
        
        p {
          color: var(--text-secondary);
          margin: 0;
        }
      }
      
      .start-quiz-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: var(--space-md) var(--space-xl);
        border-radius: var(--radius-lg);
        font-size: 17px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease;
        
        &:active {
          transform: scale(0.95);
        }
      }
    }
    
    .case-study-card {
      .case-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--space-md);
        
        .badge {
          background: var(--warning);
          color: white;
          padding: var(--space-xs) var(--space-sm);
          border-radius: var(--radius-sm);
          font-size: 12px;
          font-weight: 600;
          text-transform: uppercase;
        }
        
        .bookmark-btn {
          background: none;
          border: none;
          font-size: 24px;
          cursor: pointer;
          padding: var(--space-xs);
        }
      }
      
      h3 {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 var(--space-md);
      }
    }
    
    .swipe-indicators {
      display: flex;
      justify-content: center;
      gap: var(--space-xs);
      padding: var(--space-md) 0;
      
      .indicator {
        width: 8px;
        height: 8px;
        background: var(--surface-2);
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        
        &.active {
          width: 24px;
          border-radius: 4px;
          background: var(--primary);
        }
      }
    }
  }
  
  .action-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: var(--space-md);
    background: var(--background);
    border-top: 1px solid var(--border);
    padding-bottom: calc(var(--space-md) + env(safe-area-inset-bottom));
    
    .action-btn {
      background: var(--surface);
      border: none;
      padding: var(--space-sm) var(--space-md);
      border-radius: var(--radius-md);
      font-size: 15px;
      font-weight: 600;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: var(--space-xs);
      cursor: pointer;
      transition: all 0.2s ease;
      
      &:active {
        transform: scale(0.95);
      }
      
      &:disabled {
        opacity: 0.3;
        cursor: not-allowed;
      }
      
      &.primary {
        background: var(--primary);
        color: white;
      }
    }
    
    .action-center {
      display: flex;
      gap: var(--space-sm);
      
      button {
        width: 44px;
        height: 44px;
        border: none;
        background: var(--surface);
        border-radius: var(--radius-md);
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        
        &:active {
          transform: scale(0.9);
        }
      }
    }
  }
}

// Quiz View
.quiz-view {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--background);
  z-index: 1000;
  display: flex;
  flex-direction: column;
  
  .quiz-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: var(--space-md);
    border-bottom: 1px solid var(--border);
    
    .close-btn {
      width: 32px;
      height: 32px;
      border: none;
      background: var(--surface);
      border-radius: 50%;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    
    .quiz-info {
      text-align: center;
      
      h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
      }
      
      p {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 2px 0 0;
      }
    }
    
    .timer {
      font-size: 16px;
      font-weight: 600;
      color: var(--warning);
    }
  }
  
  .quiz-body {
    flex: 1;
    overflow-y: auto;
    padding: var(--space-lg);
    
    .question-card {
      max-width: 600px;
      margin: 0 auto;
      
      .question {
        font-size: 18px;
        font-weight: 600;
        line-height: 1.4;
        margin-bottom: var(--space-xl);
      }
      
      .answer-options {
        display: flex;
        flex-direction: column;
        gap: var(--space-sm);
        
        .answer-option {
          background: var(--surface);
          border: 2px solid transparent;
          padding: var(--space-md);
          border-radius: var(--radius-lg);
          text-align: left;
          cursor: pointer;
          transition: all 0.2s ease;
          display: flex;
          align-items: flex-start;
          gap: var(--space-md);
          
          &:active:not(:disabled) {
            transform: scale(0.98);
          }
          
          &.selected {
            border-color: var(--primary);
            background: rgba(0, 122, 255, 0.1);
          }
          
          &.correct {
            border-color: var(--success);
            background: rgba(52, 199, 89, 0.1);
          }
          
          &.incorrect {
            border-color: var(--danger);
            background: rgba(255, 59, 48, 0.1);
          }
          
          &:disabled {
            cursor: not-allowed;
          }
          
          .option-letter {
            width: 28px;
            height: 28px;
            background: var(--surface-2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
          }
          
          .option-text {
            flex: 1;
            font-size: 16px;
            line-height: 1.4;
          }
          
          .feedback-icon {
            font-size: 20px;
            flex-shrink: 0;
          }
        }
      }
      
      .feedback-card {
        margin-top: var(--space-lg);
        padding: var(--space-md);
        background: var(--surface);
        border-radius: var(--radius-lg);
        
        .feedback-header {
          font-size: 18px;
          font-weight: 600;
          margin-bottom: var(--space-sm);
          
          &.correct {
            color: var(--success);
          }
          
          &.incorrect {
            color: var(--danger);
          }
        }
        
        .feedback-text {
          font-size: 15px;
          line-height: 1.5;
          color: var(--text-secondary);
          margin: 0;
        }
      }
    }
  }
  
  .quiz-footer {
    padding: var(--space-lg);
    padding-bottom: calc(var(--space-lg) + env(safe-area-inset-bottom));
    border-top: 1px solid var(--border);
    
    .submit-btn, .continue-btn {
      width: 100%;
      padding: var(--space-md);
      border: none;
      border-radius: var(--radius-lg);
      font-size: 17px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      background: var(--primary);
      color: white;
      
      &:active:not(:disabled) {
        transform: scale(0.98);
      }
      
      &:disabled {
        opacity: 0.5;
        cursor: not-allowed;
      }
    }
  }
}

// Menu Overlay
.menu-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 900;
  display: flex;
  align-items: flex-end;
  
  .menu-panel {
    background: var(--background);
    border-radius: var(--radius-xl) var(--radius-xl) 0 0;
    padding: var(--space-lg);
    padding-bottom: calc(var(--space-lg) + env(safe-area-inset-bottom));
    width: 100%;
    
    .menu-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: var(--space-lg);
      
      h3 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
      }
      
      .close-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: var(--surface);
        border-radius: 50%;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
      }
    }
    
    .menu-options {
      display: flex;
      flex-direction: column;
      gap: var(--space-xs);
      
      .menu-item {
        background: var(--surface);
        border: none;
        padding: var(--space-md);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        gap: var(--space-md);
        cursor: pointer;
        transition: background 0.2s ease;
        
        &:active {
          background: var(--surface-2);
        }
        
        .icon {
          font-size: 24px;
          width: 32px;
          text-align: center;
        }
        
        .label {
          flex: 1;
          font-size: 17px;
          font-weight: 500;
          color: var(--text-primary);
        }
        
        .value {
          font-size: 15px;
          color: var(--text-secondary);
        }
      }
    }
  }
}

// Bottom Safe Area
.bottom-safe-area {
  height: env(safe-area-inset-bottom);
  background: var(--background);
}

// Transitions
.splash-enter-active, .splash-leave-active {
  transition: opacity 0.3s ease;
}

.splash-enter-from, .splash-leave-to {
  opacity: 0;
}

.page-enter-active, .page-leave-active {
  transition: all 0.3s ease;
}

.page-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.page-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}

.modal-enter-active, .modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from, .modal-leave-to {
  opacity: 0;
  transform: translateY(100%);
}

.menu-enter-active, .menu-leave-active {
  transition: all 0.3s ease;
}

.menu-enter-from .menu-panel,
.menu-leave-to .menu-panel {
  transform: translateY(100%);
}

.content-slide-enter-active,
.content-slide-leave-active {
  transition: all 0.3s ease;
}

.content-slide-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.content-slide-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}

.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.3s ease;
}

.slide-up-enter-from,
.slide-up-leave-to {
  transform: translateY(20px);
  opacity: 0;
}

// Focus mode
.study-screen.focus-mode {
  .study-header {
    background: transparent;
    border: none;
  }
  
  .content-card {
    background: transparent;
    padding: var(--space-xl);
  }
  
  .action-bar {
    background: transparent;
    border: none;
  }
}

// Text size variations
.text-small {
  .markdown-content {
    font-size: 14px;
  }
}

.text-large {
  .markdown-content {
    font-size: 18px;
  }
}
</style>