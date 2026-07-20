import {
    checkboxItemStyle,
    componentShowsLabelAbove,
    componentStyle,
    diagramBareWrapperStyle,
    radioButtonStyle,
    textInputControlStyle,
    zoomableStyle,
} from '@/components/pbq/utils/positioning';
import type {
    PBQ,
    PBQCheckboxItem,
    PBQComponent,
    PBQComponentType,
    PBQFirewallRulesContent,
    PBQOption,
    PBQRadioButton,
    PBQTerminalLogEntry,
    PBQZoomableImage,
} from '@/types/pbq';
import { type Ref, inject } from 'vue';

// ── Injection key ─────────────────────────────────────────────────────────────

export const PBQ_ENGINE_KEY = Symbol('pbq-engine') as symbol;

// ── Public interface ──────────────────────────────────────────────────────────

export interface PBQEngineContext {
    // ── Read-only state ──
    readonly usingPixels: Ref<boolean>;
    readonly isSubmitted: Ref<boolean>;
    readonly isReviewMode: Ref<boolean>;
    readonly isPreviewMode: Ref<boolean>;
    readonly isInputsDisabled: Ref<boolean>;
    readonly isThemeDark: Ref<boolean>;
    readonly pbq: PBQ;

    // ── Answers (read/write) ──
    readonly answers: Ref<Map<string, string[]>>;
    componentAnswers: (componentId: string) => string[];
    handleAnswerChange: (componentId: string, slotIndex: number, value: string) => void;

    // ── Positioning helper ──
    pos: (v: number) => string;

    // ── Style factories ──
    componentStyle: (c: PBQComponent) => Record<string, string>;
    radioButtonStyle: (btn: PBQRadioButton, comp: PBQComponent) => Record<string, string>;
    checkboxItemStyle: (cb: PBQCheckboxItem, comp: PBQComponent) => Record<string, string>;
    zoomableStyle: (zi: PBQZoomableImage) => Record<string, string>;
    textInputControlStyle: (c: PBQComponent) => Record<string, string>;
    diagramBareWrapperStyle: (c: PBQComponent) => Record<string, string>;
    componentShowsLabelAbove: (c: PBQComponent) => boolean;

    // ── Options ──
    getAvailableOptions: (component: PBQComponent, slotIndex: number) => PBQOption[];

    // ── Checkbox group ──
    handleCheckboxGroupChange: (componentId: string, cbId: string) => void;

    // ── Modals ──
    activeZoomId: Ref<string | null>;
    modals: PBQZoomableImage[];
    activeZoomImage: PBQZoomableImage | null;
    toggleZoom: (id: string) => void;

    // ── Terminal ──
    terminalLogsByKey: Record<string, PBQTerminalLogEntry[]>;
    setZoomTerminalLog: (zoomId: string, tabKey: string, entries: PBQTerminalLogEntry[]) => void;

    // ── Firewall modal ──
    firewallModalContent: PBQFirewallRulesContent | null;
    firewallModalRules: PBQFirewallRulesContent['rules'];
    firewallModalColumns: PBQFirewallRulesContent['columns'];
    activeFirewallPrefix: string;
    firewallCellId: (prefix: string, ruleId: string, colKey: string) => string;
    firewallColumnOptions: (colKey: string) => PBQOption[];
    firewallSelectedLabel: (ruleId: string, colKey: string) => string;
    isFirewallDropdownCorrect: (componentId: string) => boolean;
    resetActiveFirewallModalAnswers: () => void;

    // ── Component type resolution ──
    resolveComponentType: (component: PBQComponent) => PBQComponentType;
}

// ── Injector ──────────────────────────────────────────────────────────────────

export function usePBQEngine(): PBQEngineContext {
    const ctx = inject<PBQEngineContext>(PBQ_ENGINE_KEY);
    if (!ctx) throw new Error('usePBQEngine must be used within a PBQRenderer');
    return ctx;
}

// ── Factory (called by PBQRenderer to build the context) ──────────────────────

