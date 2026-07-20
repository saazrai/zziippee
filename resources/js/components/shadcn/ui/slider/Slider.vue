<script setup lang="ts">
import { cn } from '@/lib/utils';
import { SliderRange, SliderRoot, SliderThumb, SliderTrack, useForwardPropsEmits } from 'radix-vue';
import { computed } from 'vue';

const props = defineProps({
    name: { type: String, required: false },
    defaultValue: { type: Array, required: false },
    modelValue: { type: Array, required: false },
    disabled: { type: Boolean, required: false },
    orientation: { type: String, required: false },
    dir: { type: String, required: false },
    inverted: { type: Boolean, required: false },
    min: { type: Number, required: false },
    max: { type: Number, required: false },
    step: { type: Number, required: false },
    minStepsBetweenThumbs: { type: Number, required: false },
    asChild: { type: Boolean, required: false },
    as: { type: null, required: false },
    class: { type: null, required: false },
});
const emits = defineEmits(['update:modelValue', 'valueCommit']);

const delegatedProps = computed(() => {
    const { ...delegated } = props;

    return delegated;
});

const forwarded = useForwardPropsEmits(delegatedProps, emits);
</script>

<template>
    <SliderRoot
        :class="
            cn(
                'relative flex w-full touch-none items-center select-none data-[orientation=vertical]:h-full data-[orientation=vertical]:w-2 data-[orientation=vertical]:flex-col',
                props.class,
            )
        "
        v-bind="forwarded"
    >
        <SliderTrack class="bg-secondary relative h-2 w-full grow overflow-hidden rounded-full data-[orientation=vertical]:w-2">
            <SliderRange class="bg-primary absolute h-full data-[orientation=vertical]:w-full" />
        </SliderTrack>
        <SliderThumb
            v-for="key in modelValue"
            :key="key"
            class="border-primary bg-background ring-offset-background focus-visible:ring-ring block h-5 w-5 rounded-full border-2 transition-colors focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-hidden disabled:pointer-events-none disabled:opacity-50"
        />
    </SliderRoot>
</template>
