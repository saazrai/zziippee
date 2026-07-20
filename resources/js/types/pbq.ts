// PBQ (Performance-Based Question) Type Definitions
// Production-grade CompTIA-style diagram-based assessments

// ─── Core PBQ Types ──────────────────────────────────────────────────────────

export type PBQType = 'diagram_control_mapping' | 'network_configuration' | 'architecture_fill_blank' | 'security_setup';

/**
 * Rendering type for an individual component.
 *   dropdown    — bare/card select element (default)
 *   checkbox    — single tick-box
 *   radio_group — mutual-exclusion group; each circle's position in radio_buttons child array
 *   drag_target    — drop zone; accepts items from drag_items. slots === 1 = single cell; slots > 1 = ordered stack inside one positioned box
 *   checkbox_group — multi-select group; each box position in checkboxes child array
 *   text_input     — free-form write-in field; correct_answers[0] is the expected string
 *                    (comparison is trimmed, case-insensitive)
 */
export type PBQComponentType =
    | 'dropdown'
    | 'checkbox'
    | 'radio_group'
    | 'drag_target'
    | 'drag_item'
    | 'checkbox_group'
    | 'text_input'
    | 'terminal'
    | 'log_viewer'
    | 'image_viewer';

/**
 * One tick-box inside a checkbox_group component.
 * All scoring metadata (correct_answers, justification) lives on the parent.
 */
export interface PBQCheckboxItem {
    id: string; // unique within the group; referenced in parent correct_answers
    position: Position;
    size?: Partial<Size>; // overrides parent component.size when set
}

/** One draggable chip — bank below diagram by default, or on-canvas when `position` is set */
export interface PBQDragItem {
    id: string;
    label: string;
    /** When set, chip shows this (e.g. "1") instead of `label`; use `label` for tooltips / review */
    chip_display?: string;
    /** Hex color override (e.g. "#5eead4"). When absent, renderer falls back to default teal. */
    color?: string;
    /** Pixel/percent position on the diagram. null = footer bank (not on canvas). */
    position?: Position | null;
    /** Chip box size; defaults applied in renderer when `position` is set */
    size?: Partial<Size>;
}

/**
 * One button inside a radio_group component.
 * Carries only position/size — all scoring metadata lives on the parent.
 */
export interface PBQRadioButton {
    value: string; // value emitted when this button is selected
    position: Position;
    size?: Partial<Size>; // optional override; falls back to parent component.size
}

/**
 * Visual style for radio_group buttons.
 *   "circle" (default) — circular radio button with a filled dot when selected.
 *   "square"           — square checkbox with a checkmark when selected,
 *                        matching diagram backgrounds that show □ checkbox controls.
 */
export type PBQRadioStyle = 'circle' | 'square';

export type PBQDifficulty = 'beginner' | 'intermediate' | 'advanced' | 'expert';
export type PBQScoringMethod = 'component_based' | 'slot_based' | 'hybrid';
export type PBQMode = 'practice' | 'exam' | 'review' | 'preview';
export type PBQSessionStatus = 'active' | 'submitted' | 'expired' | 'abandoned';

/** @deprecated Scenario is now a plain markdown string — this interface is no longer used */
export interface PBQScenario {
    title?: string;
    text: string;
    footer_note?: string;
}

/**
 * One row in an antivirus / system log viewer.
 */
export interface PBQLogRow {
    timestamp: string;
    level: 'Info' | 'Warn' | 'Error';
    message: string;
}

/**
 * Structured text content rendered inside a zoomable modal.
 *
 *   type "log"   — dark terminal-style antivirus/system log.
 *                  Requires `rows: PBQLogRow[]`.
 *
 *   type "table" — scrollable data table (e.g. firewall logs).
 *                  Requires `columns: string[]` and `rows: string[][]`.
 */
export type PBQLogContent = { type: 'log'; rows: PBQLogRow[] } | { type: 'table'; columns: string[]; rows: string[][] };

/**
 * Firewall ruleset editor inside a zoomable modal (CompTIA-style).
 * Component IDs must follow: `${component_id_prefix}${rule.id}_${column.key}` (e.g. fw1_dns_source).
 */
