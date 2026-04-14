import { toast, type ToastProps } from '@/components/shadcn/ui/toast/use-toast';
import { h, type VNode } from 'vue';
import { Button } from '@/components/shadcn/ui/button';
import { ToastAction, ToastClose } from '@/components/shadcn/ui/toast';

interface ConfirmResult {
    isConfirmed: boolean;
}

let confirmResolver: ((result: ConfirmResult) => void) | null = null;
let confirmRejecter: ((reason?: any) => void) | null = null;

function createButton(label: string, onClick: () => void): VNode {
    return h(Button, {
        variant: 'outline',
        size: 'sm',
        onClick,
    }, () => label);
}

function createToastAction(label: string, onClick: () => void): VNode {
    return h(ToastAction, {
        altText: label,
        onClick,
    }, () => label);
}

function createConfirmDialog(
    title: string,
    description: string,
    confirmText: string,
    cancelText: string
): VNode {
    return h('div', { class: 'flex gap-2' }, [
        createButton(confirmText, () => {
            confirmResolver?.({ isConfirmed: true });
            confirmResolver = null;
            confirmRejecter = null;
        }),
        createToastAction(cancelText, () => {
            confirmResolver?.({ isConfirmed: false });
            confirmResolver = null;
            confirmRejecter = null;
        }),
    ]);
}

export function showError(message: string, duration: number = 5000): void {
    toast({
        variant: 'destructive',
        title: 'Error',
        description: message,
        duration: duration,
    });
}

export function showSuccess(message: string, duration: number = 5000): void {
    toast({
        variant: 'default',
        title: 'Success',
        description: message,
        duration: duration,
    });
}

export function showInfo(message: string, duration: number = 5000): void {
    toast({
        variant: 'default',
        title: 'Info',
        description: message,
        duration: duration,
    });
}

/** Variant-first helper used by study flows (matches legacy call style). */
export function showToast(
    variant: 'success' | 'error' | 'info' | 'warning',
    message: string,
    options?: { duration?: number | null },
): void {
    const duration = options?.duration === undefined ? 5000 : options.duration;
    const title =
        variant === 'success'
            ? 'Success'
            : variant === 'error'
              ? 'Error'
              : variant === 'warning'
                ? 'Warning'
                : 'Info';
    toast({
        variant: variant === 'error' ? 'destructive' : 'default',
        title,
        description: message,
        duration,
    });
}

export function showLoading(message: string = 'Loading...'): void {
    toast({
        variant: 'default',
        title: 'Please wait',
        description: message,
        duration: null,
    });
}

export function dismissLoading(toastId?: string | number): void {
    if (toastId) {
        toast.dismiss(toastId);
    }
}

export function showConfirm(
    title: string,
    description: string,
    confirmText: string = 'Confirm',
    cancelText: string = 'Cancel'
): Promise<ConfirmResult> {
    return new Promise((resolve, reject) => {
        confirmResolver = resolve;
        confirmRejecter = reject;

        const action = createConfirmDialog(title, description, confirmText, cancelText);

        toast({
            title,
            description,
            action,
            duration: null,
        });
    });
}

export function dismissToast(toastId: string | number): void {
    toast.dismiss(toastId);
}
