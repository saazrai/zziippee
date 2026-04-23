<template>
    <AdminLayout pageTitle="Course Details">
      <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6">
          <div class="flex items-center gap-4 mb-4">
            <Link
              :href="route('admin.catalog.courses.index')"
              class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 flex items-center gap-1"
            >
              <ArrowLeft class="h-4 w-4" />
              Back to Courses
            </Link>
            <h1 :class="['text-3xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
              {{ course.name }}
            </h1>
          </div>
          <div class="flex items-center gap-4">
            <Link
              :href="route('admin.catalog.courses.edit', course.id)"
              class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium"
            >
              Edit Course
            </Link>
          </div>
        </div>

        <!-- Course Info Card -->
        <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6 mb-6">
          <div class="grid grid-cols-2 gap-6">
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Course Code</dt>
              <dd :class="['text-lg font-mono', isDark ? 'text-white' : 'text-gray-900']">{{ course.code }}</dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Level</dt>
              <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium uppercase', 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400']">
                  {{ course.level }}
                </span>
              </dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Vendor</dt>
              <dd>
                <Link
                  :href="route('admin.catalog.vendors.show', course.vendor?.id)"
                  :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                  class="underline"
                >
                  {{ course.vendor?.name || 'N/A' }}
                </Link>
              </dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Sort Order</dt>
              <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">{{ course.sort_order }}</dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Exam Duration</dt>
              <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                {{ course.exam_duration_minutes ? `${course.exam_duration_minutes} min` : '-' }}
              </dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Passing Score</dt>
              <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                {{ course.passing_score ? `${course.passing_score}%` : '-' }}
              </dd>
            </div>
            <div>
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Total Questions</dt>
              <dd :class="['text-lg', isDark ? 'text-white' : 'text-gray-900']">
                {{ course.total_questions || 0 }}
              </dd>
            </div>
              <div>
                <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Status</dt>
                <dd>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input
                     type="checkbox"
                      :checked="course.is_active"
                      @change="toggleCourseStatus"
                     class="sr-only peer"
                    />
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600 dark:peer-checked:bg-green-500"></div>
                  </label>
                </dd>
              </div>
            <div v-if="course.description" class="col-span-2">
              <dt :class="['text-sm font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Description</dt>
              <dd :class="['text-base', isDark ? 'text-gray-300' : 'text-gray-700']">
                {{ course.description }}
              </dd>
            </div>
          </div>
        </div>

        <!-- Domains & Topics -->
        <div :class="[isDark ? 'bg-gray-800 border-gray-700' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
          <h3 :class="['text-lg font-semibold mb-4', isDark ? 'text-white' : 'text-gray-900']">
            Domains & Topics ({{ course.domains?.length || 0 }})
          </h3>

          <div v-if="course.domains && course.domains.length > 0" :class="[isDark ? 'divide-gray-700' : 'divide-gray-200']" class="divide-y">
            <div
              v-for="domain in course.domains"
              :key="domain.id"
              class="py-4"
            >
              <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                   <span :class="['font-mono text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                     {{ domain.number }}.
                   </span>
                  <span :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']">
                    {{ domain.name }}
                  </span>
                  <span
                    :class="[
                      domain.is_active
                        ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                        : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium'
                    ]"
                  >
                    {{ domain.is_active ? 'Active' : 'Inactive' }}
                  </span>
                  <span v-if="domain.weight_percentage" :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                    {{ domain.weight_percentage }}% weight
                  </span>
                </div>
                <div class="flex items-center gap-4">
                  <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                    {{ domain.sort_order }}
                  </span>
                  <Link
                    :href="route('admin.catalog.domains.edit', domain.id)"
                    class="text-sm underline"
                  >
                    Edit
                  </Link>
                  <button
                    @click="toggleDomainStatus(domain)"
                    :class="[
                      domain.is_active
                        ? (isDark ? 'text-green-400' : 'text-green-600')
                        : (isDark ? 'text-gray-400' : 'text-gray-600')
                    ]"
                    class="text-sm"
                  >
                    {{ domain.is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                  <button
                    @click="deleteDomain(domain)"
                    :class="[isDark ? 'text-red-400 hover:text-red-300' : 'text-red-600 hover:text-red-800']"
                    class="text-sm"
                  >
                    Delete
                  </button>
                </div>
              </div>

              <!-- Domain Topics -->
              <div v-if="domain.topics && domain.topics.length > 0" :class="[isDark ? 'bg-gray-900/30' : 'bg-gray-50']" class="ml-8 pl-6 border-l">
                <div
                  v-for="topic in domain.topics"
                  :key="topic.id"
                  class="py-2 flex items-center justify-between"
                >
                  <div>
                    <span :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="text-sm">
                      {{ topic.name }}
                    </span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-500']">
                      {{ topic.sort_order }}
                    </span>
                    <Link
                      :href="route('admin.catalog.topics.edit', topic.id)"
                      class="text-xs underline"
                    >
                      Edit
                    </Link>
                    <button
                      @click="toggleTopicStatus(topic)"
                      :class="[
                        topic.is_active
                          ? (isDark ? 'text-green-400' : 'text-green-600')
                          : (isDark ? 'text-gray-400' : 'text-gray-600')
                      ]"
                      class="text-xs"
                    >
                      {{ topic.is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                    <button
                      @click="deleteTopic(topic)"
                      :class="[isDark ? 'text-red-400 hover:text-red-300' : 'text-red-600 hover:text-red-800']"
                      class="text-xs"
                    >
                      Delete
                    </button>
                  </div>
                </div>
              </div>
              <div v-else :class="['ml-8 pl-6 text-sm', isDark ? 'text-gray-500' : 'text-gray-500']">
                No topics
              </div>

              <!-- Add Topic Form -->
              <div :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="ml-8 pl-6 border-t mt-4 pt-4">
                <form @submit.prevent="addTopic(domain)" class="flex gap-2 items-center">
                  <input
                    v-model="newTopic[domain.id]"
                    type="text"
                    placeholder="New topic name..."
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                        : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                      'flex-1 rounded-md border px-3 py-1.5 text-sm'
                    ]"
                    required
                  />
                  <button
                    type="submit"
                    :class="[
                      isDark
                        ? 'bg-indigo-600 hover:bg-indigo-700 text-white'
                        : 'bg-indigo-600 hover:bg-indigo-700 text-white',
                      'px-3 py-1.5 rounded-md text-sm font-medium'
                    ]"
                  >
                    Add Topic
                  </button>
                </form>
              </div>
            </div>

            <!-- Add Domain Form -->
            <form @submit.prevent="addDomain" :class="[isDark ? 'border-gray-700' : 'border-gray-200']" class="mt-6 border-t pt-6">
              <div class="flex gap-2 items-end">
                <div class="flex-1">
                  <label :class="[isDark ? 'text-gray-300' : 'text-gray-700']" class="block text-sm font-medium mb-1">
                    New Domain
                  </label>
                  <input
                    v-model="newDomainName"
                    type="text"
                    placeholder="Domain name..."
                    :class="[
                      isDark
                        ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400'
                        : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400',
                      'w-full rounded-md border px-3 py-2 text-sm'
                    ]"
                    required
                  />
                </div>
                <button
                  type="submit"
                  :class="[
                    isDark
                      ? 'bg-indigo-600 hover:bg-indigo-700 text-white'
                      : 'bg-indigo-600 hover:bg-indigo-700 text-white',
                    'px-4 py-2 rounded-md text-sm font-medium'
                  ]"
                >
                  Add Domain
                </button>
              </div>
            </form>
          </div>

          <div v-else :class="[isDark ? 'text-gray-400' : 'text-gray-500']" class="text-center py-8">
            <BookOpen class="h-12 w-12 mx-auto mb-2 opacity-50" />
            <p>No domains yet. Add your first domain above.</p>
          </div>
        </div>
      </div>
    </AdminLayout>