export interface PBQFirewallRuleRowDef {
    id: string;
    name: string;
}

export type PBQFirewallRulesContent = {
    type: 'firewall_rules';
    rules: PBQFirewallRuleRowDef[];
    columns: { key: string; label: string }[];
    /** Keys: column.key → option list key in metadata.option_groups */
    column_option_groups: Record<string, string>;
    /** Prefix for PBQComponent.id cells, e.g. "fw1_" → fw1_dns_source */
    component_id_prefix: string;
};

/** Interactive shell rendered by Terminal.vue (canvas, inline, or modal tab). */
export interface PBQTerminalCommandDef {
    pattern: string;
    response: string;
    isError?: boolean;
    condition?: string;
    alternativeResponse?: string;
}

/** Built-in simulations in Terminal.vue (JSON toggles each; omitted = enabled). */
export type PBQTerminalBuiltinKey = 'help' | 'ping' | 'nmap' | 'ifconfig' | 'nslookup' | 'whoami';

export type PBQTerminalContent = {
    type: 'terminal';
    /** Hint lines shown above the scrollback (e.g. allowed commands). */
    banner?: string[];
    /**
     * Full prompt override (e.g. `[user@host ~]$`). When omitted, prompt is built as `[root@{hostname} ~]#`.
     */
    prompt?: string;
    /** Simulated host label in the default prompt. Ignored when `prompt` is set. Default: server1 */
    hostname?: string;
    shell?: string;
    clearCommand?: string;
    /**
     * Regex → response overrides (runs before built-ins). Omit or use [] to rely entirely on built-ins + defaults.
     */
    commands?: PBQTerminalCommandDef[];
    errorMessages?: { commandNotFound?: string };
    /**
     * Line-by-line output is always used. When false, delays between lines are slightly longer; when true or omitted, faster cadence.
     */
    instant_output?: boolean;
    /**
     * Turn off built-ins you do not want in this scenario (e.g. a Windows CLI PBQ with no `ifconfig`).
     * Matching still runs from `commands` first; disabled built-ins are skipped.
     */
    builtins?: Partial<Record<PBQTerminalBuiltinKey, boolean>>;
    /**
     * Extra first tokens considered “installed” for error messaging when input does not match JSON or built-ins.
     * Use for verbs you only implement via `commands` patterns (e.g. `openssl`, `iptables`) so typos get a clear not-found line.
     */
    additional_shell_verbs?: string[];
    /**
     * Ping simulation: hostnames (lowercase) → IP. Users may ping these names or the IPs directly.
     * Built-in ping runs after JSON `commands` when `builtins.ping` is not false.
     */
    ping_targets?: Record<string, string>;
    /** Shown for public-Internet-style hostnames (e.g. example.com). Set per PBQ for policy/story; component default is a neutral unreachable line. */
    ping_external_message?: string;
    /** Shown when ping target is not internal and not treated as external (unresolvable). */
    ping_unknown_message?: string;
    /** Optional full ifconfig output; default is provided in the terminal component. */
    ifconfig_output?: string;
    /** Bare `whoami` output when built-in is enabled. Default: root */
    whoami_output?: string;
    /** Example host in bare `nmap` usage text. Default: hostname.local */
    nmap_usage_example?: string;
    /** When built-in `nmap <host>` hits a public-Internet-style target and JSON did not define a rule. */
    nmap_external_message?: string;
    /** When built-in `nmap <host>` cannot resolve the target. */
    nmap_unknown_message?: string;
};

/** One line in the terminal scrollback (Terminal.vue). */
export interface PBQTerminalLogEntry {
    /** Stable key for Vue list rendering (preserves scrollback across updates). */
    id: string;
    command: string;
    displayResponse: string;
    isError: boolean;
    isTyping?: boolean;
}

/** Union of modal body content for zoomable hotspots */
export type PBQZoomableContent = PBQLogContent | PBQFirewallRulesContent | PBQTerminalContent;

/**
 * Where a PBQComponent is rendered:
 *   diagram (default) — absolutely positioned on the canvas image.
 *   modal             — hosted inside a zoom modal tab (not on canvas).
 *   inline            — rendered below the diagram, full-width (not canvas-positioned).
 */
