<script setup lang="ts">
import Input from '@/components/shadcn/ui/input/Input.vue';
import { cn } from '@/lib/utils';

const props = defineProps({
    class: { type: null, required: false },
});
</script>

<template>
    <Input data-sidebar="input" :class="cn('bg-background focus-visible:ring-sidebar-ring h-8 w-full shadow-none focus-visible:ring-2', props.class)">
        <slot />
    </Input>
</template>
