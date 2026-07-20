<script setup lang="ts">
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import { cn } from '@/lib/utils';

const props = defineProps({
    class: { type: null, required: false },
});
</script>

<template>
    <Separator data-sidebar="separator" :class="cn('bg-sidebar-border mx-2 w-auto', props.class)">
        <slot />
    </Separator>
</template>
