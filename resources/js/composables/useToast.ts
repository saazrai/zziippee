import { ref, type Ref } from 'vue';

type ToastType = 'success' | 'error' | 'info';

interface Toast {
    id: number;
    message: string;
    type: ToastType;
}

export function useToast() {
    const toasts: Ref<Toast[]> = ref([]);
    let toastId = 0;

    const addToast = (message: string, type: ToastType = 'info', duration: number = 5000) => {
        const id = ++toastId;
        toasts.value.push({ id, message, type });

        setTimeout(() => {
            removeToast(id);
        }, duration);

        return id;
    };

    const removeToast = (id: number) => {
        const index = toasts.value.findIndex(t => t.id === id);
        if (index !== -1) {
            toasts.value.splice(index, 1);
        }
    };

    const getToastClass = (type: ToastType): string => {
        const bases = 'px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 transition-all duration-300';
        const types: Record<ToastType, string> = {
            success: 'bg-green-500 text-white',
            error: 'bg-red-500 text-white',
            info: 'bg-blue-500 text-white',
        };
        return `${bases} ${types[type]}`;
    };

    const getIcon = (type: ToastType): string => {
        const icons: Record<ToastType, string> = {
            success: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            error: 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            info: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        };
        return icons[type];
    };

    return {
        toasts,
        addToast,
        removeToast,
        getToastClass,
        getIcon,
    };
}