export type PBQComponentPlacement = { type: 'diagram' } | { type: 'modal'; modal_id: string; tab_id?: string } | { type: 'inline' };

/**
 * One tab inside a multi-tab zoom modal.
 * When `content` is present the tab renders structured data (log/table/firewall/terminal).
 * When `content` is absent the tab renders PBQComponents whose placement references this tab.
 */
export interface PBQModalTab {
    id: string;
    label: string;
    content?: PBQZoomableContent;
}

/**
 * Interaction style for a zoomable image hotspot.
 *
 *   "magnifier" (default) — shows a small magnifier badge pinned to the
 *                           bottom-right corner; the overlay itself is invisible.
 *
 *   "hotspot"             — the entire overlay is the interactive target.
 *                           Hover shows a ring + tint highlight so the icon
 *                           underneath visually becomes a button. No badge.
 *                           Matches the CompTIA exam interaction model.
 */
export type PBQZoomableStyle = 'magnifier' | 'hotspot';

export interface PBQZoomableImage {
    id: string;
    position: Position;
    size: Size;
    src?: string; // URL of a full-size image (used when content is absent)
    content?: PBQZoomableContent; // structured content rendered instead of an image (single-tab)
    tabs?: PBQModalTab[]; // multi-tab modal; when set, content is ignored
    label?: string; // caption shown in the modal header
    style?: PBQZoomableStyle; // interaction style; defaults to "magnifier"
    dialog_size?: Size; // inner dimensions of the modal canvas (set by builder)
}

export interface PBQ {
    id: string;
    type: PBQType;
    title: string;
    description: string;
    instructions: string;
    background_image: string;
    constraints: PBQConstraints;
    components: PBQComponent[];
    steps?: PBQStep[]; // optional — if absent, all components shown at once
    scenario?: string; // optional toggleable context panel (markdown text)
    modals?: PBQZoomableImage[]; // canvas hotspot overlays that open modal dialogs
    scoring: PBQScoring;
    metadata: PBQMetadata;
}

export interface PBQOption {
    value: string;
    label: string;
    hint?: string;
}

export interface PBQConstraints {
    unique_options: boolean;
    options_per_component: number;
    allow_partial_submission: boolean;
    show_hints_on_hover?: boolean;
    /** 'global' enforces uniqueness across all steps; 'step' only within a step */
    unique_options_scope?: 'global' | 'step';
    /**
     * Minimum number of components that must have an answer before Submit enables.
     * When absent, Submit requires ALL components to be answered (totalSlots).
     * When set, Submit enables as soon as completedSlots >= min_answers,
     * even if some components are left blank.
     * Counts any component with an answer toward this threshold (not limited to scorable).
     */
    min_answers?: number;
}

