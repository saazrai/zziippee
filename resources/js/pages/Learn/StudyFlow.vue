<template>
  <div class="study-flow" :class="deviceClass || 'desktop'">
    <!-- Debug Info -->
    <div v-if="!studyData" class="debug-info" style="padding: 2rem; text-align: center;">
      <p>Loading study data...</p>
    </div>
    
    <!-- Progress Sidebar (All Blocks View) -->
    <div class="progress-sidebar all-blocks-sidebar" :class="{ collapsed: !showProgressSidebar }">
      <!-- Sidebar Toggle -->
      <button 
        class="sidebar-toggle-right"
        @click="showProgressSidebar = !showProgressSidebar"
        :title="showProgressSidebar ? 'Hide Progress' : 'Show Progress'"
      >
        <svg width="20" height="20" viewBox="0 0 20 20">
          <path 
            v-if="showProgressSidebar"
            d="M7 5 L13 10 L7 15" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round"
            fill="none"
          />
          <path 
            v-else
            d="M13 5 L7 10 L13 15" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round"
            stroke-linejoin="round" 
            fill="none"
          />
        </svg>
      </button>

      <!-- Sidebar Content -->
      <div class="sidebar-content" style="overflow: hidden;">
        <div class="sidebar-header">
          <h3>All Study Blocks</h3>
          <div class="header-stats" v-if="currentTopic">
            <span class="stat">{{ readBlocks.size }}/{{ allBlocks.length }} completed</span>
            <span class="stat">{{ topicProgress }}% progress</span>
          </div>
          <div class="header-stats" v-else>
            <span class="stat">Select a topic to begin</span>
          </div>
        </div>

        <!-- Quick Summary -->
        <div class="blocks-summary" v-if="currentTopic && allBlocks.length > 0">
          <div class="summary-item">
            <span class="summary-icon">📚</span>
            <span class="summary-text">{{ allBlocks.filter(b => b.type === 'content').length }} Content</span>
          </div>
          <div class="summary-item">
            <span class="summary-icon">🎯</span>
            <span class="summary-text">{{ allBlocks.filter(b => b.type === 'quiz').length }} Quizzes</span>
          </div>
          <div class="summary-item">
            <span class="summary-icon">💼</span>
            <span class="summary-text">{{ allBlocks.filter(b => b.type === 'case_study').length }} Case Studies</span>
          </div>
        </div>
        <div class="blocks-summary" v-else>
          <div class="no-topic-message">
            <p>👈 Use the left sidebar to browse and select a topic</p>
          </div>
        </div>

        <!-- All Blocks List -->
        <div class="all-blocks-container" v-if="currentTopic && allBlocks.length > 0">
          <h4 class="blocks-section-title">Learn path</h4>
          
          <div class="blocks-list compact">
            <div 
              v-for="(block, idx) in allBlocks" 
              :key="`block-${block.id}`"
              class="block-item-compact"
              :class="{
                'is-active': visibleBlocks[activeBlockIndex]?.id === block.id,
                'is-completed': readBlocks.has(block.id) || (block.type === 'quiz' && completedCheckpoints.has(block.id)),
                'is-accessible': shouldShowBlockInAllView(block, idx),
                'is-locked': isBlockForUserLevel(block) && !shouldShowBlockInAllView(block, idx),
                'is-not-for-level': !isBlockForUserLevel(block),
                'is-unlocked': shouldShowBlockInAllView(block, idx) && !readBlocks.has(block.id),
                'is-quiz': block.type === 'quiz',
                'is-case-study': block.type === 'case_study',
                'is-content': block.type === 'content'
              }"
              @click="shouldShowBlockInAllView(block, idx) ? navigateToAllBlock(idx) : null"
              :style="{ cursor: shouldShowBlockInAllView(block, idx) ? 'pointer' : 'not-allowed' }"
            >
              <!-- Left: Block Number -->
              <div class="block-left">
                <span class="block-num">{{ idx + 1 }}</span>
              </div>

              <!-- Center: Title + Difficulty Dots -->
              <div class="block-center">
                <span class="block-title-compact" :title="block.title">{{ block.title.length > 50 ? block.title.substring(0, 50) + '...' : block.title }}</span>
                <div class="block-info">
                  <div class="difficulty-dots" v-if="block.difficulty_levels">
                    <span 
                      v-if="block.difficulty_levels.includes('beginner')" 
                      class="dot beginner" 
                      title="Beginner"
                    ></span>
                    <span 
                      v-if="block.difficulty_levels.includes('intermediate')" 
                      class="dot intermediate" 
                      title="Intermediate"
                    ></span>
                    <span 
                      v-if="block.difficulty_levels.includes('advanced')" 
                      class="dot advanced" 
                      title="Advanced"
                    ></span>
                  </div>
                  <span v-else class="difficulty-dots">
                    <span class="dot all" title="All levels"></span>
                  </span>
                  <span v-if="block.type === 'quiz' && block.content.questions" class="quiz-count">
                    {{ block.content.questions.length }}q
                  </span>
                </div>
              </div>

              <!-- Right: Status Symbol -->
              <div class="block-right">
                <span 
                  class="status-mini"
                  v-if="!isBlockForUserLevel(block)"
                  title="Not available for your level"
                >⊘</span>
                <span 
                  class="status-mini"
                  v-else-if="readBlocks.has(block.id) || (block.type === 'quiz' && completedCheckpoints.has(block.id))"
                  :title="block.type === 'quiz' ? 'Passed' : 'Read'"
                >✅</span>
                <span 
                  class="status-mini"
                  v-else-if="visibleBlocks[activeBlockIndex]?.id === block.id"
                  title="Current"
                >▶</span>
                <span 
                  class="status-mini"
                  v-else-if="!shouldShowBlockInAllView(block, idx)"
                  title="Locked"
                >🔒</span>
                <span 
                  class="status-mini"
                  v-else
                  title="Available"
                >•</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Progress Summary -->
        <div class="progress-summary" v-if="currentTopic && allBlocks.length > 0">
          <div class="progress-bar-container">
            <div class="progress-bar">
              <div 
                class="progress-fill" 
                :style="{ width: `${topicProgress}%` }"
              ></div>
            </div>
            <div class="progress-details">
              <span>{{ readBlocks.size }} of {{ allBlocks.length }} blocks completed</span>
            </div>
          </div>
        </div>

        <!-- Development Tools (only in dev mode) -->
        <div v-if="isDevelopment" class="dev-section">
          <details class="dev-tools">
            <summary class="dev-tools-header">
              <span class="dev-icon">🔧</span>
              <span>Developer Tools</span>
            </summary>
            <div class="dev-tools-content">
              <button @click="debugResetProgress" class="dev-action-btn">
                Reset Progress
              </button>
              <button @click="debugCompleteAllCheckpoints" class="dev-action-btn">
                Complete All
              </button>
              <button @click="showDebugSidebar = true" class="dev-action-btn">
                Debug View
              </button>
            </div>
          </details>
        </div>
      </div>
    </div>
    
    <!-- Debug Sidebar (separate, only for development) -->
    <div v-if="showDebugSidebar && isDevelopment" class="debug-sidebar">
      <div class="debug-header">
        <h3>🔍 Debug Mode</h3>
        <button @click="showDebugSidebar = false" class="close-btn">×</button>
      </div>
      
      <div class="debug-section">
        <h4>📊 Current State</h4>
        <div class="debug-info-row">
          <span class="label">Mode:</span>
          <span class="value">{{ currentMode }}</span>
        </div>
        <div class="debug-info-row">
          <span class="label">Active Block:</span>
          <span class="value">{{ getCurrentVisibleBlockNumber() }} / {{ getVisibleBlockCount() }}</span>
        </div>
        <div class="debug-info-row">
          <span class="label">Completed Checkpoints:</span>
          <span class="value">{{ Array.from(completedCheckpoints).join(', ') || 'None' }}</span>
        </div>
        <div class="debug-info-row">
          <span class="label">User Level:</span>
          <span class="value">{{ userProgress.currentLevel }}</span>
        </div>
      </div>
      
      <div class="debug-section">
        <h4>📚 Learn path — all blocks</h4>
        <div class="compact-legend">
          <span class="legend-label">Difficulty:</span>
          <span class="legend-item"><span class="dot beginner"></span>Beginner</span>
          <span class="legend-item"><span class="dot intermediate"></span>Intermediate</span>
          <span class="legend-item"><span class="dot advanced"></span>Advanced</span>
        </div>
        <div class="blocks-list compact">
          <div 
            v-for="(block, idx) in allBlocks" 
            :key="idx"
            class="debug-block-compact"
            :class="{
              'is-active': getActiveBlockIndexInAll() === idx,
              'is-accessible': isBlockAccessibleForUser(block),
              'is-visible': shouldShowBlockInDebug(block, idx),
              'is-read': readBlocks.has(block.id),
              'is-quiz': block.type === 'quiz',
              'is-locked': !shouldShowBlockInDebug(block, idx)
            }"
            @click="debugNavigateToBlockInAll(idx)"
          >
            <!-- Left side: Number and Type Icon -->
            <div class="block-left">
              <span class="block-num">{{ idx + 1 }}</span>
              <span class="type-icon">
                {{ block.type === 'quiz' ? '🎯' : block.type === 'case_study' ? '💼' : '📖' }}
              </span>
            </div>
            
            <!-- Center: Title and Status -->
            <div class="block-center">
              <div class="block-title-compact">{{ block.title }}</div>
              <div class="block-info">
                <!-- Difficulty dots -->
                <div class="difficulty-dots">
                  <span v-if="!block.difficulty_levels || block.difficulty_levels.length === 0" 
                        class="dot all" title="All Levels"></span>
                  <span v-else 
                        v-for="level in block.difficulty_levels" 
                        :key="level"
                        class="dot" 
                        :class="level"
                        :title="level">
                  </span>
                </div>
                <!-- Quiz questions count -->
                <span v-if="block.type === 'quiz'" class="quiz-count">
                  {{ block.content.questions?.length }}Q
                </span>
              </div>
            </div>
            
            <!-- Right side: Status Icons -->
            <div class="block-right">
              <span v-if="!isBlockAccessibleForUser(block)" class="status-mini" title="Not available for your level">⊘</span>
              <span v-else-if="!shouldShowBlockInDebug(block, idx)" class="status-mini" title="Locked">🔒</span>
              <span v-else-if="block.type === 'quiz' && completedCheckpoints.has(block.id)" class="status-mini" title="Passed">✓</span>
              <span v-else-if="readBlocks.has(block.id)" class="status-mini" title="Read">✓</span>
              <span v-else-if="isBlockInVisibleSet(block)" class="status-mini" title="Available">•</span>
              <span v-else class="status-mini" title="Not in current view">○</span>
            </div>
          </div>
        </div>
        
        <!-- Summary Stats -->
        <div class="debug-stats">
          <span>Total: {{ allBlocks.length }}</span>
          <span>Visible: {{ visibleBlocks.length }}</span>
          <span>Accessible: {{ getAccessibleBlockCountFromAll() }}</span>
          <span>Completed: {{ readBlocks.size }}</span>
        </div>
      </div>
      
      <div class="debug-section">
        <h4>🧪 Actions</h4>
        <button @click="debugResetProgress" class="debug-action-btn">
          🔄 Reset All Progress
        </button>
        <button @click="debugCompleteAllCheckpoints" class="debug-action-btn">
          ✅ Complete All Checkpoints
        </button>
        <button @click="debugShowAllBlocks" class="debug-action-btn">
          👁️ Toggle All Blocks Visible
        </button>
      </div>
    </div>
    
    <!-- Onboarding Screen -->
    <transition name="fade-scale">
      <div v-if="showOnboarding" class="onboarding-screen">
        <div class="onboarding-content">
          <div class="logo-area">
            <div class="icon-badge">📚</div>
            <h1>CISSP 2024</h1>
            <p class="subtitle">Your journey to certification</p>
          </div>
          
          <div class="stats-grid">
            <div class="stat">
              <span class="stat-value">8</span>
              <span class="stat-label">Domains</span>
            </div>
            <div class="stat">
              <span class="stat-value">{{ estimatedCourseDuration }}h</span>
              <span class="stat-label">Est. Duration</span>
            </div>
            <div class="stat">
              <span class="stat-value">226</span>
              <span class="stat-label">Topics</span>
            </div>
          </div>

          <div class="action-area">
            <h3 class="journey-title">Choose your path to learn</h3>
            
            <div class="journey-options">
              <button class="journey-btn beginner" @click="startAsLevel('beginner')">
                <div class="journey-icon">🌱</div>
                <div class="journey-content">
                  <h4>Beginner</h4>
                  <p>New to cybersecurity? Start with fundamentals.</p>
                  <ul class="journey-features">
                    <li>Core concepts explained simply</li>
                    <li>Step-by-step guidance</li>
                    <li>Basic practice scenarios</li>
                  </ul>
                  <div class="journey-duration">
                    <span class="duration-icon">⏱</span>
                    <span>~80 hours</span>
                  </div>
                </div>
              </button>
              
              <button class="journey-btn intermediate" @click="startAsLevel('intermediate')">
                <div class="journey-icon">🚀</div>
                <div class="journey-content">
                  <h4>Intermediate</h4>
                  <p>Have some experience? Deepen your knowledge.</p>
                  <ul class="journey-features">
                    <li>Advanced concepts</li>
                    <li>Real-world case studies</li>
                    <li>Industry best practices</li>
                  </ul>
                  <div class="journey-duration">
                    <span class="duration-icon">⏱</span>
                    <span>~120 hours</span>
                  </div>
                </div>
              </button>
              
              <button class="journey-btn advanced" @click="startAsLevel('advanced')">
                <div class="journey-icon">🏆</div>
                <div class="journey-content">
                  <h4>Advanced</h4>
                  <p>Experienced pro? Master complex topics.</p>
                  <ul class="journey-features">
                    <li>Expert scenarios</li>
                    <li>Strategic thinking</li>
                    <li>Leadership perspectives</li>
                  </ul>
                  <div class="journey-duration">
                    <span class="duration-icon">⏱</span>
                    <span>~150 hours</span>
                  </div>
                </div>
              </button>
            </div>
            
            <div class="alternative-options">
              <button class="text-action" @click="startPlacementQuiz">
                <span class="icon">🎯</span>
                Not sure? Take a placement quiz
              </button>
              <span class="separator">•</span>
              <button class="text-action" @click="browseTopics">
                Browse all topics →
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Main learn interface -->
    <transition name="slide-fade">
      <div v-if="!showOnboarding && (currentMode === 'learn' || currentMode === 'remedial')" 
           class="learn-interface"
      >
        <!-- Professional Header - Full Width -->
        <header class="study-header">
          <div class="header-left">
            <button class="menu-toggle" @click="showLeftSidebar = !showLeftSidebar" title="Toggle Navigation">
              <svg width="20" height="20" viewBox="0 0 20 20">
                <path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
            </button>
            <div class="header-info">
              <h1 class="header-title">{{ currentTopic?.name || 'Select a Topic' }}</h1>
              <p class="header-breadcrumb">{{ currentMode === 'remedial' ? '🎯 Remedial Review' : currentPath }}</p>
            </div>
          </div>
          
          <div class="header-center">
            <div class="progress-indicator">
              <div class="progress-bar">
                <div class="progress-fill" :style="{ width: currentMode === 'remedial' ? remedialProgress + '%' : topicProgress + '%' }"></div>
              </div>
              <span class="progress-label">{{ currentMode === 'remedial' ? remedialProgress : topicProgress }}% Complete</span>
            </div>
          </div>

          <div class="header-right">
            <!-- Theme Toggle -->
            <button class="theme-toggle" @click="toggleThemeHandler()" :title="isDarkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
              <svg v-if="isDarkMode" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" />
              </svg>
              <svg v-else width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
              </svg>
            </button>
            
            <!-- Close Button -->
            <button class="close-btn" @click="closeStudy" title="Exit Study Mode">
              <svg width="20" height="20" viewBox="0 0 20 20">
                <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" fill="currentColor" />
              </svg>
            </button>
          </div>
        </header>

        <!-- Main Content Container -->
        <div class="main-container" 
             :class="{ 
               'left-sidebar-open': showLeftSidebar,
               'right-sidebar-open': showProgressSidebar 
             }"
        >
          <!-- Content Area with Virtual Scroll -->
          <main class="content-area" ref="contentArea" @scroll="handleScroll">
          <div class="content-wrapper">
            <!-- Current Block -->
            <transition-group name="block-transition" tag="div" v-if="currentMode === 'learn'">
              <div 
                v-for="(block, index) in visibleBlocks" 
                :key="block.id"
                v-show="shouldShowBlock(block, index)"
                class="content-block"
                :class="{ 
                  'is-active': index === activeBlockIndex,
                  'is-read': readBlocks.has(block.id),
                  'is-quiz': block.type === 'quiz'
                }"
                :data-block-id="block.id"
              >
                <!-- Locked Overlay (only for non-quiz blocks) -->
                <!-- Temporarily disabled to debug visibility issue
                <div v-if="isBlockLocked(block, index) && block.type !== 'quiz'" class="locked-overlay">
                  <div class="lock-icon">🔒</div>
                  <p class="lock-message">Complete previous content to unlock</p>
                </div>
                -->
                
                <!-- Block Type: Text -->
                <div v-if="block.type === 'text'" 
                  :class="[
                    'prose prose-lg max-w-none rounded-2xl p-8 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 border',
                    isDarkMode 
                      ? 'bg-gray-700 border-gray-700 prose-invert prose-headings:text-gray-100 prose-p:text-gray-200 prose-strong:text-gray-100 prose-code:bg-gray-700 prose-code:text-gray-200 prose-pre:bg-gray-900 prose-ul:text-gray-200 prose-ol:text-gray-200 prose-blockquote:border-blue-400 prose-blockquote:bg-gray-800/50 prose-blockquote:text-gray-300'
                      : 'bg-white border-gray-100 prose-headings:text-gray-900 prose-p:text-gray-800 prose-strong:text-gray-900 prose-code:bg-gray-100 prose-code:text-gray-800 prose-pre:bg-gray-100 prose-ul:text-gray-800 prose-ol:text-gray-800 prose-blockquote:border-blue-500 prose-blockquote:bg-gray-50 prose-blockquote:text-gray-700'
                  ]"
                >
                  <!-- Block Header with number and difficulty badges -->
                  <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-600">
                    <div class="flex items-center gap-3">
                      <span class="block-number flex items-center justify-center w-10 h-10 rounded-full bg-blue-500 text-white font-bold text-sm">
                        {{ index + 1 }}
                      </span>
                      <h2 v-if="block.title" class="text-xl font-bold text-gray-900 dark:text-gray-100 m-0">{{ block.title }}</h2>
                    </div>
                    <div class="flex items-center gap-2" v-if="block.difficulty_levels">
                      <span 
                        v-if="block.difficulty_levels.includes('beginner')" 
                        class="px-3 py-1 text-xs font-semibold uppercase rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800"
                      >Beginner</span>
                      <span 
                        v-if="block.difficulty_levels.includes('intermediate')" 
                        class="px-3 py-1 text-xs font-semibold uppercase rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800"
                      >Intermediate</span>
                      <span 
                        v-if="block.difficulty_levels.includes('advanced')" 
                        class="px-3 py-1 text-xs font-semibold uppercase rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800"
                      >Advanced</span>
                    </div>
                  </div>
                  <div v-html="renderMarkdown(block.content.markdown)"></div>
                </div>

                <!-- Block Type: Quiz (always accessible when previous content is complete) -->
                <div v-else-if="block.type === 'quiz'" class="quiz-block">
                  <!-- Debug info in development -->
                  <div v-if="isDevelopment" class="block-debug-info">
                    <span class="debug-id">ID: {{ block.id }}</span>
                    <span class="debug-difficulty">
                      <span v-for="level in block.difficulty_levels" :key="level" :class="`difficulty-${level}`">
                        {{ level }}
                      </span>
                    </span>
                  </div>
                  <div class="checkpoint-header mb-6">
                    <div :class="[
                      'flex items-center justify-between p-6 rounded-2xl border-2 transition-all duration-300',
                      completedCheckpoints.has(block.id)
                        ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800' 
                        : 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800'
                    ]">
                      <div class="flex items-center gap-4">
                        <div :class="[
                          'w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg',
                          completedCheckpoints.has(block.id)
                            ? 'bg-green-500' 
                            : 'bg-blue-500'
                        ]">
                          <svg v-if="completedCheckpoints.has(block.id)" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                          </svg>
                          <span v-else>{{ Math.floor((index + 1) / 3) + 1 }}</span>
                        </div>
                        <div>
                          <h3 :class="[
                            'text-xl font-bold',
                            completedCheckpoints.has(block.id)
                              ? 'text-green-800 dark:text-green-200' 
                              : 'text-blue-800 dark:text-blue-200'
                          ]">
                            {{ block.title || 'Checkpoint Quiz' }}
                          </h3>
                          <p :class="[
                            'text-sm',
                            completedCheckpoints.has(block.id)
                              ? 'text-green-600 dark:text-green-300' 
                              : 'text-blue-600 dark:text-blue-300'
                          ]">
                            {{ completedCheckpoints.has(block.id) ? 'Completed' : 'Complete to unlock next checkpoint' }}
                          </p>
                        </div>
                      </div>
                      <div class="text-sm font-medium">
                        {{ block.content.questions.length }} questions
                      </div>
                    </div>
                  </div>
                  
                  <button class="quiz-start-btn" @click="startQuiz(block)">
                    Start Quiz
                    <svg class="arrow-icon" width="16" height="16" viewBox="0 0 16 16">
                      <path d="M5 8 L10 8 M8 6 L10 8 L8 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                  </button>
                  
                  <!-- TEMPORARY: Debug bypass buttons - REMOVE IN PRODUCTION -->
                  <div v-if="isDevelopment" class="debug-bypass-buttons">
                    <button class="bypass-btn pass" @click="bypassQuiz(block, true)">
                      ✅ Bypass (Pass)
                    </button>
                    <button class="bypass-btn fail" @click="bypassQuiz(block, false)">
                      ❌ Bypass (Fail)
                    </button>
                  </div>
                </div>

                <!-- Block Type: Case Study -->
                <div v-else-if="block.type === 'case_study'" 
                  :class="[
                    'prose prose-lg max-w-none rounded-2xl p-8 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 border',
                    'bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20',
                    'border-purple-200 dark:border-purple-800',
                    'prose-invert prose-headings:text-gray-100 prose-p:text-gray-200 prose-strong:text-gray-100 prose-blockquote:border-purple-400 prose-blockquote:bg-purple-900/20 prose-blockquote:text-gray-300'
                  ]"
                >
                  <div class="flex items-center gap-2 mb-4">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                      <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000 2H4a1 1 0 00-1 1v7a1 1 0 001 1h12a1 1 0 001-1V6a1 1 0 00-1-1h-2a1 1 0 100-2 2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5z" clip-rule="evenodd"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-purple-700 dark:text-purple-300 m-0">Case Study</h3>
                  </div>
                  <h3 v-if="block.title" class="text-xl font-bold mb-4">{{ block.title }}</h3>
                  <div v-html="renderMarkdown(block.content.markdown)"></div>
                </div>
                
                <!-- Fallback for any other block types -->
                <div v-else class="text-block">
                  <p style="color: red;">Unknown block type: {{ block.type }}</p>
                  <h2 v-if="block.title" class="block-title">{{ block.title }}</h2>
                  <pre>{{ JSON.stringify(block, null, 2) }}</pre>
                </div>

                <!-- Reading Progress Indicator -->
                <div class="reading-progress" v-if="index === activeBlockIndex">
                  <div class="progress-dot active"></div>
                </div>
              </div>
            </transition-group>

            <!-- Remedial Content -->
            <transition-group name="block-transition" tag="div" v-if="currentMode === 'remedial'">
              <div 
                v-for="(block, index) in remedialBlocks" 
                :key="block.id"
                v-show="index === currentRemedialIndex"
                class="content-block remedial-block"
                :class="{ 
                  'is-active': true,
                  'is-quiz': block.type === 'quiz'
                }"
              >
                <div class="remedial-badge">
                  <span class="icon">🎯</span>
                  <span class="text">Remedial Review</span>
                </div>
                
                <!-- Block Type: Text -->
                <div v-if="block.type === 'text'" class="text-block">
                  <!-- Block Header -->
                  <div class="block-header">
                    <div class="block-header-left">
                      <span class="block-id">{{ index + 1 }}</span>
                      <h2 v-if="block.title" class="block-title">{{ block.title }}</h2>
                    </div>
                    <div class="block-header-right">
                      <div class="difficulty-badges" v-if="block.difficulty_levels">
                        <span 
                          v-if="block.difficulty_levels.includes('beginner')" 
                          class="difficulty-badge beginner"
                          title="Beginner Level"
                        >Beginner</span>
                        <span 
                          v-if="block.difficulty_levels.includes('intermediate')" 
                          class="difficulty-badge intermediate"
                          title="Intermediate Level"
                        >Intermediate</span>
                        <span 
                          v-if="block.difficulty_levels.includes('advanced')" 
                          class="difficulty-badge advanced"
                          title="Advanced Level"
                        >Advanced</span>
                      </div>
                    </div>
                  </div>
                  <div class="block-content" v-html="renderMarkdown(block.content.markdown)"></div>
                </div>

                <!-- Block Type: Quiz (Remedial Practice) -->
                <div v-else-if="block.type === 'quiz'" class="quiz-block">
                  <div class="quiz-header">
                    <span class="quiz-icon">📝</span>
                    <h3>{{ block.title }}</h3>
                    <p class="quiz-meta">{{ block.content.questions.length }} practice questions</p>
                  </div>
                  
                  <button class="quiz-start-btn" @click="startQuiz(block)">
                    Start Practice Quiz
                    <svg class="arrow-icon" width="16" height="16" viewBox="0 0 16 16">
                      <path d="M5 8 L10 8 M8 6 L10 8 L8 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                  </button>
                </div>
              </div>
            </transition-group>

            <!-- End of Topic -->
            <div v-if="allBlocksRead && currentMode === 'learn'" class="topic-complete" data-block-id="topic-complete">
              <div class="complete-icon">✅</div>
              <h2>Topic Complete!</h2>
              <p>{{ currentTopic?.name }}</p>
              <button class="next-topic-btn" @click="goToNextTopic">
                Continue to Next Topic
                <svg class="arrow-icon" width="16" height="16" viewBox="0 0 16 16">
                  <path d="M5 8 L10 8 M8 6 L10 8 L8 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                </svg>
              </button>
            </div>
          </div>
        </main>
        </div> <!-- End main-container -->

        <!-- Smart Bottom Navigation -->
        <nav class="bottom-nav" :class="{ 'quiz-mode': inQuizMode }">
          <button 
            class="nav-btn prev" 
            @click="currentMode === 'remedial' ? previousRemedialBlock() : previousBlock()"
            :disabled="currentMode === 'remedial' ? currentRemedialIndex === 0 : activeBlockIndex === 0"
          >
            <svg width="20" height="20" viewBox="0 0 20 20">
              <path d="M12 5 L7 10 L12 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
          </button>

          <div class="nav-center">
            <p class="block-counter" v-if="currentMode === 'learn'">
              {{ allBlocksRead ? getVisibleBlockCount() : getCurrentBlockPosition() }} / {{ getVisibleBlockCount() }}
            </p>
            <p class="block-counter" v-else>{{ currentRemedialIndex + 1 }} / {{ remedialBlocks.length }}</p>
            <p class="time-estimate" v-if="currentMode === 'remedial'">Remedial Review</p>
            <p class="time-estimate" v-else-if="allBlocksRead">Topic Complete</p>
            <p class="time-estimate" v-else>{{ estimatedTimeRemaining }} min left</p>
          </div>

          <button 
            class="nav-btn next primary" 
            @click="currentMode === 'remedial' ? nextRemedialBlock() : nextBlock()"
            :disabled="currentMode === 'remedial' ? false : activeBlockIndex === visibleBlocks.length - 1"
          >
            <span v-if="currentMode === 'remedial' && currentRemedialIndex === remedialBlocks.length - 1">Exit Review</span>
            <svg v-else width="20" height="20" viewBox="0 0 20 20">
              <path d="M8 5 L13 10 L8 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
          </button>
        </nav>
      </div>
    </transition>

    <!-- Quiz Mode -->
    <transition name="slide-up">
      <div v-if="inQuizMode && currentQuiz" class="quiz-interface">
        <header class="quiz-header">
          <button class="icon-btn" @click="exitQuiz">
            <svg width="20" height="20" viewBox="0 0 20 20">
              <path d="M4 4 L16 16 M16 4 L4 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
          <h2>Quiz</h2>
          <div class="quiz-progress">
            {{ currentQuestionIndex + 1 }} / {{ currentQuiz.content.questions.length }}
          </div>
        </header>

        <main class="quiz-content">
          <div class="question-block">
            <p class="question-text">
              {{ currentQuestion.content }}
            </p>

            <div class="options-list">
              <button
                v-for="(option, index) in currentQuestion.options"
                :key="index"
                class="option-btn"
                :class="{
                  'selected': selectedOptions.includes(option),
                  'correct': showResults && currentQuestion.correct_options.includes(option),
                  'incorrect': showResults && selectedOptions.includes(option) && !currentQuestion.correct_options.includes(option)
                }"
                @click="selectOption(option)"
                :disabled="showResults"
              >
                <span class="option-marker">{{ String.fromCharCode(65 + index) }}</span>
                <span class="option-text">{{ option }}</span>
              </button>
            </div>

            <div v-if="showResults" class="result-feedback">
              <p class="feedback-text" :class="isCorrect ? 'correct' : 'incorrect'">
                {{ isCorrect ? '✅ Correct!' : '❌ Not quite right' }}
              </p>
              <p class="explanation">{{ currentQuestion.justifications[selectedOptionIndex] }}</p>
            </div>
          </div>
        </main>

        <nav class="quiz-nav">
          <button 
            v-if="!showResults" 
            class="submit-btn"
            @click="submitAnswer"
            :disabled="selectedOptions.length === 0"
          >
            Submit Answer
          </button>
          <button 
            v-else 
            class="next-btn"
            @click="nextQuestion"
          >
            {{ isLastQuestion ? 'Finish Quiz' : 'Next Question' }}
          </button>
        </nav>
      </div>
    </transition>

    <!-- Left Navigation Sidebar -->
    <div class="nav-sidebar" :class="{ collapsed: !showLeftSidebar, 'mobile-menu': isMobile }">
      <!-- Sidebar Toggle Button -->
      <button 
        class="sidebar-toggle"
        @click="showLeftSidebar = !showLeftSidebar"
        :title="showLeftSidebar ? 'Collapse sidebar' : 'Expand sidebar'"
      >
        <svg width="20" height="20" viewBox="0 0 20 20">
          <path 
            v-if="showLeftSidebar"
            d="M13 5 L7 10 L13 15" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round"
            fill="none"
          />
          <path 
            v-else
            d="M7 5 L13 10 L7 15" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round"
            stroke-linejoin="round" 
            fill="none"
          />
        </svg>
      </button>

      <!-- Sidebar Content -->
      <div class="sidebar-content" v-show="showLeftSidebar">
        <div class="sidebar-header">
          <h2>Course Navigation</h2>
          <div class="overall-progress-compact">
            <span class="progress-label">Overall Progress</span>
            <div class="progress-bar-compact">
              <div class="progress-fill" :style="{ width: overallProgress + '%' }"></div>
            </div>
            <span class="progress-text">{{ overallProgress }}%</span>
          </div>
        </div>

        <div class="navigation-tree">
          <div 
            v-for="domain in domains" 
            :key="domain.id"
            class="domain-item"
            :class="{ expanded: expandedDomains.has(domain.id), active: currentDomain?.id === domain.id }"
          >
            <button 
              class="domain-toggle"
              @click="toggleDomain(domain.id)"
            >
              <svg class="chevron" width="16" height="16" viewBox="0 0 16 16">
                <path 
                  d="M6 4 L10 8 L6 12" 
                  stroke="currentColor" 
                  stroke-width="2" 
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  fill="none"
                />
              </svg>
              <span class="domain-name">
                <span class="domain-number">D{{ domain.id }}</span>
                {{ domain.name }}
              </span>
              <span class="domain-progress">{{ getDomainProgress(domain) }}%</span>
            </button>

            <div v-show="expandedDomains.has(domain.id)" class="lessons-list">
              <div 
                v-for="lesson in domain.lessons" 
                :key="lesson.id"
                class="lesson-item"
                :class="{ expanded: expandedLessons.has(lesson.id), active: currentLesson?.id === lesson.id }"
              >
                <button 
                  class="lesson-toggle"
                  @click="toggleLesson(lesson.id)"
                >
                  <svg class="chevron" width="12" height="12" viewBox="0 0 12 12">
                    <path 
                      d="M4 3 L8 6 L4 9" 
                      stroke="currentColor" 
                      stroke-width="1.5" 
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      fill="none"
                    />
                  </svg>
                  <span class="lesson-name">
                    <span class="lesson-number">L{{ lesson.order }}</span>
                    {{ lesson.name.length > 40 ? lesson.name.substring(0, 40) + '...' : lesson.name }}
                  </span>
                  <span class="lesson-progress">{{ getLessonProgress(lesson) }}%</span>
                </button>

                <div v-show="expandedLessons.has(lesson.id)" class="topics-list">
                  <button 
                    v-for="topic in lesson.topics" 
                    :key="topic.id"
                    class="topic-item"
                    :class="{ 
                      active: currentTopic?.id === topic.id,
                      completed: userProgress.completedTopics.has(topic.id)
                    }"
                    @click="navigateToTopic(domain, lesson, topic)"
                  >
                    <span class="topic-status">
                      <svg v-if="userProgress.completedTopics.has(topic.id)" width="14" height="14" viewBox="0 0 14 14">
                        <circle cx="7" cy="7" r="6" fill="#10b981" />
                        <path d="M4 7 L6 9 L10 5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                      </svg>
                      <svg v-else-if="currentTopic?.id === topic.id" width="14" height="14" viewBox="0 0 14 14">
                        <circle cx="7" cy="7" r="6" fill="#3b82f6" />
                        <circle cx="7" cy="7" r="3" fill="white" />
                      </svg>
                      <svg v-else width="14" height="14" viewBox="0 0 14 14">
                        <circle cx="7" cy="7" r="6" fill="none" stroke="#9ca3af" stroke-width="1" />
                      </svg>
                    </span>
                    <span class="topic-name">{{ topic.name }}</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Backdrop for mobile menu -->
    <transition name="fade">
      <div v-if="showMenu && isMobile" class="menu-backdrop" @click="toggleMenu"></div>
    </transition>
    
    <!-- Quiz Results Modal -->
    <TransitionRoot appear :show="showQuizResults" as="template">
      <Dialog as="div" @close="closeQuizResults" class="relative z-50">
        <TransitionChild
          as="template"
          enter="duration-300 ease-out"
          enter-from="opacity-0"
          enter-to="opacity-100"
          leave="duration-200 ease-in"
          leave-from="opacity-100"
          leave-to="opacity-0"
        >
          <div class="fixed inset-0 bg-black bg-opacity-25" />
        </TransitionChild>

        <div class="fixed inset-0 overflow-y-auto">
          <div class="flex min-h-full items-center justify-center p-4 text-center">
            <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
            >
              <DialogPanel class="w-full max-w-md transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 p-6 text-left align-middle shadow-xl transition-all">
                <div class="text-center">
                  <!-- Result Icon -->
                  <div class="mx-auto mb-4 text-6xl">
                    {{ quizResultData.passed ? '🎉' : quizResultData.percentage >= 60 ? '🤔' : '📚' }}
                  </div>
                  
                  <!-- Score -->
                  <DialogTitle as="h3" class="text-2xl font-bold leading-6 text-gray-900 dark:text-white mb-2">
                    You scored {{ quizResultData.percentage }}%
                  </DialogTitle>
                  
                  <!-- Result Message -->
                  <div class="mt-2">
                    <p class="text-sm text-gray-500 dark:text-gray-300">
                      {{ quizResultData.message }}
                    </p>
                  </div>
                  
                  <!-- Quiz Details -->
                  <div class="mt-4 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                    <div class="flex justify-between items-center mb-2">
                      <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Correct Answers</span>
                      <span class="text-sm font-bold text-green-600">{{ quizResultData.correctCount }} / {{ quizResultData.totalCount }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Passing Score</span>
                      <span class="text-sm font-bold text-gray-700 dark:text-gray-200">70%</span>
                    </div>
                  </div>
                  
                  <!-- Action Buttons -->
                  <div class="mt-6 flex flex-col gap-3">
                    <button
                      v-if="quizResultData.passed"
                      type="button"
                      class="inline-flex justify-center w-full rounded-lg border border-transparent bg-blue-600 px-4 py-3 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                      @click="proceedToNextSection"
                    >
                      {{ quizResultData.isRemedial ? 'Return to learn →' : 'Continue to Next Section →' }}
                    </button>
                    
                    <button
                      v-else
                      type="button"
                      class="inline-flex justify-center w-full rounded-lg border border-transparent bg-blue-600 px-4 py-3 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2"
                      @click="reviewContent"
                    >
                      Review Material
                    </button>
                    
                    <button
                      v-if="!quizResultData.passed"
                      type="button"
                      class="inline-flex justify-center w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-3 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2"
                      @click="retakeQuiz"
                    >
                      Retake Quiz
                    </button>
                  </div>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue'
import { router } from '@inertiajs/vue3'
import { marked } from 'marked'
import DOMPurify from 'dompurify'
import { useTheme } from '@/Composables/useTheme'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle,
} from '@headlessui/vue'
import studyData from '@/data/study.json'

