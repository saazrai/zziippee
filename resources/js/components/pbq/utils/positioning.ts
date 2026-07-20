import type { PBQCheckboxItem, PBQComponent, PBQDragItem, PBQRadioButton, PBQZoomableImage } from '@/types/pbq';

/**
 * Convert a raw value to a CSS length string based on coordinate mode.
 */
export function pos(v: number, usingPixels: boolean): string {
    return usingPixels ? `${v}px` : `${v}%`;
}

/**
 * Position + size style for a component box on the diagram.
 *
 * Slot-array format: each slot carries its own x_percent / y_percent.
 * Legacy format: uses component.position / component.size.
 */
export function componentStyle(component: PBQComponent, usingPixels: boolean): Record<string, string> {
    if (component.slots && Array.isArray(component.slots) && component.slots.length > 0) {
        const firstSlot = component.slots[0] as Record<string, unknown>;
        return {
            left: `${firstSlot.x_percent}%`,
            top: `${firstSlot.y_percent}%`,
            width: 'auto',
            height: 'auto',
        };
    }

    return {
        left: pos(component.position?.x ?? 0, usingPixels),
        top: pos(component.position?.y ?? 0, usingPixels),
        width: pos(component.size?.width ?? 0, usingPixels),
        ...((component.size?.height ?? 0) > 0 ? { height: pos(component.size!.height, usingPixels) } : {}),
    };
}

/**
 * Position + size for one radio_group button (btn overrides parent size if set).
 */
export function radioButtonStyle(btn: PBQRadioButton, component: PBQComponent, usingPixels: boolean): Record<string, string> {
    const w = btn.size?.width ?? component.size.width;
    const h = btn.size?.height ?? component.size.height;
    return {
        left: pos(btn.position.x, usingPixels),
        top: pos(btn.position.y, usingPixels),
        width: pos(w, usingPixels),
        height: h > 0 ? pos(h, usingPixels) : pos(w, usingPixels),
    };
}

/**
 * Position + size for one checkbox_group item.
 */
export function checkboxItemStyle(cb: PBQCheckboxItem, component: PBQComponent, usingPixels: boolean): Record<string, string> {
    const w = cb.size?.width ?? component.size?.width ?? 16;
    const h = cb.size?.height ?? component.size?.height ?? 16;
    return {
        position: 'absolute' as const,
        left: pos(cb.position.x, usingPixels),
        top: pos(cb.position.y, usingPixels),
        width: pos(w, usingPixels),
        height: pos(h, usingPixels),
    };
}

/**
 * Position + size for an on-canvas drag item chip.
 */
export function diagramDragItemStyle(item: PBQDragItem, usingPixels: boolean): Record<string, string> {
    if (!item.position) return {};
    const w = item.size?.width ?? 420;
    const h = item.size?.height ?? 44;
    return {
        left: pos(item.position.x, usingPixels),
        top: pos(item.position.y, usingPixels),
        width: pos(w, usingPixels),
        height: pos(h, usingPixels),
    };
}

/**
 * Position + size for a zoomable image hotspot.
 */
export function zoomableStyle(zi: PBQZoomableImage, usingPixels: boolean): Record<string, string> {
    return {
        left: pos(zi.position.x, usingPixels),
        top: pos(zi.position.y, usingPixels),
        width: pos(zi.size.width, usingPixels),
        height: pos(zi.size.height, usingPixels),
    };
}

/**
 * Inline height / padding for diagram text_input when label_above is set.
 */
export function textInputControlStyle(component: PBQComponent, usingPixels: boolean): Record<string, string> {
    const h = component.size?.height ?? 0;
    if (h > 0) {
        return { height: pos(h, usingPixels) };
    }
    return {
        paddingTop: '0.25rem',
        paddingBottom: '0.25rem',
    };
}

/**
 * Wrapper style for bare label_above controls — strips height so the
 * label stacks above without shrinking the control.
 */
export function diagramBareWrapperStyle(component: PBQComponent, usingPixels: boolean): Record<string, string> {
    const style = componentStyle(component, usingPixels);
    if (!componentShowsLabelAbove(component)) {
        return style;
    }
    const rest = { ...style };
    delete (rest as Record<string, unknown>).height;
    return rest as Record<string, string>;
}

/** Mirror of PBQComponentBox `isLabelAbove`. */
export function componentShowsLabelAbove(component: PBQComponent): boolean {
    return !!component.label_above && !!component.label?.trim();
}
