<template>
    <AdminLayout pageTitle="Create Concept">
      <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
             <Link
               :href="route('admin.catalog.concepts.index')"
              class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1 mb-4"
              >
               <ArrowLeft class="h-4 w-4" />
              Back to Concepts
             </Link>
             <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
               Create New Concept
             </h1>
             <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">
               Add a new catalog concept
             </p>
          </div>

           <!-- Form -->
           <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
             <form @submit.prevent="submit">
               <div class="space-y-6">
                 <!-- Topic -->
                 <div>
                   <label
                     :for="`concept-topic`"
                     :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Topic
                   </label>
                   <select
                     id="concept-topic"
                     v-model="form.topic_id"
                      :class="[
                       isDark
                           ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                           : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                         'w-full rounded-md border px-3 py-2'
                      ]"
                   >
                     <option :value="null">Select a topic (optional)</option>
                     <option v-for="topic in topics" :key="topic.id" :value="topic.id">
                       {{ topic.name }}
                     </option>
                   </select>
                   <p v-if="form.errors.topic_id" :class="['text-red-500 text-sm mt-1']">{{ form.errors.topic_id || "" }}</p>
                 </div>

                 <!-- Name -->
                 <div>
                   <label
                     :for="`concept-name`"
                     :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Concept Name <span class="text-red-500">*</span>
                    </label>
                   <input
                     id="concept-name"
                     v-model="form.name"
                     type="text"
                     required
                      :class="[
                       isDark
                           ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                           : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                         'w-full rounded-md border px-3 py-2'
                      ]"
                     placeholder="e.g., Risk Management"
                    />
                   <p v-if="form.errors.name" :class="['text-red-500 text-sm mt-1']">{{ form.errors.name || "" }}</p>
                 </div>

                 <!-- Code -->
                 <div>
                   <label
                     :for="`concept-code`"
                     :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                    class="block text-sm font-medium mb-2"
                    >
                    Concept Code
                    </label>
                   <div class="flex gap-2">
                     <input
                       id="concept-code"
                       v-model="form.code"
                       type="text"
                       uppercase
                        :class="[
                         isDark
                             ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                             : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                           'flex-1 rounded-md border px-3 py-2'
                        ]"
                       placeholder="e.g., RM"
                      />
                     <span
                        :class="[isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                       class="px-3 py-2 rounded-md text-sm font-mono self-start"
                      >
                       AUTO-UPPERCASE
                      </span>
                    </div>
                    <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="text-xs mt-1">
                     Short code identifier (max 50 characters)
                    </p>
                    <p v-if="form.errors.code" :class="['text-red-500 text-sm mt-1']">{{ form.errors.code || "" }}</p>
                  </div>

                  <!-- Canonical Concept -->
                  <div>
                    <label
                      :for="`concept-canonical`"
                      :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                     class="block text-sm font-medium mb-2"
                    >
                     Canonical Concept
                    </label>
                    <input
                     id="concept-canonical"
                     v-model="form.canonical_concept"
                     type="text"
                      :class="[
                       isDark
                          ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                          : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                        'w-full rounded-md border px-3 py-2'
                      ]"
                     placeholder="e.g., Information Security"
                    />
                    <p v-if="form.errors.canonical_concept" :class="['text-red-500 text-sm mt-1']">{{ form.errors.canonical_concept || "" }}</p>
                  </div>

                  <!-- Order and Category in same row -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Order -->
                    <div>
                      <label
                        :for="`concept-order`"
                        :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                       class="block text-sm font-medium mb-2"
                        >
                        Order
                      </label>
                      <input
                       id="concept-order"
                       v-model.number="form.order"
                       type="number"
                       min="0"
                        :class="[
                         isDark
                            ? 'bg-gray-700 border-gray-600 text-white'
                            : 'bg-white border-gray-300 text-gray-900',
                          'w-full rounded-md border px-3 py-2'
                        ]"
                       value="0"
                      />
                      <p v-if="form.errors.order" :class="['text-red-500 text-sm mt-1']">{{ form.errors.order || "" }}</p>
                    </div>

                    <!-- Category -->
                    <div>
                      <label
                        :for="`concept-category`"
                        :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                       class="block text-sm font-medium mb-2"
                        >
                        Category
                      </label>
                      <input
                       id="concept-category"
                       v-model="form.category"
                       type="text"
                        :class="[
                         isDark
                            ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                            : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                          'w-full rounded-md border px-3 py-2'
                        ]"
                       placeholder="e.g., Domain 1"
                      />
                      <p v-if="form.errors.category" :class="['text-red-500 text-sm mt-1']">{{ form.errors.category || "" }}</p>
                    </div>
                  </div>

                  <!-- Status -->
                  <div>
                    <label class="block text-sm font-medium mb-2">
                     Status
                    </label>
                    <div class="flex items-center gap-2">
                      <input
                       id="concept-active"
                       v-model="form.is_active"
                       type="checkbox"
                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                      />
                      <label for="concept-active" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                       Active
                      </label>
                    </div>
                    <p v-if="form.errors.is_active" :class="['text-red-500 text-sm mt-1']">{{ form.errors.is_active || "" }}</p>
                  </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                  <Link
                    :href="route('admin.catalog.concepts.index')"
                    :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                   class="text-sm"
                  >
                   Cancel
                  </Link>
                  <button
                   type="submit"
                    :class="[
                     form.processing
                        ? 'bg-indigo-400 cursor-not-allowed'
                        : 'bg-indigo-600 hover:bg-indigo-700',
                      'px-6 py-2 rounded-md text-white font-medium'
                    ]"
                    :disabled="form.processing"
                  >
                    {{ form.processing ? 'Creating...' : 'Create Concept' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </AdminLayout>
    </template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { ArrowLeft } from 'lucide-vue-next'

const props = defineProps<{
  topics: { id: number; name: string; code: string }[]
}>()

const form = useForm({
   topic_id: null as number | null,
   name: '',
   code: '',
   canonical_concept: '',
   order: 0,
   category: '',
   is_active: true,
})

const isDark = ref(false)

onMounted(() => {
   isDark.value = document.documentElement.classList.contains('dark')
})

const submit = () => {
   form.post(route('admin.catalog.concepts.store'), {
     onSuccess: () => {
       // Redirect handled by redirect in controller
     },
     onError: (errors) => {
       // Errors are handled by the form object
     }
    })
}
</script>
