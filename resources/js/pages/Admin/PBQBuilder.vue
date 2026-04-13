<template>
  <div class="pbq-builder">
    <Head>
       <title>PBQ Builder | Admin</title>
       <meta name="description" content="Create and edit diagram-based performance-based questions" />
     </Head>

     <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
       <!-- Header -->
       <div class="bg-white dark:bg-gray-800 border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
           <div class="flex items-center justify-between">
             <div>
               <h1 class="text-xl font-bold text-gray-900 dark:text-white">
                 PBQ Builder
               </h1>
               <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                 {{ editingMode ? 'Edit PBQ' : 'Create new PBQ' }}
               </p>
             </div>
             <div class="flex items-center gap-3">
               <button
                 @click="savePBQ"
                 class="px-6 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors"
                 :disabled="isSaving"
                >
                 {{ isSaving ? 'Saving...' : 'Save PBQ' }}
                </button>
                <Link
                 href="{{ route('admin.dashboard') }}"
                 class="px-4 py-2 text-sm font-medium rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors"
                >
                 Cancel
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 py-6">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Panel: PBQ Configuration -->
            <div class="lg:col-span-2 space-y-6">
              <!-- Background Image -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                 Background Image
                </h3>

                <div class="space-y-4">
                  <!-- Image Upload -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                     Upload Background
                    </label>
                    <div
                     class="border-2 border-dashed rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition-colors"
                     @click="triggerImageUpload"
                    >
                      <input
                       ref="imageInput"
                       type="file"
                       accept="image/*"
                       class="hidden"
                       @change="handleImageUpload"
                      />

                      <svg
                       class="w-12 h-12 mx-auto text-gray-400"
                       fill="none"
                       stroke="currentColor"
                       viewBox="0 0 24 24"
                      >
                        <path
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         stroke-width="2"
                         d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                      </svg>

                      <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                       Click to upload image (PNG, JPG, SVG)
                      </p>
                      <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                       Recommended: 1200x900px
                      </p>
                    </div>
                  </div>

                  <!-- Image Preview -->
                  <div v-if="pbqData.background_image">
                    <img
                     :src="pbqData.background_image"
                     alt="Background preview"
                     class="w-full h-64 object-contain rounded-lg border"
                    />
                  </div>
                </div>
              </div>

              <!-- Diagram Canvas -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                   Diagram Canvas
                  </h3>
                  <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600 dark:text-gray-400">
                     Position Mode:
                    </label>
                    <select
                     v-model="positionMode"
                     class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     @change="onPositionModeChange"
                    >
                      <option value="percentage">Percentage</option>
                      <option value="pixels">Pixels</option>
                    </select>
                  </div>
                </div>

                <!-- Canvas Container -->
                <div
                 class="relative bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden"
                 style="width: 100%; height: 500px;"
                >
                  <!-- Background Image -->
                  <img
                   v-if="pbqData.background_image"
                   :src="pbqData.background_image"
                   alt="Diagram"
                   class="absolute top-0 left-0 w-full h-full object-contain"
                   draggable="false"
                  />

                  <!-- Empty State -->
                  <div v-else class="flex items-center justify-center h-full">
                    <p class="text-gray-500 dark:text-gray-400">
                     Upload a background image first
                    </p>
                  </div>

                  <!-- Component Boxes -->
                  <div
                   v-for="component in pbqData.components"
                   :key="component.id"
                   class="absolute cursor-move"
                   :class="{ 'ring-2 ring-blue-500': selectedComponent === component.id }"
                   :style="{
                     left: `${component.position.x}%`,
                     top: `${component.position.y}%`,
                     width: `${component.size.width}%`,
                     height: `${component.size.height}%`,
                   }"
                   @click.stop="selectComponent(component.id)"
                   @mousedown.start="startDrag($event, component)"
                   @touchstart.start="startDrag($event, component)"
                  >
                    <div
                     class="bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-lg p-3 h-full"
                     @click.stop
                    >
                      <div class="font-semibold text-sm text-gray-900 dark:text-white">
                       {{ component.label }}
                      </div>
                      <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                       {{ component.slots }} slot{{ component.slots !== 1 ? 's' : '' }}
                      </div>
                    </div>

                    <!-- Drag Handle -->
                    <div
                     class="absolute -top-1 -right-1 w-6 h-6 bg-blue-500 rounded-full cursor-grab flex items-center justify-center text-white"
                     @click.stop
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         stroke-width="2"
                         d="M5 10l7-7m0 0l7 7m-7-7v18"
                        />
                      </svg>
                    </div>
                  </div>

                  <!-- Add Component Button -->
                  <button
                   @click="addComponent"
                   class="absolute bottom-4 right-4 w-12 h-12 bg-blue-600 hover:bg-blue-700 rounded-full text-white shadow-lg flex items-center justify-center"
                   title="Add component"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                       stroke-linecap="round"
                       stroke-linejoin="round"
                       stroke-width="2"
                       d="M12 4v16m8-8H4"
                      />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Component Details Editor -->
              <div v-if="selectedComponent" class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                   Component Details
                  </h3>
                  <button
                   @click="deleteSelectedComponent"
                   class="text-sm text-red-600 hover:text-red-700"
                  >
                   Delete
                  </button>
                </div>

                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Label
                    </label>
                    <input
                     v-model="selectedComponentData.label"
                     type="text"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="Component label"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Description
                    </label>
                    <textarea
                     v-model="selectedComponentData.description"
                     rows="2"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="Component description"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Position ({{ positionMode === 'percentage' ? '%' : 'px' }})
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="text-xs text-gray-500 dark:text-gray-400">X</label>
                        <input
                         v-model.number="selectedComponentData.position.x"
                         type="number"
                         class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                        />
                      </div>
                      <div>
                        <label class="text-xs text-gray-500 dark:text-gray-400">Y</label>
                        <input
                         v-model.number="selectedComponentData.position.y"
                         type="number"
                         class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                        />
                      </div>
                    </div>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Size ({{ positionMode === 'percentage' ? '%' : 'px' }})
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="text-xs text-gray-500 dark:text-gray-400">Width</label>
                        <input
                         v-model.number="selectedComponentData.size.width"
                         type="number"
                         class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                        />
                      </div>
                      <div>
                        <label class="text-xs text-gray-500 dark:text-gray-400">Height</label>
                        <input
                         v-model.number="selectedComponentData.size.height"
                         type="number"
                         class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                        />
                      </div>
                    </div>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Correct Answers
                    </label>
                    <div class="space-y-2">
                      <div
                       v-for="(answer, index) in selectedComponentData.correct_answers"
                       :key="index"
                       class="flex items-center gap-2"
                      >
                        <input
                         v-model="selectedComponentData.correct_answers[index]"
                         type="text"
                         class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                         placeholder="Answer option"
                        />
                        <button
                         @click="removeCorrectAnswer(index)"
                         class="text-red-600 hover:text-red-700"
                        >
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                           />
                         </svg>
                        </button>
                      </div>
                      <button
                       @click="addCorrectAnswer"
                       class="text-sm text-blue-600 hover:text-blue-700"
                      >
                       Add answer
                      </button>
                    </div>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Number of Slots
                    </label>
                    <input
                     v-model.number="selectedComponentData.slots"
                     type="number"
                     min="1"
                     max="5"
                     class="w-24 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Panel: PBQ Metadata -->
            <div class="space-y-6">
              <!-- Basic Info -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                 PBQ Information
                </h3>

                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Title
                    </label>
                    <input
                     v-model="pbqData.title"
                     type="text"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="PBQ title"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Instructions
                    </label>
                    <textarea
                     v-model="pbqData.instructions"
                     rows="3"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="User instructions..."
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Type
                    </label>
                    <select
                     v-model="pbqData.type"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    >
                      <option value="diagram_control_mapping">Diagram Control Mapping</option>
                      <option value="network_configuration">Network Configuration</option>
                      <option value="architecture_fill_blank">Architecture Fill-in-Blank</option>
                      <option value="security_setup">Security Setup</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Options -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                   Available Options
                  </h3>
                  <button
                   @click="addOption"
                   class="text-sm text-blue-600 hover:text-blue-700"
                  >
                   Add option
                  </button>
                </div>

                <div class="space-y-2 max-h-64 overflow-auto">
                  <div
                   v-for="(option, index) in pbqData.options"
                   :key="index"
                   class="flex items-center gap-2"
                  >
                    <input
                     v-model="pbqData.options[index].value"
                     type="text"
                     class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="Option value"
                    />
                    <input
                     v-model="pbqData.options[index].label"
                     type="text"
                     class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                     placeholder="Option label"
                    />
                    <button
                     @click="removeOption(index)"
                     class="text-red-600 hover:text-red-700"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         stroke-width="2"
                         d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Constraints -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                 Constraints
                </h3>

                <div class="space-y-3">
                  <div class="flex items-center">
                    <input
                     v-model="pbqData.constraints.unique_options"
                     type="checkbox"
                     class="rounded border-gray-300 dark:border-gray-600"
                    />
                    <label class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                     Each option can only be used once
                    </label>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Options per component
                    </label>
                    <input
                     v-model.number="pbqData.constraints.options_per_component"
                     type="number"
                     min="1"
                     max="5"
                     class="w-24 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </div>
                </div>
              </div>

              <!-- Scoring -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                 Scoring
                </h3>

                <div class="space-y-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Method
                    </label>
                    <select
                     v-model="pbqData.scoring.method"
                     class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    >
                      <option value="component_based">Component-based</option>
                      <option value="slot_based">Slot-based</option>
                      <option value="hybrid">Hybrid</option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Per component correct
                    </label>
                    <input
                     v-model.number="pbqData.scoring.per_component_correct"
                     type="number"
                     step="0.5"
                     class="w-24 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                     Per component partial
                    </label>
                    <input
                     v-model.number="pbqData.scoring.per_component_partial"
                     type="number"
                     step="0.25"
                     class="w-24 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </div>
                </div>
              </div>

              <!-- Actions -->
              <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow">
                <button
                 @click="savePBQ"
                 class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors"
                 :disabled="isSaving"
                >
                 {{ isSaving ? 'Saving...' : 'Save PBQ' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed, reactive } from 'vue';

interface PBQData {
  id?: string;
  title: string;
  type: string;
  instructions: string;
  background_image?: string;
  background_containers: {
    use_percentage: boolean;
    width: number;
    height: number;
  };
  options: Array<{ value: string; label: string; hint?: string }>;
  constraints: {
    unique_options: boolean;
    options_per_component: number;
    allow_partial_submission: boolean;
    show_hints_on_hover?: boolean;
  };
  components: Array<{
    id: string;
    label: string;
    description: string;
    position: { x: number; y: number };
    size: { width: number; height: number };
    slots: number;
    correct_answers: string[];
  }>;
  scoring: {
    method: string;
    per_component_correct: number;
    per_component_partial: number;
    negative_marking: boolean;
  };
}

const editingMode = ref(false);
const isSaving = ref(false);
const positionMode = ref<'percentage' | 'pixels'>('percentage');
const selectedComponent = ref<string | null>(null);
const imageInput = ref<HTMLInputElement | null>(null);

// PBQ Data
const pbqData = reactive<PBQData>({
  title: '',
  type: 'diagram_control_mapping',
  instructions: '',
  background_containers: {
    use_percentage: true,
    width: 1200,
    height: 900,
  },
  options: [],
  constraints: {
    unique_options: true,
    options_per_component: 2,
    allow_partial_submission: true,
  },
  components: [],
  scoring: {
    method: 'component_based',
    per_component_correct: 1,
    per_component_partial: 0.5,
    negative_marking: false,
  },
});

const selectedComponentData = computed(() => {
  if (!selectedComponent.value) return null;
  return pbqData.components.find((c) => c.id === selectedComponent.value);
});

// Drag state
const dragState = ref<{
  componentId: string;
  startX: number;
  startY: number;
  initialX: number;
  initialY: number;
} | null>(null);

// Methods
const triggerImageUpload = () => {
  imageInput.value?.click();
};

const handleImageUpload = async (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('image', file);

  try {
    const response = await fetch('/api/admin/pbqs/upload-background', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
      },
      body: formData,
    });

    if (response.ok) {
      const data = await response.json();
      pbqData.background_image = data.url;
    }
  } catch (error) {
    console.error('Image upload failed:', error);
  }
};

