<template>
    <TransitionRoot as="template" :show="open">
        <div class="fixed inset-0 z-50">
            <DialogOverlay
                class="absolute inset-0 bg-black/50 backdrop-blur-sm data-[closed]:opacity-0 data-[enter]:duration-300 data-[leave]:duration-200 data-[enter]:ease-out data-[leave]:ease-in"
            />
            <div
                class="absolute inset-y-0 right-0 w-full sm:max-w-lg bg-white dark:bg-gray-900 shadow-xl transform data-[closed]:translate-x-full data-[enter]:duration-300 data-[leave]:duration-200 data-[enter]:ease-out data-[leave]:ease-in sm:rounded-l-lg"
                :class="classNames"
            >
                <slot />
            </div>
        </div>
    </TransitionRoot>
</template>

<script setup lang="ts">
import { DialogOverlay } from 'reka-ui';
import TransitionRoot from './TransitionRoot.vue';

defineProps<{
    open?: boolean;
    classNames?: string;
}>();
</script>
