<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import CookieConsentBanner from '@/components/CookieConsentBanner.vue';
import NavigationLoader from '@/components/NavigationLoader.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Moon, Sun, ChevronLeft } from 'lucide-vue-next';
import { useTheme } from '@/composables/useTheme';

const { toggleTheme } = useTheme();
const page = usePage();
const props = withDefaults(defineProps<{
    backUrl?: string;
    backText?: string;
}>(), {
    backUrl: '',
    backText: 'Course Home',
});

const learnHomeUrl = computed(() => {
    const path = String(page.url ?? '').split('?')[0];
    const segments = path.split('/').filter(Boolean);

    // For learn pages like /learn/{slug}/..., send users back to that course home.
    if (segments[0] === 'learn' && segments[1]) {
        return `/learn/${segments[1]}`;
    }

    return route('dashboard');
});

const resolvedBackUrl = computed(() => props.backUrl || learnHomeUrl.value);
const resolvedBackText = computed(() => props.backText || 'Course Home');
</script>

<template>
    <div class="min-h-screen flex flex-col bg-gray-200 dark:bg-gray-900">
        <NavigationLoader />

        <!-- Minimal top bar -->
        <header class="shrink-0 border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="mx-auto flex h-12 max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Back to dashboard -->
                <Link
                    :href="resolvedBackUrl"
                    class="flex items-center gap-1 text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 transition-colors"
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
        <main class="flex-1 min-h-0 min-w-0 py-6 px-4 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-8xl">
                <slot />
            </div>
        </main>

        <CookieConsentBanner />
    </div>
</template>
