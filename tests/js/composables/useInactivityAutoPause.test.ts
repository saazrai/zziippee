import { describe, it, expect, vi, beforeEach } from 'vitest';
import { showConfirm } from '@/utils/dialogService';
import { useInactivityAutoPause } from '@/composables/useInactivityAutoPause';

vi.mock('@/utils/dialogService', () => ({
    showConfirm: vi.fn(),
}));

const dialogCopy = {
    title: 'Paused due to Inactivity',
    message: 'You were inactive for too long. The quiz will be paused.',
    pauseLabel: 'Pause Quiz Now',
    continueLabel: 'Continue',
};

describe('useInactivityAutoPause', () => {
    beforeEach(() => {
        vi.mocked(showConfirm).mockReset();
    });

    it('does not warn before the threshold is reached', () => {
        const onWarn = vi.fn();
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onPause: vi.fn() });

        handleQuestionTick(299);

        expect(onWarn).not.toHaveBeenCalled();
        expect(showConfirm).not.toHaveBeenCalled();
    });

    it('warns and shows the dialog once the threshold is reached', () => {
        const onWarn = vi.fn();
        vi.mocked(showConfirm).mockReturnValue(new Promise(() => {})); // never resolves — just checking the call
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onWarn, onPause: vi.fn() });

        handleQuestionTick(300);

        expect(onWarn).toHaveBeenCalledTimes(1);
        expect(showConfirm).toHaveBeenCalledTimes(1);
        expect(showConfirm).toHaveBeenCalledWith(dialogCopy.title, dialogCopy.message, dialogCopy.pauseLabel, dialogCopy.continueLabel);
    });

    it('does not re-warn on the very next tick while the dialog is still open', () => {
        vi.mocked(showConfirm).mockReturnValue(new Promise(() => {}));
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onPause: vi.fn() });

        handleQuestionTick(300);
        handleQuestionTick(301);

        expect(showConfirm).toHaveBeenCalledTimes(1);
    });

    it('calls onPause when the user picks pause', async () => {
        vi.mocked(showConfirm).mockResolvedValue({ isConfirmed: true });
        const onPause = vi.fn();
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onPause });

        handleQuestionTick(300);
        await vi.waitFor(() => expect(onPause).toHaveBeenCalledTimes(1));
    });

    it('resumes and does not re-fire on the immediately following tick when the user picks continue', async () => {
        vi.mocked(showConfirm).mockResolvedValue({ isConfirmed: false });
        const onContinue = vi.fn();
        const onPause = vi.fn();
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onContinue, onPause });

        handleQuestionTick(300);
        await vi.waitFor(() => expect(onContinue).toHaveBeenCalledTimes(1));

        // Threshold doubled to 600 — ticking at 301 must not re-trigger.
        handleQuestionTick(301);

        expect(showConfirm).toHaveBeenCalledTimes(1);
        expect(onPause).not.toHaveBeenCalled();
    });

    it('re-arms at the doubled threshold after continue, then doubles again on a second continue', async () => {
        vi.mocked(showConfirm).mockResolvedValue({ isConfirmed: false });
        const { handleQuestionTick } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onPause: vi.fn() });

        handleQuestionTick(300);
        await vi.waitFor(() => expect(showConfirm).toHaveBeenCalledTimes(1));

        handleQuestionTick(600);
        await vi.waitFor(() => expect(showConfirm).toHaveBeenCalledTimes(2));
    });

    it('resetForNewQuestion clears the warning flag and restores the base threshold', async () => {
        vi.mocked(showConfirm).mockResolvedValue({ isConfirmed: false });
        const { handleQuestionTick, resetForNewQuestion } = useInactivityAutoPause({ thresholdSeconds: 300, dialogCopy, onPause: vi.fn() });

        handleQuestionTick(300);
        await vi.waitFor(() => expect(showConfirm).toHaveBeenCalledTimes(1));

        resetForNewQuestion();
        handleQuestionTick(300);

        expect(showConfirm).toHaveBeenCalledTimes(2);
    });
});
