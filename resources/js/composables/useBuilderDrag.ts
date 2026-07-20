import type { BuilderComponent, BuilderModal } from '@/types/builder';
import type { Ref } from 'vue';

/**
 * Pure mouse-math drag and resize operations for the PBQ builder canvas.
 * All functions attach/detach their own mousemove+mouseup listeners and
 * mutate the passed component/modal directly — no Vue reactivity plumbing needed.
 */
export function useBuilderDrag(
    selectedComponent: Ref<string | null>,
    imageNaturalSize: Ref<{ width: number; height: number }>,
    editingModal: Ref<BuilderModal | null>,
    isDirty: Ref<boolean>,
    selectModal: (id: string) => void,
) {
    // ── Canvas component drag ─────────────────────────────────────────────────────

    function startDrag(e: MouseEvent, comp: BuilderComponent) {
        selectedComponent.value = comp.id;
        const startX = e.clientX;
        const startY = e.clientY;
        const origX = comp.position.x;
        const origY = comp.position.y;
        const w = comp.size?.width ?? 0;
        const h = comp.size?.height ?? 0;

        function onMove(ev: MouseEvent) {
            const maxX = imageNaturalSize.value.width > 0 ? imageNaturalSize.value.width - w : 9999;
            const maxY = imageNaturalSize.value.height > 0 ? imageNaturalSize.value.height - h : 9999;
            comp.position.x = Math.round(Math.max(0, Math.min(maxX, origX + ev.clientX - startX)));
            comp.position.y = Math.round(Math.max(0, Math.min(maxY, origY + ev.clientY - startY)));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    // ── Canvas component resize (bottom-right handle) ─────────────────────────────

    function startResize(e: MouseEvent, comp: BuilderComponent) {
        const startX = e.clientX;
        const startY = e.clientY;
        const origW = comp.size?.width ?? 80;
        const origH = comp.size?.height ?? 28;

        function onMove(ev: MouseEvent) {
            if (!comp.size) comp.size = { width: origW, height: origH };
            comp.size.width = Math.max(30, Math.round(origW + ev.clientX - startX));
            comp.size.height = Math.max(14, Math.round(origH + ev.clientY - startY));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    function clampPosition(comp: BuilderComponent) {
        const maxX = imageNaturalSize.value.width > 0 ? imageNaturalSize.value.width - (comp.size?.width ?? 0) : 9999;
        const maxY = imageNaturalSize.value.height > 0 ? imageNaturalSize.value.height - (comp.size?.height ?? 0) : 9999;
        comp.position.x = Math.round(Math.max(0, Math.min(maxX, comp.position.x)));
        comp.position.y = Math.round(Math.max(0, Math.min(maxY, comp.position.y)));
    }

    // ── Modal interior component drag ─────────────────────────────────────────────

    function startModalCompDrag(e: MouseEvent, comp: BuilderComponent) {
        selectedComponent.value = comp.id;
        const startX = e.clientX;
        const startY = e.clientY;
        const origX = comp.position.x;
        const origY = comp.position.y;

        function onMove(ev: MouseEvent) {
            const maxW = editingModal.value?.dialog_size?.width ?? 700;
            const maxH = editingModal.value?.dialog_size?.height ?? 500;
            comp.position.x = Math.round(Math.max(0, Math.min(maxW - (comp.size?.width ?? 0), origX + ev.clientX - startX)));
            comp.position.y = Math.round(Math.max(0, Math.min(maxH - (comp.size?.height ?? 0), origY + ev.clientY - startY)));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    // ── Modal dialog resize ───────────────────────────────────────────────────────

    function startResizeModalDialog(e: MouseEvent) {
        if (!editingModal.value) return;
        const modal = editingModal.value;
        const startX = e.clientX;
        const startY = e.clientY;
        const origW = modal.dialog_size?.width ?? 700;
        const origH = modal.dialog_size?.height ?? 500;

        function onMove(ev: MouseEvent) {
            if (!modal.dialog_size) modal.dialog_size = { width: origW, height: origH };
            modal.dialog_size.width = Math.max(320, Math.round(origW + ev.clientX - startX));
            modal.dialog_size.height = Math.max(200, Math.round(origH + ev.clientY - startY));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    // ── 8-handle Keynote-style resize for modal canvas components ─────────────────

    function startHandleResize(e: MouseEvent, comp: BuilderComponent, handle: string, maxW = 9999, maxH = 9999) {
        selectedComponent.value = comp.id;
        const startX = e.clientX;
        const startY = e.clientY;
        const origX = comp.position?.x ?? 0;
        const origY = comp.position?.y ?? 0;
        const origW = comp.size?.width ?? 120;
        const origH = comp.size?.height ?? 32;

        function onMove(ev: MouseEvent) {
            const dx = ev.clientX - startX;
            const dy = ev.clientY - startY;
            if (!comp.size) comp.size = { width: origW, height: origH };
            if (!comp.position) comp.position = { x: origX, y: origY };

            if (handle.includes('r')) comp.size.width = Math.max(30, Math.min(maxW - origX, Math.round(origW + dx)));
            if (handle.includes('l')) {
                const newW = Math.max(30, Math.round(origW - dx));
                comp.position.x = Math.max(0, Math.round(origX + origW - newW));
                comp.size.width = newW;
            }
            if (handle.includes('b')) comp.size.height = Math.max(14, Math.min(maxH - origY, Math.round(origH + dy)));
            if (handle.includes('t')) {
                const newH = Math.max(14, Math.round(origH - dy));
                comp.position.y = Math.max(0, Math.round(origY + origH - newH));
                comp.size.height = newH;
            }
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    // ── Modal hotspot drag & resize ───────────────────────────────────────────────

    function startDragModal(e: MouseEvent, modal: BuilderModal) {
        selectModal(modal.id);
        const startX = e.clientX;
        const startY = e.clientY;
        const origX = modal.position.x;
        const origY = modal.position.y;
        const w = modal.size?.width ?? 0;
        const h = modal.size?.height ?? 0;

        function onMove(ev: MouseEvent) {
            const maxX = imageNaturalSize.value.width > 0 ? imageNaturalSize.value.width - w : 9999;
            const maxY = imageNaturalSize.value.height > 0 ? imageNaturalSize.value.height - h : 9999;
            modal.position.x = Math.round(Math.max(0, Math.min(maxX, origX + ev.clientX - startX)));
            modal.position.y = Math.round(Math.max(0, Math.min(maxY, origY + ev.clientY - startY)));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    function startResizeModal(e: MouseEvent, modal: BuilderModal) {
        const startX = e.clientX;
        const startY = e.clientY;
        const origW = modal.size?.width ?? 80;
        const origH = modal.size?.height ?? 40;

        function onMove(ev: MouseEvent) {
            if (!modal.size) modal.size = { width: origW, height: origH };
            modal.size.width = Math.max(40, Math.round(origW + ev.clientX - startX));
            modal.size.height = Math.max(20, Math.round(origH + ev.clientY - startY));
            isDirty.value = true;
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    }

    return {
        startDrag,
        startResize,
        clampPosition,
        startModalCompDrag,
        startResizeModalDialog,
        startHandleResize,
        startDragModal,
        startResizeModal,
    };
}
