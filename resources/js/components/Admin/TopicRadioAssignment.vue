<template>
  <div class="space-y-2">
    <!-- Global search -->
    <input
      v-model="search"
      type="text"
      placeholder="Search topics…"
      :class="[
        'w-full px-3 py-2 rounded-md text-sm border',
        isDark
          ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
          : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400'
      ]"
    />

    <!-- Empty state -->
    <div
      v-if="props.topicsTree.length === 0"
      :class="['text-sm text-center py-8', isDark ? 'text-gray-500' : 'text-gray-400']"
    >
      No topics available.
    </div>

    <!-- Per-course panels -->
    <div
      v-for="course in props.topicsTree"
      :key="course.id"
      :class="['rounded-md border overflow-hidden', isDark ? 'border-gray-600' : 'border-gray-200']"
    >
      <!-- Course header — always visible, click to expand/collapse -->
      <button
        type="button"
        :class="[
          'w-full flex items-center justify-between px-4 py-2.5 text-left transition-colors',
          isDark
            ? 'bg-gray-700 hover:bg-gray-650'
            : 'bg-gray-50 hover:bg-gray-100 border-b border-gray-200'
        ]"
        @click="toggleExpanded(course.id)"
      >
        <span :class="['text-sm font-semibold', isDark ? 'text-gray-200' : 'text-gray-700']">
          {{ course.name }}
        </span>

        <div class="flex items-center gap-3 min-w-0">
          <!-- Selected topic summary -->
          <span class="text-xs truncate max-w-48">
            <span
              v-if="localSelected[String(course.id)] != null"
              :class="isDark ? 'text-indigo-400' : 'text-indigo-600'"
            >
              {{ selectedTopicName(course.id) }}
            </span>
            <span v-else :class="['italic', isDark ? 'text-gray-500' : 'text-gray-400']">None</span>
          </span>

          <!-- Status indicator -->
          <span v-if="courseStatus[String(course.id)] === 'saving'" class="text-xs text-gray-400 shrink-0">Saving…</span>
          <span v-else-if="courseStatus[String(course.id)] === 'saved'" class="text-xs text-green-500 shrink-0">✓</span>
          <span v-else-if="courseStatus[String(course.id)] === 'error'" class="text-xs text-red-500 shrink-0">Error</span>

          <!-- Chevron -->
          <svg
            :class="[
              'h-4 w-4 shrink-0 transition-transform duration-200',
              isExpanded(course.id) ? 'rotate-180' : '',
              isDark ? 'text-gray-400' : 'text-gray-500'
            ]"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
      </button>

      <!-- Expandable topic panel — shown when expanded or when searching -->
      <div
        v-show="isExpanded(course.id) || search.trim()"
        class="max-h-72 overflow-y-auto"
        :ref="(el) => setScrollContainer(course.id, el)"
      >
        <!-- Search results (flat, filtered) -->
        <template v-if="search.trim()">
          <!-- None option -->
          <label
            :class="[
              'flex items-center gap-2 px-4 py-1.5 text-sm cursor-pointer',
              isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
              localSelected[String(course.id)] == null ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : ''
            ]"
          >
            <input
              type="radio"
              :name="`course-${course.id}`"
              :checked="localSelected[String(course.id)] == null"
              @change="assign(course.id, null)"
              class="border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
            />
            <span :class="['italic text-xs', isDark ? 'text-gray-400' : 'text-gray-400']">None</span>
          </label>

          <template v-if="filteredByCourse[course.id]?.length">
            <div v-for="topic in filteredByCourse[course.id]" :key="topic.id">
              <div :class="['px-6 pt-1.5 pb-0 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                {{ topic.breadcrumb }}
              </div>
              <label
                :class="[
                  'flex items-center gap-2 px-4 py-1.5 text-sm cursor-pointer',
                  isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
                  localSelected[String(course.id)] === topic.id ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : ''
                ]"
              >
                <input
                  type="radio"
                  :name="`course-${course.id}`"
                  :value="topic.id"
                  :checked="localSelected[String(course.id)] === topic.id"
                  @change="assign(course.id, topic.id)"
                  class="border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
                />
                <span :class="[isDark ? 'text-gray-200' : 'text-gray-800']">{{ topic.name }}</span>
              </label>
            </div>
          </template>
          <div
            v-else
            :class="['px-4 py-3 text-xs text-center', isDark ? 'text-gray-500' : 'text-gray-400']"
          >
            No matching topics in this course.
          </div>
        </template>

        <!-- Full tree (no search) -->
        <template v-else>
          <!-- None option -->
          <label
            :class="[
              'flex items-center gap-2 px-4 py-1.5 text-sm cursor-pointer',
              isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
              localSelected[String(course.id)] == null ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : ''
            ]"
          >
            <input
              type="radio"
              :name="`course-${course.id}`"
              :checked="localSelected[String(course.id)] == null"
              @change="assign(course.id, null)"
              class="border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
            />
            <span :class="['italic text-xs', isDark ? 'text-gray-400' : 'text-gray-400']">None</span>
          </label>

          <template v-for="domain in course.domains" :key="domain.id">
            <!-- Domain header — static, non-collapsible -->
            <div
              :class="[
                'px-4 py-1 text-xs font-medium uppercase tracking-wider',
                isDark ? 'text-gray-500 bg-gray-800' : 'text-gray-400 bg-white border-t border-gray-100'
              ]"
            >
              {{ domain.name }}
            </div>

            <!-- Objective rows — collapsible -->
            <template v-for="objective in domain.objectives" :key="objective.id">
              <button
                type="button"
                :class="[
                  'w-full flex items-center justify-between px-6 py-1.5 text-left transition-colors',
                  isDark ? 'hover:bg-gray-700/60' : 'hover:bg-gray-50',
                  objectiveHasSelection(course.id, objective)
                    ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/40')
                    : ''
                ]"
                @click="toggleObjective(objective.id)"
              >
                <span
                  :class="[
                    'text-xs italic',
                    objectiveHasSelection(course.id, objective)
                      ? (isDark ? 'text-indigo-400' : 'text-indigo-600')
                      : (isDark ? 'text-gray-400' : 'text-gray-500')
                  ]"
                >
                  {{ objective.label }}
                </span>
                <div class="flex items-center gap-1.5 shrink-0">
                  <span :class="['text-xs tabular-nums', isDark ? 'text-gray-600' : 'text-gray-400']">
                    {{ objective.topics.length }}
                  </span>
                  <svg
                    :class="[
                      'h-3 w-3 transition-transform duration-150',
                      isObjectiveExpanded(objective.id) ? 'rotate-180' : '',
                      isDark ? 'text-gray-500' : 'text-gray-400'
                    ]"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </button>

              <!-- Topics within objective -->
              <div v-show="isObjectiveExpanded(objective.id)">
                <label
                  v-for="topic in objective.topics"
                  :key="topic.id"
                  :class="[
                    'flex items-center gap-2 px-9 py-1.5 text-sm cursor-pointer',
                    isDark ? 'hover:bg-indigo-900/20' : 'hover:bg-indigo-50',
                    localSelected[String(course.id)] === topic.id ? (isDark ? 'bg-indigo-900/10' : 'bg-indigo-50/50') : ''
                  ]"
                >
                  <input
                    type="radio"
                    :name="`course-${course.id}`"
                    :value="topic.id"
                    :checked="localSelected[String(course.id)] === topic.id"
                    @change="assign(course.id, topic.id)"
                    class="border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
                  />
                  <span :class="[isDark ? 'text-gray-200' : 'text-gray-800']">{{ topic.name }}</span>
                </label>
              </div>
            </template>
          </template>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import axios from 'axios'