// Configure marked options
marked.setOptions({
  gfm: true,
  breaks: true,
  smartLists: true,
  smartypants: true
})

// Theme
const { isDarkMode, toggleTheme: toggleThemeHandler, initializeTheme } = useTheme()

// Device Detection
const deviceClass = ref('desktop')
const isMobile = ref(false)

// UI State
const showOnboarding = ref(true)
const showMenu = ref(false)
const currentMode = ref('learn') // 'learn', 'quiz', 'browse'
const inQuizMode = ref(false)
const showDebugSidebar = ref(false) // Debug sidebar visibility
const showProgressSidebar = ref(true) // Progress sidebar visibility - expanded by default
const showLeftSidebar = ref(true) // Navigation sidebar
const expandedDomains = ref(new Set())
const expandedLessons = ref(new Set())

// Learn mode state
const currentDomain = ref(null)
const currentLesson = ref(null)
const currentTopic = ref(null)
const currentStudyNote = ref(null)
const visibleBlocks = ref([])
const allBlocks = ref([]) // Store all blocks for debug view
const activeBlockIndex = ref(0)
const readBlocks = ref(new Set())
const completedCheckpoints = ref(new Set())
const unlockedBlocks = ref(new Set())

// Quiz State
const currentQuiz = ref(null)
const lastCompletedQuiz = ref(null) // Store the last completed quiz for remedial
const currentQuestionIndex = ref(0)
const selectedOptions = ref([])
const showResults = ref(false)
const quizScores = ref({})
const showQuizResults = ref(false)
const quizResultData = ref({
  percentage: 0,
  passed: false,
  message: '',
  correctCount: 0,
  totalCount: 0,
  isRemedial: false
})

