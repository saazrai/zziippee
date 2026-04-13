<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import { useTheme } from '@/Composables/useTheme';
import { Monitor, Moon, Sun, Check } from 'lucide-vue-next';

import MainLayout from '@/Layouts/MainLayout.vue';
import SettingsLayout from '@/Layouts/settings/Layout.vue';

const { uiPreferences, setTheme } = useTheme();
const isChanging = ref(false);

// Map the themes to match the new system
const themes = [
    {
        value: 'light' as const,
        label: 'Light',
        description: 'Clean and bright interface',
        icon: Sun,
        preview: {
            bg: 'bg-white',
            surface: 'bg-gray-50',
            text: 'text-gray-900',
            textSecondary: 'text-gray-600',
            border: 'border-gray-200',
            accent: 'bg-blue-600'
        }
    },
    {
        value: 'dark' as const,
        label: 'Dark',
        description: 'Easy on the eyes in low light',
        icon: Moon,
        preview: {
            bg: 'bg-gray-900',
            surface: 'bg-gray-800',
            text: 'text-white',
            textSecondary: 'text-gray-300',
            border: 'border-gray-700',
            accent: 'bg-blue-500'
        }
    },
];

// Current theme from the main theme system
const currentTheme = computed(() => uiPreferences.value.theme);

const handleThemeChange = async (newTheme: 'light' | 'dark') => {
    if (newTheme === currentTheme.value) return;
    
    // Save current scroll position to preserve it during theme change
    const scrollY = window.scrollY;
    
    isChanging.value = true;
    
    // Add a small delay for visual feedback
    await new Promise(resolve => setTimeout(resolve, 150));
    
    // Use the main theme system
    await setTheme(newTheme);
    
    // Restore scroll position immediately after theme change
    requestAnimationFrame(() => {
        window.scrollTo(0, scrollY);
    });
    
    // Wait for the transition to complete
    await new Promise(resolve => setTimeout(resolve, 300));
    
    // Ensure scroll position is maintained after all transitions
    requestAnimationFrame(() => {
        window.scrollTo(0, scrollY);
    });
    
    isChanging.value = false;
};

// System theme detection for preview
const systemPrefersDark = ref(false);

onMounted(() => {
    systemPrefersDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    const handler = (e: MediaQueryListEvent) => {
        systemPrefersDark.value = e.matches;
    };
    
    mediaQuery.addEventListener('change', handler);
});

</script>

<template>
    <MainLayout>
        <Head title="Appearance settings" />

        <SettingsLayout>
            <div class="space-y-8">
                <!-- Theme Selection -->
                <div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-for="theme in themes" :key="theme.value" 
                             :class="[
                                 'relative group cursor-pointer rounded-2xl transition-shadow',
                                 currentTheme === theme.value ? 'ring-2 ring-blue-400 ring-offset-2 ring-offset-gray-100 dark:ring-offset-gray-900' : ''
                             ]"
                             @click="handleThemeChange(theme.value)">
                            
                            <!-- Theme Preview Card -->
                            <div
                                class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-shadow group-hover:border-gray-300 group-hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:group-hover:border-gray-600"
                            >
                                
                                <!-- Preview Window -->
                                <div class="p-6">
                                    <div :class="[
                                        'overflow-hidden rounded-xl border border-gray-200 transition-colors dark:border-gray-600',
                                        theme.preview.border,
                                        'h-32 relative'
                                    ]">
                                        <!-- Preview Background -->
                                        <div :class="[
                                            'absolute inset-0 transition-all duration-300',
                                            theme.preview.bg
                                        ]"></div>
                                        
                                        <!-- Preview Content -->
                                        <div class="relative p-3 h-full">
                                            <!-- Top bar -->
                                            <div :class="[
                                                'h-1.5 rounded-full mb-2 transition-all duration-300',
                                                theme.preview.accent
                                            ]" style="width: 40%"></div>
                                            
                                            <!-- Content area -->
                                            <div :class="[
                                                'rounded-lg p-2 mb-2 transition-all duration-300',
                                                theme.preview.surface
                                            ]">
                                                <div :class="[
                                                    'h-1 rounded mb-1 transition-all duration-300',
                                                    theme.preview.text,
                                                    'opacity-80'
                                                ]" style="width: 70%"></div>
                                                <div :class="[
                                                    'h-1 rounded transition-all duration-300',
                                                    theme.preview.textSecondary,
                                                    'opacity-60'
                                                ]" style="width: 50%"></div>
                                            </div>
                                            
                                            <!-- Bottom elements -->
                                            <div class="flex space-x-1">
                                                <div :class="[
                                                    'h-3 w-8 rounded transition-all duration-300',
                                                    theme.preview.surface
                                                ]"></div>
                                                <div :class="[
                                                    'h-3 w-6 rounded transition-all duration-300',
                                                    theme.preview.surface
                                                ]"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Selection Indicator -->
                                <div v-if="currentTheme === theme.value" 
                                     class="absolute top-4 right-4 w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center shadow-md">
                                    <Check class="w-4 h-4 text-white" />
                                </div>

                                <!-- Loading Overlay -->
                                <div v-if="isChanging && currentTheme === theme.value" 
                                     class="absolute inset-0 flex items-center justify-center rounded-2xl bg-gray-900/40 backdrop-blur-sm">
                                    <div class="w-6 h-6 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></div>
                                </div>

                                <!-- Theme Info -->
                                <div class="px-6 pb-6 pt-0">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div
                                            :class="[
                                                'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700',
                                                currentTheme === theme.value ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-300',
                                            ]"
                                        >
                                            <component :is="theme.icon" class="w-4 h-4" />
                                        </div>
                                        <div>
                                            <h3
                                                :class="[
                                                    'font-semibold',
                                                    currentTheme === theme.value
                                                        ? 'text-blue-700 dark:text-blue-300'
                                                        : 'text-gray-900 dark:text-white',
                                                ]"
                                            >
                                                {{ theme.label }}
                                            </h3>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ theme.description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Selection Display -->
                    <div
                        class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gray-100 text-blue-600 dark:bg-gray-700 dark:text-blue-300"
                            >
                                <component :is="themes.find(t => t.value === currentTheme)?.icon" class="w-6 h-6" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    Currently using <strong>{{ themes.find(t => t.value === currentTheme)?.label }}</strong> theme
                                </p>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                    {{ themes.find(t => t.value === currentTheme)?.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Theme Notice -->
                <div>
                    <h2 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">System integration</h2>
                    <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                        Theme preferences are synchronized across the application.
                    </p>

                    <div
                        class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Auto-sync -->
                            <div
                                class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-600 dark:bg-gray-900/50"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-500/20"
                                    >
                                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">Auto sync</h3>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            Changes apply instantly across all pages
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Future: System Theme -->
                            <div
                                class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-600 dark:bg-gray-900/50"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700"
                                    >
                                        <Monitor class="h-6 w-6 text-gray-600 dark:text-gray-300" />
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">System theme</h3>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            Auto-adapt to device preferences
                                        </p>
                                    </div>
                                </div>
                                <span class="shrink-0 text-sm text-gray-500 dark:text-gray-400">Coming soon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </SettingsLayout>
    </MainLayout>
</template>
