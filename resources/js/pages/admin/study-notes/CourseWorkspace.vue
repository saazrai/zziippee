<script setup>
import { computed, inject, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import axios from 'axios'
import { route } from 'ziggy-js'
import { renderStudyNoteMarkdown } from '@/utils/studyNoteMarkdown'
import { Plus, Minus } from 'lucide-vue-next'
import StudyLayout from '@/layouts/StudyLayout.vue'
import StudyNoteBlockRenderer from '@/components/learn/StudyNoteBlockRenderer.vue'

const props = defineProps({
  productSlug: { type: String, required: true },
  course: { type: Object, required: true },
  selectedTopic: { type: Object, default: null },
  studyNote: { type: Object, default: null },
  blocks: { type: Array, default: () => [] },
})
const isDarkMode = inject('isDarkMode', { value: false })
const effectiveDarkMode = computed(() => {
  if (Boolean(isDarkMode?.value)) return true
  if (typeof document !== 'undefined') {
    return document.documentElement.classList.contains('dark')
  }
  return false
})

const productBridge = computed(() => ({
  name: props.course?.name || 'Course',
  slug: props.productSlug || '',
}))

const normalizedBlocks = computed(() => (props.blocks || []).map((block) => ({
  ...block,
  is_completed: false,
  is_accessible: true,
})))

const editingBlockId = ref(null)
const editForm = ref(null)
const editError = ref('')
const imageDrafts = ref({})
const imageUploading = ref(false)

const handleTopicSelect = (topicId, topic) => {
  if (!topic) return
  router.visit(route('admin.learn.study-notes.workspace.topic', {
    product: props.productSlug,
    topicSlug: topic.slug,
  }))
}

const regenerateBlock = async (block) => {
  if (!props.studyNote?.study_note_id || !block?.id) return
  const { data } = await axios.post(route('admin.content.study-notes.blocks.regenerate', {
    studyNote: props.studyNote.study_note_id,
    block: block.id,
  }))

  const previous = JSON.stringify(block.content ?? {})
  const next = JSON.stringify(data?.content ?? {})
  if (previous === next) {
    window.alert('Regenerate completed, but AI returned content similar to the current block. Try again to get a variation.')
  }

  router.reload({ only: ['blocks', 'studyNote'] })
}

const toggleBlockActive = async (block) => {
  if (!props.studyNote?.study_note_id || !block?.id) return
  await axios.patch(route('admin.content.study-notes.blocks.update', {
    studyNote: props.studyNote.study_note_id,
    block: block.id,
  }), { is_active: !block.is_active })
  router.reload({ only: ['blocks', 'studyNote'] })
}

const deleteBlock = async (block) => {
  if (!props.studyNote?.study_note_id || !block?.id) return
  if (!window.confirm('Delete this block? This cannot be undone.')) return
  await axios.delete(route('admin.content.study-notes.blocks.destroy', {
    studyNote: props.studyNote.study_note_id,
    block: block.id,
  }))
  router.reload({ only: ['blocks', 'studyNote'] })
}

const toString = (value) => (typeof value === 'string' ? value : '')
const toArray = (value) => (Array.isArray(value) ? value.map((item) => String(item ?? '')).filter((item) => item.trim() !== '') : [])
const titleizeKey = (key) => key.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase())
const keyFromTitle = (title) => toString(title).trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '')

