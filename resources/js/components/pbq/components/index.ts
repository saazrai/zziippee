/**
 * PBQ Component Registry
 *
 * Maps the `PBQComponentType` string from JSON to the Vue component
 * that renders it. Use `resolveComponent(type)` to get the component.
 */
export { default as TextInput } from './TextInput.vue';
export { default as RadioGroup } from './RadioGroup.vue';
export { default as CheckboxGroup } from './CheckboxGroup.vue';
export { default as Dropdown } from './Dropdown.vue';
export { default as DragTarget } from './DragTarget.vue';
export { default as ScenarioPanel } from './ScenarioPanel.vue';
export { default as ZoomableOverlay } from './ZoomableOverlay.vue';
export { default as PBQModal } from './PBQModal.vue';
export { default as ResultsPanel } from './ResultsPanel.vue';
export { default as Terminal } from './Terminal.vue';
export { default as LogViewer } from './LogViewer.vue';
export { default as ImageViewer } from './ImageViewer.vue';