import { route } from 'ziggy-js'

interface Topic {
  id: number
  name: string
}

interface Objective {
  id: number
  label: string
  topics: Topic[]
}

interface Domain {
  id: number
  name: string
  objectives: Objective[]
}

interface CourseTree {
  id: number
  name: string
  domains: Domain[]
}

interface FlatTopic {
  id: number
  name: string
  courseId: number
  breadcrumb: string
}

const props = defineProps<{
  conceptId: number
  topicsTree: CourseTree[]
  selectedByCourse: Record<string, number | null>
}>()

const emit = defineEmits<{
  (e: 'saving'): void
  (e: 'saved'): void
}>()

// ── Dark mode ─────────────────────────────────────────────────────────────────
const isDark = ref(false)
const updateDark = () => { isDark.value = document.documentElement.classList.contains('dark') }
let observer: MutationObserver | null = null
onMounted(() => {
  updateDark()
  observer = new MutationObserver(updateDark)
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] })
})
onUnmounted(() => observer?.disconnect())

// ── State ─────────────────────────────────────────────────────────────────────
const localSelected = ref<Record<string, number | null>>({ ...props.selectedByCourse })
const courseStatus = ref<Record<string, 'idle' | 'saving' | 'saved' | 'error'>>({})
const expandedCourses = ref<Record<string, boolean>>({})
const expandedObjectives = ref<Record<string, boolean>>({})
const scrollContainers = ref<Record<string, HTMLElement | null>>({})
const search = ref('')

