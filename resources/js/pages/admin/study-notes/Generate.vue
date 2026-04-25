<script setup>
import { computed, onMounted, onUnmounted, reactive, ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import axios from 'axios'
import { Loader2 } from 'lucide-vue-next'
import StudyLayout from '@/layouts/StudyLayout.vue'
import BlockEditor from '@/components/study-notes/BlockEditor.vue'

const props = defineProps({
  courses: { type: Array, default: () => [] },
  course: { type: Object, default: null },
  selectedTopic: { type: Object, default: null },
  /** Set when opened from `/admin/learn/{product}/study-notes/{topic}/generate` */
  productSlug: { type: String, default: null },
  providers: { type: Array, default: () => [] },
  providerModels: { type: Object, default: () => ({}) },
  defaultProvider: { type: String, default: 'openai' },
  defaultGenerateModel: { type: String, default: '' },
})

const queryParams = new URLSearchParams(window.location.search)
const selectedCourseId = ref('')
const loadingTree = ref(false)
const loadingGenerate = ref(false)
/** Heuristic % driven by SSE: streaming length, then validating / result. */
const generationProgress = ref(0)
/** connecting | streaming | validating | finishing */
const generationPhase = ref('connecting')
let streamAbortController = null

const progressFromAccumulatedLength = (charCount) => {
  const n = Math.max(0, Number(charCount) || 0)
  // Asymptotic toward 88% while tokens arrive (typical JSON study notes ~4–40k chars).
  const cap = 88
  return Math.min(cap, Math.round(12 + (cap - 12) * (1 - Math.exp(-n / 14500))))
}

/**
 * Split a buffer on SSE event boundaries (`\n\n`) and parse `event:` / `data:` blocks.
 * @returns {{ events: Array<{ event: string, data: unknown }>, rest: string }}
 */
const consumeSseEvents = (buffer) => {
  const events = []
  let rest = buffer
  while (true) {
    const sep = rest.indexOf('\n\n')
    if (sep === -1) {
      break
    }
    const block = rest.slice(0, sep)
    rest = rest.slice(sep + 2)
    let eventName = 'message'
    const dataLines = []
    for (const line of block.split(/\r?\n/)) {
      if (line.startsWith('event:')) {
        eventName = line.slice(6).trim()
      } else if (line.startsWith('data:')) {
        dataLines.push(line.slice(5).trimStart())
      }
    }
    if (!dataLines.length) {
      continue
    }
    const rawData = dataLines.join('\n')
    try {
      events.push({ event: eventName, data: JSON.parse(rawData) })
    } catch {
      events.push({ event: eventName, data: rawData })
    }
  }
  return { events, rest }
}

onUnmounted(() => {
  streamAbortController?.abort()
  streamAbortController = null
})

const errorMessage = ref('')
const errorDetail = ref('')
const lastPrompt = ref('')
const lastRawOutput = ref('')
const isPromptCollapsed = ref(false)
const tree = reactive({ domains: [] })
const openDomains = ref(new Set())
const openLessons = ref(new Set())
const preview = reactive({ study_note: null, blocks: [] })
const editablePrompt = ref('')
const topicContext = reactive({ topic: null, domain: null, lesson: null })
const layoutCourse = ref(props.course || null)

const generateForm = reactive({
  level: 'advanced',
  mode: 'exam_focused',
  provider: props.defaultProvider || '',
  model: props.defaultGenerateModel || '',
})

const saveForm = useForm({
  topic_id: null,
  ai_prompt: '',
  _source: '',
  study_note: {},
  blocks: [],
})

const inputClass = computed(() => [
  'w-full px-3 py-2 rounded-lg border text-sm transition-colors',
  'bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white',
])

const availableModels = computed(() => {
  const provider = generateForm.provider || props.defaultProvider
  return props.providerModels[provider] || []
})

const hasTopicContext = computed(() => Boolean(topicContext.topic))

const isWorkspaceGenerate = computed(
  () => Boolean(props.productSlug) || queryParams.get('_source') === 'workspace',
)

const backUrl = computed(() => {
  if (props.productSlug && props.selectedTopic?.slug) {
    return route('admin.learn.study-notes.workspace.topic', {
      product: props.productSlug,
      topicSlug: props.selectedTopic.slug,
    })
  }
  return route('admin.content.study-notes.index')
})

const backText = computed(() => (props.productSlug ? 'Back to topic' : 'All Courses'))

const productBridge = computed(() => ({
  name: layoutCourse.value?.name || 'Course',
  slug: props.productSlug || String(layoutCourse.value?.id || ''),
}))

const showGenerationOverlay = computed(() => loadingGenerate.value)

const generationProgressLabel = computed(() => {
  if (generationPhase.value === 'finishing') {
    return 'Finishing…'
  }
  if (generationPhase.value === 'validating') {
    return 'Validating JSON, study note, and quiz structure…'
  }
  if (generationPhase.value === 'streaming') {
    return 'Streaming draft from the model…'
  }
  return 'Connecting and starting generation…'
})

const loadTree = async () => {
  if (!selectedCourseId.value) return
  loadingTree.value = true
  try {
    const { data } = await axios.get(route('admin.content.study-notes.generate.tree'), {
      params: { course_id: selectedCourseId.value },
    })
    tree.domains = Array.isArray(data) ? data : data?.domains || []
    layoutCourse.value = {
      ...(layoutCourse.value || {}),
      id: Number(selectedCourseId.value),
      name:
        props.courses.find((c) => String(c.id) === String(selectedCourseId.value))?.name ||
        layoutCourse.value?.name ||
        'Course',
      domains: tree.domains,
    }
    openDomains.value = new Set()
    openLessons.value = new Set()
  } finally {
    loadingTree.value = false
  }
}

const handleTopicSelect = (topicId, topic) => {
  if (!topic) return
  const cid = selectedCourseId.value || (props.course?.id != null ? String(props.course.id) : '')
  if (!cid) return
  if (props.productSlug) {
    router.visit(
      route('admin.learn.study-notes.workspace.generate', {
        product: props.productSlug,
        topicSlug: topic.slug,
      }),
    )
    return
  }
  router.visit(
    route('admin.content.study-notes.generate', {
      course_id: cid,
      topic_id: topicId,
      _source: queryParams.get('_source') === 'workspace' ? 'workspace' : undefined,
    }),
  )
}

const setTopicContext = (topic, domain, lesson) => {
  topicContext.topic = topic
  topicContext.domain = domain
  topicContext.lesson = lesson
  preview.study_note = null
  preview.blocks = []
  editablePrompt.value = ''
}

const selectTopic = async (topic, domain, lesson) => {
  setTopicContext(topic, domain, lesson)
  await buildPrompt()
}

const toggleDomain = (id) => {
  openDomains.value.has(id) ? openDomains.value.delete(id) : openDomains.value.add(id)
}

const toggleLesson = (id) => {
  openLessons.value.has(id) ? openLessons.value.delete(id) : openLessons.value.add(id)
}

const buildPrompt = async () => {
  if (!topicContext.topic || !selectedCourseId.value) return
  errorMessage.value = ''
  errorDetail.value = ''
  const payload = {
    course_id: selectedCourseId.value,
    domain: topicContext.domain?.name || '',
    lesson: topicContext.lesson?.name || '',
    topic: topicContext.topic?.name || '',
    level: generateForm.level,
    mode: generateForm.mode,
    provider: generateForm.provider || null,
    model: generateForm.model || null,
  }
  try {
    const promptRes = await axios.post(route('admin.content.study-notes.generate.prompt'), payload)
    editablePrompt.value = promptRes?.data?.prompt || ''
  } catch (error) {
    errorMessage.value = error?.response?.data?.message || 'Unable to build prompt.'
    errorDetail.value = error?.response?.data?.detail || ''
  }
}

const runGenerate = async () => {
  if (!topicContext.topic || !selectedCourseId.value) return
  streamAbortController?.abort()
  streamAbortController = new AbortController()
  const { signal } = streamAbortController

  loadingGenerate.value = true
  errorMessage.value = ''
  errorDetail.value = ''
  lastRawOutput.value = ''
  generationProgress.value = 6
  generationPhase.value = 'connecting'

  const payload = {
    course_id: selectedCourseId.value,
    domain: topicContext.domain?.name || '',
    lesson: topicContext.lesson?.name || '',
    topic: topicContext.topic?.name || '',
    level: generateForm.level,
    mode: generateForm.mode,
    provider: generateForm.provider || null,
    model: generateForm.model || null,
    prompt: editablePrompt.value || null,
  }
  lastPrompt.value = editablePrompt.value

  const csrfToken =
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

  const applySseEvent = (eventName, data) => {
    if (eventName === 'attempt') {
      generationPhase.value = 'streaming'
      const att = Number(data?.attempt) || 1
      generationProgress.value = Math.max(generationProgress.value, Math.min(18, 8 + att * 2))
      return false
    }
    if (eventName === 'retry') {
      generationProgress.value = Math.min(88, Math.max(generationProgress.value, 22))
      return false
    }
    if (eventName === 'streaming') {
      generationPhase.value = 'streaming'
      const acc = typeof data?.accumulated === 'string' ? data.accumulated.length : 0
      const delta = typeof data?.delta === 'string' ? data.delta.length : 0
      const len = acc > 0 ? acc : delta
      generationProgress.value = Math.max(
        generationProgress.value,
        progressFromAccumulatedLength(len),
      )
      return false
    }
    if (eventName === 'validating') {
      generationPhase.value = 'validating'
      generationProgress.value = Math.max(generationProgress.value, 92)
      return false
    }
    if (eventName === 'result') {
      generationPhase.value = 'finishing'
      generationProgress.value = 100
      const meta = data?._meta
      if (!editablePrompt.value && meta?.prompt) {
        lastPrompt.value = meta.prompt
        editablePrompt.value = meta.prompt
      }
      preview.study_note = data?.study_note ?? null
      preview.blocks = Array.isArray(data?.blocks) ? data.blocks : []
      if (preview.study_note && preview.blocks.length) {
        isPromptCollapsed.value = true
      }
      return true
    }
    if (eventName === 'failed') {
      errorMessage.value = data?.message || 'Generation failed.'
      errorDetail.value = data?.detail || ''
      lastPrompt.value = data?.prompt || lastPrompt.value
      lastRawOutput.value = data?.raw_output || ''
      return true
    }
    return false
  }

  try {
    const streamUrl = route('admin.content.study-notes.generate.run.stream')
    const response = await fetch(streamUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'text/event-stream',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
      },
      credentials: 'same-origin',
      body: JSON.stringify(payload),
      signal,
    })

    if (!response.ok) {
      let message = 'Generation failed.'
      let detail = ''
      let promptErr = ''
      let rawOut = ''
      try {
        const errBody = await response.json()
        message = errBody.message || message
        detail = errBody.detail || ''
        promptErr = errBody.prompt || ''
        rawOut = errBody.raw_output || ''
      } catch {
        // non-JSON error body
      }
      errorMessage.value = message
      errorDetail.value = detail
      if (promptErr) {
        lastPrompt.value = promptErr
      }
      lastRawOutput.value = rawOut
      return
    }

    const reader = response.body?.getReader()
    if (!reader) {
      errorMessage.value = 'Streaming is not supported in this browser.'
      return
    }

    const decoder = new TextDecoder()
    let carry = ''
    let finished = false

    while (!finished) {
      const { done, value } = await reader.read()
      if (done) {
        break
      }
      carry += decoder.decode(value, { stream: true })
      const { events, rest } = consumeSseEvents(carry)
      carry = rest
      for (const { event: evName, data: evData } of events) {
        if (applySseEvent(evName, evData)) {
          finished = true
          break
        }
      }
    }

    if (!finished && !errorMessage.value) {
      errorMessage.value = 'Generation ended without a result. Try again.'
    }

    if (finished && !errorMessage.value) {
      await new Promise((r) => setTimeout(r, 320))
    }
  } catch (error) {
    if (error?.name === 'AbortError') {
      return
    }
    errorMessage.value = error?.message || 'Generation failed.'
  } finally {
    loadingGenerate.value = false
    generationProgress.value = 0
    generationPhase.value = 'connecting'
  }
}

