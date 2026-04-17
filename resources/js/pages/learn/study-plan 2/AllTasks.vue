<template>
  <Head title="All Tasks" />
  <Layout>
    <div :class="['py-6 max-w-7xl mx-auto px-4', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
      <div v-if="!studyPlan || !studyPlan.tasks">
        <div class="text-center my-16">
          <div class="text-2xl font-semibold mb-4">No Study Plan Found</div>
          <p class="mb-6 text-gray-500">You don't have an active study plan for this course.</p>
          <button @click="goBack" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Back to Dashboard</button>
        </div>
      </div>
      <div v-else>
        <div class="mb-6 flex items-center justify-between">
          <div>
            <h1 :class="['text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">All Tasks</h1>
            <p :class="['text-sm mt-1', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Click any pending task to reschedule it</p>
          </div>
          <button @click="goBack" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Back to Study Plan</button>
        </div>
        <div class="mb-4 space-y-4">
          <div class="flex flex-wrap items-center gap-4">
            <label :class="['font-medium ml-0', isDarkMode ? 'text-white' : 'text-gray-900']">Status:</label>
            <div class="flex gap-2">
              <label :class="['flex items-center gap-1', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                <input type="checkbox" value="missed" v-model="statusFilter" /> Missed
              </label>
              <label :class="['flex items-center gap-1', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                <input type="checkbox" value="pending" v-model="statusFilter" /> Pending
              </label>
              <label :class="['flex items-center gap-1', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                <input type="checkbox" value="completed" v-model="statusFilter" /> Completed
              </label>
            </div>
          </div>
        </div>
        <div v-if="!studyPlan.tasks || studyPlan.tasks.length === 0" class="text-center my-8">
          <button
            @click="generateTasks"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
          >
            Generate Study Plan Tasks
          </button>
        </div>
        
        <!-- Full Width Calendar - Shows when task is selected for rescheduling -->
        <div v-show="selectedTask" :class="[
          'fixed inset-0 z-[9999] bg-black/80 flex items-center justify-center',
          'transition-all duration-300'
        ]" style="position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important;">
          <div :class="[
            'w-[95vw] h-[95vh] rounded-xl shadow-2xl p-6 overflow-auto',
            isDarkMode ? 'bg-gray-900' : 'bg-white'
          ]">
            <!-- Calendar Header -->
            <div class="mb-6 text-center">
              <h3 :class="['text-2xl font-bold mb-2', isDarkMode ? 'text-white' : 'text-gray-900']">
                Reschedule Task
              </h3>
              <div v-if="selectedTask" :class="[
                'inline-block px-4 py-2 rounded-lg mt-2',
                isDarkMode ? 'bg-blue-900/30 border border-blue-600' : 'bg-blue-50 border border-blue-400'
              ]">
                <p :class="['text-base font-medium', isDarkMode ? 'text-blue-300' : 'text-blue-700']">
                  {{ selectedTask.description }}
                </p>
                <p :class="['text-sm mt-1', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                  Currently scheduled: {{ formatDate(selectedTask.scheduled_date) }}
                </p>
              </div>
              <p :class="['text-sm mt-3', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                Click on any task in the calendar to select it, then drag to reschedule
              </p>
            </div>

            <!-- Month Navigation -->
            <div class="flex items-center justify-between mb-4">
              <button 
                @click="previousMonth" 
                :class="[
                  'p-2 rounded-lg transition-colors',
                  isDarkMode ? 'hover:bg-gray-700 text-gray-300' : 'hover:bg-gray-200'
                ]"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
              </button>
              <h4 :class="['text-xl font-medium', isDarkMode ? 'text-white' : 'text-gray-900']">
                {{ formatMonthYear(selectedMonth) }}
              </h4>
              <button 
                @click="nextMonth" 
                :class="[
                  'p-2 rounded-lg transition-colors',
                  isDarkMode ? 'hover:bg-gray-700 text-gray-300' : 'hover:bg-gray-200'
                ]"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </button>
            </div>
            
            <!-- Weekday headers -->
            <div class="grid grid-cols-7 gap-4 mb-4">
              <div v-for="day in ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']" 
                   :key="day"
                   :class="['text-center text-lg font-bold', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                {{ day }}
              </div>
            </div>
            
            <!-- Calendar days - Make them fill available height -->
            <div class="grid grid-cols-7 gap-4" style="height: calc(100% - 200px);">
              <div v-for="(day, index) in calendarDays" 
                   :key="index"
                   :class="[
                     'border-2 rounded-xl p-4 transition-all relative overflow-hidden flex flex-col min-h-[120px]',
                     isDarkMode 
                       ? (dragOverDate === day.dateStr ? 'border-blue-400 bg-blue-900/20 scale-105' : 'border-gray-700 bg-gray-800 hover:border-blue-400') 
                       : (dragOverDate === day.dateStr ? 'border-blue-400 bg-blue-50 scale-105' : 'border-gray-200 bg-white hover:border-blue-400'),
                     day.isCurrentMonth ? '' : 'opacity-30',
                     day.isToday ? (isDarkMode ? 'ring-4 ring-blue-400 ring-offset-4 ring-offset-gray-900' : 'ring-4 ring-blue-400 ring-offset-4 ring-offset-white') : '',
                     day.isPast || !day.isCurrentMonth ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer hover:shadow-xl hover:scale-[1.02]'
                   ]"
                   @click="!day.isPast && day.isCurrentMonth && !draggingTask ? rescheduleToDate(day.dateStr) : null"
                   @drop="!day.isPast && day.isCurrentMonth ? handleDrop($event, day.dateStr) : null"
                   @dragover.prevent="!day.isPast && day.isCurrentMonth ? dragOverDate = day.dateStr : null"
                   @dragleave="dragOverDate = null"
              >
                <div class="flex justify-between items-start mb-2">
                  <span :class="['text-xl font-bold', day.isToday ? 'text-blue-600' : (isDarkMode ? 'text-gray-100' : 'text-gray-800')]">
                    {{ day.day }}
                  </span>
                  <span v-if="getTaskCountForDate(day.dateStr) > 0" 
                        :class="[
                          'text-sm px-2.5 py-1 rounded-full font-bold',
                          isDarkMode ? 'bg-blue-600 text-white' : 'bg-blue-500 text-white'
                        ]">
                    {{ getTaskCountForDate(day.dateStr) }}
                  </span>
                </div>
                
                <!-- Show existing tasks in this date -->
                <div class="space-y-1 flex-1 overflow-y-auto">
                  <template v-if="getTasksForDate(day.dateStr).length === 0 && (!selectedTask || selectedTask.scheduled_date !== day.dateStr)">
                    <div :class="['text-center py-4 text-xs', isDarkMode ? 'text-gray-600' : 'text-gray-400']">
                      No tasks
                    </div>
                  </template>
                  <template v-else>
                    <div v-for="task in getTasksForDate(day.dateStr)" 
                         :key="`calendar-task-${task.id}`"
                         :class="[
                           'text-xs p-2 rounded transition-all cursor-pointer',
                           task.id === selectedTask?.id 
                             ? (isDarkMode ? 'bg-blue-600 text-white shadow-lg ring-2 ring-blue-400' : 'bg-blue-500 text-white shadow-lg ring-2 ring-blue-300')
                             : (isDarkMode ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-50'),
                           task.id === selectedTask?.id ? 'cursor-move scale-105' : ''
                         ]"
                         :draggable="true"
                         @click="selectTask(task)"
                         @dragstart="handleDragStart($event, task)"
                         @dragend="handleDragEnd"
                    >
                      <div class="truncate font-medium">{{ task.description }}</div>
                      <div v-if="task.id === selectedTask?.id" class="text-[10px] mt-0.5 opacity-80">Drag to reschedule</div>
                      <div v-else class="text-[10px] mt-0.5 opacity-60">Click to select</div>
                    </div>
                    
                    <!-- Always show selected task on its scheduled date -->
                    <div v-if="selectedTask && selectedTask.scheduled_date === day.dateStr && !getTasksForDate(day.dateStr).find(t => t.id === selectedTask.id)"
                         :key="`selected-${selectedTask.id}`"
                         :class="[
                           'text-xs p-2 rounded transition-all cursor-pointer',
                           'bg-blue-600 text-white shadow-lg ring-2 ring-blue-400 cursor-move scale-105'
                         ]"
                         :draggable="true"
                         @dragstart="handleDragStart($event, selectedTask)"
                         @dragend="handleDragEnd"
                    >
                      <div class="truncate font-medium">{{ selectedTask.description }}</div>
                      <div class="text-[10px] mt-0.5 opacity-80">Drag to reschedule</div>
                    </div>
                  </template>
                </div>
              </div>
            </div>

            <!-- Cancel button -->
            <div class="mt-6 text-center">
              <button
                @click="cancelSelection"
                :class="[
                  'px-6 py-2 rounded-lg font-medium transition-colors',
                  isDarkMode 
                    ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' 
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                ]"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
        
        <!-- Main Content Area -->
        <div v-show="!selectedTask" class="relative">
          <div class="flex gap-6">
            <!-- Task List - Shows only selected task when one is selected -->
            <div class="w-full">
              <!-- Show all tasks -->
              <div>
                <div v-for="(tasks, date) in filteredGroupedTasksByDate" :key="date" :ref="date === todayStr ? 'todaySection' : null" class="mb-6">
                  <h2 :class="['text-lg font-semibold mb-3 border-b pb-1', isDarkMode ? 'text-white border-gray-700' : 'text-gray-900 border-gray-200']">
                    {{ formatDate(date) }}
                  </h2>
                  <div 
                    :class="[
                      'space-y-2 min-h-[80px] rounded-lg p-2 transition-colors',
                      dragOverDate === date 
                        ? (isDarkMode ? 'bg-blue-900/20 border-2 border-blue-400' : 'bg-blue-50 border-2 border-blue-400')
                        : 'border-2 border-transparent'
                    ]"
                    @drop="handleDrop($event, date)"
                    @dragover.prevent="dragOverDate = date"
                    @dragleave="dragOverDate = null"
                  >
                    <div v-if="tasks.length === 0" :class="['text-center py-8 rounded-lg border-2 border-dashed', isDarkMode ? 'border-gray-700 text-gray-500' : 'border-gray-300 text-gray-400']">
                      <p class="text-sm">No tasks scheduled</p>
                    </div>
                    <div v-else>
                      <div v-for="task in tasks" :key="task.id" 
                        :class="[
                          'flex items-center justify-between p-4 rounded-lg shadow-sm border transition-all',
                          getTaskHighlightClass(task),
                          task.status === 'pending' ? 'hover:shadow-md hover:scale-[1.02] cursor-pointer' : '',
                          draggingTask?.id === task.id ? 'opacity-50' : ''
                        ]"
                        :draggable="task.status === 'pending'"
                        @click="task.status === 'pending' ? selectTask(task) : null"
                        @dragstart="task.status === 'pending' ? handleDragStart($event, task) : null"
                        @dragend="handleDragEnd"
                      >
                        <div class="flex items-center gap-3 w-full">
                          <div v-if="task.status === 'pending'" :class="[isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                            </svg>
                          </div>
                          <div v-else :class="[isDarkMode ? 'text-gray-600' : 'text-gray-400']">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                          </div>
                          <div class="flex-1">
                            <div class="flex items-center gap-2">
                              <span v-if="task.lesson && task.lesson.code" :class="['text-sm font-mono', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                {{ task.lesson.code }}
                              </span>
                              <span :class="['font-medium', isDarkMode ? 'text-white' : 'text-gray-900']">
                                {{ task.description }}
                              </span>
                              <span v-if="isMilestone(task)" class="ml-2 px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800 font-semibold">
                                Milestone
                              </span>
                            </div>
                            <div :class="['text-xs mt-1', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                              {{ task.status === 'pending' ? 'Click to reschedule' : 'Completed' }}
                            </div>
                          </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                          <button
                            v-if="task.status === 'pending'"
                            @click.stop="startTask(task)"
                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                          >
                            Start
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>
<script setup>
import { ref, computed, onMounted, nextTick, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import Layout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'

// Use theme composable for proper dark mode support
const { isDarkMode } = useTheme()

const props = defineProps({
  studyPlan: Object,
  product: Object,
  domains: Array
})
const statusFilter = ref(['missed', 'pending']) // Default: show only missed and pending
const todayStr = new Date().toISOString().slice(0, 10)
const selectedTask = ref(null)
const selectedDate = ref(null)
const hoveredDate = ref(null)
const selectedMonth = ref(new Date())
const draggingTask = ref(null)
const dragOverDate = ref(null)

const goBack = () => {
  router.visit(route('learn.study-plan.index', { product: props.product.slug }))
}
const sortedTasks = computed(() => {
  return [...props.studyPlan.tasks].sort((a, b) => a.scheduled_date.localeCompare(b.scheduled_date))
})
const filteredTasks = computed(() => {
  return sortedTasks.value.filter(task => {
    const missed = task.status !== 'completed' && task.scheduled_date < todayStr
    const status = missed ? 'missed' : task.status
    const statusMatch = statusFilter.value.length === 0 || statusFilter.value.includes(status)
    return statusMatch
  })
})
const groupedTasksByDate = computed(() => {
  const groups = {}
  filteredTasks.value.forEach(task => {
    if (!groups[task.scheduled_date]) groups[task.scheduled_date] = []
    groups[task.scheduled_date].push(task)
  })
  return groups
})
const filteredGroupedTasksByDate = groupedTasksByDate
const formatDate = (dateStr) => {
  // Parse the date string and adjust for timezone to ensure correct display
  const [year, month, day] = dateStr.split('-').map(Number)
  const date = new Date(year, month - 1, day)
  
  return date.toLocaleDateString('en-US', {
    weekday: 'long',
    month: 'short',
    day: 'numeric'
  })
}
const isMilestone = (task) => {
  // 2 = Domain Test, 3 = Course Exam
  return task.product_type_id === 2 || task.product_type_id === 3
}
const getTaskHighlightClass = (task) => {
  // Missed: date < today and not completed
  if (task.status !== 'completed' && task.scheduled_date < todayStr) {
    return isDarkMode.value 
      ? 'bg-red-900/20 border-red-800 text-red-400'
      : 'bg-[#f8e7e6] border-[#cb7d75] text-[#cb7d75]'
  }
  if (task.status === 'completed') {
    return isDarkMode.value
      ? 'bg-green-900/20 border-green-800 text-green-400'
      : 'bg-[#dcffdc] border-[#8addae] text-[#1a7f37]'
  }
  return isDarkMode.value
    ? 'bg-gray-800 border-gray-700 text-gray-200'
    : 'bg-white border-gray-200 text-gray-800'
}
const startTask = (task) => {
  // Implement navigation or logic to start the task
  // Example: router.visit(...)
}
const generateTasks = () => {
  router.post(route('learn.study-plan.generate-tasks', { product: props.product.slug }), {}, {
    onSuccess: () => {
      router.reload();
    }
  });
}

// New methods for click-to-select UI
const selectTask = (task) => {
  selectedTask.value = task
  selectedDate.value = null
  // Reset calendar to current month if task is in a different month
  const [year, month] = task.scheduled_date.split('-').map(Number)
  const taskMonth = month - 1 // JavaScript months are 0-based
  if (taskMonth !== selectedMonth.value.getMonth() || 
      year !== selectedMonth.value.getFullYear()) {
    selectedMonth.value = new Date(year, taskMonth, 1)
  }
}

const selectDate = (dateStr) => {
  selectedDate.value = dateStr
}

const cancelSelection = () => {
  selectedTask.value = null
  selectedDate.value = null
  hoveredDate.value = null
}

const confirmReschedule = () => {
  if (!selectedTask.value || !selectedDate.value) return
  
  if (selectedTask.value.scheduled_date === selectedDate.value) {
    cancelSelection()
    return
  }
  
  router.post(route('learn.study-plan.reschedule-task', { product: props.product.slug }), {
    task_id: selectedTask.value.id,
    new_date: selectedDate.value
  }, {
    preserveScroll: true,
    onSuccess: () => {
      cancelSelection()
    },
    onError: (errors) => {
      console.error('Failed to reschedule task:', errors)
      if (errors.task_id) {
        alert(errors.task_id)
      } else if (errors.new_date) {
        alert(errors.new_date)
      } else {
        alert('Failed to reschedule task. Please try again.')
      }
    }
  })
}

// Drag and drop handlers
const handleDragStart = (event, task) => {
  console.log('Drag started:', task)
  draggingTask.value = task
  event.dataTransfer.effectAllowed = 'move'
  event.dataTransfer.setData('text/plain', JSON.stringify(task))
  
  // Create a custom drag image that's smaller - like a small card
  const dragImage = document.createElement('div')
  dragImage.style.position = 'fixed'
  dragImage.style.top = '-1000px'
  dragImage.style.left = '-1000px'
  dragImage.style.pointerEvents = 'none'
  dragImage.style.zIndex = '99999'
  
  const dragContent = document.createElement('div')
  dragContent.style.backgroundColor = '#1E40AF'
  dragContent.style.color = 'white'
  dragContent.style.padding = '4px 8px'
  dragContent.style.borderRadius = '6px'
  dragContent.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.2)'
  dragContent.style.fontSize = '11px'
  dragContent.style.fontWeight = '600'
  dragContent.style.maxWidth = '120px'
  dragContent.style.whiteSpace = 'nowrap'
  dragContent.style.overflow = 'hidden'
  dragContent.style.textOverflow = 'ellipsis'
  dragContent.textContent = task.description.substring(0, 20) + '...'
  
  dragImage.appendChild(dragContent)
  document.body.appendChild(dragImage)
  
  // Set drag image with offset to see cursor
  event.dataTransfer.setDragImage(dragImage, 60, 12)
  
  // Remove the drag image after a short delay
  setTimeout(() => {
    if (dragImage.parentNode) {
      document.body.removeChild(dragImage)
    }
  }, 100)
}