const onPositionModeChange = () => {
  // Convert between percentage and pixels
  if (positionMode.value === 'percentage') {
    pbqData.background_containers.use_percentage = true;
  } else {
    pbqData.background_containers.use_percentage = false;
  }
};

const selectComponent = (componentId: string) => {
  selectedComponent.value = componentId;
};

const startDrag = (event: MouseEvent | TouchEvent, component: any) => {
  event.preventDefault();
  const clientX = 'touches' in event ? event.touches[0].clientX : event.clientX;
  const clientY = 'touches' in event ? event.touches[0].clientY : event.clientY;

  dragState.value = {
    componentId: component.id,
    startX: clientX,
    startY: clientY,
    initialX: component.position.x,
    initialY: component.position.y,
  };

  const handleMove = (e: MouseEvent | TouchEvent) => {
    if (!dragState.value) return;

    const clientX = 'touches' in e ? e.touches[0].clientX : e.clientX;
    const clientY = 'touches' in e ? e.touches[0].clientY : e.clientY;

    const deltaX = clientX - dragState.value.startX;
    const deltaY = clientY - dragState.value.startY;

    const newX = Math.max(
      0,
      Math.min(100 - component.size.width, dragState.value.initialX + deltaX)
    );
    const newY = Math.max(
      0,
      Math.min(100 - component.size.height, dragState.value.initialY + deltaY)
    );

    component.position.x = newX;
    component.position.y = newY;
  };

  const handleEnd = () => {
    document.removeEventListener('mousemove', handleMove);
    document.removeEventListener('mouseup', handleEnd);
    document.removeEventListener('touchmove', handleMove);
    document.removeEventListener('touchend', handleEnd);
    dragState.value = null;
  };

  document.addEventListener('mousemove', handleMove);
  document.addEventListener('mouseup', handleEnd);
  document.addEventListener('touchmove', handleMove);
  document.addEventListener('touchend', handleEnd);
};