// Remedial State
const showRemedialContent = ref(false)
const remedialBlocks = ref([])
const currentRemedialIndex = ref(0)

// Progress Tracking
const userProgress = ref({
  completedTopics: new Set(),
  completedBlocks: new Set(),
  quizScores: {},
  timeSpent: {},
  currentLevel: 'beginner'
})

// Refs
const contentArea = ref(null)

// Computed Properties
const domains = computed(() => studyData?.domains || [])

const isDevelopment = computed(() => import.meta.env.DEV)

const estimatedCourseDuration = computed(() => {
  // Base durations for different levels (in hours)
  const durationByLevel = {
    beginner: 80,    // Focuses on fundamentals, skips advanced content
    intermediate: 120, // Full content minus some advanced scenarios
    advanced: 150    // All content including expert scenarios and deep dives
  }
  
  return durationByLevel[userProgress.value.currentLevel] || 120
})

const currentPath = computed(() => {
  if (!currentDomain.value) return 'CISSP 2024'
  if (!currentLesson.value) return `D${currentDomain.value.id}`
  if (!currentTopic.value) return `D${currentDomain.value.id} • L${currentLesson.value.lesson_number}`
  return `D${currentDomain.value.id} • L${currentLesson.value.lesson_number} • ${currentTopic.value.name.substring(0, 20)}...`
})

const topicProgress = computed(() => {
  if (!visibleBlocks.value.length) return 0
  const readCount = visibleBlocks.value.filter(b => readBlocks.value.has(b.id)).length
  return Math.round((readCount / visibleBlocks.value.length) * 100)
})

const allBlocksRead = computed(() => {
  if (visibleBlocks.value.length === 0) return false
  
  // First, check if all checkpoints have been completed
  const allCheckpoints = visibleBlocks.value.filter(b => b.type === 'quiz')
  const allCheckpointsCompleted = allCheckpoints.every(checkpoint => 
    completedCheckpoints.value.has(checkpoint.id)
  )
  
  // If not all checkpoints are completed, topic is not complete
  if (!allCheckpointsCompleted) {
    return false
  }
  
  // Then check if all blocks have been read
  const allBlocksRead = visibleBlocks.value.every(b => readBlocks.value.has(b.id))
  
  return allBlocksRead
})

const estimatedTimeRemaining = computed(() => {
  const remainingBlocks = visibleBlocks.value.length - activeBlockIndex.value - 1
  return Math.max(1, Math.round(remainingBlocks * 1.5)) // 1.5 min per block average
})

const currentQuestion = computed(() => {
  if (!currentQuiz.value || !currentQuiz.value.content.questions) return null
  return currentQuiz.value.content.questions[currentQuestionIndex.value]
})

const isLastQuestion = computed(() => {
  if (!currentQuiz.value) return true
  return currentQuestionIndex.value >= currentQuiz.value.content.questions.length - 1
})

const isCorrect = computed(() => {
  if (!currentQuestion.value || selectedOptions.value.length === 0) return false
  return selectedOptions.value.every(opt => currentQuestion.value.correct_options.includes(opt))
})

const selectedOptionIndex = computed(() => {
  if (!currentQuestion.value || selectedOptions.value.length === 0) return -1
  return currentQuestion.value.options.indexOf(selectedOptions.value[0])
})

const overallProgress = computed(() => {
  const totalTopics = domains.value.reduce((sum, domain) => {
    return sum + domain.lessons.reduce((lsum, lesson) => lsum + lesson.topics.length, 0)
  }, 0)
  return Math.round((userProgress.value.completedTopics.size / totalTopics) * 100)
})

const circumference = computed(() => 2 * Math.PI * 50)
const progressOffset = computed(() => {
  return circumference.value - (overallProgress.value / 100) * circumference.value
})

const remedialProgress = computed(() => {
  if (remedialBlocks.value.length === 0) return 0
  return Math.round(((currentRemedialIndex.value + 1) / remedialBlocks.value.length) * 100)
})

const isBlockAccessible = (blockId) => {
  return unlockedBlocks.value.has(blockId)
}

const isBlockLocked = (block, index) => {
  // First block is always accessible
  if (index === 0) return false
  
  // Check if this block is unlocked
  return !unlockedBlocks.value.has(block.id)
}

const shouldShowBlock = (block, index) => {
  // First block is always visible
  if (index === 0) return true
  
  // Find all quiz indices
  const quizIndices = visibleBlocks.value
    .map((b, i) => b.type === 'quiz' ? i : null)
    .filter(i => i !== null)
  
  // If there are no quizzes, show all blocks
  if (quizIndices.length === 0) return true
  
  // Find the previous quiz before this block
  const previousQuizIndex = quizIndices.filter(qi => qi < index).pop()
  
  // If there's no previous quiz, this block is in the first group (always visible)
  if (previousQuizIndex === undefined) {
    return true
  }
  
  // Check if the previous quiz has been completed
  const previousQuiz = visibleBlocks.value[previousQuizIndex]
  const isCompleted = completedCheckpoints.value.has(previousQuiz.id)
  
  // Debug logging for blocks immediately after quizzes
  if (index === previousQuizIndex + 1) {
    console.log(`Block visibility check:`, {
      blockIndex: index,
      blockTitle: block.title,
      blockType: block.type,
      previousQuizId: previousQuiz.id,
      previousQuizTitle: previousQuiz.title,
      isQuizCompleted: isCompleted,
      allCompletedCheckpoints: Array.from(completedCheckpoints.value)
    })
  }
  
  // Show this block only if the previous quiz checkpoint was completed
  return isCompleted
}

const getVisibleBlockCount = () => {
  return visibleBlocks.value.filter((block, index) => shouldShowBlock(block, index)).length
}

const getCurrentBlockPosition = () => {
  // Count only visible blocks up to the current position
  let position = 0
  for (let i = 0; i <= activeBlockIndex.value; i++) {
    if (shouldShowBlock(visibleBlocks.value[i], i)) {
      position++
    }
  }
  return position
}

const getCurrentVisibleBlockNumber = () => {
  // If we're showing the topic complete screen, return the total count
  if (allBlocksRead.value) {
    return getVisibleBlockCount()
  }
  return getCurrentBlockPosition()
}

// Methods
const detectDevice = () => {
  const width = window.innerWidth
  isMobile.value = width < 768
  if (width < 768) {
    deviceClass.value = 'mobile'
  } else if (width < 1024) {
    deviceClass.value = 'tablet'
  } else {
    deviceClass.value = 'desktop'
  }
}

const startPlacementQuiz = () => {
  // TODO: Implement placement quiz
  showOnboarding.value = false
  loadFirstTopic()
}

const startAsLevel = (level) => {
  userProgress.value.currentLevel = level
  showOnboarding.value = false
  console.log(`Starting journey as ${level} level`)
  loadFirstTopic()
}

const browseTopics = () => {
  showOnboarding.value = false
  showMenu.value = true
  // Load first topic to have content displayed
  loadFirstTopic()
}

const loadFirstTopic = () => {
  // Load Domain 1, Lesson 1, Topic 1
  const firstDomain = domains.value[0]
  const firstLesson = firstDomain.lessons[0]
  const firstTopic = firstLesson.topics[0]
  
  loadTopic(firstDomain, firstLesson, firstTopic)
}

const loadTopic = (domain, lesson, topic) => {
  currentDomain.value = domain
  currentLesson.value = lesson
  currentTopic.value = topic
  currentStudyNote.value = topic.study_note
  
  // Clear previous state
  readBlocks.value.clear()
  completedCheckpoints.value.clear()
  unlockedBlocks.value.clear()
  
  // Store all blocks for debug view
  if (currentStudyNote.value && currentStudyNote.value.blocks) {
    allBlocks.value = currentStudyNote.value.blocks
    
    // Filter blocks based on user level for regular view
    visibleBlocks.value = currentStudyNote.value.blocks.filter(block => {
      if (!block.difficulty_levels) return true
      return block.difficulty_levels.includes(userProgress.value.currentLevel)
    })
  } else {
    allBlocks.value = []
    visibleBlocks.value = []
  }
  
  activeBlockIndex.value = 0
  
  // Auto-expand current domain and lesson in sidebar
  expandedDomains.value.add(domain.id)
  expandedLessons.value.add(lesson.id)
  
  // Auto-scroll progress sidebar to first block
  nextTick(() => {
    scrollProgressSidebarToActiveBlock()
  })
}

