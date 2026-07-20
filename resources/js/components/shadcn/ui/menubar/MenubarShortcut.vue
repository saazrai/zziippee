<script setup lang="ts">
import { cn } from '@/lib/utils';

const props = defineProps<{ class?: string }>();
</script>

<template>
    <span :class="cn('text-muted-foreground ml-auto text-xs tracking-widest', props.class)">
        <slot />
    </span>
</template>
