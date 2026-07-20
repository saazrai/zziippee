<script setup lang="ts">
import { buttonVariants } from '@/components/shadcn/ui/button';
import { cn } from '@/lib/utils';
import { useVModel } from '@vueuse/core';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { DatePicker } from 'v-calendar';
import { computed, nextTick, onMounted, ref, useSlots } from 'vue';
import { isVCalendarSlot } from '.';

defineOptions({
    inheritAttrs: false,
});
const props = defineProps({
    modelValue: { type: [String, Number, Date, Object, null], required: false },
    modelModifiers: { type: Object, required: false },
    columns: { type: Number, required: false, default: 1 },
    type: { type: String, required: false, default: 'single' },
});
const emits = defineEmits(['update:modelValue']);

const modelValue = useVModel(props, 'modelValue', emits, {
    passive: true,
});

const datePicker = ref();
const calendarRef = computed(() => datePicker.value.calendarRef);

function handleNav(direction) {
    if (!calendarRef.value) return;

    if (direction === 'prev') calendarRef.value.movePrev();
    else calendarRef.value.moveNext();
}

onMounted(async () => {
    await nextTick();
    if (modelValue.value instanceof Date && calendarRef.value) calendarRef.value.focusDate(modelValue.value);
});

const $slots = useSlots();
const vCalendarSlots = computed(() => {
    return Object.keys($slots)
        .filter((name) => isVCalendarSlot(name))
        .reduce((obj, key) => {
            obj[key] = $slots[key];
            return obj;
        }, {});
});
</script>

<template>
    <div class="relative">
        <div v-if="$attrs.mode !== 'time'" class="absolute top-3 z-1 flex w-full justify-between px-4">
            <button
                :class="cn(buttonVariants({ variant: 'outline' }), 'h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100')"
                @click="handleNav('prev')"
            >
                <ChevronLeft class="h-4 w-4" />
            </button>
            <button
                :class="cn(buttonVariants({ variant: 'outline' }), 'h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100')"
                @click="handleNav('next')"
            >
                <ChevronRight class="h-4 w-4" />
            </button>
        </div>

        <DatePicker
            ref="datePicker"
            v-bind="$attrs"
            v-model="modelValue"
            :model-modifiers="modelModifiers"
            class="calendar"
            trim-weeks
            :transition="'none'"
            :columns="columns"
        >
            <template v-for="slot of vCalendarSlots" #[slot]="scope">
                <slot :name="slot" v-bind="scope" />
            </template>

            <template #nav-prev-button>
                <ChevronLeft />
            </template>

            <template #nav-next-button>
                <ChevronRight />
            </template>
        </DatePicker>
    </div>
</template>

