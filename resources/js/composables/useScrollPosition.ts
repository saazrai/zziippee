import { onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

interface ScrollPosition {
    [key: string]: number;
}

const STORAGE_KEY = 'scroll_positions';

/**
 * Composable to preserve scroll position when navigating between pages
 * Stores scroll position in sessionStorage keyed by route path
 */
export function useScrollPosition() {
    const scrollPositions: ScrollPosition = {};

    // Load saved positions from sessionStorage on mount
    onMounted(() => {
        const saved = sessionStorage.getItem(STORAGE_KEY);
        if (saved) {
            try {
                Object.assign(scrollPositions, JSON.parse(saved));
            } catch (e) {
                console.warn('Failed to parse saved scroll positions:', e);
            }
        }

        // Save current scroll position before navigation
        const saveScrollPosition = () => {
            const path = window.location.pathname.split('?')[0];
            scrollPositions[path] = window.scrollY;
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(scrollPositions));
        };

        // Restore scroll position when page loads
        const restoreScrollPosition = () => {
            const path = window.location.pathname.split('?')[0];
            const savedPosition = scrollPositions[path];

            if (savedPosition !== undefined && savedPosition !== 0) {
                requestAnimationFrame(() => {
                    window.scrollTo(0, savedPosition);
                });
            }
        };

        // Restore on initial load
        restoreScrollPosition();

        // Save before navigation (router.off doesn't exist in Inertia Vue3)
        router.on('before', saveScrollPosition);
        router.on('load', restoreScrollPosition);
    });

    // Clear saved positions (useful after successful form submissions)
    const clearPositions = () => {
        sessionStorage.removeItem(STORAGE_KEY);
    };

    return {
        clearPositions,
    };
}
