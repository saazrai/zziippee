# PBQ Authoring Guide

How to design and write Performance-Based Questions (PBQs) as JSON files.

---

## What is a PBQ?

A PBQ is a diagram-based interactive question. A background image (SVG, PNG, JPG) serves as the canvas. Interactive components — dropdowns, radio buttons, checkboxes, text inputs, drag-and-drop zones, terminals — are layered on top of it using pixel coordinates. Clicking a hotspot region opens a modal with additional interactive content.

The entire question is described in a single JSON file. The renderer reads that file and assembles the question entirely client-side.

---

## Quick-Start Template

```json
{
  "id": "my-question-001",
  "type": "network_configuration",
  "title": "Configure the Perimeter Firewall",
  "description": "Short one-liner shown in listings.",
  "instructions": "Set the correct <strong>action</strong> for each firewall rule.",
  "background_image": "/images/pbq/my-diagram.svg",
  "background_containers": { "use_percentage": false, "width": 0, "height": 0 },
  "constraints": {
    "unique_options": false,
    "options_per_component": 1,
    "allow_partial_submission": false,
    "min_answers": 2
  },
  "options": [],
  "components": [
    {
      "id": "rule_action",
      "label": "Rule Action",
      "description": "",
      "type": "dropdown",
      "position": { "x": 120, "y": 80 },
      "size": { "width": 180, "height": 36 },
      "slots": 1,
      "correct_answers": ["deny"],
      "justification": "Inbound ICMP from untrusted sources should be denied at the perimeter."
    }
  ],
  "scoring": {
    "method": "component_based",
    "per_component_correct": 1,
    "per_component_partial": 0.5,
    "negative_marking": false
  },
  "metadata": {
    "version": "1.0",
    "difficulty": "intermediate",
    "estimated_time_minutes": 5,
    "option_groups": {
      "fw_action": [
        { "value": "permit", "label": "PERMIT" },
        { "value": "deny",   "label": "DENY" }
      ]
    }
  }
}
```

---

## Top-Level Fields

| Field | Required | Notes |
|---|---|---|
| `id` | Yes | Unique string, used as the DB lookup key and CSS scope anchor |
| `type` | Yes | One of: `diagram_control_mapping`, `network_configuration`, `architecture_fill_blank`, `security_setup` |
| `title` | Yes | Shown in the header |
| `description` | Yes | Short blurb for listings |
| `instructions` | Yes | Rendered as HTML in the header (safe subset via DOMPurify) |
| `background_image` | Yes | Path from `/public/` root, e.g. `/images/pbq/my-diagram.png` |
| `background_containers` | Yes | Always use `{"use_percentage": false, "width": 0, "height": 0}` for pixel mode |
| `scenario` | No | Collapsible context panel shown to the learner |
| `constraints` | Yes | Submit gate and uniqueness rules |
| `zoomable_images` | No | Clickable hotspot regions that open a modal |
| `drag_items` | No | Chips for drag-and-drop zones |
| `options` | Yes | Leave as `[]` — use `metadata.option_groups` instead |
| `components` | Yes | Array of interactive controls |
| `scoring` | Yes | Scoring algorithm config |
| `metadata` | Yes | Version, difficulty, option pools, custom CSS, drag settings |

### `background_containers`

Always set `use_percentage: false`. The renderer reads the image's natural pixel dimensions from the DOM after load and uses them as the coordinate space. No hardcoded width/height needed.

### `scenario`

```json
"scenario": {
  "title": "Network Topology",
  "text": "The corp network has three VLANs: Management (10.0.0.0/24), Users (192.168.1.0/24), and DMZ (172.16.0.0/24). All inter-VLAN traffic passes through the edge firewall."
}
```

Opens as a side panel. The learner can toggle it at any time.

### `constraints`

```json
"constraints": {
  "unique_options": false,
  "options_per_component": 1,
  "allow_partial_submission": false,
  "min_answers": 4
}
```

- `unique_options` — when `true`, once a value is selected by any component, it is removed from every other component's dropdown. Use for "assign each label exactly once" questions.
- `allow_partial_submission` — when `true`, Submit is enabled as soon as one component is answered.
- `min_answers` — minimum number of **diagram-placed visible components** that must be answered before Submit enables. Modal-placed and inline components do **not** count. Omit to require all components.

---

## Coordinate System

