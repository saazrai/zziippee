import { describe, it, expect, beforeEach, vi } from 'vitest';
import { useToast } from '@/composables/useToast';

describe('useToast', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('returns toasts array and toast methods', () => {
        const { toasts, addToast, removeToast, getToastClass, getIcon } = useToast();

        expect(toasts).toBeDefined();
        expect(addToast).toBeDefined();
        expect(removeToast).toBeDefined();
        expect(getToastClass).toBeDefined();
        expect(getIcon).toBeDefined();
    });

    it('initializes with empty toasts array', () => {
        const { toasts } = useToast();

        expect(toasts.value).toEqual([]);
        expect(toasts.value.length).toBe(0);
    });

    it('adds a new toast with unique id', () => {
        const { toasts, addToast } = useToast();

        addToast('Test message', 'success');

        expect(toasts.value.length).toBe(1);
        expect(toasts.value[0].message).toBe('Test message');
        expect(toasts.value[0].type).toBe('success');
        expect(typeof toasts.value[0].id).toBe('number');
    });

    it('adds toast with default info type when no type specified', () => {
        const { toasts, addToast } = useToast();

        addToast('Test message');

        expect(toasts.value[0].type).toBe('info');
    });

    it('adds toast with error type', () => {
        const { toasts, addToast } = useToast();

        addToast('Error occurred', 'error');

        expect(toasts.value[0].type).toBe('error');
    });

    it('generates sequential unique IDs for multiple toasts', () => {
        const { toasts, addToast } = useToast();

        addToast('Message 1');
        addToast('Message 2');
        addToast('Message 3');

        const ids = toasts.value.map(t => t.id);
        expect(ids).toEqual([1, 2, 3]);
    });

    it('returns toast class based on type', () => {
        const { getToastClass } = useToast();

        expect(getToastClass('success')).toContain('bg-green-500');
        expect(getToastClass('error')).toContain('bg-red-500');
        expect(getToastClass('info')).toContain('bg-blue-500');
    });

    it('returns correct icon for each toast type', () => {
        const { getIcon } = useToast();

        const successIcon = getIcon('success');
        const errorIcon = getIcon('error');
        const infoIcon = getIcon('info');

        expect(successIcon).toBeDefined();
        expect(errorIcon).toBeDefined();
        expect(infoIcon).toBeDefined();
    });

    it('removes toast by id', () => {
        const { toasts, addToast, removeToast } = useToast();

        addToast('Message 1');
        addToast('Message 2');

        expect(toasts.value.length).toBe(2);

        removeToast(1);

        expect(toasts.value.length).toBe(1);
        expect(toasts.value[0].id).toBe(2);
    });

    it('handles removing non-existent toast id gracefully', () => {
        const { toasts, addToast, removeToast } = useToast();

        addToast('Message 1');

        removeToast(999);

        expect(toasts.value.length).toBe(1);
    });

    it('adds toast with custom duration', () => {
        const { toasts, addToast, removeToast } = useToast();

        vi.useFakeTimers();

        addToast('Auto-remove toast', 'success', 1000);

        expect(toasts.value.length).toBe(1);

        vi.advanceTimersByTime(1000);

        expect(toasts.value.length).toBe(0);

        vi.useRealTimers();
    });

    it('returns toast id from addToast', () => {
        const { addToast } = useToast();

        const id = addToast('Test message');

        expect(id).toBe(1);
    });

    it('handles multiple toasts with different types', () => {
        const { toasts, addToast } = useToast();

        addToast('Success message', 'success');
        addToast('Error message', 'error');
        addToast('Info message', 'info');

        expect(toasts.value.length).toBe(3);
        expect(toasts.value[0].type).toBe('success');
        expect(toasts.value[1].type).toBe('error');
        expect(toasts.value[2].type).toBe('info');
    });
});