const handleDragEnd = () => {
  console.log('Drag ended')
  draggingTask.value = null
  dragOverDate.value = null
}

const handleDrop = (event, targetDate) => {
  event.preventDefault()
  dragOverDate.value = null
  
  const taskData = JSON.parse(event.dataTransfer.getData('text/plain'))
  
  if (!taskData || taskData.scheduled_date === targetDate) {
    cancelSelection() // Clear selection when dropping on same date
    return
  }
  
  // Check if trying to drop on past date
  const dropDate = new Date(targetDate)
  const today = new Date(todayStr)
  dropDate.setHours(0, 0, 0, 0)
  today.setHours(0, 0, 0, 0)
  
  if (dropDate < today) {
    alert('Cannot reschedule tasks to past dates')
    return
  }
  
  router.post(route('learn.study-plan.reschedule-task', { product: props.product.slug }), {
    task_id: taskData.id,
    new_date: targetDate
  }, {
    preserveScroll: true,
    onSuccess: () => {
      // Clear selection after successful drop
      cancelSelection()
    },
    onError: (errors) => {
      console.error('Failed to reschedule task:', errors)
      if (errors.task_id) {
        alert(errors.task_id)
      } else if (errors.new_date) {
        alert(errors.new_date)
      } else {
        alert('Failed to reschedule task. Please try again.')
      }
    }
  })
}
// Calendar view computed properties
const calendarDays = computed(() => {
  const year = selectedMonth.value.getFullYear()
  const month = selectedMonth.value.getMonth()
  const firstDay = new Date(year, month, 1)
  const lastDay = new Date(year, month + 1, 0)
  const startDate = new Date(firstDay)
  startDate.setDate(startDate.getDate() - firstDay.getDay())
  
  const days = []
  const current = new Date(startDate)
  const today = new Date(todayStr)
  today.setHours(0, 0, 0, 0)
  
  for (let i = 0; i < 42; i++) { // 6 weeks * 7 days
    const currentDate = new Date(current)
    currentDate.setHours(0, 0, 0, 0)
    
    days.push({
      dateStr: current.toISOString().slice(0, 10),
      day: current.getDate(),
      isCurrentMonth: current.getMonth() === month,
      isToday: current.toISOString().slice(0, 10) === todayStr,
      isPast: currentDate < today
    })
    current.setDate(current.getDate() + 1)
  }
  
  return days
})