All positions are **pixel coordinates** relative to the background image's natural size.

- `position.x` — distance from the left edge of the image
- `position.y` — distance from the top edge of the image
- `size.width` / `size.height` — bounding box of the component

To find the right coordinates, open the SVG in a vector editor (Inkscape, Figma, Illustrator) and read off x/y pixel values. For raster backgrounds, use any image editor.

**Tip:** Set `size.height: 0` on text_input to let the component auto-size vertically.

---

## Component Types

Every component shares these base fields:

```json
{
  "id": "unique_id",
  "label": "Human-readable label",
  "description": "Internal note — not shown to the learner",
  "type": "dropdown",
  "position": { "x": 0, "y": 0 },
  "size": { "width": 0, "height": 0 },
  "slots": 1,
  "correct_answers": ["expected_value"],
  "justification": "Shown in review mode after submission.",
  "scorable": true
}
```

- `correct_answers` — array of expected values. For most types it contains one string. For `checkbox_group` it lists all required IDs.
- `justification` — shown to the learner in review mode below the component.
- `scorable: false` — the component renders and accepts input but is excluded from the score, progress count, and submit gate. Use for practice-only fields.

---

### dropdown

The most common type. Renders as a `<select>`.

```json
{
  "id": "auth_method",
  "label": "Authentication Method",
  "type": "dropdown",
  "position": { "x": 24, "y": 42 },
  "size": { "width": 240, "height": 36 },
  "slots": 1,
  "option_group": "auth_options",
  "default_answer": "ldap",
  "correct_answers": ["saml"],
  "justification": "SAML 2.0 is the only federated SSO protocol listed."
}
```

**Card mode vs bare mode**

- `label` is non-empty → renders with a labelled card header above the select
- `label: ""` → bare select (no card), use when the diagram itself provides the label context
- `label_above: true` → plain text label floats above the select (no card border); combine with `custom_css` to make the label text white on dark backgrounds

**Options source (pick one)**

1. `option_group: "pool_name"` — references a named pool in `metadata.option_groups`. Preferred; lets multiple components share the same list.
2. `options: [...]` — inline options array on the component itself.
3. Top-level `options: [...]` — fallback pool (rarely needed; leave top-level as `[]`).

---

### radio_group

A set of mutually exclusive buttons. The learner picks exactly one.

```json
{
  "id": "protocol_choice",
  "label": "",
  "type": "radio_group",
  "radio_style": "circle",
  "position": { "x": 24, "y": 200 },
  "size": { "width": 18, "height": 18 },
  "slots": 1,
  "radio_buttons": [
    { "value": "tcp",  "position": { "x": 24,  "y": 200 } },
    { "value": "udp",  "position": { "x": 130, "y": 200 } },
    { "value": "icmp", "position": { "x": 236, "y": 200 } }
  ],
  "correct_answers": ["tcp"],
  "justification": "TCP is the only reliable, connection-oriented option."
}
```

- `radio_style`: `"circle"` (filled dot) or `"square"` (checkmark in a square box). Match whatever symbol is drawn on your background image.
- Each button in `radio_buttons` carries a `value` (what is submitted) and its own `position`. The parent's `size` applies to all buttons unless overridden per-button with `"size": { "width": N, "height": N }`.
- Parent `position` is only used as the component's hover/click target for the first button. Set it to the same coords as `radio_buttons[0].position`.

---

### checkbox_group

Multiple independent tick boxes. The learner can select any combination.

```json
{
  "id": "threat_types",
  "label": "",
  "type": "checkbox_group",
  "position": { "x": 24, "y": 340 },
  "size": { "width": 20, "height": 20 },
  "slots": 1,
  "checkboxes": [
    { "id": "malware",    "position": { "x": 24, "y": 340 } },
    { "id": "phishing",   "position": { "x": 24, "y": 372 } },
    { "id": "ransomware", "position": { "x": 24, "y": 404 } }
  ],
  "correct_answers": ["malware", "ransomware"],
  "justification": "Malware and ransomware directly compromise data confidentiality."
}
```

- Checkbox items use `id` (not `value`) — this is different from radio buttons.
- `correct_answers` is the exact set of `id` values that must be selected. Order does not matter.
- Scoring is proportional: selecting 1 of 2 correct items gives 0.5 points (when `per_component_partial` > 0).

---

### text_input