export interface PBQComponent {
    id: string;
    label: string;
    description: string;
    /** null only for drag_item components in the footer bank (no canvas position). */
    position: Position | null;
    size: Size;
    slots: number;
    correct_answers: string[];
    category?: string;
    options?: PBQOption[]; // component-level override options
    justification?: string; // shown in review mode below the component
    label_above?: boolean; // plain label above control (dropdown or diagram text_input)
    card?: boolean; // dropdown only: render as labelled card box instead of bare select
    type?: PBQComponentType; // defaults to 'dropdown'
    // ── radio_group fields ────────────────────────────────────────────────────
    radio_buttons?: PBQRadioButton[]; // child buttons; only when type === 'radio_group'
    radio_style?: PBQRadioStyle; // "circle" (default) or "square"
    // ── checkbox_group fields ─────────────────────────────────────────────────
    checkboxes?: PBQCheckboxItem[]; // child boxes;   only when type === 'checkbox_group'
    /**
     * When false, the component is shown and can be filled for learner practice,
     * but it does not count toward progress, submit requirements, or the score.
     */
    scorable?: boolean;
    // ── drag_item fields ──────────────────────────────────────────────────────
    /** drag_item: display text on the chip (falls back to label when absent) */
    chip_display?: string;
    /** drag_item: hex color override, e.g. "#5eead4" */
    color?: string;
    /** drag_item: when true, the chip can be placed in more than one target */
    reusable?: boolean;
    /** drag_target: when true, the order of placed chips is scored against correct_answers; when false (default), only the set matters */
    ordered?: boolean;
    /**
     * Where this component is rendered.
     *   Absent / { type: 'diagram' } — positioned on the canvas (default).
     *   { type: 'modal', modal_id, tab_id? } — hosted inside a zoom modal tab.
     *   { type: 'inline' } — rendered below the diagram, full-width.
     */
    placement?: PBQComponentPlacement;
    /** @deprecated Use placement: { type: 'modal' } instead. */
    hide_on_diagram?: boolean;
    /** Terminal simulator config. Required when type === 'terminal'. */
    terminal_content?: PBQTerminalContent;
    /** Initial value for slot 0 on load and after Reset All */
    default_answer?: string;
    /** Key into pbq.metadata.option_groups for dropdown options */
    option_group?: string;
    /** When set on `text_input`, non-empty values must match (client + server). Empty skips format check. */
    input_validation?: 'ipv4' | 'ipv6' | 'ipv4_or_ipv6';
    /** log_viewer: ordered column names, e.g. ["Timestamp", "Level", "Message"] */
    columns?: string[];
    /** log_viewer: data rows — each row is a map of column → value */
    rows?: Array<Record<string, string>>;
    /** image_viewer: URL or path of the image to display */
    image_src?: string;
    /** image_viewer: CSS object-fit behaviour (default: contain) */
    object_fit?: 'contain' | 'cover' | 'fill';
}

/** One logical section of a multi-step PBQ */
export interface PBQStep {
    id: string;
    title: string;
    instructions?: string;
    component_ids: string[]; // which components belong to this step
}

export interface Position {
    x: number;
    y: number;
}

export interface Size {
    width: number;
    height: number;
}

export interface PBQScoring {
    method: PBQScoringMethod;
    per_component_correct: number;
    per_component_partial: number;
    negative_marking: boolean;
    weight_by_category?: Record<string, number>;
}

export interface PBQMetadata {
    version: string;
    created_at?: string;
    tags?: string[];
    difficulty?: PBQDifficulty;
    estimated_time_minutes?: number;
    /** Named option pools; reference from components via option_group */
    option_groups?: Record<string, PBQOption[]>;
    /**
     * Raw CSS appended to the page while this PBQ is mounted.
     * Scope rules under `[data-pbq-id="your-pbq-id"]` to avoid leaking styles.
     */
    custom_css?: string;
    /**
     * Pixel/percent box for the “available items” list when using vuedraggable (Type3-style)
     * with a multi-slot drag_target. Omit or set `drag_bank_in_footer` to place the bank below the diagram.
     */
    drag_bank_bounds?: Position & Size;
    /** When true, Type3 available commands render in the footer under the image (same Sortable group as the zone). */
    drag_bank_in_footer?: boolean;
    /**
     * Max times a drag_item id may appear across all single-slot drag_target components (default 1).
     * Use when the same chip belongs in more than one zone (e.g. IP and Corporate Confidential).
     */
    drag_item_max_placements?: Record<string, number>;
    /**
     * Empty single-slot drag_target placeholder: `question_mark` = ? in a square (exam-style).
     */
    drag_target_empty_style?: 'default' | 'question_mark';
    /**
     * When true, bank chips (footer or on-canvas) stay available after drops so one item can fill
     * multiple zones without relying on `drag_item_max_placements`.
     */
    drag_bank_infinite?: boolean;
}

// ─── Session Types ────────────────────────────────────────────────────────────

export interface PBQSessionData {
    id: string;
    pbq_id: string;
    mode: PBQMode;
    status: PBQSessionStatus;
    answers: Record<string, string[]>; // componentId → slot values
    current_step: number;
    time_remaining: number | null; // seconds left (exam mode)
    started_at: string;
    expires_at: string | null;
    submitted_at: string | null;
    last_saved_at: string | null;
}

export interface StartSessionResponse {
    session: PBQSessionData;
}