const addComponent = () => {
  const newComponent = {
    id: `component_${Date.now()}`,
    label: 'New Component',
    description: '',
    position: { x: 10, y: 10 },
    size: { width: 20, height: 15 },
    slots: 2,
    correct_answers: [],
  };
  pbqData.components.push(newComponent);
  selectedComponent.value = newComponent.id;
};

const removeOption = (index: number) => {
  pbqData.options.splice(index, 1);
};

const addOption = () => {
  pbqData.options.push({ value: '', label: '', hint: '' });
};

const addCorrectAnswer = () => {
  if (selectedComponentData.value) {
    selectedComponentData.value.correct_answers.push('');
  }
};

const removeCorrectAnswer = (index: number) => {
  if (selectedComponentData.value) {
    selectedComponentData.value.correct_answers.splice(index, 1);
  }
};

const deleteSelectedComponent = () => {
  if (selectedComponent.value) {
    pbqData.components = pbqData.components.filter(
      (c) => c.id !== selectedComponent.value
    );
    selectedComponent.value = null;
  }
};

const savePBQ = async () => {
  isSaving.value = true;

  try {
    const url = editingMode.value
      ? `/api/admin/pbqs/${pbqData.id}`
      : '/api/admin/pbqs';

    const method = editingMode.value ? 'put' : 'post';

    router[method](url, pbqData, {
      onSuccess: () => {
        alert('PBQ saved successfully!');
        isSaving.value = false;
      },
      onError: (errors) => {
        console.error('Save failed:', errors);
        alert('Save failed. Please try again.');
        isSaving.value = false;
      },
    });
  } catch (error) {
    console.error('Save error:', error);
    isSaving.value = false;
  }
};
</script>

<style scoped>
/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background-color: #f3f4f6;
}

.dark ::-webkit-scrollbar-track {
  background-color: #1f2937;
}

::-webkit-scrollbar-thumb {
  background-color: #9ca3af; border-radius: 9999px;
}

.dark ::-webkit-scrollbar-thumb {
  background-color: #4b5563;
}

::-webkit-scrollbar-thumb:hover {
  background-color: #6b7280;
}

.dark ::-webkit-scrollbar-thumb:hover {
  background-color: #6b7280;
}
</style>