A free-form text field. Answers are compared case-insensitively with leading/trailing whitespace trimmed.

```json
{
  "id": "gateway_ip",
  "label": "Default Gateway",
  "type": "text_input",
  "label_above": true,
  "input_validation": "ipv4",
  "position": { "x": 420, "y": 500 },
  "size": { "width": 220, "height": 0 },
  "slots": 1,
  "correct_answers": ["10.0.0.1"],
  "justification": "The management VLAN gateway is 10.0.0.1."
}
```

- `label_above: true` — render the label as text above the input (add `custom_css` to make it white on dark backgrounds; see Metadata section).
- `input_validation`: `"ipv4"`, `"ipv6"`, or `"ipv4_or_ipv6"` — validates the format client-side before submit. Leave absent for free text.
- Multiple accepted spellings: `"correct_answers": ["sec-gw-01.corp.local", "sec-gw-01"]` — the first non-empty match wins.

---

### drag_target

A drop zone that accepts a drag item from the bank.

```json
{
  "id": "zone_containment",
  "label": "Containment",
  "type": "drag_target",
  "position": { "x": 24, "y": 620 },
  "size": { "width": 220, "height": 88 },
  "slots": 1,
  "correct_answers": ["drag_isolate"],
  "justification": "Isolating the infected host is the first containment action."
}
```

- `slots: 1` — single-slot zone (one chip accepted).
- `correct_answers` — the `id` of the drag item that belongs here.
- Drag items are defined in the top-level `drag_items` array (see Drag-and-Drop section).

---

### terminal

An interactive shell simulator rendered on the canvas or below it.

```json
{
  "id": "inline_shell",
  "label": "",
  "type": "terminal",
  "placement": { "type": "inline" },
  "position": { "x": 0, "y": 0 },
  "size": { "width": 826, "height": 300 },
  "slots": 1,
  "scorable": false,
  "terminal_content": {
    "type": "terminal",
    "hostname": "lab-01",
    "instant_output": true,
    "banner": ["Lab shell — type 'help' for commands"],
    "commands": [
      { "pattern": "^ls\\s*$", "response": "config/  logs/  README.md" }
    ],
    "ping_targets": { "gateway": "10.0.0.1" }
  }
}
```

`terminal_content` fields:

| Field | Notes |
|---|---|
| `type` | Always `"terminal"` — required |
| `hostname` | Shown in the prompt as `[root@hostname ~]#` |
| `prompt` | Full prompt override, e.g. `"[netadmin@cfg-01 ~]$"` |
| `instant_output` | `true` for fast line-by-line output (recommended) |
| `banner` | Array of strings shown above the input on load |
| `commands` | Array of `{pattern, response, isError?}` — pattern is a JS regex string |
| `ping_targets` | Map of hostname → IP for the built-in `ping` simulation |
| `additional_shell_verbs` | Extra command names to include in error messages |
| `builtins` | Disable specific built-ins: `{"nmap": false, "ifconfig": false}` |
| `whoami_output` | Output for the `whoami` built-in (default: `root`) |

Built-in commands available without any `commands` config: `help`, `ping`, `nmap`, `ifconfig`, `nslookup`, `whoami`.

**Important:** `terminal_content.type: "terminal"` is a required literal — do not omit it.

---

## Component Placement

By default every component sits on the diagram canvas. Two alternatives exist:

### `placement: { "type": "modal", "modal_id": "...", "tab_id": "..." }`

The component renders inside a zoomable modal instead of on the canvas. The learner opens the modal by clicking its hotspot, then interacts with the component there.

- `modal_id` — must match the `id` of an entry in `zoomable_images`.
- `tab_id` — required when the modal has `tabs`; must match a tab's `id`.
- Set `position` and `size` to `{"x":0,"y":0}` / `{"width":0,"height":0}` — they are ignored for modal-placed components.
- Modal-placed components are **not** counted in the submit gate (`completedSlots`) regardless of `min_answers`.

Used for firewall-rules editors and form tabs:

```json
{
  "id": "fw_dns_action",
  "label": "DNS Rule — Action",
  "type": "dropdown",
  "placement": { "type": "modal", "modal_id": "hotspot_fw" },
  "position": { "x": 0, "y": 0 },
  "size": { "width": 0, "height": 0 },
  "slots": 1,
  "option_group": "fw_action",
  "correct_answers": ["PERMIT"]
}
```

