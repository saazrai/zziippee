import { onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

interface ScrollPosition {
    [key: string]: number;
}

const STORAGE_KEY = 'scroll_positions';

/** Keys we never copy from storage (avoid prototype / constructor games). */
const UNSAFE_SCROLL_KEYS = new Set(['__proto__', 'constructor', 'prototype']);

function parseStoredScrollPositions(raw: string): ScrollPosition {
    const parsed: unknown = JSON.parse(raw);
    if (parsed === null || typeof parsed !== 'object' || Array.isArray(parsed)) {
        return {};
    }
    const out: ScrollPosition = {};
    for (const [key, value] of Object.entries(parsed as Record<string, unknown>)) {
        if (UNSAFE_SCROLL_KEYS.has(key) || key.length === 0 || key.length > 4096) {
            continue;
        }
        if (typeof value === 'number' && Number.isFinite(value) && value >= 0) {
            out[key] = value;
        }
    }
    return out;
}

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
                const loaded = parseStoredScrollPositions(saved);
                for (const key of Object.keys(loaded)) {
                    scrollPositions[key] = loaded[key];
                }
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