export interface FetchSessionResponse {
    session: PBQSessionData;
}

// ─── Result Types ─────────────────────────────────────────────────────────────

/** Per-component breakdown included in results */
export interface PBQComponentDetail {
    component_id: string;
    component_label: string;
    correct_answers: string[];
    user_answers: string[];
    is_correct: boolean;
    is_skipped?: boolean;
    /** True when component.scorable === false — excluded from percentage */
    is_not_scored?: boolean;
    score: number;
    justification?: string;
}

/** Full result returned after submission */
export interface PBQDetailedResult {
    score: number;
    total: number;
    correct: number;
    incorrect: number;
    skipped?: number;
    breakdown: PBQComponentDetail[];
    message: string;
    time_taken?: number; // seconds
}

/** Legacy result shape (kept for backward compat with existing emit) */
export interface PBQResult {
    pbqId: string;
    score: number;
    total: number;
    correct: number;
    incorrect: number;
    details: LegacyPBQComponentDetail[];
    message: string;
}

export interface LegacyPBQComponentDetail {
    componentId: string;
    componentLabel: string;
    score: number;
    status: 'Correct' | 'Partial' | 'Incorrect';
    statusClass: string;
}

// ─── API Request/Response Types ───────────────────────────────────────────────

export interface PBQSubmitRequest {
    answers: Record<string, string[]>;
    session_id?: string;
    time_taken?: number;
}

export interface PBQSubmitResponse {
    success: boolean;
    result: PBQDetailedResult;
    attempt_id: number;
    message?: string;
}

export interface PBQListResponse {
    pbqs: PBQSummary[];
    total: number;
    page: number;
    perPage: number;
}

export interface PBQSaveProgressRequest {
    answers: Record<string, string[]>;
    current_step?: number;
}

export interface PBQSaveProgressResponse {
    success: boolean;
    session: PBQSessionData;
    last_saved_at: string;
}

// ─── Summary Types ────────────────────────────────────────────────────────────

export interface PBQSummary {
    id: string;
    title: string;
    type: PBQType;
    estimatedTimeMinutes: number;
    difficulty: PBQDifficulty;
}

// ─── Admin / Builder Types ────────────────────────────────────────────────────

export interface PBQAdminCreateInput {
    title: string;
    description: string;
    instructions: string;
    background_image: string;
    options: PBQOptionInput[];
    components: PBQComponentInput[];
    steps?: PBQStepInput[];
    scoring?: PBQScoringInput;
    metadata?: PBQMetadataInput;
}

export interface PBQOptionInput {
    value: string;
    label: string;
    hint?: string;
}

export interface PBQComponentInput {
    id: string;
    label: string;
    description: string;
    position: PositionInput;
    size: SizeInput;
    slots: number;
    correct_answers: string[];
    category?: string;
    justification?: string;
}

export interface PBQStepInput {
    id: string;
    title: string;
    instructions?: string;
    component_ids: string[];
}

export interface PositionInput {
    x: number;
    y: number;
    x_percentage?: number;
    y_percentage?: number;
}

export interface SizeInput {
    width: number;
    height: number;
    width_percentage?: number;
    height_percentage?: number;
}

export interface PBQScoringInput {
    method?: PBQScoringMethod;
    per_component_correct?: number;
    per_component_partial?: number;
    negative_marking?: boolean;
    weight_by_category?: Record<string, number>;
}

export interface PBQMetadataInput {
    version?: string;
    tags?: string[];
    difficulty?: PBQDifficulty;
    estimated_time_minutes?: number;
}

export interface PBQBuilderState {
    pbq?: PBQAdminCreateInput;
    backgroundImage?: string;
    isDragging?: boolean;
    selectedComponent?: string;
    componentPosition?: Position;
    componentSize?: Size;
}

// ─── Timer Types ──────────────────────────────────────────────────────────────

export interface TimerState {
    timeRemaining: number | null;
    isRunning: boolean;
    isExpired: boolean;
    formattedTime: string;
}

export interface TimerConfig {
    initialSeconds: number | null;
    autoSubmitOnExpiry: boolean;
    pauseOnBlur: boolean;
}
