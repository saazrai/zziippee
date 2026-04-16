<script setup lang="ts">
defineProps<{
    class?: string;
    asChild?: boolean;
    as?: string | object;
}>();
</script>

<template>
    <div
      :class="props.class"
      v-bind="props.as === 'div' ? {} : { as: props.as }"
     >
      <slot />
    </div>
</template>
