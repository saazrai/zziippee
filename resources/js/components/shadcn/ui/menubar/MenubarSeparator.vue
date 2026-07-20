<script setup lang="ts">
import { cn } from '@/lib/utils';
import { MenubarSeparator, useForwardProps } from 'radix-vue';
import { computed } from 'vue';

const props = defineProps({
    asChild: { type: Boolean, required: false },
    as: { type: null, required: false },
    class: { type: null, required: false },
});

const delegatedProps = computed(() => {
    const { ...delegated } = props;

    return delegated;
});

const forwardedProps = useForwardProps(delegatedProps);
</script>

<template>
    <MenubarSeparator :class="cn('bg-muted -mx-1 my-1 h-px', props.class)" v-bind="forwardedProps" />
</template>