const renderMarkdown = (markdown) => {
  if (!markdown) return ''
  
  // Pre-process markdown to ensure proper line breaks and lists
  let processedMarkdown = markdown
    // Convert bullet points that use • to proper markdown lists
    .replace(/^• /gm, '- ')
    // Ensure proper spacing after headers
    .replace(/^(#{1,6} .+)$/gm, '$1\n')
    // Ensure blockquotes are properly formatted
    .replace(/^> \*/gm, '> *')
  
  const html = marked(processedMarkdown)
  return DOMPurify.sanitize(html, {
    ALLOWED_TAGS: ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'br', 'strong', 'em', 'u', 's', 
                   'ul', 'ol', 'li', 'blockquote', 'a', 'code', 'pre', 'hr', 'span'],
    ALLOWED_ATTR: ['href', 'target', 'rel', 'class']
  })
}

const handleScroll = (event) => {
  const scrollTop = event.target.scrollTop
  const blockElements = event.target.querySelectorAll('.content-block')
  
  blockElements.forEach((el) => {
    // Skip hidden blocks
    const isHidden = window.getComputedStyle(el).display === 'none'
    if (isHidden) return
    
    const rect = el.getBoundingClientRect()
    if (rect.top >= 0 && rect.top < window.innerHeight / 2) {
      const blockId = parseInt(el.dataset.blockId)
      const blockIndex = visibleBlocks.value.findIndex(b => b.id === blockId)
      
      if (blockIndex !== -1) {
        activeBlockIndex.value = blockIndex
        const block = visibleBlocks.value[blockIndex]
        
        // Mark block as read
        if (blockId) {
          readBlocks.value.add(blockId)
        }
      }
    }
  })
}

const nextBlock = () => {
  if (activeBlockIndex.value < visibleBlocks.value.length - 1) {
    // Find the next visible block
    let nextIndex = activeBlockIndex.value + 1
    
    // Skip over any locked blocks
    while (nextIndex < visibleBlocks.value.length && !shouldShowBlock(visibleBlocks.value[nextIndex], nextIndex)) {
      // If we hit a quiz that's not completed, stop here
      const currentBlock = visibleBlocks.value[nextIndex]
      if (currentBlock.type === 'quiz' && !completedCheckpoints.value.has(currentBlock.id)) {
        console.log('You need to complete the checkpoint quiz to continue.')
        // Don't advance past the uncompleted quiz
        return
      }
      nextIndex++
    }
    
    // If we found a visible block, navigate to it
    if (nextIndex < visibleBlocks.value.length && shouldShowBlock(visibleBlocks.value[nextIndex], nextIndex)) {
      activeBlockIndex.value = nextIndex
      scrollToBlock(activeBlockIndex.value)
      
      // Mark the block as being read
      const block = visibleBlocks.value[nextIndex]
      if (block && block.id) {
        readBlocks.value.add(block.id)
      }
    } else {
      console.log('No more accessible blocks. Complete the checkpoint quiz to continue.')
    }
  }
}

const previousBlock = () => {
  if (activeBlockIndex.value > 0) {
    // Find the previous visible block
    let prevIndex = activeBlockIndex.value - 1
    
    // Skip over any locked blocks (going backwards)
    while (prevIndex >= 0 && !shouldShowBlock(visibleBlocks.value[prevIndex], prevIndex)) {
      prevIndex--
    }
    
    // If we found a visible block, navigate to it
    if (prevIndex >= 0) {
      activeBlockIndex.value = prevIndex
      scrollToBlock(activeBlockIndex.value)
    }
  }
}

const scrollToBlock = (index) => {
  // First ensure the block is visible
  if (index < visibleBlocks.value.length) {
    const block = visibleBlocks.value[index]
    console.log(`Attempting to scroll to block ${index}: "${block.title}" (ID: ${block.id})`)
    
    // Check if the block should be visible
    const shouldBeVisible = shouldShowBlock(block, index)
    console.log(`Block visibility check: ${shouldBeVisible ? 'VISIBLE' : 'HIDDEN'}`)
    
    if (!shouldBeVisible) {
      console.warn(`Cannot scroll to hidden block ${index}. Need to complete previous checkpoints.`)
      return
    }
  }
  
  // Set active block index immediately
  activeBlockIndex.value = index
  
  // Use nextTick to ensure DOM is updated with new active block
  nextTick(() => {
    // Force a complete DOM update by using requestAnimationFrame
    requestAnimationFrame(() => {
      const targetElement = document.querySelector(`[data-block-id="${visibleBlocks.value[index].id}"]`)
      console.log(`Target element found: ${!!targetElement}`)
      
      if (targetElement && contentArea.value) {
        // Check if element is actually visible
        const computedStyle = window.getComputedStyle(targetElement)
        const isVisible = computedStyle.display !== 'none'
        console.log(`Element display status: ${isVisible ? 'shown' : 'hidden'}`)
        
        if (!isVisible) {
          console.error(`Target block is hidden by v-show. Cannot scroll to hidden element.`)
          return
        }
        
        // Simple approach: scroll directly to the element
        const rect = targetElement.getBoundingClientRect()
        const containerRect = contentArea.value.getBoundingClientRect()
        const currentScroll = contentArea.value.scrollTop
        
        // Calculate the position to scroll to
        const targetScroll = currentScroll + rect.top - containerRect.top - 100 // 100px padding from top
        
        console.log(`Scroll calculation:`, {
          currentScroll,
          elementTop: rect.top,
          containerTop: containerRect.top,
          targetScroll
        })
        
        // Perform the scroll
        contentArea.value.scrollTo({
          top: Math.max(0, targetScroll),
          behavior: 'smooth'
        })
        
        // Force the block to be "in view" after scroll completes
        setTimeout(() => {
          // Mark the block as read
          if (visibleBlocks.value[index] && visibleBlocks.value[index].id) {
            readBlocks.value.add(visibleBlocks.value[index].id)
          }
        }, 500)
      } else {
        console.error(`Failed to find target element or content area`, {
          targetElement: !!targetElement,
          contentArea: !!contentArea.value,
          blockId: visibleBlocks.value[index]?.id
        })
      }
    })
  })
}

const startQuiz = (quizBlock) => {
  currentQuiz.value = quizBlock
  currentQuestionIndex.value = 0
  selectedOptions.value = []
  showResults.value = false
  inQuizMode.value = true
  
  // Clear previous quiz scores for this quiz to avoid accumulation
  quizScores.value[quizBlock.id] = []
  
  console.log('Starting quiz:', {
    quizId: quizBlock.id,
    questionCount: quizBlock.content.questions.length,
    title: quizBlock.title
  })
}

// TEMPORARY: Bypass quiz for development testing - REMOVE IN PRODUCTION
const bypassQuiz = (quizBlock, shouldPass) => {
  console.log(`🔧 DEBUG: Bypassing quiz "${quizBlock.title}" with ${shouldPass ? 'PASS' : 'FAIL'}`)
  
  // Set the quiz as current
  currentQuiz.value = quizBlock
  lastCompletedQuiz.value = { ...quizBlock }
  
  // Create fake quiz results
  const questionCount = quizBlock.content.questions.length
  const correctCount = shouldPass ? questionCount : Math.floor(questionCount * 0.4) // 40% for fail
  const fakeResults = []
  
  for (let i = 0; i < questionCount; i++) {
    fakeResults.push({
      questionIndex: i,
      correct: i < correctCount
    })
  }
  
  // Store the fake results
  quizScores.value[quizBlock.id] = fakeResults
  
  // Mark quiz block as read
  readBlocks.value.add(quizBlock.id)
  
  // Calculate score
  const score = correctCount / questionCount
  const percentage = Math.round(score * 100)
  
  // Prepare results data
  quizResultData.value = {
    percentage,
    passed: score >= 0.7,
    correctCount,
    totalCount: questionCount,
    message: '',
    isRemedial: false
  }
  
  // Set appropriate message
  if (score >= 0.7) {
    // Passed
    completedCheckpoints.value.add(quizBlock.id)
    quizResultData.value.message = "Excellent work! You've unlocked the next section. Keep up the great progress!"
    console.log('Quiz bypassed with PASS! Added to completed checkpoints:', quizBlock.id)
    
    // Find and navigate to the first new block
    const quizBlockIndex = visibleBlocks.value.findIndex(b => b.id === quizBlock.id)
    let firstNewBlockIndex = -1
    for (let i = quizBlockIndex + 1; i < visibleBlocks.value.length; i++) {
      if (shouldShowBlock(visibleBlocks.value[i], i)) {
        firstNewBlockIndex = i
        break
      }
    }
    
    if (firstNewBlockIndex >= 0) {
      activeBlockIndex.value = firstNewBlockIndex
      setTimeout(() => {
        scrollToBlock(firstNewBlockIndex)
        // Force an additional scroll after a delay to ensure proper positioning
        setTimeout(() => {
          const contentEl = contentArea.value
          if (contentEl) {
            // Find the active block element
            const activeEl = contentEl.querySelector('.content-block.is-active')
            if (activeEl) {
              const rect = activeEl.getBoundingClientRect()
              const containerRect = contentEl.getBoundingClientRect()
              const targetScroll = contentEl.scrollTop + rect.top - containerRect.top - 50
              
              console.log('Force scroll to active block:', {
                activeBlockTitle: visibleBlocks.value[firstNewBlockIndex].title,
                targetScroll
              })
              
              contentEl.scrollTo({
                top: Math.max(0, targetScroll),
                behavior: 'smooth'
              })
            }
          }
        }, 800)
      }, 300)
    }
  } else if (score >= 0.6) {
    quizResultData.value.message = "You're almost there! Review the material once more and give it another try."
  } else {
    quizResultData.value.message = "Let's review the material together. Understanding these concepts is important for your success."
  }
  
  // Show results modal
  showQuizResults.value = true
}

const exitQuiz = () => {
  inQuizMode.value = false
  currentQuiz.value = null
}

const selectOption = (option) => {
  if (showResults.value) return
  
  // For single choice questions
  selectedOptions.value = [option]
}

const submitAnswer = () => {
  showResults.value = true
  
  // Save quiz score
  if (!quizScores.value[currentQuiz.value.id]) {
    quizScores.value[currentQuiz.value.id] = []
  }
  quizScores.value[currentQuiz.value.id].push({
    questionIndex: currentQuestionIndex.value,
    correct: isCorrect.value
  })
}

const nextQuestion = () => {
  if (isLastQuestion.value) {
    finishQuiz()
  } else {
    currentQuestionIndex.value++
    selectedOptions.value = []
    showResults.value = false
  }
}

const finishQuiz = () => {
  // Store quiz reference before clearing it
  const quizId = currentQuiz.value.id
  const quizBlock = currentQuiz.value
  
  // Store for remedial use
  lastCompletedQuiz.value = { ...quizBlock }
  
  // Calculate score
  const quizResults = quizScores.value[quizId] || []
  const actualQuestionCount = quizBlock.content.questions.length
  
  // Only count results up to the actual number of questions (in case of duplicate submissions)
  const validResults = quizResults.slice(0, actualQuestionCount)
  const correctCount = validResults.filter(r => r.correct).length
  const totalCount = Math.min(validResults.length, actualQuestionCount)
  const score = totalCount > 0 ? correctCount / totalCount : 0
  const percentage = Math.round(score * 100)
  
  console.log('Quiz finished:', {
    quizId,
    quizResults: validResults,
    correctCount,
    totalCount,
    actualQuestionCount,
    percentage
  })
  
  // Mark quiz block as read
  readBlocks.value.add(quizId)
  
  // Prepare results data - use actual question count from quiz
  quizResultData.value = {
    percentage,
    passed: score >= 0.7,
    correctCount,
    totalCount: actualQuestionCount, // Use the actual number of questions in the quiz
    message: ''
  }
  
  // Different messages for remedial vs regular quizzes
  if (currentMode.value === 'remedial') {
    if (score >= 0.7) {
      quizResultData.value.message = "Great job! You've mastered these concepts. Ready to continue to learn?"
      // Don't add remedial quizzes to completed checkpoints
    } else {
      quizResultData.value.message = "Keep practicing! You're making progress. Let's review these concepts once more."
    }
  } else {
    if (score >= 0.7) {
      // Passed - only add checkpoint for non-remedial quizzes
      completedCheckpoints.value.add(quizId)
      quizResultData.value.message = "Excellent work! You've unlocked the next section. Keep up the great progress!"
      console.log('Quiz passed! Added to completed checkpoints:', quizId)
      console.log('All completed checkpoints:', Array.from(completedCheckpoints.value))
      
      // Force Vue to update by triggering a reactive change
      const quizBlockIndex = visibleBlocks.value.findIndex(b => b.id === quizId)
      
      // Find the first new block that should now be visible after this quiz
      let firstNewBlockIndex = -1
      for (let i = quizBlockIndex + 1; i < visibleBlocks.value.length; i++) {
        if (shouldShowBlock(visibleBlocks.value[i], i)) {
          firstNewBlockIndex = i
          break
        }
      }
      
      console.log('Quiz completion navigation:', {
        quizBlockIndex,
        firstNewBlockIndex,
        firstNewBlockTitle: firstNewBlockIndex >= 0 ? visibleBlocks.value[firstNewBlockIndex].title : 'none'
      })
      
      // If we found a new block to show, navigate to it immediately
      if (firstNewBlockIndex >= 0) {
        // Set the active block index
        activeBlockIndex.value = firstNewBlockIndex
        
        // Scroll to the new block after a brief delay to ensure DOM updates
        setTimeout(() => {
          scrollToBlock(firstNewBlockIndex)
        }, 300)
      }
      
      nextTick(() => {
        // Log ALL blocks and their visibility status
        console.log('=== Block Visibility After Quiz Completion ===')
        visibleBlocks.value.forEach((block, index) => {
          const isVisible = shouldShowBlock(block, index)
          console.log(`Block ${index}: ${block.title}`)
          console.log(`  - Type: ${block.type}`)
          console.log(`  - Should Show: ${isVisible}`)
          console.log(`  - ID: ${block.id}`)
        })
        console.log('=== End Block Visibility ===')
      })
    } else if (score >= 0.6) {
      // Close but not quite
      quizResultData.value.message = "You're almost there! Review the material once more and give it another try."
    } else {
      // Need more practice
      quizResultData.value.message = "Let's review the material together. Understanding these concepts is important for your success."
    }
  }
  
  // Store the current mode for the results modal
  const wasInRemedialMode = currentMode.value === 'remedial'
  quizResultData.value.isRemedial = wasInRemedialMode
  
  // Store quiz index for navigation
  const currentQuizIndex = visibleBlocks.value.findIndex(b => b.id === quizId)
  
  // Exit quiz mode first
  exitQuiz()
  
  // Show results modal
  showQuizResults.value = true
  
  // Show completion if all blocks read (only for regular mode)
  if (allBlocksRead.value && !wasInRemedialMode) {
    // Topic completed
    userProgress.value.completedTopics.add(currentTopic.value.id)
  }
}

const goToNextTopic = () => {
  // Find next topic
  const allTopics = []
  domains.value.forEach(domain => {
    domain.lessons.forEach(lesson => {
      lesson.topics.forEach(topic => {
        allTopics.push({ domain, lesson, topic })
      })
    })
  })
  
  const currentIndex = allTopics.findIndex(t => t.topic.id === currentTopic.value.id)
  if (currentIndex < allTopics.length - 1) {
    const next = allTopics[currentIndex + 1]
    loadTopic(next.domain, next.lesson, next.topic)
  }
}

const toggleMenu = () => {
  showMenu.value = !showMenu.value
}

const closeStudy = () => {
  // Save progress
  saveProgress()
  
  // Navigate back or to dashboard
  router.visit('/learn')
}

const getDomainProgress = (domain) => {
  const totalTopics = domain.lessons.reduce((sum, lesson) => sum + lesson.topics.length, 0)
  const completedTopics = domain.lessons.reduce((sum, lesson) => {
    return sum + lesson.topics.filter(t => userProgress.value.completedTopics.has(t.id)).length
  }, 0)
  return Math.round((completedTopics / totalTopics) * 100)
}

const navigateToDomain = (domain) => {
  const firstLesson = domain.lessons[0]
  const firstTopic = firstLesson.topics[0]
  loadTopic(domain, firstLesson, firstTopic)
}

const navigateToTopic = (domain, lesson, topic) => {
  loadTopic(domain, lesson, topic)
  // Auto-expand current domain and lesson
  expandedDomains.value.add(domain.id)
  expandedLessons.value.add(lesson.id)
}

const toggleDomain = (domainId) => {
  if (expandedDomains.value.has(domainId)) {
    expandedDomains.value.delete(domainId)
  } else {
    expandedDomains.value.add(domainId)
  }
}

const toggleLesson = (lessonId) => {
  if (expandedLessons.value.has(lessonId)) {
    expandedLessons.value.delete(lessonId)
  } else {
    expandedLessons.value.add(lessonId)
  }
}

const getLessonProgress = (lesson) => {
  const completedTopics = lesson.topics.filter(t => userProgress.value.completedTopics.has(t.id)).length
  return lesson.topics.length > 0 ? Math.round((completedTopics / lesson.topics.length) * 100) : 0
}

const saveProgress = () => {
  // Save to localStorage (or API)
  const progressData = {
    completedTopics: Array.from(userProgress.value.completedTopics),
    completedBlocks: Array.from(userProgress.value.completedBlocks),
    quizScores: quizScores.value,
    currentLevel: userProgress.value.currentLevel,
    lastAccessed: new Date().toISOString()
  }
  localStorage.setItem('cissp_progress', JSON.stringify(progressData))
}

const loadProgress = () => {
  const saved = localStorage.getItem('cissp_progress')
  if (saved) {
    const data = JSON.parse(saved)
    userProgress.value.completedTopics = new Set(data.completedTopics || [])
    userProgress.value.completedBlocks = new Set(data.completedBlocks || [])
    quizScores.value = data.quizScores || {}
    userProgress.value.currentLevel = data.currentLevel || 'beginner'
    
    // If returning user, skip onboarding
    if (data.completedTopics && data.completedTopics.length > 0) {
      showOnboarding.value = false
      loadFirstTopic() // Or load last accessed topic
    }
  }
}

// Quiz Results Modal Methods
const closeQuizResults = () => {
  showQuizResults.value = false
}

const proceedToNextSection = () => {
  showQuizResults.value = false
  
  // If this was a remedial quiz, exit remedial mode and return to learn mode
  if (quizResultData.value.isRemedial) {
    exitRemedialMode()
    // Return to where we were in the regular learn flow
    return
  }
  
  // The navigation should already have been handled in finishQuiz()
  // This is just called when the user clicks "Continue" in the results modal
  // So we just need to ensure we're scrolled to the right place
  
  // Double-check that we're showing the right content
  const currentBlock = visibleBlocks.value[activeBlockIndex.value]
  console.log('Continue clicked - current active block:', {
    index: activeBlockIndex.value,
    title: currentBlock?.title,
    type: currentBlock?.type
  })
  
  // Force a scroll to the current active block
  scrollToBlock(activeBlockIndex.value)
}

const reviewContent = () => {
  console.log('Review Material button clicked')
  // Start remedial mode instead of just going back
  startRemedialMode()
}

const retakeQuiz = () => {
  showQuizResults.value = false
  
  // Find the most recent quiz block near active position
  const currentIndex = activeBlockIndex.value
  let quizBlock = null
  
  // Look backwards from current position for a quiz
  for (let i = currentIndex; i >= 0; i--) {
    if (visibleBlocks.value[i].type === 'quiz') {
      quizBlock = visibleBlocks.value[i]
      break
    }
  }
  
  if (quizBlock) {
    startQuiz(quizBlock)
  }
}

const generateRemedialContent = (quizResults, quizBlock) => {
  console.log('Generating remedial content for:', {
    quizResults,
    quizBlock,
    totalQuestions: quizBlock.content.questions.length
  })
  
  // Analyze which questions were missed
  const missedQuestions = quizResults.filter(r => !r.correct).map(r => r.questionIndex)
  const questions = quizBlock.content.questions
  
  console.log('Missed questions:', missedQuestions)
  
  // Create remedial blocks based on missed topics
  const remedial = []
  
  // Group missed questions by Bloom's level or topic
  const missedTopics = new Set()
  missedQuestions.forEach(index => {
    const question = questions[index]
    if (question.bloom_level) {
      missedTopics.add(question.bloom_level)
    }
  })
  
  // Add focused review content
  remedial.push({
    id: `remedial-intro-${Date.now()}`,
    type: 'text',
    title: '🎯 Focused Review',
    content: {
      markdown: `## Let's Review Key Concepts\n\nBased on your quiz results, let's focus on the areas that need reinforcement:\n\n${
        missedQuestions.length === 0 ? 
        '✅ Great job! You answered all questions correctly.' :
        `📚 You missed ${missedQuestions.length} question${missedQuestions.length > 1 ? 's' : ''}. Let's review those concepts.`
      }\n\n### Your Performance Summary:\n- **Score**: ${quizResultData.value.percentage}%\n- **Correct**: ${quizResultData.value.correctCount}/${quizResultData.value.totalCount}\n- **Areas to Review**: ${Array.from(missedTopics).join(', ') || 'General concepts'}`
    }
  })
  
  // Add specific remedial content for each missed question
  missedQuestions.forEach((qIndex, idx) => {
    const question = questions[qIndex]
    const correctAnswer = question.correct_options[0]
    const correctIndex = question.options.indexOf(correctAnswer)
    
    remedial.push({
      id: `remedial-q${qIndex}-${Date.now()}`,
      type: 'text',
      title: `Review Question ${idx + 1}`,
      content: {
        markdown: `### Understanding: "${question.content}"\n\n#### The Correct Answer:\n**${correctAnswer}**\n\n#### Why This Is Correct:\n${question.justifications[correctIndex]}\n\n#### Key Concept:\nThis question tests your understanding of **${question.bloom_level || 'core concepts'}**. ${
          question.bloom_level === 'Remember' ? 
          'This is foundational knowledge you need to memorize.' :
          question.bloom_level === 'Apply' ?
          'This requires applying principles to real scenarios.' :
          question.bloom_level === 'Evaluate' ?
          'This involves making judgments based on ethical criteria.' :
          'Understanding this concept is crucial for the exam.'
        }\n\n💡 **Study Tip**: ${
          question.bloom_level === 'Remember' ?
          'Create flashcards or mnemonics to help remember these facts.' :
          'Practice with more scenarios to strengthen your application skills.'
        }`
      }
    })
  })
  
  // Add a mini practice quiz with similar questions
  if (missedQuestions.length > 0) {
    remedial.push({
      id: `remedial-practice-${Date.now()}`,
      type: 'quiz',
      title: 'Practice Quiz - Reinforcement',
      content: {
        instructions: 'Test your understanding with these practice questions',
        type_id: 1,
        questions: missedQuestions.slice(0, 3).map((qIndex, idx) => {
          const originalQ = questions[qIndex]
          // Create a similar but different question
          return {
            id: `practice-q${idx}`,
            content: originalQ.content + ' (Practice Version)',
            options: [...originalQ.options].sort(() => Math.random() - 0.5), // Shuffle options
            correct_options: originalQ.correct_options,
            justifications: originalQ.justifications,
            bloom_level: originalQ.bloom_level
          }
        })
      }
    })
  }
  
  // Add encouragement and next steps
  remedial.push({
    id: `remedial-next-${Date.now()}`,
    type: 'text',
    title: '🚀 Next Steps',
    content: {
      markdown: `## Ready to Continue?\n\n${
        quizResultData.value.percentage >= 60 ?
        "You're making good progress! With a bit more practice, you'll master these concepts." :
        "Don't be discouraged! It takes time to learn, and each attempt makes you stronger."
      }\n\n### Your Options:\n\n1. **Review the Material Again** - Go back through the study content at your own pace\n2. **Try More Practice Questions** - Build confidence with additional examples\n3. **Retake the Quiz** - Test your improved understanding\n\n### Remember:\n- 🎯 Focus on understanding, not memorization\n- 📝 Take notes on concepts that challenge you\n- 🔄 Repetition strengthens retention\n- 💪 Every expert was once a beginner\n\n**You've got this!** 🌟`
    }
  })
  
  return remedial
}

const startRemedialMode = () => {
  showQuizResults.value = false
  
  // Use the stored quiz reference
  const quizBlock = lastCompletedQuiz.value
  if (!quizBlock) {
    console.error('No quiz block found for remedial mode')
    return
  }
  
  const quizId = quizBlock.id
  const quizResults = quizScores.value[quizId] || []
  
  console.log('Starting remedial mode:', {
    quizId,
    quizResults,
    quizBlock
  })
  
  if (quizResults.length > 0) {
    remedialBlocks.value = generateRemedialContent(quizResults, quizBlock)
    currentRemedialIndex.value = 0
    showRemedialContent.value = true
    currentMode.value = 'remedial'
    console.log('Remedial blocks generated:', remedialBlocks.value.length)
    console.log('Current mode:', currentMode.value)
    console.log('Show remedial content:', showRemedialContent.value)
    
    // Scroll to top to show remedial content
    nextTick(() => {
      if (contentArea.value) {
        contentArea.value.scrollTop = 0
      }
    })
  } else {
    console.error('No quiz results found for remedial content')
  }
}

const exitRemedialMode = () => {
  showRemedialContent.value = false
  currentMode.value = 'learn'
  remedialBlocks.value = []
  currentRemedialIndex.value = 0
}

const nextRemedialBlock = () => {
  if (currentRemedialIndex.value < remedialBlocks.value.length - 1) {
    currentRemedialIndex.value++
  } else {
    // Finished remedial content
    exitRemedialMode()
  }
}

const previousRemedialBlock = () => {
  if (currentRemedialIndex.value > 0) {
    currentRemedialIndex.value--
  }
}

// Debug Methods (keeping for backward compatibility)
const debugNavigateToBlock = (index) => {
  if (shouldShowBlock(visibleBlocks.value[index], index)) {
    activeBlockIndex.value = index
    scrollToBlock(index)
  } else {
    console.log('Cannot navigate to locked block')
  }
}

const debugResetProgress = () => {
  if (confirm('Reset all progress? This will clear all completed checkpoints and read blocks.')) {
    completedCheckpoints.value.clear()
    readBlocks.value.clear()
    activeBlockIndex.value = 0
    currentMode.value = 'learn'
    showRemedialContent.value = false
    remedialBlocks.value = []
    quizScores.value = {}
    console.log('Progress reset')
  }
}

const debugCompleteAllCheckpoints = () => {
  visibleBlocks.value.forEach((block, index) => {
    if (block.type === 'quiz') {
      completedCheckpoints.value.add(block.id)
    }
    readBlocks.value.add(block.id)
  })
  console.log('All checkpoints completed')
}

const debugShowAllBlocks = () => {
  // This would require a debug override flag
  console.log('Toggle all blocks visibility - not implemented yet')
}

// Helper method to check if block is accessible for current user level
const isBlockAccessibleForUser = (block) => {
  if (!block.difficulty_levels || block.difficulty_levels.length === 0) {
    return true // All levels
  }
  return block.difficulty_levels.includes(userProgress.value.currentLevel)
}

// Get count of accessible blocks
const getAccessibleBlockCount = () => {
  return visibleBlocks.value.filter(block => isBlockAccessibleForUser(block)).length
}

// Get count of accessible blocks from all blocks
const getAccessibleBlockCountFromAll = () => {
  return allBlocks.value.filter(block => isBlockAccessibleForUser(block)).length
}

// Get active block index in all blocks array
const getActiveBlockIndexInAll = () => {
  if (activeBlockIndex.value < 0 || activeBlockIndex.value >= visibleBlocks.value.length) {
    return -1
  }
  const activeBlock = visibleBlocks.value[activeBlockIndex.value]
  return allBlocks.value.findIndex(block => block.id === activeBlock.id)
}

// Navigate to a specific block
const navigateToBlock = (index) => {
  if (index >= 0 && index < visibleBlocks.value.length && shouldShowBlock(visibleBlocks.value[index], index)) {
    activeBlockIndex.value = index
    scrollToBlock(index)
    
    // Mark the block as being read
    const block = visibleBlocks.value[index]
    if (block && block.id) {
      readBlocks.value.add(block.id)
    }
    
    // Auto-scroll progress sidebar to active block
    nextTick(() => {
      scrollProgressSidebarToActiveBlock()
    })
  }
}

// Navigate to a block from all blocks view
const navigateToAllBlock = (allBlockIndex) => {
  const block = allBlocks.value[allBlockIndex]
  if (!block) return
  
  // Find the block in visible blocks
  const visibleIndex = visibleBlocks.value.findIndex(vb => vb.id === block.id)
  if (visibleIndex >= 0) {
    navigateToBlock(visibleIndex)
  }
}

