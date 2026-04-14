import { showError, showSuccess } from '@/utils/dialogService';

/**
 * Short-lived success/error toasts for client-only flows (e.g. crypto tool pages).
 */
export function useFlash(): {
    success: (message: string, duration?: number) => void;
    error: (message: string, duration?: number) => void;
} {
    return {
        success: (message: string, duration = 5000) => showSuccess(message, duration),
        error: (message: string, duration = 5000) => showError(message, duration),
    };
}