const setScrollContainer = (courseId: number, el: unknown) => {
  scrollContainers.value[String(courseId)] = el as HTMLElement | null
}

// ── Course expand / collapse ──────────────────────────────────────────────────
const isExpanded = (courseId: number) => expandedCourses.value[String(courseId)] === true

const toggleExpanded = async (courseId: number) => {
  const key = String(courseId)
  const opening = !expandedCourses.value[key]
  expandedCourses.value[key] = opening
  if (opening) {
    autoExpandSelectedObjective(courseId)
    await nextTick()
    scrollToSelected(courseId)
  }
}

const scrollToSelected = (courseId: number) => {
  const container = scrollContainers.value[String(courseId)]
  if (!container) return
  const checked = container.querySelector('input[type="radio"]:checked') as HTMLElement | null
  if (!checked) return
  const target = (checked.closest('label') ?? checked) as HTMLElement
  const containerRect = container.getBoundingClientRect()
  const targetRect = target.getBoundingClientRect()
  container.scrollTo({
    top: container.scrollTop + (targetRect.top - containerRect.top) - 8,
    behavior: 'smooth',
  })
}

// ── Objective expand / collapse ───────────────────────────────────────────────
const isObjectiveExpanded = (objectiveId: number) => expandedObjectives.value[String(objectiveId)] === true

const toggleObjective = (objectiveId: number) => {
  const key = String(objectiveId)
  expandedObjectives.value[key] = !expandedObjectives.value[key]
}

const objectiveHasSelection = (courseId: number, objective: Objective): boolean => {
  const selected = localSelected.value[String(courseId)]
  return selected != null && objective.topics.some(t => t.id === selected)
}

const autoExpandSelectedObjective = (courseId: number) => {
  const selected = localSelected.value[String(courseId)]
  if (selected == null) return
  const course = props.topicsTree.find(c => c.id === courseId)
  if (!course) return
  for (const domain of course.domains) {
    for (const objective of domain.objectives) {
      if (objective.topics.some(t => t.id === selected)) {
        expandedObjectives.value[String(objective.id)] = true
        return
      }
    }
  }
}

// ── Flat topics for search ────────────────────────────────────────────────────
const flatTopics = computed<FlatTopic[]>(() => {
  const result: FlatTopic[] = []
  for (const course of props.topicsTree) {
    for (const domain of course.domains) {
      for (const obj of domain.objectives) {
        for (const topic of obj.topics) {
          result.push({ id: topic.id, name: topic.name, courseId: course.id, breadcrumb: `${domain.name} › ${obj.label}` })
        }
      }
    }
  }
  return result
})

const filteredByCourse = computed<Record<number, FlatTopic[]>>(() => {
  const q = search.value.toLowerCase().trim()
  if (!q) return {}
  const grouped: Record<number, FlatTopic[]> = {}
  for (const t of flatTopics.value) {
    if (t.name.toLowerCase().includes(q) || t.breadcrumb.toLowerCase().includes(q)) {
      if (!grouped[t.courseId]) grouped[t.courseId] = []
      grouped[t.courseId].push(t)
    }
  }
  return grouped
})

const selectedTopicName = (courseId: number): string | null => {
  const topicId = localSelected.value[String(courseId)]
  if (topicId == null) return null
  return flatTopics.value.find(t => t.id === topicId)?.name ?? null
}

// ── Assign ────────────────────────────────────────────────────────────────────
const assign = async (courseId: number, topicId: number | null) => {
  localSelected.value[String(courseId)] = topicId
  courseStatus.value[String(courseId)] = 'saving'
  emit('saving')
  try {
    await axios.patch(route('admin.catalog.concepts.assign-topic', props.conceptId), {
      course_id: courseId,
      topic_id: topicId,
    })
    courseStatus.value[String(courseId)] = 'saved'
    emit('saved')
    setTimeout(() => { courseStatus.value[String(courseId)] = 'idle' }, 2000)
  } catch {
    courseStatus.value[String(courseId)] = 'error'
    localSelected.value[String(courseId)] = props.selectedByCourse[String(courseId)] ?? null
    emit('saved')
  }
}
</script>