const getTasksForDate = (dateStr) => {
  // Show ALL tasks in calendar, not just filtered ones
  if (!props.studyPlan || !props.studyPlan.tasks) {
    return []
  }
  
  return props.studyPlan.tasks.filter(task => task.scheduled_date === dateStr)
}

const getTaskCountForDate = (dateStr) => {
  if (!props.studyPlan || !props.studyPlan.tasks) return 0
  return props.studyPlan.tasks.filter(task => task.scheduled_date === dateStr).length
}

const cancelDragging = () => {
  draggingTask.value = null
  dragOverDate.value = null
}

const rescheduleToDate = (dateStr) => {
  if (!selectedTask.value || selectedTask.value.scheduled_date === dateStr) {
    cancelSelection()
    return
  }
  
  router.post(route('learn.study-plan.reschedule-task', { product: props.product.slug }), {
    task_id: selectedTask.value.id,
    new_date: dateStr
  }, {
    preserveScroll: true,
    onSuccess: () => {
      cancelSelection()
    },
    onError: (errors) => {
      console.error('Failed to reschedule task:', errors)
      if (errors.task_id) {
        alert(errors.task_id)
      } else if (errors.new_date) {
        alert(errors.new_date)
      } else {
        alert('Failed to reschedule task. Please try again.')
      }
    }
  })
}