// Check if block is accessible from all blocks
const isAllBlockAccessible = (block, allBlockIndex) => {
  // Check if block is in visible blocks (matches user level)
  const isInVisible = visibleBlocks.value.some(vb => vb.id === block.id)
  if (!isInVisible) return false
  
  // Find its index in visible blocks
  const visibleIndex = visibleBlocks.value.findIndex(vb => vb.id === block.id)
  if (visibleIndex < 0) return false
  
  // Check if it should be shown (not locked by checkpoints)
  return shouldShowBlock(visibleBlocks.value[visibleIndex], visibleIndex)
}

// Get checkpoint number for quiz blocks
const getCheckpointNumber = (blockIndex) => {
  let checkpointCount = 0
  for (let i = 0; i <= blockIndex; i++) {
    if (visibleBlocks.value[i].type === 'quiz') {
      checkpointCount++
    }
  }
  return checkpointCount
}

// Get block type label
const getBlockTypeLabel = (type) => {
  const labels = {
    text: 'Content',
    quiz: 'Checkpoint',
    case_study: 'Case Study',
    video: 'Video',
    interactive: 'Interactive'
  }
  return labels[type] || 'Content'
}

// Check if block should show in debug view (considering checkpoints)
const shouldShowBlockInDebug = (block, index) => {
  // Find all quiz indices in allBlocks
  const quizIndices = allBlocks.value
    .map((b, i) => b.type === 'quiz' ? i : null)
    .filter(i => i !== null)
  
  if (quizIndices.length === 0) return true
  
  const previousQuizIndex = quizIndices.filter(qi => qi < index).pop()
  
  if (previousQuizIndex === undefined) {
    return true
  }
  
  const previousQuiz = allBlocks.value[previousQuizIndex]
  return completedCheckpoints.value.has(previousQuiz.id)
}

// Navigate to block in debug view
const debugNavigateToBlockInAll = (indexInAll) => {
  const block = allBlocks.value[indexInAll]
  
  // Check if block is in visible blocks
  const indexInVisible = visibleBlocks.value.findIndex(b => b.id === block.id)
  
  if (indexInVisible !== -1 && shouldShowBlockInDebug(block, indexInAll)) {
    activeBlockIndex.value = indexInVisible
    scrollToBlock(activeBlockIndex.value)
  } else {
    console.log('Cannot navigate to this block - either not accessible for your level or locked')
  }
}

// Check if a block is in the visible blocks array
const isBlockInVisibleSet = (block) => {
  return visibleBlocks.value.some(b => b.id === block.id)
}

// Check if block is for current user level
const isBlockForUserLevel = (block) => {
  if (!block.difficulty_levels || block.difficulty_levels.length === 0) {
    return true // All levels
  }
  return block.difficulty_levels.includes(userProgress.value.currentLevel)
}

// Check if block should show in all blocks view (considering quiz checkpoints)
const shouldShowBlockInAllView = (block, allBlockIndex) => {
  // First check if the block is available for user's level
  if (!isBlockForUserLevel(block)) {
    return false // Block is not for this level
  }
  
  // Find the block in visible blocks to check checkpoint locks
  const visibleIndex = visibleBlocks.value.findIndex(vb => vb.id === block.id)
  if (visibleIndex < 0) return false // Not in visible blocks
  
  // Use the regular shouldShowBlock logic for checkpoint checks
  return shouldShowBlock(visibleBlocks.value[visibleIndex], visibleIndex)
}

// Lifecycle
onMounted(() => {
  try {
    detectDevice()
    window.addEventListener('resize', detectDevice)
    loadProgress()
    initializeTheme()
    
    // Log data to debug
    console.log('Study data loaded:', studyData)
    console.log('Domains:', domains.value)
    console.log('Device class:', deviceClass.value)
    console.log('Show onboarding:', showOnboarding.value)
    
    // Check if specific topic requested (can be passed as props if needed)
    // For now, just load normally
  } catch (error) {
    console.error('Error in onMounted:', error)
  }
})

onUnmounted(() => {
  window.removeEventListener('resize', detectDevice)
  saveProgress()
})

// Watch for active block changes
watch(activeBlockIndex, (newIndex) => {
  console.log('Active block index changed to:', newIndex)
  if (newIndex >= 0 && newIndex < visibleBlocks.value.length) {
    const block = visibleBlocks.value[newIndex]
    console.log('Now viewing:', block.title)
    
    // Auto-scroll the progress sidebar to keep active block in view
    scrollProgressSidebarToActiveBlock()
  }
})

// Function to scroll progress sidebar to active block
const scrollProgressSidebarToActiveBlock = () => {
  if (activeBlockIndex.value < 0 || !showProgressSidebar.value) return
  
  // Get the active block in allBlocks
  const activeBlock = visibleBlocks.value[activeBlockIndex.value]
  if (!activeBlock) return
  
  const allBlockIndex = allBlocks.value.findIndex(b => b.id === activeBlock.id)
  if (allBlockIndex < 0) return
  
  // Use nextTick to ensure DOM is updated
  nextTick(() => {
    // Find the active block element in the sidebar
    const sidebarContainer = document.querySelector('.all-blocks-container .blocks-list')
    const activeElement = document.querySelector(`.block-item-compact:nth-child(${allBlockIndex + 1})`)
    
    if (sidebarContainer && activeElement) {
      const containerRect = sidebarContainer.getBoundingClientRect()
      const elementRect = activeElement.getBoundingClientRect()
      
      // Calculate if element is out of view
      const elementTop = elementRect.top - containerRect.top
      const elementBottom = elementRect.bottom - containerRect.top
      const containerHeight = containerRect.height
      
      // Scroll if element is not fully visible
      if (elementTop < 0 || elementBottom > containerHeight) {
        const scrollTop = sidebarContainer.scrollTop + elementTop - (containerHeight / 2) + (elementRect.height / 2)
        
        sidebarContainer.scrollTo({
          top: Math.max(0, scrollTop),
          behavior: 'smooth'
        })
      }
    }
  })
}

// Watch for topic completion status
watch(allBlocksRead, (isComplete) => {
  if (isComplete) {
    console.log('Topic marked as complete. Debug info:')
    console.log('- Total blocks:', visibleBlocks.value.length)
    console.log('- Read blocks:', Array.from(readBlocks.value))
    console.log('- Checkpoints:', visibleBlocks.value.filter(b => b.type === 'quiz').map(b => ({
      id: b.id,
      title: b.title,
      completed: completedCheckpoints.value.has(b.id)
    })))
  }
})

// Auto-save progress
watch([readBlocks, quizScores], () => {
  saveProgress()
}, { deep: true })
</script>

<style lang="scss">
// Design Tokens - Light Theme (Default)
:root {
  // Colors
  --primary-color: #3b82f6;
  --primary-hover: #2563eb;
  --primary-rgb: 59, 130, 246;
  --success-color: #10b981;
  --success-bg: #10b98120;
  --warning-color: #f59e0b;
  --warning-bg: #f59e0b20;
  --danger-color: #ef4444;
  --danger-bg: #ef444420;
  
  // Backgrounds
  --background: #ffffff;
  --background-rgb: 255, 255, 255;
  --surface: #f8fafc;
  --surface-hover: #f1f5f9;
  --surface-active: #e2e8f0;
  
  // Text
  --text-primary: #0f172a;
  --text-secondary: #64748b;
  --text-tertiary: #94a3b8;
  
  // Borders
  --border-color: #e2e8f0;
  --border-hover: #cbd5e1;
  
  // Shadows
  --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  
  // Radius
  --radius-sm: 0.375rem;
  --radius-md: 0.5rem;
  --radius-lg: 0.75rem;
  --radius-xl: 1rem;
  --radius-2xl: 1.5rem;
  
  // Difficulty colors
  --beginner-color: #10b981;
  --intermediate-color: #f59e0b;
  --advanced-color: #ef4444;
}

// Dark Theme
.dark {
  // Colors
  --primary-color: #60a5fa;
  --primary-hover: #3b82f6;
  --primary-rgb: 96, 165, 250;
  --success-color: #34d399;
  --success-bg: #34d39920;
  --warning-color: #fbbf24;
  --warning-bg: #fbbf2420;
  --danger-color: #f87171;
  --danger-bg: #f8717120;
  
  // Backgrounds
  --background: #0f172a;
  --background-rgb: 15, 23, 42;
  --surface: #1e293b;
  --surface-hover: #334155;
  --surface-active: #475569;
  
  // Text
  --text-primary: #f1f5f9;
  --text-secondary: #94a3b8;
  --text-tertiary: #64748b;
  
  // Borders
  --border-color: #334155;
  --border-hover: #475569;
  
  // Shadows (darker for dark mode)
  --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.2);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
  --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.2);
  --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.3);
}

// Base styles
.study-flow {
  width: 100%;
  height: 100vh;
  overflow: hidden;
  background: var(--background);
  color: var(--text-primary);
  font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Segoe UI', sans-serif;
  position: relative;
}

/* Prose styling to match StudyNotes */
.prose {
  color: var(--text-primary);
  max-width: none;
  
  h1, h2, h3, h4, h5, h6 {
    color: var(--text-primary);
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 1rem;
  }
  
  h1 { font-size: 2rem; line-height: 1.3; }
  h2 { font-size: 1.5rem; line-height: 1.4; }
  h3 { font-size: 1.25rem; line-height: 1.5; }
  h4 { font-size: 1.125rem; line-height: 1.5; }
  
  p {
    margin-bottom: 1.5rem;
    line-height: 1.75;
  }
  
  strong {
    color: var(--text-primary);
    font-weight: 600;
  }
  
  ul, ol {
    margin-bottom: 1.5rem;
    padding-left: 1.5rem;
    
    li {
      margin-bottom: 0.5rem;
      line-height: 1.7;
    }
  }
  
  blockquote {
    border-left-width: 4px;
    border-left-color: var(--primary-color);
    padding: 1rem 1.5rem;
    margin: 1.5rem 0;
    border-radius: 0 8px 8px 0;
    background: var(--surface);
    font-style: italic;
  }
  
  code {
    background: var(--surface);
    color: var(--primary-color);
    padding: 0.125rem 0.375rem;
    border-radius: 4px;
    font-size: 0.875rem;
    font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Roboto Mono', monospace;
  }
  
  pre {
    background: var(--surface);
    padding: 1.5rem;
    border-radius: 12px;
    overflow-x: auto;
    margin: 1.5rem 0;
    box-shadow: var(--shadow-sm);
    
    code {
      background: none;
      color: inherit;
      padding: 0;
    }
  }
  
  a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    
    &:hover {
      text-decoration: underline;
    }
  }
  
  hr {
    border: none;
    border-top: 2px solid var(--border-color);
    margin: 2rem 0;
  }
}

/* Dark mode prose adjustments */
.dark .prose,
.prose-invert {
  color: #e5e7eb;
  
  h1, h2, h3, h4, h5, h6, strong {
    color: #f3f4f6;
  }
  
  p, li {
    color: #d1d5db;
  }
  
  blockquote {
    background: rgba(55, 65, 81, 0.5);
    color: #d1d5db;
  }
  
  code {
    background: rgba(55, 65, 81, 0.5);
    color: #a78bfa;
  }
  
  pre {
    background: #1f2937;
    color: #e5e7eb;
  }
  
  a {
    color: #60a5fa;
    
    &:hover {
      color: #93bbfc;
    }
  }
}

