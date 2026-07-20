<script setup lang="ts">
import { cn } from '@/lib/utils';
import { TagsInputItem, useForwardProps } from 'radix-vue';

import { computed } from 'vue';

const props = defineProps({
    value: { type: [String, Object], required: true },
    disabled: { type: Boolean, required: false },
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
    <TagsInputItem
        v-bind="forwardedProps"
        :class="
            cn(
                'bg-secondary data-[state=active]:ring-ring ring-offset-background flex h-6 items-center rounded data-[state=active]:ring-2 data-[state=active]:ring-offset-2',
                props.class,
            )
        "
    >
        <slot />
    </TagsInputItem>
</template>
