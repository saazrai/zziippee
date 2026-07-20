<script setup lang="ts">
import { cn } from '@/lib/utils';
import { DrawerTitle } from 'vaul-vue';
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
</script>

<template>
    <DrawerTitle v-bind="delegatedProps" :class="cn('text-lg leading-none font-semibold tracking-tight', props.class)">
        <slot />
    </DrawerTitle>
</template>
