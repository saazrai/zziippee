import { computed, onUnmounted, ref } from 'vue';

/**
 * Countdown timer for PBQ exam mode.
 *
 * Usage:
 *   const timer = usePBQTimer(900, () => handleAutoSubmit());
 *   timer.start();
 *   timer.formattedTime  // "14:32"
 *   timer.isWarning      // true when < 2 min left
 *   timer.isDanger       // true when < 30 s left
 */
export function usePBQTimer(timeLimitSeconds: number, onExpiry: () => void) {
    const remaining = ref(timeLimitSeconds);
    const isRunning = ref(false);
    let interval: ReturnType<typeof setInterval> | null = null;

    // ── Derived state ──────────────────────────────────────────────────────────

    const formattedTime = computed(() => {
        const total = Math.max(0, remaining.value);
        const h = Math.floor(total / 3600);
        const m = Math.floor((total % 3600) / 60);
        const s = total % 60;

        if (h > 0) {
            return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        }
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    });

    /** Yellow warning: under 2 minutes remaining */
    const isWarning = computed(() => remaining.value <= 120 && remaining.value > 30);

    /** Red danger: under 30 seconds remaining */
    const isDanger = computed(() => remaining.value <= 30 && remaining.value > 0);

    /** Progress 0–1 for a visual ring/bar */
    const progress = computed(() => (timeLimitSeconds > 0 ? remaining.value / timeLimitSeconds : 0));

    // ── Controls ───────────────────────────────────────────────────────────────

    const start = () => {
        if (isRunning.value) return;
        isRunning.value = true;
        interval = setInterval(() => {
            if (remaining.value <= 0) {
                _stop();
                onExpiry();
                return;
            }
            remaining.value--;
        }, 1000);
    };

    const pause = () => {
        _stop();
    };

    const resume = () => {
        start();
    };

    /** Restore a saved time (e.g. from session) then auto-start */
    const restore = (secondsLeft: number, autoStart = true) => {
        remaining.value = Math.max(0, secondsLeft);
        if (autoStart && secondsLeft > 0) start();
    };

    const reset = () => {
        _stop();
        remaining.value = timeLimitSeconds;
    };

    const _stop = () => {
        isRunning.value = false;
        if (interval !== null) {
            clearInterval(interval);
            interval = null;
        }
    };

    onUnmounted(_stop);

    return {
        remaining,
        formattedTime,
        isWarning,
        isDanger,
        isRunning,
        progress,
        start,
        pause,
        resume,
        restore,
        reset,
    };
}