const buildEditForm = (block) => {
  const content = block?.content
  const emptyForm = {
    mode: 'structured',
    subtopic_id: '',
    key_points: [''],
    key_points_title: 'Key Points',
    exam_focus: [''],
    exam_focus_title: 'Exam Focus',
    custom_sections: [],
    markdown: '',
    image: { src: '', alt: '', caption: '' },
    extra: {},
  }

  if (block?.type === 'image') {
    emptyForm.mode = 'image'
    emptyForm.image = {
      src: toString(content?.src),
      alt: toString(content?.alt),
      caption: toString(content?.caption),
    }
    return emptyForm
  }

  const structured = getStructuredContent(content)
  if (structured) {
    emptyForm.mode = 'structured'
    emptyForm.subtopic_id = toString(structured.subtopic_id)
    emptyForm.key_points = toArray(structured.key_points)
    emptyForm.key_points_title = toString(structured.key_points_title) || 'Key Points'
    emptyForm.exam_focus = toArray(structured.exam_focus)
    emptyForm.exam_focus_title = toString(structured.exam_focus_title) || 'Exam Focus'

    const knownKeys = new Set([
      'subtopic_id', 'opening', 'key_points', 'exam_focus',
      'key_points_title', 'exam_focus_title',
    ])

    const dynamicSectionMap = {}
    Object.entries(structured).forEach(([key, value]) => {
      if (knownKeys.has(key) || key.endsWith('_title')) return
      if (!Array.isArray(value)) return
      dynamicSectionMap[key] = {
        key,
        title: toString(structured[`${key}_title`]) || titleizeKey(key),
        items: toArray(value),
      }
    })

    emptyForm.custom_sections = Object.values(dynamicSectionMap)
    return emptyForm
  }

  emptyForm.mode = 'markdown'
  emptyForm.markdown = extractMarkdownString(content)
  emptyForm.subtopic_id = typeof content === 'object' && content && !Array.isArray(content)
    ? toString(content.subtopic_id)
    : ''
  return emptyForm
}

const startEditBlock = (block) => {
  if (!block?.id) return
  editingBlockId.value = block.id
  editError.value = ''
  editForm.value = buildEditForm(block)
}

const cancelEditBlock = () => {
  editingBlockId.value = null
  editError.value = ''
  editForm.value = null
}

const addListItem = (field) => {
  if (!editForm.value) return
  editForm.value[field].push('')
}

const removeListItem = (field, index) => {
  if (!editForm.value) return
  editForm.value[field].splice(index, 1)
  if (editForm.value[field].length === 0) editForm.value[field].push('')
}

const addCustomSection = () => {
  if (!editForm.value) return
  editForm.value.custom_sections.push({
    key: '',
    title: '',
    items: [''],
  })
}

const removeCustomSection = (index) => {
  if (!editForm.value) return
  editForm.value.custom_sections.splice(index, 1)
}

const addCustomSectionItem = (sectionIndex) => {
  if (!editForm.value) return
  editForm.value.custom_sections[sectionIndex].items.push('')
}

const removeCustomSectionItem = (sectionIndex, itemIndex) => {
  if (!editForm.value) return
  const section = editForm.value.custom_sections[sectionIndex]
  section.items.splice(itemIndex, 1)
  if (section.items.length === 0) section.items.push('')
}

const cleanedList = (field) => {
  if (!editForm.value) return []
  return editForm.value[field].map((item) => item.trim()).filter(Boolean)
}

const saveBlockEdit = async (block) => {
  if (!props.studyNote?.study_note_id || !block?.id) return

  if (!editForm.value) {
    editError.value = 'Nothing to save.'
    return
  }

  let content = {}
  if (editForm.value.mode === 'image') {
    const draft = getImageDraft(block)
    content = {
      src: toString(draft.src).trim(),
      alt: toString(draft.alt).trim(),
      caption: toString(draft.caption).trim(),
    }
  } else if (editForm.value.mode === 'markdown') {
    content = {
      subtopic_id: toString(editForm.value.subtopic_id).trim(),
      markdown: toString(editForm.value.markdown).trim(),
    }
  } else {
    const existing = getStructuredContent(block.content) || {}
    content = {
      ...existing,
      subtopic_id: toString(editForm.value.subtopic_id).trim(),
      key_points: cleanedList('key_points'),
      key_points_title: toString(editForm.value.key_points_title).trim(),
      exam_focus: cleanedList('exam_focus'),
      exam_focus_title: toString(editForm.value.exam_focus_title).trim(),
    }

    editForm.value.custom_sections.forEach((section, idx) => {
      const normalizedTitle = toString(section.title).trim()
      const fallbackKey = `section_${idx + 1}`
      const normalizedKey = keyFromTitle(section.key) || keyFromTitle(normalizedTitle) || fallbackKey
      const items = (section.items || []).map((item) => toString(item).trim()).filter(Boolean)
      if (items.length) {
        content[normalizedKey] = items
        if (normalizedTitle) content[`${normalizedKey}_title`] = normalizedTitle
      }
    })
  }

  const cleanedContent = Object.fromEntries(
    Object.entries(content).filter(([, value]) => {
      if (typeof value === 'string') return value.trim() !== ''
      if (Array.isArray(value)) return value.length > 0
      if (value && typeof value === 'object') return Object.keys(value).length > 0
      return value != null
    }),
  )

  editError.value = ''
  await axios.patch(route('admin.content.study-notes.blocks.update', {
    studyNote: props.studyNote.study_note_id,
    block: block.id,
  }), {
    content: cleanedContent,
  })

  cancelEditBlock()
  router.reload({ only: ['blocks', 'studyNote'] })
}

