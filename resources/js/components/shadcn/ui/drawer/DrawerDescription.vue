<script setup lang="ts">
import { cn } from '@/lib/utils';
import { DrawerDescription } from 'vaul-vue';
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
    <DrawerDescription v-bind="delegatedProps" :class="cn('text-muted-foreground text-sm', props.class)">
        <slot />
    </DrawerDescription>
</template>
