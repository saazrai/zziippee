<template>
   <div class="space-y-4">
      <BlockCard
        v-for="(block, index) in localBlocks"
          :key="block.id || index"
          :block="block"
          :study-note-id="studyNoteId"
          @update:block="(next) => updateBlock(index, next)"
          @regenerate="regenerateBlock(block)"
          @duplicate="duplicateBlock(block)"
          @toggleActive="toggleBlockActive(block)"
          @delete="deleteBlock(block)"
          @insertAbove="insertBlockAt(index)"
          @insertBelow="insertBlockAt(index + 1)"
        />
        <button class="text-xs px-3 py-2 border rounded" @click="insertBlockAt(localBlocks.length)">
        Add block at end
        </button>
      </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import axios from 'axios'
import { route } from 'ziggy-js'
import BlockCard from '@/components/study-notes/BlockCard.vue'

const props = defineProps({
  blocks: { type: Array, default: () => [] },
  studyNoteId: { type: String, default: null },
  readonly: { type: Boolean, default: false },
})

const emit = defineEmits(['update:blocks'])
const localBlocks = ref([...props.blocks])

watch(() => props.blocks, (value) => {
  localBlocks.value = [...value]
}, { deep: true })

const updateBlock = async (index, next) => {
  localBlocks.value[index] = next
  emit('update:blocks', localBlocks.value)

  if (props.studyNoteId && next.id) {
    await axios.patch(route('admin.content.study-notes.blocks.update', { studyNote: props.studyNoteId, block: next.id }), {
      content: next.content,
      type: next.type,
      difficulty_levels: next.difficulty_levels,
      is_active: next.is_active,
      sort_order: index,
     })
    }
  }

const regenerateBlock = async (block) => {
  if (!props.studyNoteId || !block.id) return
  const { data } = await axios.post(route('admin.content.study-notes.blocks.regenerate', { studyNote: props.studyNoteId, block: block.id }))
  replaceBlock(data)
}

const duplicateBlock = async (block) => {
  if (props.studyNoteId && block.id) {
    const { data } = await axios.post(route('admin.content.study-notes.blocks.duplicate', { studyNote: props.studyNoteId, block: block.id }))
    localBlocks.value.push(data)
    sortLocalBlocks()
    } else {
    localBlocks.value.push({ ...block, id: `tmp-${Date.now()}` })
    reindexLocalBlocks()
    }
  emit('update:blocks', localBlocks.value)
}

const toggleBlockActive = async (block) => {
  if (props.studyNoteId && block.id) {
    const { data } = await axios.patch(route('admin.content.study-notes.blocks.update', { studyNote: props.studyNoteId, block: block.id }), {
      is_active: !block.is_active,
     })
    replaceBlock(data)
    } else {
    replaceBlock({ ...block, is_active: !block.is_active })
    }
  emit('update:blocks', localBlocks.value)
}

const deleteBlock = async (block) => {
  if (props.studyNoteId && block.id) {
    await axios.delete(route('admin.content.study-notes.blocks.destroy', { studyNote: props.studyNoteId, block: block.id }))
    }
  localBlocks.value = localBlocks.value.filter((item) => item !== block)
  reindexLocalBlocks()
  emit('update:blocks', localBlocks.value)
}

const insertBlockAt = async (index) => {
  const cleanIndex = Math.max(0, Math.min(index, localBlocks.value.length))
  const newBlock = createDraftBlock()

  if (props.studyNoteId) {
    const { data } = await axios.post(route('admin.content.study-notes.blocks.store', { studyNote: props.studyNoteId }), {
        ...newBlock,
      sort_order: cleanIndex,
     })
    localBlocks.value.splice(cleanIndex, 0, data)
    sortLocalBlocks()
    } else {
    localBlocks.value.splice(cleanIndex, 0, { ...newBlock, id: `tmp-${Date.now()}-${cleanIndex}` })
    reindexLocalBlocks()
    }

  emit('update:blocks', localBlocks.value)
}

const replaceBlock = (next) => {
  const index = localBlocks.value.findIndex((item) => item.id === next.id)
  if (index >= 0) {
    localBlocks.value[index] = next
    emit('update:blocks', localBlocks.value)
    }
  }

const createDraftBlock = () => ({
  type: 'text',
  content: {
    subtopic_id: '',
    markdown: '',
    },
  difficulty_levels: ['advanced'],
  is_active: true,
})

const sortLocalBlocks = () => {
  localBlocks.value = [...localBlocks.value]
      .sort((a, b) => (a.sort_order ?? 0) - (b.sort_order ?? 0))
  reindexLocalBlocks()
}

const reindexLocalBlocks = () => {
  localBlocks.value = localBlocks.value.map((block, idx) => ({
      ...block,
     sort_order: idx,
    }))
  }
</script>