/* Utility classes for Tailwind-like styling */
.rounded-2xl { border-radius: 1.5rem; }
.p-8 { padding: 2rem; }
.shadow-lg { box-shadow: var(--shadow-lg); }
.shadow-xl { box-shadow: var(--shadow-xl); }
.transform { transform: translateZ(0); }
.transition-all { transition: all 0.3s ease; }
.hover\:-translate-y-0\.5:hover { transform: translateY(-0.125rem); }
.duration-300 { transition-duration: 300ms; }
.border { border-width: 1px; }
.border-2 { border-width: 2px; }
.bg-white { background-color: #ffffff; }
.bg-gray-700 { background-color: #374151; }
.border-gray-100 { border-color: #f3f4f6; }
.border-gray-700 { border-color: #374151; }
.flex { display: flex; }
.items-center { align-items: center; }
.justify-between { justify-content: space-between; }
.gap-2 { gap: 0.5rem; }
.gap-3 { gap: 0.75rem; }
.gap-4 { gap: 1rem; }
.mb-4 { margin-bottom: 1rem; }
.mb-6 { margin-bottom: 1.5rem; }
.pb-4 { padding-bottom: 1rem; }
.border-b { border-bottom-width: 1px; }
.border-gray-200 { border-color: #e5e7eb; }
.dark\:border-gray-600:is(.dark *) { border-color: #4b5563; }
.text-xl { font-size: 1.25rem; }
.text-lg { font-size: 1.125rem; }
.text-sm { font-size: 0.875rem; }
.text-xs { font-size: 0.75rem; }
.font-bold { font-weight: 700; }
.font-semibold { font-weight: 600; }
.uppercase { text-transform: uppercase; }
.rounded-full { border-radius: 9999px; }
.bg-blue-500 { background-color: #3b82f6; }
.bg-green-500 { background-color: #10b981; }
.text-white { color: #ffffff; }
.w-10 { width: 2.5rem; }
.h-10 { height: 2.5rem; }
.w-12 { width: 3rem; }
.h-12 { height: 3rem; }
.w-6 { width: 1.5rem; }
.h-6 { height: 1.5rem; }
.px-3 { padding-left: 0.75rem; padding-right: 0.75rem; }
.py-1 { padding-top: 0.25rem; padding-bottom: 0.25rem; }
.bg-green-100 { background-color: #d1fae5; }
.bg-yellow-100 { background-color: #fef3c7; }
.bg-red-100 { background-color: #fee2e2; }
.text-green-800 { color: #065f46; }
.text-yellow-800 { color: #92400e; }
.text-red-800 { color: #991b1b; }
.dark\:bg-green-900\/30:is(.dark *) { background-color: rgba(6, 78, 59, 0.3); }
.dark\:bg-yellow-900\/30:is(.dark *) { background-color: rgba(120, 53, 15, 0.3); }
.dark\:bg-red-900\/30:is(.dark *) { background-color: rgba(127, 29, 29, 0.3); }
.dark\:text-green-400:is(.dark *) { color: #34d399; }
.dark\:text-yellow-400:is(.dark *) { color: #fbbf24; }
.dark\:text-red-400:is(.dark *) { color: #f87171; }
.border-green-200 { border-color: #a7f3d0; }
.border-yellow-200 { border-color: #fde68a; }
.border-red-200 { border-color: #fecaca; }
.dark\:border-green-800:is(.dark *) { border-color: #065f46; }
.dark\:border-yellow-800:is(.dark *) { border-color: #92400e; }
.dark\:border-red-800:is(.dark *) { border-color: #991b1b; }
.bg-gradient-to-r { background-image: linear-gradient(to right, var(--tw-gradient-stops)); }
.from-purple-50 { --tw-gradient-from: #f5f3ff; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
.to-pink-50 { --tw-gradient-to: #fdf2f8; }
.dark\:from-purple-900\/20:is(.dark *) { --tw-gradient-from: rgba(76, 29, 149, 0.2); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
.dark\:to-pink-900\/20:is(.dark *) { --tw-gradient-to: rgba(131, 24, 67, 0.2); }
.border-purple-200 { border-color: #e9d5ff; }
.dark\:border-purple-800:is(.dark *) { border-color: #6b21a8; }
.text-purple-600 { color: #9333ea; }
.dark\:text-purple-400:is(.dark *) { color: #c084fc; }
.text-purple-700 { color: #6b21a8; }
.dark\:text-purple-300:is(.dark *) { color: #d8b4fe; }
.m-0 { margin: 0; }
.bg-green-50 { background-color: #f0fdf4; }
.bg-blue-50 { background-color: #eff6ff; }
.dark\:bg-green-900\/20:is(.dark *) { background-color: rgba(20, 83, 45, 0.2); }
.dark\:bg-blue-900\/20:is(.dark *) { background-color: rgba(30, 58, 138, 0.2); }
.border-blue-200 { border-color: #bfdbfe; }
.dark\:border-blue-800:is(.dark *) { border-color: #1e40af; }
.text-green-600 { color: #059669; }
.text-blue-600 { color: #2563eb; }
.dark\:text-green-300:is(.dark *) { color: #86efac; }
.dark\:text-blue-300:is(.dark *) { color: #93c5fd; }
.text-green-800 { color: #166534; }
.text-blue-800 { color: #1e40af; }
.dark\:text-green-200:is(.dark *) { color: #bbf7d0; }
.dark\:text-blue-200:is(.dark *) { color: #bfdbfe; }

// Animations
@keyframes fade-scale-in {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.fade-scale-enter-active {
  animation: fade-scale-in 0.3s ease-out;
}

.fade-scale-leave-active {
  animation: fade-scale-in 0.3s ease-out reverse;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}

.slide-fade-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}

.slide-up-enter-active,
.slide-up-leave-active {
  transition: transform 0.3s ease;
}

.slide-up-enter-from,
.slide-up-leave-to {
  transform: translateY(100%);
}

.slide-left-enter-active,
.slide-left-leave-active {
  transition: transform 0.3s ease;
}

.slide-left-enter-from,
.slide-left-leave-to {
  transform: translateX(-100%);
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

// Onboarding Screen
.onboarding-screen {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background: linear-gradient(135deg, var(--surface) 0%, var(--background) 100%);
  overflow-y: auto;

  .onboarding-content {
    max-width: 400px;
    width: 100%;
    text-align: center;
    margin: auto 0;
    padding: 2rem 0;
  }

  .logo-area {
    margin-bottom: 2rem;

    .icon-badge {
      width: 60px;
      height: 60px;
      margin: 0 auto 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      background: var(--primary-color);
      border-radius: var(--radius-xl);
      color: white;
    }

    h1 {
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0 0 0.25rem;
    }

    .subtitle {
      color: var(--text-secondary);
      font-size: 0.875rem;
    }
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
    margin-bottom: 2rem;

    .stat {
      padding: 1rem;
      background: var(--surface);
      border-radius: var(--radius-md);

      .stat-value {
        display: block;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-color);
      }

      .stat-label {
        display: block;
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
      }
    }
  }

  .action-area {
    .primary-action,
    .secondary-action {
      width: 100%;
      padding: 1rem;
      border: none;
      border-radius: var(--radius-lg);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      text-align: left;
      position: relative;

      .icon {
        font-size: 1.5rem;
        margin-right: 1rem;
      }

      .subtext {
        display: block;
        font-size: 0.875rem;
        font-weight: 400;
        color: var(--text-secondary);
        margin-top: 0.25rem;
      }
    }

    .primary-action {
      background: var(--primary-color);
      color: white;

      &:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }

      .subtext {
        color: rgba(255, 255, 255, 0.8);
      }
    }

    .secondary-action {
      background: var(--surface);
      color: var(--text-primary);

      &:hover {
        background: var(--border-color);
      }
    }

    .text-action {
      background: none;
      border: none;
      color: var(--primary-color);
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      padding: 0.5rem;

      &:hover {
        text-decoration: underline;
      }
    }
    
    .journey-title {
      font-size: 1.125rem;
      font-weight: 600;
      margin-bottom: 1rem;
      text-align: center;
      color: var(--text-primary);
    }
    
    .journey-options {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }
    
    .journey-btn {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      padding: 1rem;
      background: var(--surface);
      border: 2px solid transparent;
      border-radius: var(--radius-lg);
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: left;
      width: 100%;
      
      &:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }
      
      &.beginner {
        &:hover {
          border-color: var(--success-color);
          background: rgba(52, 199, 89, 0.05);
        }
        
        .journey-icon {
          background: rgba(52, 199, 89, 0.1);
          color: var(--success-color);
        }
      }
      
      &.intermediate {
        &:hover {
          border-color: var(--warning-color);
          background: rgba(255, 149, 0, 0.05);
        }
        
        .journey-icon {
          background: rgba(255, 149, 0, 0.1);
          color: var(--warning-color);
        }
      }
      
      &.advanced {
        &:hover {
          border-color: var(--danger-color);
          background: rgba(255, 59, 48, 0.05);
        }
        
        .journey-icon {
          background: rgba(255, 59, 48, 0.1);
          color: var(--danger-color);
        }
      }
      
      .journey-icon {
        font-size: 1.5rem;
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }
      
      .journey-content {
        flex: 1;
        
        h4 {
          font-size: 1rem;
          font-weight: 600;
          margin: 0 0 0.25rem;
          color: var(--text-primary);
        }
        
        p {
          font-size: 0.813rem;
          color: var(--text-secondary);
          margin: 0 0 0.5rem;
          line-height: 1.4;
        }
        
        .journey-features {
          list-style: none;
          padding: 0;
          margin: 0;
          font-size: 0.75rem;
          color: var(--text-secondary);
          
          li {
            padding: 0.125rem 0;
            position: relative;
            padding-left: 1rem;
            
            &:before {
              content: '✓';
              position: absolute;
              left: 0;
              color: var(--primary-color);
              font-weight: 600;
            }
          }
        }
        
        .journey-duration {
          display: flex;
          align-items: center;
          gap: 0.375rem;
          margin-top: 0.5rem;
          padding-top: 0.5rem;
          border-top: 1px solid var(--border-color);
          font-size: 0.75rem;
          color: var(--text-secondary);
          font-weight: 600;
          
          .duration-icon {
            font-size: 0.875rem;
          }
        }
      }
    }
    
    .alternative-options {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 1rem;
      
      .separator {
        color: var(--text-tertiary);
      }
      
      .text-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        
        .icon {
          font-size: 1.125rem;
        }
      }
    }
  }
}

// Learn interface - full screen layout
.learn-interface {
  width: 100%;
  height: 100vh;
  display: flex;
  flex-direction: column;
  background: var(--background);
}

// Professional Header - Full Width
.study-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1.5rem;
  background: var(--background);
  border-bottom: 1px solid var(--border-color);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  backdrop-filter: blur(10px);
  background-color: rgba(var(--background-rgb), 0.95);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  
  .header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
    
    .menu-toggle {
      width: 40px;
      height: 40px;
      border: none;
      background: var(--surface);
      color: var(--text-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border-radius: var(--radius-md);
      transition: all 0.2s ease;
      
      &:hover {
        background: var(--surface-hover);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      }
      
      &:active {
        transform: translateY(0);
      }
    }
    
    .header-info {
      .header-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        line-height: 1.4;
      }
      
      .header-breadcrumb {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        margin: 0;
      }
    }
  }
  
  .header-center {
    display: flex;
    align-items: center;
    gap: 1rem;
    
    .progress-indicator {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      
      .progress-bar {
        width: 200px;
        height: 6px;
        background: var(--surface);
        border-radius: 3px;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        
        .progress-fill {
          height: 100%;
          background: linear-gradient(90deg, var(--primary-color), var(--primary-hover));
          transition: width 0.3s ease;
          box-shadow: 0 0 10px rgba(var(--primary-rgb), 0.3);
        }
      }
      
      .progress-label {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        font-weight: 500;
        white-space: nowrap;
      }
    }
  }
  
  .header-right {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    
    .theme-toggle,
    .close-btn {
      width: 40px;
      height: 40px;
      border: none;
      background: transparent;
      color: var(--text-secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border-radius: var(--radius-md);
      transition: all 0.2s ease;
      
      &:hover {
        background: var(--surface);
        color: var(--text-primary);
        transform: translateY(-1px);
      }
      
      &:active {
        transform: translateY(0);
      }
    }
    
    .close-btn:hover {
      background: var(--danger-bg);
      color: var(--danger-color);
    }
  }
}

// Keep old header styles for compatibility
.minimal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  background: var(--background);
  border-bottom: 1px solid var(--border-color);
  position: sticky;
  top: 0;
  z-index: 100;

  .icon-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: none;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: var(--radius-sm);
    transition: background 0.2s ease;

    &:hover {
      background: var(--surface);
    }
  }

  .header-center {
    flex: 1;
    margin: 0 1rem;

    .breadcrumb {
      font-size: 0.75rem;
      color: var(--text-secondary);
      margin: 0 0 0.25rem;
    }

    .progress-pill {
      height: 4px;
      background: var(--surface);
      border-radius: 2px;
      overflow: hidden;

      .progress-fill {
        height: 100%;
        background: var(--success-color);
        transition: width 0.3s ease;
      }
    }
  }
}

// Content Area
// Main Container - Handles sidebar states
.main-container {
  display: flex;
  position: relative;
  margin-top: 4rem; // Space for fixed header
  min-height: calc(100vh - 4rem);
  width: 100%;
  
  // Handle sidebars with margins (like StudyNotes)
  transition: margin-left 0.3s ease, margin-right 0.3s ease;
  
  @media (min-width: 1024px) {
    &.left-sidebar-open {
      margin-left: 25%; // Match StudyNotes
    }
    
    &.right-sidebar-open {
      margin-right: 25%; // Match StudyNotes
    }
  }
}

.content-area {
  flex: 1;
  overflow-y: auto;
  -webkit-overflow-scrolling: touch;
  padding-bottom: 100px; // Space for bottom nav

  .content-wrapper {
    max-width: 1800px; // Larger max width since we have percentage-based sidebars
    margin: 0 auto;
    padding: 1.5rem; // Match StudyNotes padding (p-6 = 1.5rem)
    width: 100%;
    
    // Responsive padding
    @media (max-width: 768px) {
      padding: 1rem;
    }
  }

  .content-block {
    margin-bottom: 1.5rem; // Match StudyNotes spacing
    transition: all 0.3s ease;
    
    // Active block gets border highlight
    &.is-active {
      position: relative;
      
      // Add a blue border and glow effect to active prose blocks
      .prose {
        border: 2px solid var(--primary-color) !important;
        box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.15), 0 10px 25px -5px rgba(var(--primary-rgb), 0.1) !important;
      }
      
      // For quiz blocks with checkpoint header
      .checkpoint-header > div {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.1) !important;
      }
    }
    
    &.is-read:not(.is-active) {
      opacity: 0.95;
    }
    
    // Temporarily removed locked styling for debugging
    
    // Block Header with Professional Design
    .block-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid var(--border-color);
      
      .block-header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        
        .block-id {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 32px;
          height: 32px;
          background: var(--primary-color);
          color: white;
          font-size: 0.875rem;
          font-weight: 600;
          border-radius: 50%;
          flex-shrink: 0;
        }
        
        .block-title {
          margin: 0;
          font-size: 1.5rem;
          font-weight: 600;
          color: var(--text-primary);
          line-height: 1.3;
        }
      }
      
      .block-header-right {
        .difficulty-badges {
          display: flex;
          gap: 0.5rem;
          
          .difficulty-badge {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: var(--radius-2xl);
            text-transform: uppercase;
            letter-spacing: 0.025em;
            transition: all 0.2s ease;
            
            &.beginner {
              background: var(--success-bg);
              color: var(--beginner-color);
              border: 1px solid var(--beginner-color);
            }
            
            &.intermediate {
              background: var(--warning-bg);
              color: var(--intermediate-color);
              border: 1px solid var(--intermediate-color);
            }
            
            &.advanced {
              background: var(--danger-bg);
              color: var(--advanced-color);
              border: 1px solid var(--advanced-color);
            }
            
            &:hover {
              transform: translateY(-1px);
              box-shadow: var(--shadow-sm);
            }
          }
        }
      }
    }
    
    // Debug info display
    .block-debug-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(255, 255, 255, 0.1);
      border: 1px dashed var(--border-color);
      border-radius: var(--radius-sm);
      padding: 0.5rem 0.75rem;
      margin-bottom: 1rem;
      font-size: 0.75rem;
      font-family: 'SF Mono', monospace;
      
      .debug-id {
        color: var(--text-secondary);
        font-weight: 600;
      }
      
      .debug-difficulty {
        display: flex;
        gap: 0.5rem;
        
        .difficulty-beginner {
          background: var(--success-color);
          color: white;
          padding: 0.125rem 0.5rem;
          border-radius: 12px;
          font-weight: 600;
        }
        
        .difficulty-intermediate {
          background: var(--warning-color);
          color: white;
          padding: 0.125rem 0.5rem;
          border-radius: 12px;
          font-weight: 600;
        }
        
        .difficulty-advanced {
          background: var(--danger-color);
          color: white;
          padding: 0.125rem 0.5rem;
          border-radius: 12px;
          font-weight: 600;
        }
      }
    }

    .block-title {
      font-size: 1.5rem;
      font-weight: 600;
      margin: 0 0 1rem;
      line-height: 1.3;
    }

    .block-content {
      font-size: 1.0625rem;
      line-height: 1.8;
      color: var(--text-primary);
      font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Segoe UI', system-ui, sans-serif;

      // Typography styles
      :deep(h1) {
        margin: 2rem 0 1rem;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.3;
        color: var(--text-primary);
        
        &:first-child {
          margin-top: 0;
        }
      }
      
      :deep(h2) {
        margin: 2rem 0 1rem;
        font-size: 1.5rem;
        font-weight: 600;
        line-height: 1.4;
        color: var(--text-primary);
        padding-top: 0.5rem;
        
        &:first-child {
          margin-top: 0;
          padding-top: 0;
        }
      }
      
      :deep(h3) {
        margin: 1.75rem 0 0.875rem;
        font-size: 1.25rem;
        font-weight: 600;
        line-height: 1.5;
        color: var(--text-primary);
      }
      
      :deep(h4) {
        margin: 1.5rem 0 0.75rem;
        font-size: 1.125rem;
        font-weight: 600;
        line-height: 1.5;
        color: var(--text-primary);
      }

      :deep(p) {
        margin: 0 0 1.5rem;
        color: var(--text-primary);
      }

      :deep(ul), :deep(ol) {
        margin: 1rem 0 1.5rem;
        padding-left: 1.75rem;
        
        li {
          margin-bottom: 0.75rem;
          padding-left: 0.25rem;
          line-height: 1.8;
          color: var(--text-primary);
          
          &::marker {
            color: var(--primary-color);
            font-weight: bold;
          }
          
          strong {
            color: var(--text-primary);
            font-weight: 600;
          }
          
          p {
            margin-bottom: 0.5rem;
          }
        }
      }
      
      :deep(ul) {
        list-style-type: disc;
        
        ul {
          list-style-type: circle;
          margin-top: 0.5rem;
          margin-bottom: 0.5rem;
        }
      }
      
      :deep(ol) {
        counter-reset: list-counter;
        list-style: none;
        padding-left: 0;
        
        li {
          counter-increment: list-counter;
          position: relative;
          padding-left: 2.5rem;
          
          &::before {
            content: counter(list-counter) ".";
            position: absolute;
            left: 0;
            top: 0;
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.125rem;
          }
        }
      }
      
      // Special styling for bullet lists that use • instead of default bullets
      :deep(p) {
        &:has(+ p:starts-with('•')) {
          margin-bottom: 0.75rem;
        }
      }

      :deep(blockquote) {
        margin: 1.5rem 0;
        padding: 1.25rem 1.5rem;
        background: var(--surface);
        border-left: 4px solid var(--primary-color);
        border-radius: var(--radius-md);
        font-style: italic;
        color: var(--text-secondary);
        
        p {
          margin-bottom: 0.75rem;
          
          &:last-child {
            margin-bottom: 0;
          }
        }
        
        strong {
          color: var(--text-primary);
          font-style: normal;
        }
      }

      :deep(code) {
        background: var(--surface);
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        font-size: 0.875em;
        font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Fira Code', monospace;
        color: var(--primary-color);
      }

      :deep(pre) {
        background: var(--surface);
        padding: 1.25rem 1.5rem;
        border-radius: var(--radius-md);
        overflow-x: auto;
        margin: 1.5rem 0;
        border: 1px solid var(--border-color);
        
        code {
          background: transparent;
          padding: 0;
          color: var(--text-primary);
        }
      }
      
      :deep(strong) {
        font-weight: 600;
        color: var(--text-primary);
      }
      
      :deep(em) {
        font-style: italic;
        color: var(--text-secondary);
      }
      
      // Better styling for inline lists using bullet character
      :deep(p) {
        // Match paragraphs that start with bullet character
        &:matches([data-content^="•"], [data-content^="•"]) {
          padding-left: 1.5rem;
          text-indent: -1.5rem;
          margin-bottom: 0.5rem;
        }
      }
      
      :deep(a) {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        border-bottom: 1px solid transparent;
        transition: border-color 0.2s ease;
        
        &:hover {
          border-bottom-color: var(--primary-color);
        }
      }
      
      :deep(hr) {
        margin: 2rem 0;
        border: none;
        border-top: 2px solid var(--border-color);
        opacity: 0.5;
        width: 100%;
        position: relative;
        
        & + h2, & + h3 {
          margin-top: 1.5rem;
        }
        
        & + p {
          margin-top: 1.5rem;
        }
      }
      
      // Ensure proper spacing for content that starts with emoji
      :deep(h1), :deep(h2), :deep(h3), :deep(h4) {
        &:has(> span:first-child) {
          display: flex;
          align-items: baseline;
          gap: 0.5rem;
        }
      }
      
      // Better rendering for inline code in lists
      :deep(li code) {
        font-size: 0.9em;
      }
      
      // Emoji styling
      :deep(.emoji) {
        font-size: 1.2em;
        vertical-align: middle;
        margin: 0 0.2em;
      }
      
      // Highlighted text
      :deep(mark) {
        background: var(--warning-bg);
        color: var(--text-primary);
        padding: 0.125rem 0.25rem;
        border-radius: 3px;
      }
    }
  }

  // Quiz Block
  .quiz-block {
    background: var(--surface);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    text-align: center;
    border: 2px solid var(--primary-color);
    box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);

    .quiz-header {
      margin-bottom: 1rem;

      .quiz-icon {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.5rem;
      }

      h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0 0 0.25rem;
      }

      .quiz-meta {
        color: var(--text-secondary);
        font-size: 0.875rem;
      }
    }

    .quiz-start-btn {
      width: 100%;
      padding: 1rem 2rem;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: var(--radius-lg);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      box-shadow: 0 2px 8px rgba(var(--primary-rgb), 0.3);
      
      &:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.4);
      }
      
      &:active {
        transform: translateY(0);
      }

      .arrow-icon {
        transition: transform 0.2s ease;
      }

      &:hover .arrow-icon {
        transform: translateX(2px);
      }
    }
    
    // TEMPORARY: Debug bypass buttons - REMOVE IN PRODUCTION
    .debug-bypass-buttons {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.5rem;
      
      .bypass-btn {
        flex: 1;
        padding: 0.5rem 1rem;
        border: 2px dashed;
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        background: rgba(255, 255, 255, 0.05);
        
        &.pass {
          border-color: var(--success-color);
          color: var(--success-color);
          
          &:hover {
            background: var(--success-color);
            color: white;
          }
        }
        
        &.fail {
          border-color: var(--danger-color);
          color: var(--danger-color);
          
          &:hover {
            background: var(--danger-color);
            color: white;
          }
        }
      }
    }
  }

  // Case Study Block
  .case-study-block {
    background: var(--surface);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    border: 2px solid var(--border-color);

    .case-study-header {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1rem;
      color: var(--text-secondary);

      .case-icon {
        font-size: 1.25rem;
      }

      .case-label {
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
      }
    }
  }

  // Topic Complete
  .topic-complete {
    text-align: center;
    padding: 3rem 1rem;

    .complete-icon {
      font-size: 4rem;
      margin-bottom: 1rem;
    }

    h2 {
      font-size: 2rem;
      font-weight: 700;
      margin: 0 0 0.5rem;
    }

    p {
      color: var(--text-secondary);
      margin-bottom: 2rem;
    }

    .next-topic-btn {
      background: var(--primary-color);
      color: white;
      border: none;
      padding: 1rem 2rem;
      border-radius: var(--radius-lg);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.2s ease;

      &:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }
    }
  }
  
  // Remedial Block Styles
  .remedial-block {
    position: relative;
    background: linear-gradient(135deg, rgba(255, 149, 0, 0.05) 0%, rgba(255, 59, 48, 0.05) 100%);
    border: 2px solid rgba(255, 149, 0, 0.3);
    
    .remedial-badge {
      position: absolute;
      top: -1rem;
      right: 1rem;
      background: var(--warning-color);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: var(--radius-lg);
      display: flex;
      align-items: center;
      gap: 0.25rem;
      font-size: 0.875rem;
      font-weight: 600;
      box-shadow: var(--shadow-sm);
      
      .icon {
        font-size: 1rem;
      }
    }
    
    &.is-quiz {
      .quiz-block {
        background: rgba(255, 149, 0, 0.1);
        border-color: var(--warning-color);
        
        .quiz-start-btn {
          background: var(--warning-color);
          
          &:hover {
            filter: brightness(0.9);
            transform: translateY(-2px);
          }
        }
      }
    }
  }
}

// Bottom Navigation
.bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: var(--background);
  border-top: 1px solid var(--border-color);
  padding: 1rem 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  z-index: 850; // Below sidebars
  backdrop-filter: blur(10px);
  background-color: rgba(var(--background-rgb), 0.95);
  box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
  transition: margin-left 0.3s ease, margin-right 0.3s ease;

  // Add safe area for iPhone
  padding-bottom: calc(1rem + env(safe-area-inset-bottom));
  
  // Adjust margins to match content area
  @media (min-width: 1024px) {
    .learn-interface:has(.main-container.left-sidebar-open) & {
      margin-left: 25%;
    }
    
    .learn-interface:has(.main-container.right-sidebar-open) & {
      margin-right: 25%;
    }
  }
  
  // Adjust position based on sidebars
  @media (min-width: 1024px) {
    .main-container.left-sidebar-open ~ & {
      left: 300px;
    }
    
    .main-container.right-sidebar-open ~ & {
      right: 320px;
    }
  }

  .nav-btn {
    width: 48px;
    height: 48px;
    border: none;
    background: var(--surface);
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: var(--radius-md);
    transition: all 0.2s ease;
    box-shadow: var(--shadow-sm);

    &:disabled {
      opacity: 0.3;
      cursor: not-allowed;
      box-shadow: none;
    }

    &.primary {
      background: var(--primary-color);
      color: white;
      box-shadow: 0 2px 8px rgba(var(--primary-rgb), 0.3);
      
      &:not(:disabled):hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.4);
      }
    }

    &:not(:disabled):hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }
    
    &:active {
      transform: translateY(0);
    }
  }

  .nav-center {
    text-align: center;

    .block-counter {
      font-size: 0.875rem;
      font-weight: 600;
      margin: 0;
    }

    .time-estimate {
      font-size: 0.75rem;
      color: var(--text-secondary);
      margin: 0;
    }
  }
}

// Quiz Interface
.quiz-interface {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--background);
  z-index: 200;
  display: flex;
  flex-direction: column;

  .quiz-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);

    h2 {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0;
    }

    .quiz-progress {
      font-size: 0.875rem;
      color: var(--text-secondary);
    }
  }

  .quiz-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;

    .question-block {
      max-width: 600px;
      margin: 0 auto;

      .question-text {
        font-size: 1.125rem;
        line-height: 1.5;
        margin-bottom: 2rem;
        font-weight: 500;
      }

      .options-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;

        .option-btn {
          background: var(--surface);
          border: 2px solid transparent;
          padding: 1rem;
          border-radius: var(--radius-md);
          cursor: pointer;
          transition: all 0.2s ease;
          display: flex;
          align-items: flex-start;
          gap: 0.75rem;
          text-align: left;

          &:hover:not(:disabled) {
            border-color: var(--primary-color);
          }

          &.selected {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
          }

          &.correct {
            background: var(--success-color);
            color: white;
            border-color: var(--success-color);
          }

          &.incorrect {
            background: var(--danger-color);
            color: white;
            border-color: var(--danger-color);
          }

          .option-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            font-weight: 600;
            font-size: 0.875rem;
            flex-shrink: 0;
          }

          .option-text {
            flex: 1;
            line-height: 1.5;
          }

          &:disabled {
            cursor: not-allowed;
          }
        }
      }

      .result-feedback {
        margin-top: 1.5rem;
        padding: 1rem;
        background: var(--surface);
        border-radius: var(--radius-md);

        .feedback-text {
          font-weight: 600;
          margin-bottom: 0.5rem;

          &.correct {
            color: var(--success-color);
          }

          &.incorrect {
            color: var(--danger-color);
          }
        }

        .explanation {
          color: var(--text-secondary);
          line-height: 1.5;
        }
      }
    }
  }

  .quiz-nav {
    padding: 1rem;
    padding-bottom: calc(1rem + env(safe-area-inset-bottom));
    border-top: 1px solid var(--border-color);

    .submit-btn,
    .next-btn {
      width: 100%;
      padding: 1rem;
      border: none;
      border-radius: var(--radius-lg);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      background: var(--primary-color);
      color: white;

      &:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
      }

      &:disabled {
        opacity: 0.5;
        cursor: not-allowed;
      }
    }
  }
}

// Navigation Sidebar
.nav-sidebar {
  position: fixed;
  top: 4rem; // Below header
  left: 0;
  bottom: 0;
  width: 25%; // Match StudyNotes
  max-width: 350px; // Reasonable max
  background: var(--background);
  border-right: 1px solid var(--border-color);
  z-index: 900;
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
  color: var(--text-primary);

  &.collapsed {
    transform: translateX(-100%);
    box-shadow: none;
  }

  &.mobile-menu {
    transform: translateX(0);
    box-shadow: var(--shadow-xl);
    
    &.collapsed {
      transform: translateX(-100%);
    }
  }

  .sidebar-toggle {
    position: absolute;
    right: -20px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 80px;
    background: var(--surface);
    border: 1px solid var(--border-color);
    border-radius: 0 var(--radius-md) var(--radius-md) 0;
    border-left: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 10;
    box-shadow: var(--shadow-sm);

    &:hover {
      background: var(--surface-hover);
      transform: translateY(-50%) translateX(2px);
      transform: translateY(-50%) scale(1.1);
    }

    svg {
      width: 16px;
      height: 16px;
    }
  }

  .sidebar-content {
    flex: 1;
    overflow-y: auto;
    transition: opacity 0.3s ease;
    padding: 1rem;
  }

  .sidebar-header {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);

    h2 {
      font-size: 1.125rem;
      font-weight: 600;
      margin: 0 0 1rem 0;
      color: var(--text-primary);
    }

    .overall-progress-compact {
      .progress-label {
        display: block;
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-bottom: 0.25rem;
      }

      .progress-bar-compact {
        height: 6px;
        background: var(--border-color);
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 0.25rem;

        .progress-fill {
          height: 100%;
          background: var(--success-color);
          transition: width 0.3s ease;
        }
      }

      .progress-text {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--success-color);
      }
    }
  }

  .navigation-tree {
    .domain-item {
      margin-bottom: 0.5rem;

      &.expanded {
        .chevron {
          transform: rotate(90deg);
        }
      }

      &.active > .domain-toggle {
        background: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
        border-color: var(--primary-color);
      }

      .domain-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem;
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
        color: var(--text-primary);

        &:hover {
          background: var(--surface-hover);
          transform: translateX(2px);
          border-color: var(--border-hover);
        }

        .chevron {
          flex-shrink: 0;
          transition: transform 0.2s ease;
          color: var(--text-secondary);
        }

        .domain-name {
          flex: 1;
          font-size: 0.875rem;
          font-weight: 500;
          color: var(--text-primary);

          .domain-number {
            font-weight: 600;
            color: var(--text-secondary);
            margin-right: 0.25rem;
          }
        }

        .domain-progress {
          font-size: 0.75rem;
          font-weight: 600;
          color: var(--success-color);
        }
      }

      .lessons-list {
        margin-left: 1rem;
        margin-top: 0.5rem;

        .lesson-item {
          margin-bottom: 0.25rem;

          &.expanded {
            .chevron {
              transform: rotate(90deg);
            }
          }

          &.active > .lesson-toggle {
            background: rgba(var(--primary-rgb), 0.05);
            color: var(--primary-color);
          }

          .lesson-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            background: transparent;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
            color: var(--text-primary);

            &:hover {
              background: var(--surface);
            }

            .chevron {
              flex-shrink: 0;
              transition: transform 0.2s ease;
              color: var(--text-secondary);
            }

            .lesson-name {
              flex: 1;
              font-size: 0.8125rem;
              color: var(--text-primary);

              .lesson-number {
                font-weight: 600;
                color: var(--text-secondary);
                margin-right: 0.25rem;
              }
            }

            .lesson-progress {
              font-size: 0.6875rem;
              font-weight: 600;
              color: var(--success-color);
            }
          }

          .topics-list {
            margin-left: 1.5rem;
            margin-top: 0.25rem;

            .topic-item {
              width: 100%;
              display: flex;
              align-items: center;
              gap: 0.5rem;
              padding: 0.5rem;
              background: transparent;
              border: none;
              border-radius: var(--radius-sm);
              cursor: pointer;
              transition: all 0.2s ease;
              text-align: left;
              font-size: 0.75rem;
              color: var(--text-primary);

              &:hover {
                background: var(--surface);
              }

              &.active {
                background: rgba(var(--primary-rgb), 0.1);
                color: var(--primary-color);
                font-weight: 500;
              }

              &.completed {
                color: var(--success-color);
                
                .topic-name {
                  color: var(--success-color);
                }
              }

              .topic-status {
                flex-shrink: 0;
                width: 14px;
                height: 14px;
              }

              .topic-name {
                flex: 1;
                line-height: 1.4;
              }
            }
          }
        }
      }
    }
  }
}

// Progress Menu (old - kept for reference)
.progress-menu {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  width: 80%;
  max-width: 320px;
  background: var(--background);
  z-index: 300;
  overflow-y: auto;
  box-shadow: var(--shadow-lg);

  .menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    background: var(--background);

    h2 {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0;
    }
  }

  .overall-progress {
    padding: 2rem;
    text-align: center;

    .progress-ring {
      position: relative;
      display: inline-block;

      .progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;

        .percentage {
          display: block;
          font-size: 1.5rem;
          font-weight: 700;
        }

        .label {
          display: block;
          font-size: 0.75rem;
          color: var(--text-secondary);
        }
      }
    }
  }

  .domain-list {
    padding: 1rem;

    .domain-card {
      background: var(--surface);
      border-radius: var(--radius-md);
      padding: 1rem;
      margin-bottom: 0.75rem;
      cursor: pointer;
      transition: all 0.2s ease;

      &:hover {
        transform: translateX(4px);
      }

      &.is-current {
        border: 2px solid var(--primary-color);
      }

      .domain-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.5rem;

        h3 {
          font-size: 0.875rem;
          font-weight: 600;
          margin: 0;
          color: var(--text-secondary);
        }

        .domain-progress {
          font-size: 0.875rem;
          font-weight: 600;
          color: var(--success-color);
        }
      }

      .domain-name {
        font-size: 1rem;
        margin: 0 0 0.75rem;
        font-weight: 500;
      }

      .domain-progress-bar {
        height: 4px;
        background: var(--border-color);
        border-radius: 2px;
        overflow: hidden;

        .progress-fill {
          height: 100%;
          background: var(--success-color);
          transition: width 0.3s ease;
        }
      }
    }
  }
}

.menu-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.3);
  z-index: 299;
}

// Mobile specific styles
.mobile {
  .onboarding-content {
    padding: 1rem;
  }

  .content-block {
    .block-title {
      font-size: 1.25rem;
    }

    .block-content {
      font-size: 0.9375rem;
    }
  }

  .quiz-content {
    .question-text {
      font-size: 1rem;
    }
  }

  // Mobile sidebar behavior
  .nav-sidebar {
    position: fixed;
    z-index: 300;
    width: 85%;
    max-width: 320px;
    
    &.collapsed {
      width: 0;
      transform: translateX(-100%);
      
      .sidebar-toggle {
        right: -60px;
        background: var(--primary-color);
        color: white;
      }
    }
  }

  // Don't push content on mobile
  .learn-interface.sidebar-expanded {
    margin-left: 0;
  }
}

// Tablet specific styles
.tablet {
  .content-wrapper {
    padding: 2rem;
  }

  .bottom-nav {
    padding: 1.5rem;
    max-width: 600px;
    margin: 0 auto;
    left: 50%;
    transform: translateX(-50%);
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
  }
}

// Desktop specific styles
.desktop {
  .onboarding-screen {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--surface) 100%);
  }

  .learn-interface {
    max-width: 1200px;
    margin: 0 auto;
  }

  .content-area {
    padding: 2rem;
  }

  .bottom-nav {
    position: sticky;
    bottom: 0;
    border-radius: 0;
  }

  .progress-menu {
    position: relative;
    width: 300px;
    height: 100%;
    box-shadow: none;
    border-right: 1px solid var(--border-color);
  }

  .menu-backdrop {
    display: none;
  }
}

// Progress Sidebar Styles
.progress-sidebar {
  position: fixed;
  top: 4rem; // Below header
  right: 0;
  width: 25%; // Match StudyNotes width pattern
  max-width: 350px;
  height: calc(100vh - 4rem);
  background: var(--background);
  border-left: 1px solid var(--border-color);
  box-shadow: -2px 0 8px rgba(0, 0, 0, 0.05);
  z-index: 900;
  overflow-y: auto;
  transition: transform 0.3s ease;
  
  &.collapsed {
    transform: translateX(100%);
  }
  
  .progress-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
    background: var(--background);
    position: sticky;
    top: 0;
    z-index: 10;
    
    .progress-title {
      font-size: 1.125rem;
      font-weight: 600;
      margin: 0;
      color: var(--text-primary);
    }
    
    .close-btn {
      background: none;
      border: none;
      padding: 0.5rem;
      cursor: pointer;
      color: var(--text-secondary);
      border-radius: var(--radius-sm);
      transition: all 0.2s ease;
      
      &:hover {
        background: var(--surface);
        color: var(--text-primary);
      }
    }
  }
  
  .progress-section {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    
    &:last-child {
      border-bottom: none;
    }
    
    .section-header {
      margin-bottom: 1rem;
      
      .section-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      
      .section-subtitle {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        display: block;
      }
    }
  }
  
  // Circular Progress
  .circular-progress-container {
    position: relative;
    width: 180px;
    height: 180px;
    margin: 0 auto 1.5rem;
    
    .circular-progress {
      width: 100%;
      height: 100%;
      transform: rotate(-90deg);
      
      .progress-bg {
        fill: none;
        stroke: var(--surface);
        stroke-width: 8;
      }
      
      .progress-fill {
        fill: none;
        stroke: var(--primary-color);
        stroke-width: 8;
        stroke-linecap: round;
        stroke-dasharray: 0 339.292;
        transition: stroke-dasharray 0.6s ease;
      }
    }
    
    .progress-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      
      .progress-value {
        display: block;
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
      }
      
      .progress-label {
        display: block;
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
      }
    }
  }
  
  // Quick Stats
  .quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
    
    .stat-item {
      text-align: center;
      padding: 0.75rem;
      background: var(--surface);
      border-radius: var(--radius-md);
      
      .stat-icon {
        font-size: 1.25rem;
        margin-bottom: 0.25rem;
        display: block;
      }
      
      .stat-content {
        .stat-value {
          display: block;
          font-size: 1.125rem;
          font-weight: 600;
          color: var(--text-primary);
        }
        
        .stat-label {
          display: block;
          font-size: 0.75rem;
          color: var(--text-secondary);
          margin-top: 0.125rem;
        }
      }
    }
  }
  
  // Timeline
  .timeline-section {
    padding-bottom: 1.5rem;
    
    .section-title {
      margin-bottom: 1rem;
    }
  }
  
  .timeline-container {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 0.5rem;
    
    &::-webkit-scrollbar {
      width: 6px;
    }
    
    &::-webkit-scrollbar-track {
      background: var(--surface);
      border-radius: 3px;
    }
    
    &::-webkit-scrollbar-thumb {
      background: var(--text-tertiary);
      border-radius: 3px;
      
      &:hover {
        background: var(--text-secondary);
      }
    }
  }
  
  .timeline-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    
    &:hover {
      background: var(--surface);
    }
    
    &.is-active {
      background: var(--primary-color);
      color: white;
      
      .timeline-meta {
        color: rgba(255, 255, 255, 0.8);
      }
      
      .marker-icon svg {
        color: white;
      }
    }
    
    &.is-completed {
      .marker-icon {
        background: var(--success-color);
        color: white;
      }
    }
    
    &:not(.is-accessible) {
      opacity: 0.5;
      cursor: not-allowed;
    }
    
    .timeline-marker {
      flex-shrink: 0;
      
      .marker-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--surface);
        color: var(--text-secondary);
        
        svg {
          width: 20px;
          height: 20px;
        }
      }
    }
    
    .timeline-content {
      flex: 1;
      min-width: 0;
      
      .timeline-title {
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0 0 0.25rem;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
      }
      
      .timeline-meta {
        font-size: 0.75rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        
        .timeline-type {
          &::after {
            content: '•';
            margin-left: 0.5rem;
            color: var(--text-tertiary);
          }
          
          &:last-child::after {
            display: none;
          }
        }
      }
    }
  }
  
  // Dev Tools
  .dev-section {
    background: var(--surface);
    padding: 1rem 1.5rem;
    
    .dev-tools {
      .dev-tools-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-secondary);
        
        &:hover {
          color: var(--text-primary);
        }
        
        .dev-icon {
          font-size: 1rem;
        }
      }
      
      .dev-tools-content {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        
        .dev-action-btn {
          padding: 0.5rem 1rem;
          background: var(--background);
          border: 1px solid var(--border-color);
          border-radius: var(--radius-sm);
          font-size: 0.8125rem;
          cursor: pointer;
          transition: all 0.2s ease;
          
          &:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
          }
        }
      }
    }
  }
}