const approveAndSave = () => {
  saveForm.topic_id = topicContext.topic?.id
  saveForm.ai_prompt =
    editablePrompt.value || `mode:${generateForm.mode};provider:${generateForm.provider || 'default'}`
  saveForm._source = isWorkspaceGenerate.value ? 'workspace' : ''
  saveForm.study_note = preview.study_note
  saveForm.blocks = preview.blocks
  saveForm.post(route('admin.content.study-notes.save-generated'), {
    onSuccess: () => {},
  })
}

const rejectGeneration = () => {
  preview.study_note = null
  preview.blocks = []
  errorMessage.value = ''
}

onMounted(async () => {
  const courseId =
    queryParams.get('course_id') || (props.course?.id != null ? String(props.course.id) : '')
  const topicId =
    queryParams.get('topic_id') ||
    (props.selectedTopic?.id != null ? String(props.selectedTopic.id) : '')
  if (!courseId) return
  selectedCourseId.value = String(courseId)
  await loadTree()
  if (!topicId && props.selectedTopic?.id) {
    const incomingTopicId = String(props.selectedTopic.id)
    for (const domain of tree.domains) {
      for (const lesson of domain.lessons || []) {
        const topic = (lesson.topics || []).find((t) => String(t.id) === incomingTopicId)
        if (topic) {
          setTopicContext(topic, domain, lesson)
          await buildPrompt()
          return
        }
      }
    }
    return
  }
  if (!topicId) return
  for (const domain of tree.domains) {
    for (const lesson of domain.lessons || []) {
      const topic = (lesson.topics || []).find((t) => String(t.id) === String(topicId))
      if (topic) {
        setTopicContext(topic, domain, lesson)
        await buildPrompt()
        return
      }
    }
  }
})
</script>

