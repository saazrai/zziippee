<script setup lang="ts">
import CookieConsentBanner from '@/components/CookieConsentBanner.vue';
import NavigationLoader from '@/components/NavigationLoader.vue';
import { Button } from '@/components/shadcn/ui/button';
import { useTheme } from '@/composables/useTheme';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronLeft, Moon, Sun } from 'lucide-vue-next';
import { computed, onMounted } from 'vue';
import { route } from 'ziggy-js';

const { toggleTheme, initializeTheme } = useTheme();

onMounted(async () => {
    await initializeTheme();
});
const page = usePage();
const props = withDefaults(
    defineProps<{
        backUrl?: string;
        backText?: string;
    }>(),
    {
        backUrl: '',
        backText: '',
    },
);

const learnHomeUrl = computed(() => {
    const path = String(page.url ?? '').split('?')[0];
    const segments = path.split('/').filter(Boolean);

    // For learn sub-pages like /learn/{slug}/..., send users back to that course home.
    // From the course home itself (/learn/{slug}), go up to the dashboard.
    if (segments[0] === 'learn' && segments[1] && segments.length > 2) {
        return `/learn/${segments[1]}`;
    }

    return route('dashboard');
});

const resolvedBackUrl = computed(() => props.backUrl || learnHomeUrl.value);
const resolvedBackText = computed(() => {
    if (props.backText) return props.backText;
    if (!props.backUrl && learnHomeUrl.value === route('dashboard')) return 'Dashboard';
    return 'Course Home';
});
</script>

<template>
    <div class="flex min-h-screen flex-col bg-[#F2F2F7] dark:bg-gray-900">
        <NavigationLoader />

        <!-- Minimal top bar -->
        <header class="shrink-0 border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="max-w-8xl mx-auto flex h-12 items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Back to dashboard -->
                <Link
                    :href="resolvedBackUrl"
                    class="flex items-center gap-1 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100"
                >
                    <ChevronLeft class="h-4 w-4" />
                    {{ resolvedBackText }}
                </Link>

                <!-- Theme toggle -->
                <Button
                    variant="ghost"
                    size="icon"
                    class="h-8 w-8 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="toggleTheme(false)"
                >
                    <Sun class="hidden h-4 w-4 dark:block" />
                    <Moon class="h-4 w-4 dark:hidden" />
                </Button>
            </div>
        </header>

        <!-- Page content -->
        <main class="min-h-0 min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="max-w-8xl mx-auto w-full">
                <slot />
            </div>
        </main>

        <CookieConsentBanner />
    </div>
</template>
