<template>
    <Transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0 transform -translate-y-2"
        enter-to-class="opacity-100 transform translate-y-0"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="showMessage && $page.props.flash?.message" class="relative mb-6">
            <div
                :class="[
                    'relative overflow-hidden rounded-md p-4',
                    $page.props.flash?.status === 'success'
                        ? isDarkMode
                            ? 'border border-green-800 bg-green-900/20 text-green-300'
                            : 'border border-green-200 bg-green-50 text-green-800'
                        : $page.props.flash?.status === 'info'
                          ? isDarkMode
                              ? 'border border-blue-800 bg-blue-900/20 text-blue-300'
                              : 'border border-blue-200 bg-blue-50 text-blue-800'
                          : $page.props.flash?.status === 'warning'
                            ? isDarkMode
                                ? 'border border-orange-800 bg-orange-900/20 text-orange-300'
                                : 'border border-orange-200 bg-orange-50 text-orange-800'
                            : isDarkMode
                              ? 'border border-red-800 bg-red-900/20 text-red-300'
                              : 'border border-red-200 bg-red-50 text-red-800',
                ]"
            >
                <!-- Close button -->
                <button
                    @click="closeMessage"
                    :class="[
                        'absolute top-2 right-2 rounded-lg p-1 transition-colors',
                        $page.props.flash?.status === 'success'
                            ? isDarkMode
                                ? 'hover:bg-green-800/50'
                                : 'hover:bg-green-200'
                            : $page.props.flash?.status === 'info'
                              ? isDarkMode
                                  ? 'hover:bg-blue-800/50'
                                  : 'hover:bg-blue-200'
                              : $page.props.flash?.status === 'warning'
                                ? isDarkMode
                                    ? 'hover:bg-orange-800/50'
                                    : 'hover:bg-orange-200'
                                : isDarkMode
                                  ? 'hover:bg-red-800/50'
                                  : 'hover:bg-red-200',
                    ]"
                >
                    <X class="h-4 w-4" />
                </button>

                <!-- Message content -->
                <div class="flex pr-8">
                    <CheckCircle v-if="$page.props.flash?.status === 'success'" class="mt-0.5 mr-2 h-5 w-5 flex-shrink-0" />
                    <Info v-else-if="$page.props.flash?.status === 'info'" class="mt-0.5 mr-2 h-5 w-5 flex-shrink-0" />
                    <AlertTriangle v-else-if="$page.props.flash?.status === 'warning'" class="mt-0.5 mr-2 h-5 w-5 flex-shrink-0" />
                    <XCircle v-else class="mt-0.5 mr-2 h-5 w-5 flex-shrink-0" />
                    <div>{{ $page.props.flash.message }}</div>
                </div>

                <!-- Progress bar -->
                <div
                    class="absolute bottom-0 left-0 h-1 transition-all duration-100"
                    :class="[
                        $page.props.flash?.status === 'success'
                            ? 'bg-green-600'
                            : $page.props.flash?.status === 'info'
                              ? 'bg-blue-600'
                              : $page.props.flash?.status === 'warning'
                                ? 'bg-orange-600'
                                : 'bg-red-600',
                    ]"
                    :style="{ width: `${progress}%` }"
                />
            </div>
        </div>
    </Transition>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import { usePage } from '@inertiajs/vue3';
import { AlertTriangle, CheckCircle, Info, X, XCircle } from 'lucide-vue-next';
import { computed, onUnmounted, ref, watch } from 'vue';

// Props
const props = defineProps<{
    duration?: number;
    darkMode?: boolean | null;
}>();

// Defaults
const duration = props.duration ?? 5000;

// Get Inertia page
const page = usePage();

// Get theme from centralized system
const { isDark: themeIsDarkMode } = useTheme();

// State
const showMessage = ref(false);
const progress = ref(100);
let timer: ReturnType<typeof setInterval> | null = null;

// Computed
const isDarkMode = computed(() => {
    if (props.darkMode !== null && props.darkMode !== undefined) {
        return props.darkMode;
    }
    return themeIsDarkMode.value;
});

// Methods
const startTimer = () => {
    progress.value = 100;
    const interval = 100;
    const decrement = (interval / duration) * 100;

    timer = setInterval(() => {
        if (progress.value <= 0) {
            if (timer) clearInterval(timer);
            showMessage.value = false;
        } else {
            progress.value -= decrement;
        }
    }, interval);
};

const closeMessage = () => {
    showMessage.value = false;
    if (timer) {
        clearInterval(timer);
    }
};

// Watch for flash messages
watch(
    () => (page.props as any).flash?.message,
    (newValue) => {
        if (newValue) {
            showMessage.value = true;
            progress.value = 100;
            if (timer) {
                clearInterval(timer);
            }
            startTimer();
        }
    },
    { immediate: true },
);

// Cleanup on unmount
onUnmounted(() => {
    if (timer) {
        clearInterval(timer);
    }
});
</script>