### `placement: { "type": "inline" }`

The component renders full-width **below** the diagram canvas. Only used for `terminal` in practice. Also excluded from the submit gate.

```json
{
  "id": "practice_shell",
  "type": "terminal",
  "placement": { "type": "inline" },
  "scorable": false,
  ...
}
```

---

## Drag-and-Drop

### Drag items (chips)

Defined at the top level. Items without a `position` appear in the **footer bank** below the diagram.

```json
"drag_items": [
  { "id": "drag_isolate",  "label": "Isolate infected host from network" },
  { "id": "drag_reimage",  "label": "Re-image compromised systems" },
  { "id": "drag_restore",  "label": "Restore from clean backup" }
]
```

To place a chip **on the canvas** (as opposed to in the footer), add `position` and `size`.

### Metadata settings

```json
"metadata": {
  "drag_bank_in_footer": true,
  "drag_target_empty_style": "question_mark",
  "drag_bank_infinite": false,
  "drag_item_max_placements": { "drag_isolate": 2 }
}
```

- `drag_bank_in_footer: true` — always renders the bank below the diagram (recommended; consistent layout).
- `drag_target_empty_style: "question_mark"` — shows `?` in empty drop zones (CompTIA exam style).
- `drag_bank_infinite: true` — a chip is never removed from the bank after dropping (use when one item can fill multiple zones).
- `drag_item_max_placements` — per-item cap when infinite is off. Default is 1.

---

## Zoomable Hotspots

Defined in `zoomable_images`. A hotspot is an invisible overlay on the canvas that, when clicked, opens a modal. Use `"style": "hotspot"` to make the entire box the click target (CompTIA style).

### Single-content modal (one type of content per modal)

```json
{
  "id": "hotspot_log",
  "label": "System Log",
  "position": { "x": 34, "y": 752 },
  "size": { "width": 134, "height": 78 },
  "style": "hotspot",
  "content": { "type": "log", "rows": [...] }
}
```

`content.type` options:

**`log`** — dark terminal-style log viewer:
```json
"content": {
  "type": "log",
  "rows": [
    { "timestamp": "2026-05-15 08:22:03", "level": "Error", "message": "Brute-force detected" },
    { "timestamp": "2026-05-15 08:22:04", "level": "Info",  "message": "IP blocked" }
  ]
}
```
`level` must be `"Info"`, `"Warn"`, or `"Error"`.

**`table`** — scrollable data table:
```json
"content": {
  "type": "table",
  "columns": ["Time", "Source", "Destination", "Port", "Protocol", "Action"],
  "rows": [
    ["08:14:55", "192.168.1.10", "8.8.8.8", "53", "DNS", "Permit"]
  ]
}
```

**`terminal`** — interactive shell (same `terminal_content` format as the component type, but nested under `content`):
```json
"content": {
  "type": "terminal",
  "hostname": "jump-box",
  "instant_output": true,
  "commands": [...]
}
```

**`firewall_rules`** — editable rule matrix. See the Firewall Rules section below.

### Multi-tab modal

Use `tabs` instead of `content`. Each tab can have its own content type, or be component-driven (no `content` — populated by components with matching `tab_id`).

```json
{
  "id": "hotspot_device",
  "label": "Device Setup",
  "position": { "x": 658, "y": 752 },
  "size": { "width": 134, "height": 78 },
  "style": "hotspot",
  "tabs": [
    {
      "id": "tab_config",
      "label": "Config"
    },
    {
      "id": "tab_shell",
      "label": "Shell",
      "content": {
        "type": "terminal",
        "hostname": "cfg-01",
        "commands": [...]
      }
    }
  ]
}
```

`tab_config` has no `content` — it is **component-driven**: any component with `placement.tab_id: "tab_config"` and `placement.modal_id: "hotspot_device"` renders inside it as a form (dropdown, text_input, etc.).

`tab_shell` has `content` — it renders the terminal directly.

A tab can either have `content` **or** receive components — not both.

---

## Firewall Rules Editor

A special modal content type that renders an editable table where each cell is a dropdown.