export function createPBQEngine(
    pbqRef: Ref<PBQ>,
    usingPixelsRef: Ref<boolean>,
    isSubmittedRef: Ref<boolean>,
    isReviewModeRef: Ref<boolean>,
    isPreviewModeRef: Ref<boolean>,
    isThemeDarkRef: Ref<boolean>,
    answersRef: Ref<Map<string, string[]>>,
    isInputsDisabledRef: Ref<boolean>,
    activeZoomIdRef: Ref<string | null>,
    modalsRef: Ref<PBQZoomableImage[]>,
    terminalLogsByKeyRef: Ref<Record<string, PBQTerminalLogEntry[]>>,
    firewallModalContentRef: Ref<PBQFirewallRulesContent | null>,
    firewallModalRulesRef: Ref<PBQFirewallRulesContent['rules']>,
    firewallModalColumnsRef: Ref<PBQFirewallRulesContent['columns']>,
    activeFirewallPrefixRef: Ref<string>,
    onHandleAnswerChange: (componentId: string, slotIndex: number, value: string) => void,
    onToggleZoom: (id: string) => void,
    onSetZoomTerminalLog: (zoomId: string, tabKey: string, entries: PBQTerminalLogEntry[]) => void,
    onResetActiveFirewallModalAnswers: () => void,
    onHandleCheckboxGroupChange: (componentId: string, cbId: string) => void,
    onGetAvailableOptions: (component: PBQComponent, slotIndex: number) => PBQOption[],
): PBQEngineContext {
    const pos = (v: number) => (usingPixelsRef.value ? `${v}px` : `${v}%`);

    const ctx: PBQEngineContext = {
        // ── Read-only state ──
        get usingPixels() {
            return usingPixelsRef;
        },
        get isSubmitted() {
            return isSubmittedRef;
        },
        get isReviewMode() {
            return isReviewModeRef;
        },
        get isPreviewMode() {
            return isPreviewModeRef;
        },
        get isInputsDisabled() {
            return isInputsDisabledRef;
        },
        get isThemeDark() {
            return isThemeDarkRef;
        },
        get pbq() {
            return pbqRef.value;
        },

        // ── Answers ──
        get answers() {
            return answersRef;
        },
        componentAnswers: (componentId: string) => answersRef.value.get(componentId) ?? [],
        handleAnswerChange: (componentId: string, slotIndex: number, value: string) => onHandleAnswerChange(componentId, slotIndex, value),

        // ── Positioning ──
        pos,
        componentStyle: (c) => componentStyle(c, usingPixelsRef.value),
        radioButtonStyle: (btn, comp) => radioButtonStyle(btn, comp, usingPixelsRef.value),
        checkboxItemStyle: (cb, comp) => checkboxItemStyle(cb, comp, usingPixelsRef.value),
        zoomableStyle: (zi) => zoomableStyle(zi, usingPixelsRef.value),
        textInputControlStyle: (c) => textInputControlStyle(c, usingPixelsRef.value),
        diagramBareWrapperStyle: (c) => diagramBareWrapperStyle(c, usingPixelsRef.value),
        componentShowsLabelAbove,

        // ── Options ──
        getAvailableOptions: (component, slotIndex) => onGetAvailableOptions(component, slotIndex),

        // ── Checkbox group ──
        handleCheckboxGroupChange: (componentId, cbId) => onHandleCheckboxGroupChange(componentId, cbId),

        // ── Modals ──
        get activeZoomId() {
            return activeZoomIdRef;
        },
        get modals() {
            return modalsRef.value;
        },
        get activeZoomImage() {
            return modalsRef.value.find((z) => z.id === activeZoomIdRef.value) ?? null;
        },
        toggleZoom: (id) => onToggleZoom(id),

        // ── Terminal ──
        get terminalLogsByKey() {
            return terminalLogsByKeyRef.value;
        },
        setZoomTerminalLog: (zoomId, tabKey, entries) => onSetZoomTerminalLog(zoomId, tabKey, entries),

        // ── Firewall modal ──
        get firewallModalContent() {
            return firewallModalContentRef.value;
        },
        get firewallModalRules() {
            return firewallModalRulesRef.value;
        },
        get firewallModalColumns() {
            return firewallModalColumnsRef.value;
        },
        get activeFirewallPrefix() {
            return activeFirewallPrefixRef.value;
        },
        firewallCellId: (prefix, ruleId, colKey) => `${prefix}${ruleId}_${colKey}`,
        firewallColumnOptions: (colKey) => {
            const fr = firewallModalContentRef.value;
            if (!fr) return [];
            const poolName = fr.column_option_groups[colKey];
            const pools = pbqRef.value.metadata?.option_groups ?? {};
            return poolName ? (pools[poolName] ?? []) : [];
        },
        firewallSelectedLabel: (ruleId, colKey) => {
            const prefix = activeFirewallPrefixRef.value;
            if (!prefix) return '';
            const cid = `${prefix}${ruleId}_${colKey}`;
            const v = answersRef.value.get(cid)?.[0] ?? '';
            const opts = ctx.firewallColumnOptions(colKey);
            return (opts.find((o) => o.value === v)?.label ?? v) || '—';
        },
        isFirewallDropdownCorrect: (componentId) => {
            const comp = pbqRef.value.components.find((x) => x.id === componentId);
            if (!comp?.correct_answers?.length) return false;
            const u = (answersRef.value.get(componentId)?.[0] ?? '').trim();
            return u === (comp.correct_answers[0] ?? '').trim();
        },
        resetActiveFirewallModalAnswers: () => onResetActiveFirewallModalAnswers(),

        // ── Component type resolution ──
        resolveComponentType: (component) => (component.type as PBQComponentType) ?? 'dropdown',
    };

    return ctx;
}
