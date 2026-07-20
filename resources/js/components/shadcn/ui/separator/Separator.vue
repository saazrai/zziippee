<script setup lang="ts">
import { cn } from '@/lib/utils';
import { Separator } from 'radix-vue';
import { computed } from 'vue';

const props = defineProps({
    orientation: { type: String, required: false },
    decorative: { type: Boolean, required: false },
    asChild: { type: Boolean, required: false },
    as: { type: null, required: false },
    class: { type: null, required: false },
    label: { type: String, required: false },
});

const delegatedProps = computed(() => {
    const { ...delegated } = props;

    return delegated;
});
</script>

<template>
    <Separator
        v-bind="delegatedProps"
        :class="cn('bg-border relative shrink-0', props.orientation === 'vertical' ? 'h-full w-px' : 'h-px w-full', props.class)"
    >
        <span
            v-if="props.label"
            :class="
                cn(
                    'text-muted-foreground bg-background absolute top-1/2 left-1/2 flex -translate-x-1/2 -translate-y-1/2 items-center justify-center text-xs',
                    props.orientation === 'vertical' ? 'w-px px-1 py-2' : 'h-px px-2 py-1',
                )
            "
            >{{ props.label }}</span
        >
    </Separator>
</template>
