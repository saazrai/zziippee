import { showConfirm } from '@/utils/dialogService';
import { ref } from 'vue';

interface DialogCopy {
    title: string;
    message: string;
    pauseLabel: string;
    continueLabel: string;
}

interface InactivityAutoPauseOptions {
    thresholdSeconds?: number;
    dialogCopy: DialogCopy;
    onWarn?: () => void;
    onContinue?: () => void;
    onPause: () => void | Promise<void>;
}

export function useInactivityAutoPause(options: InactivityAutoPauseOptions) {
    const baseThreshold = options.thresholdSeconds ?? 300;
    const warningShown = ref(false);
    const currentThreshold = ref(baseThreshold);

    async function showDialog() {
        const result = await showConfirm(options.dialogCopy.title, options.dialogCopy.message, options.dialogCopy.pauseLabel, options.dialogCopy.continueLabel);

        if (result.isConfirmed) {
            await options.onPause();
        } else {
            warningShown.value = false;
            currentThreshold.value *= 2;
            options.onContinue?.();
        }
    }

    function handleQuestionTick(questionSeconds: number) {
        if (questionSeconds >= currentThreshold.value && !warningShown.value) {
            warningShown.value = true;
            options.onWarn?.();
            showDialog();
        }
    }

    function resetForNewQuestion() {
        warningShown.value = false;
        currentThreshold.value = baseThreshold;
    }

    return { handleQuestionTick, resetForNewQuestion };
}