```json
{
  "id": "hotspot_fw",
  "label": "Edge Firewall",
  "position": { "x": 346, "y": 752 },
  "size": { "width": 134, "height": 78 },
  "style": "hotspot",
  "content": {
    "type": "firewall_rules",
    "component_id_prefix": "fw_",
    "rules": [
      { "id": "dns",      "name": "DNS Resolution" },
      { "id": "ssh_mgmt", "name": "SSH Management" }
    ],
    "columns": [
      { "key": "service", "label": "Service" },
      { "key": "action",  "label": "Action"  }
    ],
    "column_option_groups": {
      "service": "fw_service",
      "action":  "fw_action"
    }
  }
}
```

### Component ID convention — critical

The renderer builds each cell's component ID as:

```
{component_id_prefix}{rule.id}_{column.key}
```

So for the config above, the four cell IDs are:
- `fw_dns_service`
- `fw_dns_action`
- `fw_ssh_mgmt_service`
- `fw_ssh_mgmt_action`

You **must** define components with exactly these IDs and `placement: { "type": "modal", "modal_id": "hotspot_fw" }`:

```json
{
  "id": "fw_dns_service",
  "label": "DNS Rule — Service",
  "type": "dropdown",
  "placement": { "type": "modal", "modal_id": "hotspot_fw" },
  "position": { "x": 0, "y": 0 },
  "size": { "width": 0, "height": 0 },
  "slots": 1,
  "option_group": "fw_service",
  "correct_answers": ["DNS"]
}
```

If the IDs do not match the formula exactly, the dropdowns will not bind and answers will not save.

---

## Scoring

```json
"scoring": {
  "method": "component_based",
  "per_component_correct": 1,
  "per_component_partial": 0.5,
  "negative_marking": false
}
```

- `method`: Always `"component_based"` for normal questions.
- `per_component_correct`: Points awarded for a fully correct component.
- `per_component_partial`: Points for partial credit (only relevant for `checkbox_group` where the learner selects some but not all correct items).
- `negative_marking`: Not implemented in client-side scoring; set `false`.
- Components with `scorable: false` are shown in the results breakdown as "not scored" and excluded from the percentage.

---

## Metadata

```json
"metadata": {
  "version": "1.0",
  "created_at": "2026-05-15T00:00:00Z",
  "tags": ["network", "firewall"],
  "difficulty": "intermediate",
  "estimated_time_minutes": 8,
  "option_groups": { ... },
  "custom_css": "...",
  "drag_bank_in_footer": true,
  "drag_target_empty_style": "question_mark"
}
```

### `option_groups`

Named pools of options referenced by components via `option_group: "pool_name"`. Centralises lists that are shared across multiple components.

```json
"option_groups": {
  "fw_action": [
    { "value": "PERMIT", "label": "PERMIT" },
    { "value": "DENY",   "label": "DENY" }
  ],
  "fw_service": [
    { "value": "ANY",   "label": "ANY" },
    { "value": "DNS",   "label": "DNS" },
    { "value": "SSH",   "label": "SSH" }
  ]
}
```

### `custom_css`

Raw CSS injected as a `<style>` tag while the PBQ is mounted. Scope all rules under `[data-pbq-id="your-pbq-id"]` to avoid leaking into other parts of the page.

Common use case — make `label_above` text visible on a dark background:

```json
"custom_css": "[data-pbq-id=\"my-question-001\"] .text-xs.font-semibold.text-gray-700 { color: rgba(224, 234, 255, 0.9) !important; text-shadow: 0 1px 3px rgba(0,0,0,0.7); }"
```

---

## Multi-Step Questions

Steps are optional. When present, the renderer shows a step navigator and only displays the components assigned to the current step.

```json
"steps": [
  { "id": "step1", "title": "Network Setup",   "component_ids": ["comp_a", "comp_b"] },
  { "id": "step2", "title": "Access Control",  "component_ids": ["comp_c", "comp_d"] }
]
```

- In exam mode, the learner can only move to the next step after completing all components in the current one.
- In practice mode, steps can be jumped freely.
- Each step can have its own `instructions` string; if absent, the top-level instructions are used.

---

## Common Mistakes

### Wrong field name on checkbox vs radio

| Type | Child array | ID field | Correct answers reference |
|---|---|---|---|
| `radio_group` | `radio_buttons` | `value` | value strings |
| `checkbox_group` | `checkboxes` | `id` | id strings |

### Firewall cell IDs must exactly match the prefix formula

`{prefix}{rule.id}_{column.key}` — a typo in any of the three parts breaks the binding silently.