<style lang="css">
.calendar {
    padding: 0.75rem;
    text-align: center;
}
.calendar .vc-pane-layout {
    display: grid;
    gap: 1rem;
    @media (max-width: 640px) {
        grid-template-columns: 1fr;
    }
}
.calendar .vc-title {
    font-size: 0.875rem;
    font-weight: 500;
    position: relative;
    z-index: 20;
}
.vc-popover-content-wrapper .vc-popover-content {
    margin-top: 0.75rem;
    border-radius: 0.375rem;
    max-width: 20rem;
    border: 1px solid var(--border);
    background-color: var(--background);
}
.vc-popover-content-wrapper .vc-nav-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem;
}
.vc-popover-content-wrapper .vc-nav-items {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
    padding: 0.5rem;
}
.vc-popover-content-wrapper .vc-nav-items .vc-nav-item {
    border-radius: 0.375rem;
    padding: 0.25rem 0.5rem;
}
.vc-popover-content-wrapper .vc-nav-items .vc-nav-item:hover {
    color: var(--muted-foreground);
    background-color: var(--muted);
}
.vc-popover-content-wrapper .vc-nav-items .vc-nav-item.is-active {
    background-color: var(--primary);
    color: var(--primary-foreground);
}
.calendar .vc-pane-header-wrapper {
    display: none;
}
.calendar .vc-weeks {
    margin-top: 1rem;
}
.calendar .vc-weekdays {
    justify-items: center;
}
.calendar .vc-weekday {
    color: var(--muted-foreground);
    border-radius: 0.375rem;
    font-weight: 400;
    font-size: 0.8rem;
}
.calendar .vc-weeks {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    > div {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
}
.calendar .vc-day:has(.vc-highlights) {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}
.calendar .vc-day.is-today:not(:has(.vc-day-layer)) .vc-day-content {
    background-color: var(--secondary);
    color: var(--primary);
    border-radius: 0.375rem;
}
.calendar .vc-day:has(.vc-highlight-base-start) {
    border-top-left-radius: 0.375rem;
    border-bottom-left-radius: 0.375rem;
}
.calendar .vc-day:has(.vc-highlight-base-end) {
    border-top-right-radius: 0.375rem;
    border-bottom-right-radius: 0.375rem;
}
.calendar .vc-day:has(.vc-highlight-bg-outline):not(:has(.vc-highlight-base-start)):not(:has(.vc-highlight-base-end)) {
    border-radius: 0.375rem;
}
.calendar .vc-day-content {
    text-align: center;
    font-size: 0.875rem;
    padding: 0;
    position: relative;
    &:focus-within {
        position: relative;
        z-index: 20;
    }
    display: inline-flex;
    align-items: center;
    justify-content: center;
    ring-offset-color: var(--background);
    &:hover {
        transition: color, background-color;
    }
    &:focus-visible {
        outline: none;
        ring-color: var(--ring);
        ring-width: 2px;
        ring-offset-width: 2px;
    }
    &:hover {
        background-color: var(--accent);
        color: var(--accent-foreground);
    }
    height: 2.25rem;
    width: 2.25rem;
    font-weight: 400;
    [aria-selected] {
        opacity: 1;
    }
    user-select: none;
}
.calendar .vc-day-content:not(.vc-highlight-content-light) {
    border-radius: 0.375rem;
}
.calendar .is-not-in-month:not(:has(.vc-highlight-content-solid)):not(:has(.vc-highlight-content-light)):not(:has(.vc-highlight-content-outline)),
.calendar .vc-disabled {
    color: var(--muted-foreground);
    opacity: 0.5;
}
.calendar .vc-highlight-content-solid,
.calendar .vc-highlight-content-outline {
    background-color: var(--primary);
    color: var(--primary-foreground);
    &:hover {
        background-color: var(--primary);
        color: var(--primary-foreground);
    }
    &:focus {
        background-color: var(--primary);
        color: var(--primary-foreground);
    }
}
.calendar .vc-highlight-content-light {
    background-color: var(--accent);
    color: var(--accent-foreground);
}
.calendar .vc-pane-container.in-transition {
    overflow: hidden;
}
.calendar .vc-pane-container {
    width: 100%;
    position: relative;
}
:root {
    --vc-slide-translate: 22px;
    --vc-slide-duration: 0.15s;
    --vc-slide-timing: ease;
}

.calendar .vc-fade-enter-active,
.calendar .vc-fade-leave-active,
.calendar .vc-slide-left-enter-active,
.calendar .vc-slide-left-leave-active,
.calendar .vc-slide-right-enter-active,
.calendar .vc-slide-right-leave-active,
.calendar .vc-slide-up-enter-active,
.calendar .vc-slide-up-leave-active,
.calendar .vc-slide-down-enter-active,
.calendar .vc-slide-down-leave-active,
.calendar .vc-slide-fade-enter-active,
.calendar .vc-slide-fade-leave-active {
    transition:
        opacity var(--vc-slide-duration) var(--vc-slide-timing),
        -webkit-transform var(--vc-slide-duration) var(--vc-slide-timing);
    transition:
        transform var(--vc-slide-duration) var(--vc-slide-timing),
        opacity var(--vc-slide-duration) var(--vc-slide-timing);
    transition:
        transform var(--vc-slide-duration) var(--vc-slide-timing),
        opacity var(--vc-slide-duration) var(--vc-slide-timing),
        -webkit-transform var(--vc-slide-duration) var(--vc-slide-timing);
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    pointer-events: none;
}

.calendar .vc-none-leave-active,
.calendar .vc-fade-leave-active,
.calendar .vc-slide-left-leave-active,
.calendar .vc-slide-right-leave-active,
.calendar .vc-slide-up-leave-active,
.calendar .vc-slide-down-leave-active {
    position: absolute !important;
    width: 100%;
}

.calendar .vc-none-enter-from,
.calendar .vc-none-leave-to,
.calendar .vc-fade-enter-from,
.calendar .vc-fade-leave-to,
.calendar .vc-slide-left-enter-from,
.calendar .vc-slide-left-leave-to,
.calendar .vc-slide-right-enter-from,
.calendar .vc-slide-right-leave-to,
.calendar .vc-slide-up-enter-from,
.calendar .vc-slide-up-leave-to,
.calendar .vc-slide-down-enter-from,
.calendar .vc-slide-down-leave-to,
.calendar .vc-slide-fade-enter-from,
.calendar .vc-slide-fade-leave-to {
    opacity: 0;
}

.calendar .vc-slide-left-enter-from,
.calendar .vc-slide-right-leave-to,
.calendar .vc-slide-fade-enter-from.direction-left,
.calendar .vc-slide-fade-leave-to.direction-left {
    -webkit-transform: translateX(var(--vc-slide-translate));
    transform: translateX(var(--vc-slide-translate));
}

.calendar .vc-slide-right-enter-from,
.calendar .vc-slide-left-leave-to,
.calendar .vc-slide-fade-enter-from.direction-right,
.calendar .vc-slide-fade-leave-to.direction-right {
    -webkit-transform: translateX(calc(-1 * var(--vc-slide-translate)));
    transform: translateX(calc(-1 * var(--vc-slide-translate)));
}

.calendar .vc-slide-up-enter-from,
.calendar .vc-slide-down-leave-to,
.calendar .vc-slide-fade-enter-from.direction-top,
.calendar .vc-slide-fade-leave-to.direction-top {
    -webkit-transform: translateY(var(--vc-slide-translate));
    transform: translateY(var(--vc-slide-translate));
}

.calendar .vc-slide-down-enter-from,
.calendar .vc-slide-up-leave-to,
.calendar .vc-slide-fade-enter-from.direction-bottom,
.calendar .vc-slide-fade-leave-to.direction-bottom {
    -webkit-transform: translateY(calc(-1 * var(--vc-slide-translate)));
    transform: translateY(calc(-1 * var(--vc-slide-translate)));
}
/**
 * Timepicker styles
 */
.vc-time-picker {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.5rem;
}
.vc-time-picker.vc-invalid {
    pointer-events: none;
    opacity: 0.5;
}
.vc-time-picker.vc-attached {
    border-top: 1px solid var(--secondary);
    margin-top: 0.5rem;
}
.vc-time-picker > * + * {
    margin-top: 0.25rem;
}
.vc-time-header {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    margin-top: 0.25rem;
    padding-left: 0.25rem;
    padding-right: 0.25rem;
    line-height: 1.5;
}
.vc-time-select-group {
    display: inline-flex;
    align-items: center;
    padding-left: 0.25rem;
    padding-right: 0.25rem;
    border-radius: 0.375rem;
    background-color: var(--primary-foreground);
    border: 1px solid var(--secondary);
}
.vc-time-select-group .vc-base-icon {
    margin-right: 0.25rem;
    color: var(--primary);
    stroke: var(--primary);
}
.vc-time-select-group select {
    background-color: var(--primary-foreground);
    padding: 0.25rem;
    appearance: none;
    outline: none;
    text-align: center;
}
.vc-time-weekday {
    color: var(--muted-foreground);
    letter-spacing: 0.025em;
}
.vc-time-month {
    color: var(--primary);
    margin-left: 0.5rem;
}
.vc-time-day {
    color: var(--primary);
    margin-left: 0.25rem;
}
.vc-time-year {
    color: var(--muted-foreground);
    margin-left: 0.5rem;
}
.vc-time-colon {
    margin-bottom: 0.125rem;
}
.vc-time-decimal {
    margin-left: 0.125rem;
}
</style>