// All Blocks Sidebar Styles
.all-blocks-sidebar {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 360px;
  background: var(--background);
  border-left: 1px solid var(--border-color);
  z-index: 200;
  transition: transform 0.3s ease;
  overflow: visible; // Changed from hidden to visible to show the button
  display: flex;
  flex-direction: column;
  
  &.collapsed {
    transform: translateX(100%);
    
    .sidebar-toggle-right {
      transform: translateY(-50%) translateX(0);
    }
  }
  
  .sidebar-toggle-right {
    position: absolute;
    left: -40px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    background: var(--background);
    border: 1px solid var(--border-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 210;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);

    &:hover {
      background: var(--surface);
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
      transform: translateY(-50%) scale(1.05);
    }

    svg {
      width: 16px;
      height: 16px;
      color: var(--text-primary);
    }
  }
  
  .blocks-summary {
    display: flex;
    gap: 1rem;
    padding: 1rem 1.5rem;
    background: var(--surface);
    border-bottom: 1px solid var(--border-color);
    
    .summary-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.8125rem;
      color: var(--text-secondary);
      
      .summary-icon {
        font-size: 1rem;
      }
    }
    
    .no-topic-message {
      width: 100%;
      text-align: center;
      
      p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.875rem;
      }
    }
  }
  
  .all-blocks-container {
    flex: 1;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 1rem 0;
    
    .blocks-section-title {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-secondary);
      text-transform: uppercase;
      letter-spacing: 0.025em;
      padding: 0 1.5rem;
      margin-bottom: 0.75rem;
      flex-shrink: 0;
    }
    
    .blocks-list {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
      padding-bottom: 1rem;
      
      // Custom scrollbar
      &::-webkit-scrollbar {
        width: 6px;
      }
      
      &::-webkit-scrollbar-track {
        background: var(--surface);
        border-radius: 3px;
      }
      
      &::-webkit-scrollbar-thumb {
        background: var(--text-tertiary);
        border-radius: 3px;
        
        &:hover {
          background: var(--text-secondary);
        }
      }
      
      .block-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1.5rem;
        background: var(--background);
        border-top: 1px solid transparent;
        border-bottom: 1px solid transparent;
        transition: all 0.2s ease;
        
        &.is-active {
          background: rgba(59, 130, 246, 0.1);
          border-color: var(--primary-color);
        }
        
        &.is-unlocked:hover {
          background: var(--surface);
          cursor: pointer;
        }
        
        &.is-locked {
          opacity: 0.6;
        }
        
        .block-status {
          flex-shrink: 0;
          margin-top: 0.125rem;
          
          .status-icon {
            width: 20px;
            height: 20px;
          }
        }
        
        .block-content {
          flex: 1;
          min-width: 0;
          
          .block-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.25rem;
            
            .block-title {
              font-size: 0.875rem;
              font-weight: 500;
              color: var(--text-primary);
              margin: 0;
              line-height: 1.4;
            }
            
            .block-badges {
              display: flex;
              gap: 0.25rem;
              flex-shrink: 0;
              
              .badge {
                font-size: 0.625rem;
                font-weight: 500;
                padding: 0.125rem 0.375rem;
                border-radius: 0.25rem;
                text-transform: uppercase;
                letter-spacing: 0.025em;
                
                &.type-badge {
                  &.type-content {
                    background: rgba(59, 130, 246, 0.1);
                    color: #2563eb;
                  }
                  
                  &.type-quiz {
                    background: rgba(34, 197, 94, 0.1);
                    color: #16a34a;
                  }
                  
                  &.type-case_study {
                    background: rgba(147, 51, 234, 0.1);
                    color: #7c3aed;
                  }
                }
                
                &.difficulty-badge {
                  &.difficulty-easy {
                    background: rgba(34, 197, 94, 0.1);
                    color: #16a34a;
                  }
                  
                  &.difficulty-medium {
                    background: rgba(251, 146, 60, 0.1);
                    color: #ea580c;
                  }
                  
                  &.difficulty-hard {
                    background: rgba(239, 68, 68, 0.1);
                    color: #dc2626;
                  }
                }
              }
            }
          }
          
          .block-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.75rem;
            color: var(--text-secondary);
            
            .meta-item {
              display: flex;
              align-items: center;
              gap: 0.25rem;
              
              .meta-icon {
                opacity: 0.7;
              }
              
              &.status-text {
                margin-left: auto;
                font-weight: 500;
                
                span {
                  color: var(--text-secondary);
                }
              }
            }
          }
        }
      }
      
      // Compact block item styles
      .block-item-compact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        margin: 0 0.75rem;
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        min-height: 40px;
        
        &:hover {
          transform: translateX(-1px);
          box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.05);
        }
        
        &.is-active {
          border-color: var(--primary-color);
          background: rgba(59, 130, 246, 0.15);
          box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
          position: relative;
          
          .block-title-compact {
            color: var(--text-primary);
            font-weight: 600;
          }
          
          // Add a subtle animation when block becomes active
          animation: pulse-highlight 0.6s ease-out;
        }
        
        &.is-quiz {
          background: rgba(255, 193, 7, 0.03);
          
          .block-num {
            background: #ff9800;
          }
        }
        
        &.is-not-for-level {
          opacity: 0.3;
          background: var(--surface);
          
          .block-title-compact {
            color: var(--text-tertiary);
            text-decoration: line-through;
          }
          
          .block-num {
            background: var(--text-tertiary);
          }
          
          &:hover {
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
          }
        }
        
        &.is-locked {
          opacity: 0.6;
          
          .block-title-compact {
            color: var(--text-secondary);
          }
        }
        
        &:not(.is-accessible) {
          opacity: 0.4;
          cursor: not-allowed;
          
          &:hover {
            transform: none;
            box-shadow: none;
          }
        }
        
        .block-left {
          display: flex;
          align-items: center;
          gap: 0.5rem;
          margin-right: 0.75rem;
          
          .block-num {
            width: 20px;
            height: 20px;
            border-radius: 10px;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
          }
          
          .type-icon {
            font-size: 14px;
          }
        }
        
        .block-center {
          flex: 1;
          min-width: 0;
          
          .block-title-compact {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
          }
          
          .block-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            
            .difficulty-dots {
              display: flex;
              gap: 3px;
              
              .dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                
                &.beginner { background: #4caf50; }
                &.intermediate { background: #ff9800; }
                &.advanced { background: #f44336; }
                &.all { 
                  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
              }
            }
            
            .quiz-count {
              font-size: 10px;
              color: var(--text-secondary);
              font-weight: 600;
            }
          }
        }
        
        .block-right {
          display: flex;
          align-items: center;
          margin-left: 0.5rem;
          
          .status-mini {
            font-size: 14px;
            color: var(--text-secondary);
            
            &[title="Passed"],
            &[title="Read"] {
              color: var(--success-color);
            }
            
            &[title="Locked"] {
              color: var(--danger-color);
            }
            
            &[title="Not available for your level"] {
              color: var(--text-tertiary);
            }
            
            &[title="Available"] {
              color: var(--primary-color);
            }
            
            &[title="Not in current view"] {
              color: var(--text-tertiary);
              opacity: 0.5;
            }
          }
        }
      }
    }
  }
  
  .progress-summary {
    padding: 1.5rem;
    background: var(--surface);
    border-top: 1px solid var(--border-color);
    
    .progress-bar-container {
      .progress-bar {
        height: 8px;
        background: var(--border-color);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 0.5rem;
        
        .progress-fill {
          height: 100%;
          background: var(--primary-color);
          transition: width 0.3s ease;
        }
      }
      
      .progress-details {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        text-align: center;
      }
    }
  }
}

