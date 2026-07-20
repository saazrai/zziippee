import type { PBQMode, PBQSessionData } from '@/types/pbq';
import axios from 'axios';
import { ref } from 'vue';

/**
 * Manages a PBQ session: start, restore, auto-save progress, submit.
 *
 * All API calls go to /api/pbq-sessions/*.
 * Axios is used (already configured with CSRF by Inertia's bootstrap).
 *
 * Usage:
 *   const session = usePBQSession();
 *   const id = await session.start('pbq_ai_controls_01', 'exam');
 *   session.scheduleAutoSave(answers, currentStep);  // call on every change
 *   const result = await session.submit(id, answers, timeTaken);
 */
export function usePBQSession() {
    const sessionData = ref<PBQSessionData | null>(null);
    const isSaving = ref(false);
    const lastSaved = ref<Date | null>(null);
    const saveError = ref<string | null>(null);

    let autoSaveTimeout: ReturnType<typeof setTimeout> | null = null;

    // ── Lifecycle ──────────────────────────────────────────────────────────────

    /** Create a new session on the backend and return its ID. */
    const start = async (pbqId: string, mode: PBQMode = 'practice'): Promise<string> => {
        const { data } = await axios.post<{ session: PBQSessionData }>('/api/pbq-sessions', {
            pbq_id: pbqId,
            mode,
        });
        sessionData.value = data.session;
        return data.session.id;
    };

    /** Load an existing session (for page-refresh resume). Returns null if gone/expired. */
    const load = async (sessionId: string): Promise<PBQSessionData | null> => {
        try {
            const { data } = await axios.get<{ session: PBQSessionData }>(`/api/pbq-sessions/${sessionId}`);
            sessionData.value = data.session;
            return data.session;
        } catch {
            return null;
        }
    };

    // ── Auto-save ──────────────────────────────────────────────────────────────

    /**
     * Debounced auto-save: waits 2 s after the last call before persisting.
     * Call this inside every `handleAnswerChange`.
     */
    const scheduleAutoSave = (sessionId: string, answers: Map<string, string[]>, currentStep: number, timeRemaining?: number) => {
        if (autoSaveTimeout) clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => saveProgress(sessionId, answers, currentStep, timeRemaining), 2000);
    };

    /** Immediately persist current progress. */
    const saveProgress = async (sessionId: string, answers: Map<string, string[]>, currentStep: number, timeRemaining?: number) => {
        isSaving.value = true;
        saveError.value = null;
        try {
            await axios.patch(`/api/pbq-sessions/${sessionId}/progress`, {
                answers: Object.fromEntries(answers),
                current_step: currentStep,
                time_remaining: timeRemaining ?? null,
            });
            lastSaved.value = new Date();
        } catch {
            saveError.value = 'Auto-save failed';
        } finally {
            isSaving.value = false;
        }
    };

    // ── Submission ─────────────────────────────────────────────────────────────

    /**
     * Submit the session for scoring.
     * Returns the detailed result from the backend.
     */
    const submit = async (sessionId: string, answers: Map<string, string[]>, timeTaken?: number) => {
        if (autoSaveTimeout) {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = null;
        }

        const { data } = await axios.post(`/api/pbq-sessions/${sessionId}/submit`, {
            answers: Object.fromEntries(answers),
            time_taken: timeTaken ?? null,
        });

        return data;
    };

    return {
        sessionData,
        isSaving,
        lastSaved,
        saveError,
        start,
        load,
        scheduleAutoSave,
        saveProgress,
        submit,
    };
}