const formatMonthYear = (date) => {
  return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
}

const previousMonth = () => {
  const newMonth = new Date(selectedMonth.value)
  newMonth.setMonth(newMonth.getMonth() - 1)
  selectedMonth.value = newMonth
}

const nextMonth = () => {
  const newMonth = new Date(selectedMonth.value)
  newMonth.setMonth(newMonth.getMonth() + 1)
  selectedMonth.value = newMonth
}

// Watch draggingTask for debugging
watch(draggingTask, (newVal) => {
  console.log('draggingTask changed:', newVal)
})

// Auto-scroll to today's date section on first visit
onMounted(() => {
  nextTick(() => {
    const todaySection = document.querySelector('[ref="todaySection"]')
    if (todaySection) {
      todaySection.scrollIntoView({ behavior: 'smooth', block: 'start' })
    }
  })
  
  // Add ESC key handler for canceling drag
  const handleEsc = (e) => {
    if (e.key === 'Escape' && draggingTask.value) {
      cancelDragging()
    }
  }
  document.addEventListener('keydown', handleEsc)
  
  // Cleanup
  return () => {
    document.removeEventListener('keydown', handleEsc)
  }
})
</script>

<style scoped>
/* Smooth transitions */
.transition-all {
    transition: all 0.2s ease;
}

/* Click interaction feedback */
.cursor-pointer:active {
    transform: scale(0.98);
}

/* Calendar hover effects */
.aspect-square {
    aspect-ratio: 1 / 1;
}

/* Task selection animation */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

@keyframes calendar-pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.ring-2 {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.animate-pulse {
    animation: calendar-pulse 2s ease-in-out infinite;
}

/* Drag and drop styles */
[draggable="true"] {
    cursor: move;
}

[draggable="true"]:active {
    cursor: grabbing;
}

/* Custom scale for calendar hover */
.hover\:scale-102:hover {
    transform: scale(1.02);
}

/* Hide elements positioned off-screen for drag image */
.-top-100 {
    top: -9999px;
}

.-left-100 {
    left: -9999px;
}

/* Smooth fade in for calendar modal */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.fixed.inset-0 > div {
    animation: fadeIn 0.2s ease-out;
}
</style>