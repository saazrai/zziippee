<script setup>
import { computed, reactive } from 'vue'
import axios from 'axios'
import { route } from 'ziggy-js'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'

const props = defineProps({
  settings: { type: Array, default: () => [] },
  taskKeys: { type: Array, default: () => [] },
})

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)
const rows = reactive(props.settings.map((row) => ({
  ...row,
  modelsText: (row.models || []).join(', '),
})))

const newProvider = reactive({
  provider: '',
  is_enabled: true,
  is_default: false,
  priority: 100,
  modelsText: '',
  task_models: {},
})

const inputClass = computed(() => [
  'w-full px-3 py-2 rounded-lg border text-sm transition-colors',
  isDark.value
    ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-blue-500'
    : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-blue-500',
])

const save = async (row) => {
  await axios.post(route('admin.master.ai-providers.upsert'), {
    provider: row.provider,
    is_enabled: !!row.is_enabled,
    is_default: !!row.is_default,
    priority: Number(row.priority || 100),
    models: String(row.modelsText || '')
      .split(',')
      .map((value) => value.trim())
      .filter(Boolean),
    task_models: row.task_models || {},
  })
}

const addProvider = async () => {
  await save(newProvider)
  window.location.reload()
}
</script>

<template>
  <AdminLayout page-title="AI Providers">
    <div :class="['p-6 space-y-4', isDark ? 'text-white' : 'text-gray-900']">
      <h1 class="text-2xl font-bold">AI Providers</h1>
      <p class="text-sm text-gray-500">Configure providers and models for AI generation tasks.</p>

      <div
        v-for="row in rows"
        :key="row.provider"
        :class="['rounded-xl border p-4 space-y-3', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']"
      >
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
          <input :value="row.provider" disabled :class="inputClass" />
          <input v-model="row.modelsText" placeholder="Models: gpt-4o, gpt-4o-mini" :class="inputClass" />
          <input v-model.number="row.priority" type="number" min="1" placeholder="Priority" :class="inputClass" />
          <div class="flex items-center gap-4 text-sm">
            <label class="flex items-center gap-2"><input v-model="row.is_enabled" type="checkbox" /> Enabled</label>
            <label class="flex items-center gap-2"><input v-model="row.is_default" type="checkbox" /> Default</label>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
          <input
            v-for="task in taskKeys"
            :key="`${row.provider}-${task}`"
            v-model="row.task_models[task]"
            :placeholder="`${task} model`"
            :class="inputClass"
          />
        </div>

        <div class="flex justify-end">
          <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white" @click="save(row)">Save</button>
        </div>
      </div>

      <div :class="['rounded-xl border p-4 space-y-3', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
        <h2 class="font-semibold">Add Provider</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
          <input v-model="newProvider.provider" placeholder="provider key (e.g. mistral)" :class="inputClass" />
          <input v-model="newProvider.modelsText" placeholder="Models comma-separated" :class="inputClass" />
          <input v-model.number="newProvider.priority" type="number" min="1" placeholder="Priority" :class="inputClass" />
          <div class="flex items-center gap-4 text-sm">
            <label class="flex items-center gap-2"><input v-model="newProvider.is_enabled" type="checkbox" /> Enabled</label>
            <label class="flex items-center gap-2"><input v-model="newProvider.is_default" type="checkbox" /> Default</label>
          </div>
        </div>
        <div class="flex justify-end">
          <button class="px-4 py-2 rounded-lg bg-emerald-600 text-white" @click="addProvider">Add Provider</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