### `terminal_content.type` is required

The `type: "terminal"` field must be present inside `terminal_content`. Omitting it causes the terminal to fail to initialise.

### `min_answers` only counts diagram-placed components

Modal-placed (`placement.type === "modal"`) and inline (`placement.type === "inline"`) components are never counted in the submit gate, even if they are `scorable: true`.

### Position `{x:0,y:0}` is valid on the canvas

If you accidentally leave `position: {x:0, y:0}` on a diagram-placed component, it will render in the top-left corner of the image, not be hidden. Always set `placement.type: "modal"` or `placement.type: "inline"` for non-canvas components.

### `label: ""` vs `label_above: true` on dropdown

- `label: ""` → bare select, no header, no floating label.
- `label: "Some text"` (no `label_above`) → card mode with labelled header.
- `label: "Some text"` + `label_above: true` → floating label above a bare select.

---

## Full JSON Reference

```
PBQ
├── id                        string
├── type                      "diagram_control_mapping" | "network_configuration"
│                             | "architecture_fill_blank" | "security_setup"
├── title                     string
├── description               string
├── instructions              HTML string
├── background_image          string (path from /public)
├── background_containers     { use_percentage: false, width: 0, height: 0 }
├── scenario?                 { title?, text, footer_note? }
├── constraints               { unique_options, options_per_component, allow_partial_submission,
│                               show_hints_on_hover?, min_answers? }
├── options                   []  (leave empty; use metadata.option_groups)
├── drag_items?               PBQDragItem[]
│   └── { id, label, chip_display?, position?, size? }
├── zoomable_images?          PBQZoomableImage[]
│   └── { id, position, size, label?, style?, src?, content?, tabs? }
│       content: PBQLogContent | PBQFirewallRulesContent | PBQTerminalContent
│       tabs: PBQModalTab[]  →  { id, label, content? }
├── components                PBQComponent[]
│   └── { id, label, description, type, position, size, slots,
│           correct_answers, justification?, scorable?,
│           label_above?, option_group?, options?, default_answer?,
│           input_validation?, placement?, hide_on_diagram? (deprecated),
│           radio_buttons?, radio_style?,
│           checkboxes?,
│           terminal_content? }
├── steps?                    PBQStep[]
│   └── { id, title, instructions?, component_ids[] }
├── scoring                   { method, per_component_correct, per_component_partial,
│                               negative_marking, weight_by_category? }
└── metadata                  { version, created_at?, tags?, difficulty?,
                                estimated_time_minutes?, option_groups?,
                                custom_css?, drag_bank_in_footer?,
                                drag_target_empty_style?, drag_bank_infinite?,
                                drag_item_max_placements? }
```

---

## GUI Builder — Current State and Options

### What exists today

`/admin/pbqs/create` (PBQBuilder.vue) provides:
- Background image upload with canvas preview
- Click-to-add components with mouse-drag repositioning
- Numeric position/size fields
- Basic label, description, and slots editing
- Save to database

### What it does not yet cover

The builder is not aware of component types, option groups, radio button / checkbox child arrays, zoomable hotspots, terminal configuration, multi-tab modals, or placement types. All of that must currently be authored in JSON.

### Building a full GUI — complexity estimate

| Capability | Effort |
|---|---|
| JSON editor with live preview (read-only canvas) | 2–3 days |
| Component type picker + type-specific fields (radio buttons, checkboxes) | 3–4 days |
| Option group manager (add/edit/delete pools) | 1–2 days |
| Zoomable hotspot placement on canvas | 2–3 days |
| Firewall rules editor configuration | 1–2 days |
| Multi-tab modal authoring | 2–3 days |
| Terminal command authoring | 1–2 days |
| Scoring and metadata forms | 1 day |
| Step / multi-step authoring | 1–2 days |
| **Total realistic estimate** | **4–6 weeks** |

### Recommended middle path

A **JSON editor with live PBQRenderer preview** is the highest-value, lowest-effort addition (~3 days):

1. Add a code editor panel (e.g. CodeMirror or Monaco) next to a live `<PBQRenderer>`.
2. Any edit to the JSON instantly re-renders the question in preview mode.
3. Authors write JSON by hand but see the result in real time without switching pages.

This gives full authoring power immediately while the point-and-click builder is built incrementally behind it.
