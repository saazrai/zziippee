<script setup lang="ts">
import { cn } from '@/lib/utils';
import { CalendarHeadCell, useForwardProps } from 'radix-vue';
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
    <CalendarHeadCell :class="cn('text-muted-foreground w-9 rounded-md text-[0.8rem] font-normal', props.class)" v-bind="forwardedProps">
        <slot />
    </CalendarHeadCell>
</template>