</template>

<script setup lang="ts">
  import { ref, onMounted } from 'vue'
import { useTheme } from '@/composables/useTheme'
  import { Link, router } from '@inertiajs/vue3'
  import AdminLayout from '@/layouts/AdminLayout.vue'
  import { BookOpen, ArrowLeft } from 'lucide-vue-next'

  interface Topic {
    id: number
    name: string
    sort_order: number
    is_active: boolean
  }

  interface Domain {
    id: number
    name: string
    weight_percentage?: number
    sort_order: number
    is_active: boolean
    topics: Topic[]
  }

  interface Course {
    id: number
    name: string
    code: string
    description?: string
    level: string
    exam_duration_minutes?: number
    passing_score?: number
    total_questions?: number
    sort_order: number
    is_active: boolean
    vendor?: { id: number; name: string }
    domains?: Domain[]
  }

  const props = defineProps<{
    course: Course
  }>()

  const { isDark } = useTheme()
  const newDomainName = ref('')
  const newTopic: { [domainId: number]: string } = {}

  onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark')
  })

  const addDomain = () => {
    if (!newDomainName.value.trim()) return

    router.post(route('admin.catalog.domains.store'), {
      course_id: props.course.id,
      name: newDomainName.value.trim(),
    }, {
      onSuccess: () => {
        newDomainName.value = ''
      },
      onError: (errors) => {
        alert(errors.name || 'Failed to add domain')
      }
    })
  }

  const addTopic = (domain: Domain) => {
    if (!newTopic[domain.id]?.trim()) return

    router.post(route('admin.catalog.topics.store'), {
      domain_id: domain.id,
      name: newTopic[domain.id].trim(),
    }, {
      onSuccess: () => {
        newTopic[domain.id] = ''
      },
      onError: (errors) => {
        alert(errors.name || 'Failed to add topic')
      }
    })
  }

  const toggleDomainStatus = (domain: Domain) => {
    router.patch(route('admin.catalog.domains.update', domain.id), {
      is_active: !domain.is_active,
     }, { preserveScroll: true })
  }

  const toggleTopicStatus = (topic: Topic) => {
    router.patch(route('admin.catalog.topics.update', topic.id), {
      is_active: !topic.is_active,
     }, { preserveScroll: true })
  }

  const toggleCourseStatus = () => {
    router.visit(route('admin.catalog.courses.toggle', props.course.id), {
      method: 'post',
      preserveScroll: true,
      onSuccess: () => {
          // Vue will automatically update the reactive data
        },
      onError: (errors) => {
        alert(errors.message || 'Failed to toggle course status')
        }
      })
    }

  const deleteDomain = (domain: Domain) => {
    if (!confirm(`Delete domain "${domain.name}" and all its topics?`)) return

    router.delete(route('admin.catalog.domains.destroy', domain.id))
  }

  const deleteTopic = (topic: Topic) => {
    if (!confirm(`Delete topic "${topic.name}"?`)) return

    router.delete(route('admin.catalog.topics.destroy', topic.id))
  }
</script>