// Progress Sidebar Styles (for other progress sidebars if any)
.progress-sidebar {
  // Keep minimal styles for other progress sidebars
  &:not(.all-blocks-sidebar) {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    width: 360px;
    background: var(--background);
    border-left: 1px solid var(--border-color);
    z-index: 200;
    transition: transform 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }

  .sidebar-content {
    flex: 1;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
  }

  .sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    background: var(--background);
    position: sticky;
    top: 0;
    z-index: 1;

    h3 {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0 0 0.5rem 0;
      color: var(--text-primary);
    }

    .header-stats {
      display: flex;
      gap: 1rem;
      font-size: 0.875rem;
      color: var(--text-secondary);

      .stat {
        font-weight: 500;
      }
    }
  }

  .blocks-list {
    flex: 1;
    padding: 1rem;

    .block-item {
      margin-bottom: 0.75rem;
      background: var(--surface);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      padding: 1rem;
      cursor: pointer;
      transition: all 0.2s ease;

      &.is-locked {
        opacity: 0.6;
        cursor: not-allowed;

        &:hover {
          transform: none;
        }
      }

      &:not(.is-locked):hover {
        transform: translateX(2px);
        box-shadow: var(--shadow-sm);
        border-color: var(--primary-color);
      }

      &.is-active {
        border-color: var(--primary-color);
        background: var(--primary-light);
      }

      &.is-completed {
        .block-header .status-icon {
          color: var(--success-color);
        }
      }

      .block-header {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.5rem;

        .status-icon {
          flex-shrink: 0;
          width: 24px;
          height: 24px;
          color: var(--text-secondary);

          &.completed {
            color: var(--success-color);
          }
          
          &.unlocked {
            color: var(--primary-color);
          }
        }

        .block-info {
          flex: 1;

          .block-title {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-primary);
            margin: 0 0 0.25rem 0;
            line-height: 1.4;
          }

          .block-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--text-secondary);

            .type-badge {
              padding: 0.125rem 0.5rem;
              background: var(--border-color);
              border-radius: var(--radius-sm);
              font-weight: 500;

              &.quiz {
                background: var(--warning-light);
                color: var(--warning-dark);
              }

              &.case-study {
                background: var(--info-light);
                color: var(--info-dark);
              }
            }

            .difficulty-badge {
              padding: 0.125rem 0.5rem;
              background: var(--border-color);
              border-radius: var(--radius-sm);
              font-weight: 500;

              &.beginner {
                background: var(--success-light);
                color: var(--success-dark);
              }

              &.intermediate {
                background: var(--warning-light);
                color: var(--warning-dark);
              }

              &.advanced {
                background: var(--error-light);
                color: var(--error-dark);
              }
            }
          }
        }

        .block-number {
          font-size: 0.75rem;
          font-weight: 600;
          color: var(--text-secondary);
        }
      }

      .block-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-top: 0.5rem;
        padding-left: 2rem;
      }
    }
  }

  .blocks-summary {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    background: var(--surface);

    .summary-title {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-secondary);
      margin: 0 0 0.5rem 0;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.5rem;

      .summary-item {
        text-align: center;
        padding: 0.5rem;
        background: var(--background);
        border-radius: var(--radius-sm);

        .count {
          font-size: 1.25rem;
          font-weight: 600;
          color: var(--text-primary);
        }

        .label {
          font-size: 0.6875rem;
          color: var(--text-secondary);
        }
      }
    }
  }

  .sidebar-footer {
    padding: 1rem;
    border-top: 1px solid var(--border-color);
    background: var(--background);

    .progress-bar {
      height: 8px;
      background: var(--border-color);
      border-radius: 4px;
      overflow: hidden;
      margin-bottom: 0.5rem;

      .progress-fill {
        height: 100%;
        background: var(--primary-color);
        transition: width 0.3s ease;
      }
    }

    .progress-text {
      display: flex;
      justify-content: space-between;
      font-size: 0.75rem;
      color: var(--text-secondary);
    }
  }

  .progress-header {
    margin-bottom: 2rem;

    h3 {
      font-size: 1.25rem;
      font-weight: 600;
      margin: 0 0 1.5rem 0;
      color: var(--text-primary);
    }

    .progress-summary {
      display: flex;
      align-items: center;
      gap: 1.5rem;

      .progress-ring-small {
        position: relative;
        flex-shrink: 0;

        svg {
          transform: rotate(-90deg);
        }

        .progress-text {
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          text-align: center;

          .percentage {
            display: block;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
          }
        }
      }

      .progress-details {
        flex: 1;

        .progress-label {
          font-size: 0.875rem;
          color: var(--text-primary);
          font-weight: 500;
          margin: 0 0 0.25rem 0;
        }

        .level-label {
          font-size: 0.75rem;
          color: var(--text-secondary);
          margin: 0;
          text-transform: capitalize;
        }
      }
    }
  }

  .blocks-section {
    margin-bottom: 2rem;

    h4 {
      font-size: 0.875rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-secondary);
      margin: 0 0 1rem 0;
    }

    .blocks-timeline {
      position: relative;
      padding-left: 2rem;

      .timeline-block {
        position: relative;
        margin-bottom: 1.5rem;
        cursor: pointer;
        transition: all 0.2s ease;

        &:hover:not(.is-locked) {
          .timeline-content {
            transform: translateX(4px);
          }
        }

        &.is-active {
          .timeline-content {
            background: var(--primary-light);
            border-color: var(--primary-color);
          }
        }

        &.is-locked {
          opacity: 0.5;
          cursor: not-allowed;
        }

        .timeline-connector {
          position: absolute;
          left: -20px;
          top: -1.5rem;
          bottom: 0.75rem;
          width: 2px;
          background: var(--border-color);
        }

        .timeline-node {
          position: absolute;
          left: -32px;
          top: 0;
          width: 24px;
          height: 24px;
        }

        .timeline-content {
          background: var(--surface);
          border: 1px solid var(--border-color);
          border-radius: var(--radius-md);
          padding: 0.75rem 1rem;
          transition: all 0.2s ease;

          .block-title {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-primary);
            margin: 0 0 0.25rem 0;
            line-height: 1.4;
          }

          .block-type {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin: 0;
          }
        }

        &.is-checkpoint {
          .timeline-content {
            border-left: 3px solid var(--warning-color);
          }

          &.checkpoint-passed {
            .timeline-content {
              border-left-color: var(--success-color);
            }
          }

          &.checkpoint-failed {
            .timeline-content {
              border-left-color: var(--error-color);
            }
          }
        }
      }
    }
  }

  .quick-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;

    .stat-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem;
      background: var(--surface);
      border-radius: var(--radius-md);
      border: 1px solid var(--border-color);

      .stat-icon {
        font-size: 1.25rem;
        opacity: 0.8;
      }

      .stat-info {
        flex: 1;

        .stat-value {
          font-size: 1rem;
          font-weight: 600;
          color: var(--text-primary);
          margin: 0;
          line-height: 1.2;
        }

        .stat-label {
          font-size: 0.6875rem;
          color: var(--text-secondary);
          margin: 0;
        }
      }
    }
  }

  .dev-actions {
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);

    .dev-action-btn {
      width: 100%;
      padding: 0.5rem 1rem;
      margin-bottom: 0.5rem;
      background: var(--surface);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      font-size: 0.875rem;
      color: var(--text-secondary);
      cursor: pointer;
      transition: all 0.2s ease;

      &:hover {
        background: var(--surface-hover);
        color: var(--text-primary);
      }
    }
  }
}

.progress-toggle-btn {
  position: fixed;
  top: 5rem;
  right: 1rem;
  width: 48px;
  height: 48px;
  background: var(--primary-color);
  color: white;
  border-radius: 50%;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: var(--shadow-lg);
  transition: all 0.2s ease;
  z-index: 199;

  &:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-xl);
  }

  svg {
    width: 24px;
    height: 24px;
  }
}

// Debug Sidebar Styles
.debug-sidebar {
  position: fixed;
  top: 0;
  right: 0;
  width: 350px;
  height: 100vh;
  background: var(--background);
  border-left: 2px solid var(--border-color);
  box-shadow: -4px 0 12px rgba(0, 0, 0, 0.1);
  z-index: 1000;
  overflow-y: auto;
  font-size: 14px;
  
  .debug-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    background: var(--surface);
    position: sticky;
    top: 0;
    z-index: 10;
    
    h3 {
      margin: 0;
      font-size: 18px;
      font-weight: 600;
    }
    
    .close-btn {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--text-secondary);
      padding: 0;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 4px;
      
      &:hover {
        background: var(--border-color);
      }
    }
  }
  
  .debug-section {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    
    h4 {
      margin: 0 0 0.75rem;
      font-size: 16px;
      font-weight: 600;
    }
    
    .difficulty-legend {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
      padding: 0.5rem;
      background: var(--surface);
      border-radius: 8px;
      
      .legend-item {
        display: flex;
        align-items: center;
      }
    }
  }
  
  .debug-info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    
    .label {
      color: var(--text-secondary);
      font-size: 12px;
    }
    
    .value {
      font-weight: 500;
      font-size: 12px;
    }
  }
  
  .compact-legend {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.75rem;
    font-size: 11px;
    color: var(--text-secondary);
    
    .legend-label {
      font-weight: 600;
    }
    
    .legend-item {
      display: flex;
      align-items: center;
      gap: 0.25rem;
      
      .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        
        &.beginner { background: #4caf50; }
        &.intermediate { background: #ff9800; }
        &.advanced { background: #f44336; }
      }
    }
  }
  
  .blocks-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    
    &.compact {
      gap: 2px;
    }
  }
  
  .debug-block-compact {
    display: flex;
    align-items: center;
    background: var(--surface);
    border: 1px solid var(--border-color);
    border-radius: 6px;
    padding: 0.5rem;
    cursor: pointer;
    transition: all 0.15s ease;
    min-height: 40px;
    
    &:hover {
      transform: translateX(-1px);
      box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.05);
    }
    
    &.is-active {
      border-color: var(--primary-color);
      background: rgba(0, 122, 255, 0.05);
      box-shadow: 0 0 0 2px rgba(0, 122, 255, 0.1);
    }
    
    &.is-quiz {
      background: rgba(255, 193, 7, 0.03);
      
      .block-num {
        background: #ff9800;
      }
    }
    
    &.is-locked {
      opacity: 0.6;
      
      .block-title-compact {
        color: var(--text-secondary);
      }
    }
    
    &:not(.is-accessible) {
      opacity: 0.4;
      cursor: not-allowed;
      
      &:hover {
        transform: none;
        box-shadow: none;
      }
    }
    
    .block-left {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-right: 0.75rem;
      
      .block-num {
        width: 20px;
        height: 20px;
        border-radius: 10px;
        background: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 600;
      }
      
      .type-icon {
        font-size: 14px;
      }
    }
    
    .block-center {
      flex: 1;
      min-width: 0;
      
      .block-title-compact {
        font-size: 12px;
        font-weight: 500;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 2px;
      }
      
      .block-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        
        .difficulty-dots {
          display: flex;
          gap: 3px;
          
          .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            
            &.beginner { background: #4caf50; }
            &.intermediate { background: #ff9800; }
            &.advanced { background: #f44336; }
            &.all { 
              background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
          }
        }
        
        .quiz-count {
          font-size: 10px;
          color: var(--text-secondary);
          font-weight: 600;
        }
      }
    }
    
    .block-right {
      display: flex;
      align-items: center;
      margin-left: 0.5rem;
      
      .status-mini {
        font-size: 14px;
        color: var(--text-secondary);
        
        &[title="Passed"],
        &[title="Read"] {
          color: var(--success-color);
        }
        
        &[title="Locked"] {
          color: var(--danger-color);
        }
        
        &[title="Not available for your level"] {
          color: var(--text-tertiary);
        }
        
        &[title="Available"] {
          color: var(--primary-color);
        }
        
        &[title="Not in current view"] {
          color: var(--text-tertiary);
          opacity: 0.5;
        }
      }
    }
  }
  
  .debug-stats {
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--text-secondary);
    
    span {
      font-weight: 500;
    }
  }
  
  .debug-block {
    background: var(--surface);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
    
    &:hover {
      transform: translateX(-2px);
      box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    &.is-active {
      border-color: var(--primary-color);
      background: rgba(0, 122, 255, 0.05);
    }
    
    &.is-quiz {
      background: rgba(255, 193, 7, 0.05);
      border-color: rgba(255, 193, 7, 0.3);
    }
    
    &:not(.is-visible) {
      opacity: 0.5;
      cursor: not-allowed;
    }
    
    .block-header {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.5rem;
      
      .block-number {
        background: var(--primary-color);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
      }
      
      .block-type {
        font-size: 11px;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
        background: var(--border-color);
        
        &.type-quiz {
          background: rgba(255, 193, 7, 0.2);
          color: rgb(158, 115, 0);
        }
        
        &.type-case_study {
          background: rgba(156, 39, 176, 0.2);
          color: rgb(123, 31, 139);
        }
        
        &.type-text {
          background: rgba(33, 150, 243, 0.2);
          color: rgb(21, 96, 156);
        }
      }
    }
    
    .block-title {
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 0.5rem;
      line-height: 1.3;
    }
    
    .block-meta {
      display: flex;
      gap: 0.75rem;
      margin-bottom: 0.5rem;
      font-size: 11px;
      color: var(--text-secondary);
      align-items: center;
      
      .difficulty-badges {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
        
        .difficulty-badge {
          padding: 2px 8px;
          border-radius: 12px;
          font-size: 10px;
          font-weight: 600;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          
          &.all {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
          }
          
          &.beginner {
            background: #4caf50;
            color: white;
          }
          
          &.intermediate {
            background: #ff9800;
            color: white;
          }
          
          &.advanced {
            background: #f44336;
            color: white;
          }
          
          &.expert {
            background: #9c27b0;
            color: white;
          }
        }
      }
      
      .questions {
        display: flex;
        align-items: center;
        gap: 0.25rem;
      }
    }
    
    .block-status {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      
      .status-icon {
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        
        &.unlocked {
          background: rgba(76, 175, 80, 0.1);
          color: rgb(56, 142, 60);
        }
        
        &.locked {
          background: rgba(244, 67, 54, 0.1);
          color: rgb(211, 47, 47);
        }
        
        &.read {
          background: rgba(33, 150, 243, 0.1);
          color: rgb(25, 118, 210);
        }
        
        &.passed {
          background: rgba(255, 193, 7, 0.1);
          color: rgb(245, 127, 23);
        }
      }
    }
  }
  
  .debug-action-btn {
    width: 100%;
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    background: var(--surface);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    
    &:hover {
      background: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }
  }
}

.debug-toggle-btn {
  position: fixed;
  top: 100px;
  right: 20px;
  width: 40px;
  height: 40px;
  border-radius: 20px;
  background: var(--primary-color);
  color: white;
  border: none;
  font-size: 20px;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  z-index: 999;
  transition: all 0.2s ease;
  
  &:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  }
}

// Keyframe animations
@keyframes pulse-highlight {
  0% {
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
  }
  50% {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
  }
  100% {
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
  }
}
</style>