const getImageDraft = (block) => {
  const key = String(block.id)
  if (!imageDrafts.value[key]) {
    imageDrafts.value[key] = {
      src: toString(block.content?.src),
      alt: toString(block.content?.alt),
      caption: toString(block.content?.caption),
    }
  }
  return imageDrafts.value[key]
}

const saveImageBlock = async (block) => {
  if (!props.studyNote?.study_note_id || !block?.id) return
  const draft = getImageDraft(block)
  await axios.patch(route('admin.content.study-notes.blocks.update', {
    studyNote: props.studyNote.study_note_id,
    block: block.id,
  }), {
    content: {
      src: toString(draft.src).trim(),
      alt: toString(draft.alt).trim(),
      caption: toString(draft.caption).trim(),
    },
  })
  router.reload({ only: ['blocks', 'studyNote'] })
}

const uploadImageForDraft = async (event, block) => {
  const file = event?.target?.files?.[0]
  if (!file) return

  const formData = new FormData()
  formData.append('image', file)
  if (props.course?.id) {
    formData.append('course_id', String(props.course.id))
  }

  imageUploading.value = true
  try {
    const { data } = await axios.post(route('admin.content.study-notes.upload-image'), formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    const draft = getImageDraft(block)
    draft.src = data?.url || ''
  } catch (error) {
    const message = error?.response?.data?.message || 'Image upload failed.'
    window.alert(message)
  } finally {
    imageUploading.value = false
    if (event?.target) event.target.value = ''
  }
}

const insertManualBlock = async (sortOrder, type = 'text') => {
  if (!props.studyNote?.study_note_id) return
  const payload = type === 'image'
    ? {
      type: 'image',
      content: { src: '', alt: '', caption: '' },
      sort_order: sortOrder,
      difficulty_levels: ['advanced'],
    }
    : {
      type: 'text',
      content: { subtopic_id: '', markdown: '' },
      sort_order: sortOrder,
      difficulty_levels: ['advanced'],
    }

  try {
    const { data } = await axios.post(route('admin.content.study-notes.blocks.store', {
      studyNote: props.studyNote.study_note_id,
    }), payload)
    if (type === 'image' && data?.id) {
      editingBlockId.value = data.id
      editForm.value = buildEditForm(data)
    }
    router.reload({ only: ['blocks', 'studyNote'] })
  } catch (error) {
    const message = error?.response?.data?.message || 'Unable to add block right now.'
    window.alert(message)
  }
}

const renderMarkdown = (raw) => {
  if (!raw) return ''
  const markdown = extractMarkdownString(raw)
  if (!markdown) return ''
  return renderStudyNoteMarkdown(markdown)
}

const extractMarkdownString = (raw) => {
  if (raw == null) return ''
  let current = raw
  for (let depth = 0; depth < 4; depth++) {
    if (typeof current === 'string') {
      const trimmed = current.trim()
      if (trimmed.startsWith('{') && /"markdown"\s*:/.test(trimmed)) {
        try {
          current = JSON.parse(trimmed)
          continue
        } catch {
          return current
        }
      }
      return current
    }
    if (typeof current === 'object') {
      if (typeof current.markdown === 'string') return current.markdown
      if (typeof current.body === 'string') return current.body
      if (typeof current.text === 'string') return current.text
      return ''
    }
    return ''
  }
  return typeof current === 'string' ? current : ''
}

const hasMarkdownBody = (content) => {
  if (!content || typeof content !== 'object' || Array.isArray(content)) return false
  const md = content.markdown ?? content.body
  return typeof md === 'string' && md.trim().length > 0
}

const isLegacyStructuredContent = (content) => {
  if (!content || typeof content !== 'object' || Array.isArray(content)) return false
  if (hasMarkdownBody(content)) return false
  if (typeof content.opening === 'string' && content.opening.trim() !== '') return true
  if (Array.isArray(content.key_points) && content.key_points.some((item) => String(item ?? '').trim() !== '')) return true
  if (Array.isArray(content.exam_focus) && content.exam_focus.some((item) => String(item ?? '').trim() !== '')) return true
  if (typeof content.must_know === 'string' && content.must_know.trim() !== '') return true
  if (typeof content.formula === 'string' && content.formula.trim() !== '') return true
  if (typeof content.mnemonic === 'string' && content.mnemonic.trim() !== '') return true
  if (Array.isArray(content.comparison) && content.comparison.length > 0) return true
  if (Array.isArray(content.process) && content.process.some((item) => String(item ?? '').trim() !== '')) return true
  if (Array.isArray(content.table) && content.table.length > 0) return true
  if (typeof content.example === 'string' && content.example.trim() !== '') return true
  if (typeof content.cross_reference === 'string' && content.cross_reference.trim() !== '') return true
  if (typeof content.caution === 'string' && content.caution.trim() !== '') return true
  if (typeof content.exam_tip === 'string' && content.exam_tip.trim() !== '') return true
  return false
}

const getStructuredContent = (raw) => {
  if (raw && typeof raw === 'object' && !Array.isArray(raw) && isLegacyStructuredContent(raw)) {
    return raw
  }
  if (typeof raw === 'string') {
    const trimmed = raw.trim()
    if (trimmed.startsWith('{')) {
      try {
        const parsed = JSON.parse(trimmed)
        if (parsed && typeof parsed === 'object' && !Array.isArray(parsed) && isLegacyStructuredContent(parsed)) {
          return parsed
        }
      } catch {
        return null
      }
    }
  }
  return null
}

const stringifyContent = (content) => {
  if (content == null) return 'No content available.'
  if (typeof content === 'string') return content
  try {
    return JSON.stringify(content, null, 2)
  } catch {
    return String(content)
  }
}

const safeImageSrc = (src) => {
  if (typeof src !== 'string' || !src.trim()) return ''
  try {
    const url = new URL(src.trim(), typeof window !== 'undefined' ? window.location.origin : undefined)
    if (!['http:', 'https:'].includes(url.protocol)) return ''
    // APP_URL may omit :8000 while the app runs on another origin; these files always live under our public/.
    if (typeof window !== 'undefined' && url.pathname.startsWith('/images/study-notes/')) {
      return new URL(`${url.pathname}${url.search}${url.hash}`, window.location.origin).toString()
    }
    return url.toString()
  } catch {
    return ''
  }
}

/** Image blocks may include stray structured keys (e.g. key_points); still read src for display. */
const imageBlockContent = (block) => {
  if (!block || block.type !== 'image') return null
  let raw = block.content
  if (typeof raw === 'string') {
    const trimmed = raw.trim()
    if (trimmed.startsWith('{')) {
      try {
        raw = JSON.parse(trimmed)
      } catch {
        return null
      }
    }
  }
  return raw && typeof raw === 'object' && !Array.isArray(raw) ? raw : null
}

const imageBlockSrc = (block) => {
  const content = imageBlockContent(block)
  const src = content && typeof content.src === 'string' ? content.src : ''
  return safeImageSrc(src)
}
</script>

<template>
  <StudyLayout
    :course="course"
    :product="productBridge"
    :current-topic-id="selectedTopic?.id || null"
    :topic-name="selectedTopic?.name || 'Study Notes Workspace'"
    :blocks="normalizedBlocks"
    :show-blocks-sidebar="!!selectedTopic"
    :show-blocks-progress-header="false"
    index-route-name="admin.learn.study-notes.workspace"
    :back-url="route('admin.content.study-notes.index')"
    back-text="All Courses"
    :on-topic-navigate="handleTopicSelect"
  >
    <div class="p-6">
      <div v-if="!selectedTopic" class="rounded-xl border border-dashed border-gray-300 dark:border-gray-700 p-8 text-center">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Select a topic from the left sidebar</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Choose any topic to view existing study notes or generate new content.</p>
      </div>

      <div v-else>
        <div class="mb-5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
              <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ selectedTopic.name }}</h1>
              <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ studyNote ? `Latest note: ${studyNote.title}` : 'No study note exists for this topic yet.' }}
              </p>
            </div>
            <div class="flex flex-wrap gap-2">
              <Link
                :href="
                  route('admin.learn.study-notes.workspace.generate', {
                    product: productSlug,
                    topicSlug: selectedTopic.slug,
                  })
                "
                class="px-3 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-sm"
              >
                Generate
              </Link>
              <Link
                v-if="studyNote"
                :href="route('admin.content.study-notes.edit', studyNote.study_note_id || studyNote.id)"
                class="px-3 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm"
              >
                Edit Full Note
              </Link>
              <Link
                v-if="!studyNote"
                :href="route('admin.content.study-notes.create', { topic_id: selectedTopic.id })"
                class="px-3 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-sm"
              >
                Create
              </Link>
            </div>
          </div>
        </div>

        <div id="workspace-note-content" v-if="studyNote && normalizedBlocks.length" class="space-y-4">
          <article
            v-for="(block, index) in normalizedBlocks"
            :key="block.id || index"
            class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 text-gray-800 dark:text-gray-100"
             :class="!block.is_active ? 'opacity-60' : ''"
            :id="`block-${block.id}`"
          >
            <div class="mb-3 flex items-center justify-between gap-3">
              <h3 v-if="block.title" class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ block.title }}</h3>
              <div class="flex items-center gap-2">
                <span
                  v-if="block.is_active === false"
                  class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300"
                >
                  Inactive
                </span>
                <button
                  class="px-2 py-1 text-xs rounded text-white"
                  :class="editingBlockId === block.id ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700'"
                  @click="editingBlockId === block.id ? cancelEditBlock() : startEditBlock(block)"
                >
                  {{ editingBlockId === block.id ? 'Cancel Edit' : 'Edit' }}
                </button>
                <button v-if="editingBlockId !== block.id" class="px-2 py-1 text-xs rounded bg-indigo-600 hover:bg-indigo-700 text-white" @click="regenerateBlock(block)">
                  Regenerate
                </button>
                <button v-if="editingBlockId !== block.id" class="px-2 py-1 text-xs rounded bg-gray-600 hover:bg-gray-700 text-white" @click="toggleBlockActive(block)">
                  {{ block.is_active ? 'Inactive' : 'Activate' }}
                </button>
                <button v-if="editingBlockId !== block.id" class="px-2 py-1 text-xs rounded bg-red-600 hover:bg-red-700 text-white" @click="deleteBlock(block)">
                  Delete
                </button>
                <button v-if="editingBlockId !== block.id" class="px-2 py-1 text-xs rounded bg-emerald-600 hover:bg-emerald-700 text-white" @click="insertManualBlock((block.sort_order ?? index) + 1, 'text')">
                  Add Text Below
                </button>
                <button v-if="editingBlockId !== block.id" class="px-2 py-1 text-xs rounded bg-teal-600 hover:bg-teal-700 text-white" @click="insertManualBlock((block.sort_order ?? index) + 1, 'image')">
                  Add Image Below
                </button>
              </div>
            </div>
            <div v-if="editingBlockId === block.id" class="space-y-3">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <template v-if="editForm.mode === 'image'">
                  <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Image URL</label>
                    <input v-model="getImageDraft(block).src" type="text" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" />
                  </div>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Upload Image</label>
                    <input type="file" accept="image/*" class="w-full text-sm text-gray-700 dark:text-gray-300" @change="uploadImageForDraft($event, block)" />
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Alt Text</label>
                    <input v-model="getImageDraft(block).alt" type="text" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" />
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Caption</label>
                    <input v-model="getImageDraft(block).caption" type="text" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" />
                  </div>
                  <div class="md:col-span-2">
                    <button class="px-3 py-1.5 text-xs rounded bg-blue-600 hover:bg-blue-700 text-white disabled:opacity-60" :disabled="imageUploading" @click="saveImageBlock(block)">
                      {{ imageUploading ? 'Uploading…' : 'Save Image' }}
                    </button>
                  </div>
                </template>

                <template v-else-if="editForm.mode === 'markdown'">
                  <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Subtopic ID (optional)</label>
                    <input v-model="editForm.subtopic_id" type="text" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" placeholder="e.g. D1L1T1.1" />
                  </div>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Markdown Content</label>
                    <textarea v-model="editForm.markdown" rows="10" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 p-3 text-sm" />
                  </div>
                </template>

                <template v-else>
                  <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Subtopic ID (optional)</label>
                    <input v-model="editForm.subtopic_id" type="text" class="w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" placeholder="e.g. D1L1T1.1" />
                  </div>
                  <div class="md:col-span-2">
                    <div class="flex items-center justify-end mb-1">
                      <button
                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 dark:border-emerald-700 bg-emerald-50/90 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors"
                        title="Add key point"
                        aria-label="Add key point"
                        @click="addListItem('key_points')"
                      >
                        <Plus class="h-4 w-4" />
                      </button>
                    </div>
                    <input v-model="editForm.key_points_title" type="text" class="mb-2 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" :placeholder="titleizeKey('key_points')" />
                    <div class="space-y-2">
                      <div v-for="(item, itemIndex) in editForm.key_points" :key="`kp-edit-${itemIndex}`" class="flex items-center gap-2">
                        <input v-model="editForm.key_points[itemIndex]" type="text" class="flex-1 rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" />
                        <button
                          class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 dark:border-rose-700 bg-rose-50/90 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors"
                          title="Remove key point"
                          aria-label="Remove key point"
                          @click="removeListItem('key_points', itemIndex)"
                        >
                          <Minus class="h-4 w-4" />
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="md:col-span-2">
                    <div class="flex items-center justify-end mb-1">
                      <button
                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 dark:border-emerald-700 bg-emerald-50/90 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors"
                        title="Add exam focus item"
                        aria-label="Add exam focus item"
                        @click="addListItem('exam_focus')"
                      >
                        <Plus class="h-4 w-4" />
                      </button>
                    </div>
                    <input v-model="editForm.exam_focus_title" type="text" class="mb-2 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" :placeholder="titleizeKey('exam_focus')" />
                    <div class="space-y-2">
                      <div v-for="(item, itemIndex) in editForm.exam_focus" :key="`ef-edit-${itemIndex}`" class="flex items-center gap-2">
                        <input v-model="editForm.exam_focus[itemIndex]" type="text" class="flex-1 rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm" />
                        <button
                          class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 dark:border-rose-700 bg-rose-50/90 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors"
                          title="Remove exam focus item"
                          aria-label="Remove exam focus item"
                          @click="removeListItem('exam_focus', itemIndex)"
                        >
                          <Minus class="h-4 w-4" />
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Custom Sections</span>
                      <button
                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 dark:border-emerald-700 bg-emerald-50/90 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors"
                        title="Add section"
                        aria-label="Add section"
                        @click="addCustomSection"
                      >
                        <Plus class="h-4 w-4" />
                      </button>
                    </div>
                    <div class="space-y-4">
                      <div
                        v-for="(section, sectionIndex) in editForm.custom_sections"
                        :key="`custom-section-${sectionIndex}`"
                        class="rounded-lg border border-gray-200 dark:border-gray-700 p-3"
                      >
                        <div class="flex items-center gap-2 mb-2">
                          <input
                            v-model="section.title"
                            type="text"
                            class="flex-1 rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm"
                            placeholder="Section title"
                          />
                          <button
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 dark:border-rose-700 bg-rose-50/90 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors"
                            title="Remove section"
                            aria-label="Remove section"
                            @click="removeCustomSection(sectionIndex)"
                          >
                            <Minus class="h-4 w-4" />
                          </button>
                        </div>
                        <div class="space-y-2">
                          <div v-for="(item, itemIndex) in section.items" :key="`custom-item-${sectionIndex}-${itemIndex}`" class="flex items-center gap-2">
                            <input
                              v-model="section.items[itemIndex]"
                              type="text"
                              class="flex-1 rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 px-3 py-2 text-sm"
                            />
                            <button
                              class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-rose-300 dark:border-rose-700 bg-rose-50/90 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors"
                              title="Remove item"
                              aria-label="Remove item"
                              @click="removeCustomSectionItem(sectionIndex, itemIndex)"
                            >
                              <Minus class="h-4 w-4" />
                            </button>
                          </div>
                          <button
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-emerald-300 dark:border-emerald-700 bg-emerald-50/90 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-colors"
                            title="Add item"
                            aria-label="Add item"
                            @click="addCustomSectionItem(sectionIndex)"
                          >
                            <Plus class="h-4 w-4" />
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                </template>
              </div>
              <p v-if="editError" class="text-sm text-red-600 dark:text-red-400">{{ editError }}</p>
              <div class="flex items-center gap-2">
                <button class="px-3 py-1.5 text-xs rounded bg-blue-600 hover:bg-blue-700 text-white" @click="saveBlockEdit(block)">
                  Save
                </button>
                <button class="px-3 py-1.5 text-xs rounded bg-gray-600 hover:bg-gray-700 text-white" @click="cancelEditBlock">
                  Cancel
                </button>
              </div>
            </div>
            <figure v-else-if="block.type === 'image' && imageBlockSrc(block)" class="space-y-2">
              <img :src="imageBlockSrc(block)" :alt="imageBlockContent(block)?.alt || ''" class="max-h-96 rounded mx-auto" loading="lazy" decoding="async" />
              <figcaption v-if="imageBlockContent(block)?.caption" class="text-xs text-center text-gray-500 dark:text-gray-400">
                {{ imageBlockContent(block).caption }}
              </figcaption>
            </figure>
            <StudyNoteBlockRenderer
              v-else-if="getStructuredContent(block.content)"
              :content="getStructuredContent(block.content)"
              :is-dark-mode="effectiveDarkMode"
            />
            <div
              v-else-if="renderMarkdown(block.content?.markdown || block.content)"
              class="sn-study-prose prose prose-base max-w-none text-gray-800 dark:text-gray-100 dark:prose-invert"
              v-html="renderMarkdown(block.content?.markdown || block.content)"
            />
            <pre
              v-else
              class="rounded-md p-3 text-xs overflow-x-auto bg-gray-50 text-gray-800 border border-gray-200 dark:bg-gray-900 dark:text-gray-200 dark:border-gray-700"
            >{{ stringifyContent(block.content) }}</pre>
          </article>
        </div>

        <div id="workspace-note-content" v-else-if="studyNote" class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 text-gray-800 dark:text-gray-100">
          <StudyNoteBlockRenderer
            v-if="getStructuredContent(studyNote.content)"
            :content="getStructuredContent(studyNote.content)"
            :is-dark-mode="effectiveDarkMode"
          />
          <div
            v-else-if="renderMarkdown(studyNote.content)"
            class="sn-study-prose prose prose-base max-w-none text-gray-800 dark:text-gray-100 dark:prose-invert"
            v-html="renderMarkdown(studyNote.content)"
          />
          <pre
            v-else
            class="rounded-md p-3 text-xs overflow-x-auto bg-gray-50 text-gray-800 border border-gray-200 dark:bg-gray-900 dark:text-gray-200 dark:border-gray-700"
          >{{ stringifyContent(studyNote.content) }}</pre>
        </div>
      </div>
    </div>
  </StudyLayout>
</template>