<template>
  <StudyLayout
    :course="layoutCourse"
    :product="productBridge"
    :current-topic-id="topicContext.topic?.id || null"
    :topic-name="topicContext.topic?.name || 'Generate Study Notes'"
    :blocks="[]"
    :show-blocks-sidebar="false"
    :show-navigation="Boolean(layoutCourse?.id)"
    :index-route-name="productSlug ? 'admin.learn.study-notes.workspace' : 'learn.study-notes.index'"
    :back-url="backUrl"
    :back-text="backText"
    :on-topic-navigate="handleTopicSelect"
  >
    <div class="relative min-h-[40vh] p-6 text-gray-900 dark:text-white">
      <Transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="showGenerationOverlay"
          class="absolute inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-sm dark:bg-gray-900/70"
        >
          <div class="w-full max-w-lg rounded-lg bg-white p-8 text-center shadow-xl dark:bg-gray-800">
            <Loader2 class="mx-auto mb-6 h-16 w-16 animate-spin text-emerald-600 dark:text-emerald-400" />
            <h3 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">Generating study note</h3>
            <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
              {{ generationProgressLabel }}
            </p>
            <div class="mb-2 h-3 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
              <div
                class="relative h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 transition-all duration-300"
                :style="{ width: `${Math.min(100, generationProgress)}%` }"
              >
                <div class="absolute inset-0 animate-pulse bg-white/20" />
              </div>
            </div>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
              {{ Math.round(Math.min(100, generationProgress)) }}% · Please keep this tab open
            </p>
          </div>
        </div>
      </Transition>

      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Generate Study Notes</h1>
      </div>

      <!-- Provider / model controls (level + mode fixed for CISSP) -->
      <div class="rounded-xl p-4 border mb-4 bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
          <div :class="[...inputClass, 'flex items-center']">
            <span class="text-sm">Level: <strong>advanced</strong></span>
          </div>
          <div :class="[...inputClass, 'flex items-center']">
            <span class="text-sm">Mode: <strong>exam focused</strong></span>
          </div>
          <select v-model="generateForm.provider" :class="inputClass" :disabled="loadingGenerate">
            <option value="">Default Provider ({{ defaultProvider }})</option>
            <option v-for="p in providers" :key="p" :value="p">{{ p }}</option>
          </select>
          <select v-model="generateForm.model" :class="inputClass" :disabled="loadingGenerate">
            <option value="">Default Model ({{ defaultGenerateModel || 'auto' }})</option>
            <option v-for="m in availableModels" :key="m" :value="m">{{ m }}</option>
          </select>
        </div>
      </div>

      <!-- Course picker — only shown before a topic is selected -->
      <div
        v-if="!hasTopicContext"
        class="rounded-xl p-4 border mb-4 bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700"
      >
        <label class="text-sm font-medium">Course</label>
        <div class="flex gap-2 mt-1">
          <select v-model="selectedCourseId" :class="inputClass">
            <option value="">Select a course...</option>
            <option v-for="c in courses" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
          </select>
          <button
            class="px-4 py-2 rounded-lg bg-indigo-600 text-white disabled:opacity-50"
            :disabled="!selectedCourseId || loadingTree"
            @click="loadTree"
          >
            {{ loadingTree ? 'Loading...' : 'Load' }}
          </button>
        </div>
      </div>

      <!-- Selected topic summary -->
      <div
        v-if="hasTopicContext"
        class="rounded-xl p-4 border mb-4 bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700"
      >
        <h2 class="font-semibold mb-1">{{ topicContext.topic?.name }}</h2>
        <p class="text-sm text-gray-500">
          {{ topicContext.domain?.name }} / {{ topicContext.lesson?.name }}
        </p>
      </div>

      <!-- In-page topic tree — visible only when no topic context yet -->
      <div v-if="!hasTopicContext" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div
          class="rounded-xl p-4 border lg:col-span-1 max-h-[70vh] overflow-y-auto bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700"
        >
          <p v-if="!selectedCourseId" class="text-sm text-gray-500">
            Select a course to view domains, lessons, and topics.
          </p>
          <div v-for="domain in tree.domains" :key="domain.id" class="mb-3">
            <button
              class="w-full text-left font-semibold text-sm px-2 py-2 rounded hover:bg-gray-100/10"
              @click="toggleDomain(domain.id)"
            >
              {{ domain.number ? `D${domain.number}` : 'Domain' }} - {{ domain.name }}
            </button>
            <div v-if="openDomains.has(domain.id)" class="ml-3 mt-1 space-y-1">
              <div v-for="lesson in domain.lessons" :key="lesson.id">
                <button
                  class="w-full text-left text-sm px-2 py-1 rounded hover:bg-gray-100/10"
                  @click="toggleLesson(lesson.id)"
                >
                  {{ lesson.code || `L${lesson.number}` }} - {{ lesson.name }}
                </button>
                <div v-if="openLessons.has(lesson.id)" class="ml-3 mt-1 space-y-1">
                  <div
                    v-for="topic in lesson.topics"
                    :key="topic.id"
                    class="flex items-center justify-between gap-2 text-sm px-2 py-1 rounded hover:bg-gray-100/10"
                  >
                    <span>{{ topic.code || topic.name }}</span>
                    <button
                      class="text-xs px-2 py-1 rounded bg-indigo-600 text-white"
                      @click="selectTopic(topic, domain, lesson)"
                    >
                      Select
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div
          class="rounded-xl p-4 border lg:col-span-2 bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700"
        >
          <h2 class="font-semibold mb-2">Guidance</h2>
          <p class="text-sm text-gray-500">
            Select a topic, then build/edit the prompt and generate study notes.
          </p>
        </div>
      </div>

      <!-- Prompt editor + generate actions -->
      <div
        v-if="topicContext.topic"
        class="rounded-xl p-4 border mt-4 bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700"
      >
        <div class="flex gap-2 mb-3">
          <button
            class="px-4 py-2 rounded bg-gray-600 text-white disabled:opacity-50"
            :disabled="loadingGenerate"
            @click="buildPrompt"
          >
            Build Prompt
          </button>
          <button
            class="px-4 py-2 rounded bg-indigo-600 text-white disabled:opacity-50"
            :disabled="loadingGenerate"
            @click="runGenerate"
          >
            {{ loadingGenerate ? 'Generating...' : 'Generate Study Notes' }}
          </button>
        </div>

        <div class="flex items-center justify-between mb-1">
          <label class="block text-xs font-medium">Prompt (editable)</label>
          <button
            type="button"
            class="text-xs px-2 py-1 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
            @click="isPromptCollapsed = !isPromptCollapsed"
          >
            {{ isPromptCollapsed ? 'Expand' : 'Minimize' }}
          </button>
        </div>
        <textarea
          v-if="!isPromptCollapsed"
          v-model="editablePrompt"
          :class="inputClass"
          rows="10"
        />

        <p v-if="errorMessage" class="text-sm text-red-500 mt-3">{{ errorMessage }}</p>
        <p v-if="errorDetail" class="text-xs text-amber-500 mt-1">{{ errorDetail }}</p>

        <div v-if="lastRawOutput" class="mt-3">
          <label class="block text-xs font-medium mb-1">Raw AI output</label>
          <textarea :value="lastRawOutput" readonly :class="inputClass" rows="8" />
        </div>
      </div>

      <!-- Preview + save/reject -->
      <div v-if="preview.study_note && preview.blocks.length" class="space-y-3 mt-4">
        <BlockEditor
          :blocks="preview.blocks"
          @update:blocks="(blocks) => (preview.blocks = blocks)"
        />
        <div class="flex gap-2">
          <button
            class="px-4 py-2 rounded bg-green-600 text-white disabled:opacity-50"
            :disabled="saveForm.processing"
            @click="approveAndSave"
          >
            {{ saveForm.processing ? 'Saving...' : 'Save Generated Note' }}
          </button>
          <button class="px-4 py-2 rounded bg-gray-500 text-white" @click="rejectGeneration">
            Reject
          </button>
        </div>
      </div>
    </div>
  </StudyLayout>
</template>
