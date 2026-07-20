<script setup lang="ts">
import { cn } from '@/lib/utils';
import { CalendarCell, useForwardProps } from 'radix-vue';
import { computed } from 'vue';

const props = defineProps({
    date: { type: null, required: true },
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
    <CalendarCell
        :class="
            cn(
                '[&:has([data-selected])]:bg-accent [&:has([data-selected][data-outside-view])]:bg-accent/50 relative h-9 w-9 p-0 text-center text-sm focus-within:relative focus-within:z-20 [&:has([data-selected])]:rounded-md',
                props.class,
            )
        "
        v-bind="forwardedProps"
    >
        <slot />
    </CalendarCell>
</template>
