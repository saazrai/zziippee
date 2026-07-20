<template>
    <Head
        ><title>{{ pbqData.title || 'PBQ Designer' }} | Admin</title></Head
    >

    <div class="designer-root" :class="isDark ? 'bg-gray-900' : 'bg-gray-100'">
        <!-- ── Header ──────────────────────────────────────────────────────────── -->
        <header
            class="designer-header border-b"
            :class="isDark ? 'border-gray-700 bg-gray-800 text-gray-200' : 'border-gray-200 bg-white text-gray-700'"
        >
            <a
                :href="backUrl"
                class="flex-shrink-0 text-sm transition-colors"
                :class="isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-800'"
                >← Edit</a
            >
            <div class="h-4 w-px flex-shrink-0" :class="isDark ? 'bg-gray-600' : 'bg-gray-300'" />
            <span class="max-w-xs truncate text-sm font-medium">{{ pbqData.title || 'Untitled PBQ' }}</span>
            <span v-if="isDirty" class="flex-shrink-0 text-xs text-amber-500">• Unsaved</span>

            <!-- ── Center tabs ── -->
            <div class="mx-auto flex items-center gap-1">
                <button
                    v-for="tab in TABS"
                    :key="tab.id"
                    @click="switchTab(tab.id)"
                    class="rounded px-3 py-1 text-xs font-medium transition-colors"
                    :class="
                        activeTab === tab.id
                            ? isDark
                                ? 'bg-indigo-600 text-white'
                                : 'bg-indigo-600 text-white'
                            : isDark
                              ? 'text-gray-400 hover:bg-gray-700 hover:text-gray-200'
                              : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700'
                    "
                >
                    {{ tab.label }}
                </button>
            </div>

            <span v-if="saveError" class="mr-2 max-w-xs truncate text-xs text-red-400">{{ saveError }}</span>
            <span v-if="saveSuccess" class="mr-2 text-xs text-green-500">Saved ✓</span>
            <button
                @click="savePBQ"
                :disabled="isSaving"
                class="flex-shrink-0 rounded px-4 py-1.5 text-sm font-medium text-white transition-colors disabled:opacity-50"
                :class="isSaving ? 'bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700'"
            >
                {{ isSaving ? 'Saving…' : 'Save' }}
            </button>
        </header>

        <!-- ── Body ───────────────────────────────────────────────────────────── -->
        <div class="designer-body">
            <!-- ── LEFT: Palette + Global Options (Design tab only) ─────────────── -->
            <aside
                v-show="activeTab === 'design'"
                class="left-panel border-r"
                :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white'"
            >
                <div class="px-2.5 pt-3 pb-2">
                    <p class="mb-2 text-[10px] font-semibold tracking-widest uppercase" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                        Components
                    </p>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button
                            v-for="ct in COMPONENT_TYPES"
                            :key="ct.type"
                            @click="handleAddComponent(ct.type)"
                            class="group flex flex-col items-center justify-center gap-1 rounded-lg border px-1 py-2.5 text-center transition-all duration-150"
                            :class="
                                isDark
                                    ? 'border-gray-700 bg-gray-700/40 text-gray-300 hover:border-indigo-500/60 hover:bg-indigo-900/50 hover:text-indigo-300'
                                    : 'border-gray-200 bg-gray-50 text-gray-600 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700'
                            "
                            :title="`Add ${ct.label}`"
                        >
                            <span class="text-base leading-none transition-transform duration-150 group-hover:scale-110">{{ ct.icon }}</span>
                            <span class="text-[10px] leading-tight font-medium">{{ ct.label }}</span>
                        </button>
                    </div>
                </div>

                <div class="mx-2 border-t" :class="isDark ? 'border-gray-700' : 'border-gray-200'" />

                <div v-if="designMode === 'pbq'" class="p-2">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="panel-heading mb-0" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Modals</p>
                        <button @click="addModal" class="text-xs text-indigo-500 hover:text-indigo-400">+ Add</button>
                    </div>
                    <p v-if="!pbqData.modals.length" class="text-xs italic" :class="isDark ? 'text-gray-500' : 'text-gray-400'">No modals yet</p>
                    <div
                        v-for="modal in pbqData.modals"
                        :key="modal.id"
                        class="mb-1 flex cursor-pointer items-center gap-1 rounded px-1.5 py-1 text-xs"
                        :class="[
                            selectedModalId === modal.id
                                ? isDark
                                    ? 'bg-amber-900/40 text-amber-300'
                                    : 'bg-amber-50 text-amber-800'
                                : isDark
                                  ? 'text-gray-300 hover:bg-gray-700'
                                  : 'text-gray-700 hover:bg-gray-50',
                        ]"
                        @click="selectModal(modal.id)"
                    >
                        <span class="flex-shrink-0">{{ modal.style === 'hotspot' ? '⊕' : '🔍' }}</span>
                        <span class="flex-1 truncate font-medium">{{ modal.label || modal.id }}</span>
                        <button @click.stop="deleteModal(modal.id)" class="flex-shrink-0 leading-none text-red-400 hover:text-red-600">×</button>
                    </div>
                </div>
            </aside>

            <!-- ── CENTER ────────────────────────────────────────────────────────── -->
            <main class="canvas-area">
                <!-- ═══ DESIGN TAB — Layer 1: PBQ Canvas ═══ -->
                <template v-if="activeTab === 'design' && designMode === 'pbq'">
                    <!-- Image URL bar -->
                    <div
                        class="flex flex-shrink-0 items-center gap-2 border-b px-3 py-2"
                        :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <label class="flex-shrink-0 text-xs font-medium" :class="isDark ? 'text-gray-400' : 'text-gray-600'"> Background URL </label>
                        <input
                            v-model="pbqData.background_image"
                            placeholder="https://example.com/diagram.png"
                            class="field-xs flex-1"
                            :class="[fieldClass, imageError ? 'border-red-400' : '']"
                        />
                        <span v-if="imageLoaded" class="flex-shrink-0 font-mono text-xs text-green-500">
                            {{ imageNaturalSize.width }}×{{ imageNaturalSize.height }}
                        </span>
                        <span v-else-if="imageError" class="flex-shrink-0 text-xs text-red-400">Load failed</span>
                    </div>

                    <!-- Scrollable canvas -->
                    <div class="flex-1 overflow-auto p-6" :class="isDark ? 'bg-gray-900' : 'bg-gray-200'" @click.self="deselectAll">
                        <!-- Canvas (always rendered; placeholder background when no image) -->
                        <div class="inline-block" @click.self="deselectAll">
                            <div ref="canvasRef" class="relative inline-block" :style="canvasContainerStyle" @click.self="deselectAll">
                                <!-- No-image placeholder -->
                                <div
                                    v-if="!pbqData.background_image"
                                    class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center select-none"
                                    :class="
                                        isDark
                                            ? 'border-2 border-dashed border-gray-600 text-gray-600'
                                            : 'border-2 border-dashed border-gray-300 text-gray-400'
                                    "
                                >
                                    <div class="mb-2 text-4xl opacity-30">🖼</div>
                                    <p class="text-sm">Enter a background image URL above</p>
                                    <p class="mt-0.5 text-xs opacity-70">Components are still visible below</p>
                                </div>

                                <!-- Background image -->
                                <img
                                    v-if="pbqData.background_image"
                                    :src="pbqData.background_image"
                                    @load="onImageLoad"
                                    @error="onImageError"
                                    class="pointer-events-none block max-w-none select-none"
                                    :class="imageLoaded ? '' : 'opacity-0'"
                                    draggable="false"
                                    alt=""
                                />
                                <!-- Loading placeholder -->
                                <div
                                    v-if="pbqData.background_image && !imageLoaded && !imageError"
                                    class="absolute inset-0 flex items-center justify-center"
                                    style="min-width: 300px; min-height: 200px"
                                    :class="isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-200 text-gray-500'"
                                >
                                    <span class="text-sm">Loading image…</span>
                                </div>

                                <!-- Component overlays -->
                                <div
                                    v-for="comp in diagramComponents"
                                    :key="comp.id"
                                    class="group absolute cursor-move overflow-hidden rounded border transition-shadow select-none"
                                    :class="[
                                        comp.type === 'drag_item' && comp.color ? '' : typeColorClass(comp.type ?? 'dropdown'),
                                        selectedComponent === comp.id ? 'z-10 shadow-lg ring-2 ring-blue-400' : 'z-0 hover:shadow-md',
                                    ]"
                                    :style="componentOverlayStyle(comp)"
                                    @click.stop="selectComponent(comp.id)"
                                    @contextmenu.prevent.stop="openContextMenu($event, comp.id)"
                                    @mousedown.prevent.stop="startDrag($event, comp)"
                                >
                                    <!-- Log viewer: render actual table on main canvas -->
                                    <template v-if="comp.type === 'log_viewer'">
                                        <div
                                            class="pointer-events-none absolute inset-0 flex flex-col overflow-hidden font-mono"
                                            style="background: #1e1e1e; font-size: 9px"
                                        >
                                            <div class="flex flex-shrink-0 border-b border-gray-700" style="background: #2a2a2a">
                                                <div
                                                    v-for="col in comp.columns ?? []"
                                                    :key="col"
                                                    class="truncate px-1.5 py-1 font-semibold text-gray-300"
                                                    style="min-width: 60px; flex: 1"
                                                >
                                                    {{ col }}
                                                </div>
                                            </div>
                                            <div class="flex-1 overflow-hidden">
                                                <div
                                                    v-for="(row, ri) in (comp.rows ?? []).slice(0, 50)"
                                                    :key="ri"
                                                    class="flex border-b border-gray-800/40"
                                                >
                                                    <div
                                                        v-for="col in comp.columns ?? []"
                                                        :key="col"
                                                        class="truncate px-1.5 py-px"
                                                        style="min-width: 60px; flex: 1; color: #d1d5db"
                                                    >
                                                        {{ row[col] ?? '' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <!-- Image viewer -->
                                    <template v-else-if="comp.type === 'image_viewer'">
                                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                                            <img
                                                v-if="comp.image_src"
                                                :src="comp.image_src"
                                                class="h-full w-full"
                                                style="object-fit: contain"
                                                draggable="false"
                                                alt=""
                                            />
                                            <div
                                                v-else
                                                class="flex h-full w-full items-center justify-center text-[9px]"
                                                style="background: #f3f4f6; color: #9ca3af"
                                            >
                                                🖼 No image
                                            </div>
                                        </div>
                                    </template>
                                    <!-- checkbox_group / radio_group: show as a small anchor handle with count badge -->
                                    <template v-else-if="comp.type === 'checkbox_group' || comp.type === 'radio_group'">
                                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                                            <span class="text-[10px] font-medium opacity-70">{{ comp.type === 'checkbox_group' ? '☑' : '◉' }}</span>
                                            <span
                                                v-if="(comp.type === 'checkbox_group' ? comp.checkboxes : comp.radio_buttons)?.length"
                                                class="ml-0.5 text-[8px] font-bold opacity-60"
                                                >×{{ (comp.type === 'checkbox_group' ? comp.checkboxes : comp.radio_buttons)?.length }}</span
                                            >
                                        </div>
                                    </template>
                                    <!-- Other: label + type badge -->
                                    <template v-else>
                                        <div
                                            class="pointer-events-none absolute inset-0 flex items-center overflow-hidden"
                                            :class="comp.type === 'drag_item' ? 'justify-center px-1' : 'px-1.5'"
                                        >
                                            <span
                                                class="truncate text-[11px] leading-tight font-medium"
                                                :class="comp.type === 'drag_item' ? 'w-full text-center' : ''"
                                                >{{ comp.label }}</span
                                            >
                                        </div>
                                        <div class="pointer-events-none absolute top-0.5 right-1 font-mono text-[9px] leading-none opacity-40">
                                            {{ comp.type ?? 'dropdown' }}
                                        </div>
                                    </template>
                                    <!-- Delete btn (hover) -->
                                    <button
                                        class="absolute -top-2 -left-2 z-20 hidden h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] leading-none text-white shadow group-hover:flex"
                                        @click.stop="deleteComponent(comp.id)"
                                    >
                                        ×
                                    </button>
                                    <!-- Resize handle (bottom-right) -->
                                    <div
                                        class="absolute right-0 bottom-0 z-10 h-3 w-3 cursor-se-resize bg-blue-400/60"
                                        @mousedown.stop.prevent="startResize($event, comp)"
                                    />
                                </div>

                                <!-- Sub-item overlays: checkbox_group items and radio_group buttons at their absolute canvas positions -->
                                <template v-for="comp in diagramComponents" :key="'sub-' + comp.id">
                                    <template v-if="comp.type === 'checkbox_group'">
                                        <div
                                            v-for="cb in comp.checkboxes ?? []"
                                            :key="'cb-' + comp.id + '-' + cb.id"
                                            class="pointer-events-none absolute rounded border-2 bg-white"
                                            :style="{
                                                left: (cb.position?.x ?? 0) + 'px',
                                                top: (cb.position?.y ?? 0) + 'px',
                                                width: (cb.size?.width ?? comp.size?.width ?? 20) + 'px',
                                                height: (cb.size?.height ?? comp.size?.height ?? 20) + 'px',
                                                borderColor: '#6b7280',
                                                zIndex: 1,
                                            }"
                                        />
                                    </template>
                                    <template v-else-if="comp.type === 'radio_group'">
                                        <div
                                            v-for="btn in comp.radio_buttons ?? []"
                                            :key="'rb-' + comp.id + '-' + btn.value"
                                            class="pointer-events-none absolute flex items-center gap-1.5 overflow-hidden px-1.5"
                                            :style="{
                                                left: (btn.position?.x ?? 0) + 'px',
                                                top: (btn.position?.y ?? 0) + 'px',
                                                width: (btn.size?.width ?? comp.size?.width ?? 80) + 'px',
                                                height: (btn.size?.height ?? comp.size?.height ?? 28) + 'px',
                                                background: 'rgba(255,255,255,0.92)',
                                                border: '1.5px solid #9ca3af',
                                                borderRadius: '4px',
                                                zIndex: 1,
                                            }"
                                        >
                                            <div style="width: 10px; height: 10px; border-radius: 50%; border: 2px solid #6b7280; flex-shrink: 0" />
                                            <span
                                                style="font-size: 9px; color: #374151; overflow: hidden; text-overflow: ellipsis; white-space: nowrap"
                                                >{{ btn.value }}</span
                                            >
                                        </div>
                                    </template>
                                </template>

                                <!-- Modal hotspot overlays -->
                                <div
                                    v-for="modal in pbqData.modals"
                                    :key="modal.id"
                                    class="group absolute cursor-move overflow-hidden rounded border transition-shadow select-none"
                                    :class="[
                                        'border-amber-400 bg-amber-200/80 text-amber-900',
                                        selectedModalId === modal.id ? 'z-10 shadow-lg ring-2 ring-amber-500' : 'z-0 hover:shadow-md',
                                    ]"
                                    :style="{
                                        left: `${modal.position?.x ?? 0}px`,
                                        top: `${modal.position?.y ?? 0}px`,
                                        width: `${modal.size?.width ?? 80}px`,
                                        height: `${modal.size?.height ?? 40}px`,
                                    }"
                                    @click.stop="selectModal(modal.id)"
                                    @dblclick.prevent.stop="openModalEditor(modal)"
                                    @mousedown.prevent.stop="startDragModal($event, modal)"
                                >
                                    <div class="pointer-events-none absolute inset-0 flex items-center overflow-hidden px-1.5">
                                        <span class="truncate text-[11px] leading-tight font-medium">{{ modal.label || 'Modal' }}</span>
                                    </div>
                                    <div class="pointer-events-none absolute top-0.5 right-1 text-[9px] opacity-60">
                                        {{ modal.style === 'hotspot' ? '⊕' : '🔍' }}
                                    </div>
                                    <div
                                        class="pointer-events-none absolute right-0 -bottom-5 left-0 text-center text-[9px] whitespace-nowrap text-amber-700 opacity-0 transition-opacity group-hover:opacity-100"
                                    >
                                        dbl-click to edit
                                    </div>
                                    <button
                                        class="absolute -top-2 -left-2 z-20 hidden h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] leading-none text-white shadow group-hover:flex"
                                        @click.stop="deleteModal(modal.id)"
                                    >
                                        ×
                                    </button>
                                    <div
                                        class="absolute right-0 bottom-0 z-10 h-3 w-3 cursor-se-resize bg-amber-500/60"
                                        @mousedown.stop.prevent="startResizeModal($event, modal)"
                                    />
                                </div>

                                <!-- Context menu -->
                                <Transition name="ctx-menu">
                                    <div
                                        v-if="contextMenu"
                                        :style="{ position: 'absolute', left: contextMenu.x + 'px', top: contextMenu.y + 'px', zIndex: 50 }"
                                        class="ctx-menu min-w-[148px] rounded-md border py-1 shadow-xl"
                                        :class="isDark ? 'border-gray-600 bg-gray-800 text-gray-200' : 'border-gray-200 bg-white text-gray-800'"
                                        @mousedown.stop
                                    >
                                        <button
                                            class="ctx-item flex w-full items-center gap-2 px-3 py-1.5 text-left text-xs"
                                            :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-100'"
                                            @click="ctxDuplicate"
                                        >
                                            <span class="w-3.5 text-center opacity-60">⧉</span> Duplicate
                                        </button>
                                        <button
                                            class="ctx-item flex w-full items-center gap-2 px-3 py-1.5 text-left text-xs"
                                            :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-100'"
                                            @click="ctxSelect"
                                        >
                                            <span class="w-3.5 text-center opacity-60">↗</span> Select
                                        </button>
                                        <div class="my-1 border-t" :class="isDark ? 'border-gray-700' : 'border-gray-200'" />
                                        <button
                                            class="ctx-item flex w-full items-center gap-2 px-3 py-1.5 text-left text-xs text-red-500"
                                            :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-100'"
                                            @click="ctxDelete"
                                        >
                                            <span class="w-3.5 text-center opacity-70">✕</span> Delete
                                        </button>
                                    </div>
                                </Transition>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- ═══ DESIGN TAB — Layer 2: Modal Interior Editor ═══ -->
                <template v-else-if="activeTab === 'design' && designMode === 'modal'">
                    <!-- Breadcrumb toolbar -->
                    <div
                        class="flex flex-shrink-0 items-center gap-2 border-b px-3 py-2"
                        :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <button
                            @click="exitModalEditor"
                            class="flex-shrink-0 text-xs transition-colors"
                            :class="isDark ? 'text-indigo-400 hover:text-indigo-300' : 'text-indigo-600 hover:text-indigo-800'"
                        >
                            ← PBQ Canvas
                        </button>
                        <span class="text-xs opacity-40">/</span>
                        <span class="text-xs opacity-60" :class="isDark ? 'text-gray-300' : 'text-gray-600'">Modal Editor</span>
                        <span class="ml-1 text-xs opacity-30">(Esc to exit)</span>
                    </div>

                    <!-- Scrollable canvas — always light dotted bg; card centred -->
                    <div
                        class="flex flex-1 items-start justify-center overflow-auto p-10"
                        style="
                            background: #e8eaf0;
                            background-image: radial-gradient(circle, #00000014 1px, transparent 1px);
                            background-size: 20px 20px;
                        "
                        @click.self="selectedComponent = null"
                    >
                        <!-- Modal dialog card — always white/light; driven by dialog_size -->
                        <div
                            class="relative flex flex-shrink-0 flex-col rounded-xl border border-gray-300 bg-white shadow-2xl"
                            :style="{
                                width: `${editingModal?.dialog_size?.width ?? 700}px`,
                                minHeight: `${editingModal?.dialog_size?.height ?? 500}px`,
                            }"
                        >
                            <!-- Modal title bar (always light) -->
                            <div class="flex flex-shrink-0 items-center gap-3 rounded-t-xl border-b border-gray-200 bg-gray-50 px-4 py-3">
                                <div class="flex flex-shrink-0 items-center gap-1.5">
                                    <div class="h-2.5 w-2.5 rounded-full bg-red-400/60" />
                                    <div class="h-2.5 w-2.5 rounded-full bg-amber-400/60" />
                                    <div class="h-2.5 w-2.5 rounded-full bg-green-400/60" />
                                </div>
                                <input
                                    v-if="editingModal"
                                    v-model="editingModal.label"
                                    class="min-w-0 flex-1 border-none bg-transparent text-sm font-semibold text-gray-800 placeholder-gray-400 outline-none"
                                    placeholder="Modal title…"
                                />
                                <span class="flex-shrink-0 font-mono text-[10px] text-gray-400"
                                    >{{ editingModal?.dialog_size?.width ?? 700 }}×{{ editingModal?.dialog_size?.height ?? 500 }}px</span
                                >
                                <span class="flex-shrink-0 rounded-full border border-gray-300 px-2 py-0.5 text-[10px] text-gray-500">{{
                                    editingModal?.style ?? 'hotspot'
                                }}</span>
                                <button
                                    v-if="editingModal && !isTabbedMode"
                                    @click="addFirstTab(editingModal!)"
                                    class="flex-shrink-0 rounded border border-indigo-400 px-2.5 py-1 text-xs text-indigo-600 transition-colors hover:bg-indigo-50"
                                    title="Convert to multi-tab layout"
                                >
                                    + Add tabs
                                </button>
                                <button
                                    @click="exitModalEditor"
                                    class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full text-sm leading-none text-gray-400 transition-colors hover:bg-gray-200 hover:text-gray-700"
                                    title="Close modal editor (Esc)"
                                >
                                    ×
                                </button>
                            </div>

                            <!-- ── TABBED MODE ── -->
                            <template v-if="isTabbedMode">
                                <!-- Tab bar (always light) -->
                                <div class="flex flex-shrink-0 items-center overflow-x-auto border-b border-gray-200 bg-white">
                                    <button
                                        v-for="tab in editingModal?.tabs ?? []"
                                        :key="tab.id"
                                        class="flex flex-shrink-0 items-center gap-1.5 border-b-2 px-4 py-2.5 text-xs font-medium whitespace-nowrap transition-colors"
                                        :class="
                                            tab.id === activeModalTabId
                                                ? 'border-indigo-500 text-indigo-700'
                                                : 'border-transparent text-gray-500 hover:bg-gray-50 hover:text-gray-700'
                                        "
                                        @click="
                                            activeModalTabId = tab.id;
                                            selectedComponent = null;
                                        "
                                    >
                                        {{ tab.label }}
                                        <span class="ml-0.5 font-mono text-[9px] opacity-40">{{ getTabContentType(tab) }}</span>
                                        <span
                                            @click.stop="removeModalTab(editingModal!, (editingModal?.tabs ?? []).indexOf(tab))"
                                            class="ml-1 cursor-pointer leading-none text-red-500 opacity-30 transition-opacity hover:opacity-100"
                                            >×</span
                                        >
                                    </button>
                                    <button
                                        v-if="editingModal"
                                        @click="addModalTab(editingModal!)"
                                        class="flex-shrink-0 px-3 py-2.5 text-xs text-indigo-600 transition-colors hover:bg-indigo-50 hover:text-indigo-800"
                                    >
                                        + Tab
                                    </button>
                                </div>

                                <!-- Tabbed content area -->
                                <div class="flex-1 overflow-hidden bg-white" @click.self="selectedComponent = null">
                                    <p v-if="!activeModalTab" class="mt-8 p-4 text-center text-sm text-gray-400">Select a tab above</p>
                                    <template v-else>
                                        <!-- Component canvas (positioned rectangles) -->
                                        <template v-if="getTabContentType(activeModalTab) === 'components'">
                                            <div
                                                class="relative h-full w-full overflow-hidden bg-white"
                                                style="min-height: 300px"
                                                @click.self="selectedComponent = null"
                                            >
                                                <div
                                                    v-if="!activeModalTabComponents.length"
                                                    class="pointer-events-none absolute inset-0 flex items-center justify-center"
                                                >
                                                    <div class="rounded-lg border-2 border-dashed border-gray-300 p-8 text-center">
                                                        <p class="text-xs text-gray-400">Click a component in the left panel to place it here</p>
                                                        <p class="mt-1 text-xs text-gray-300">Drag to reposition · Resize from bottom-right corner</p>
                                                    </div>
                                                </div>
                                                <div
                                                    v-for="comp in activeModalTabComponents"
                                                    :key="comp.id"
                                                    class="absolute cursor-move border-2 select-none"
                                                    :class="
                                                        selectedComponent === comp.id
                                                            ? 'z-10 border-blue-500 shadow-md'
                                                            : 'z-0 border-gray-300 hover:border-blue-300'
                                                    "
                                                    :style="{
                                                        left: `${comp.position?.x ?? 0}px`,
                                                        top: `${comp.position?.y ?? 0}px`,
                                                        width: `${comp.size?.width ?? 120}px`,
                                                        height: `${comp.size?.height ?? 32}px`,
                                                    }"
                                                    @mousedown.prevent="startModalCompDrag($event, comp)"
                                                    @click.stop="selectedComponent = comp.id"
                                                >
                                                    <!-- Log viewer: render actual table -->
                                                    <template v-if="comp.type === 'log_viewer'">
                                                        <div
                                                            class="absolute inset-0 flex flex-col overflow-hidden font-mono"
                                                            style="background: #1e1e1e; font-size: 9px"
                                                        >
                                                            <div class="flex flex-shrink-0 border-b border-gray-700" style="background: #2a2a2a">
                                                                <div
                                                                    v-for="col in comp.columns ?? []"
                                                                    :key="col"
                                                                    class="truncate px-1.5 py-1 font-semibold text-gray-300"
                                                                    style="min-width: 60px; flex: 1"
                                                                >
                                                                    {{ col }}
                                                                </div>
                                                            </div>
                                                            <div class="flex-1 overflow-hidden">
                                                                <div
                                                                    v-for="(row, ri) in (comp.rows ?? []).slice(0, 50)"
                                                                    :key="ri"
                                                                    class="flex border-b border-gray-800/40"
                                                                >
                                                                    <div
                                                                        v-for="col in comp.columns ?? []"
                                                                        :key="col"
                                                                        class="truncate px-1.5 py-px"
                                                                        style="min-width: 60px; flex: 1"
                                                                        :style="{
                                                                            color:
                                                                                row[col] === 'Warn' || row[col] === 'Error'
                                                                                    ? row[col] === 'Error'
                                                                                        ? '#f87171'
                                                                                        : '#fcd34d'
                                                                                    : (comp.columns ?? []).some((c) =>
                                                                                            ['level', 'Level'].includes(c),
                                                                                        ) && (row['level'] || row['Level']) === 'Error'
                                                                                      ? '#f87171'
                                                                                      : (comp.columns ?? []).some((c) =>
                                                                                              ['level', 'Level'].includes(c),
                                                                                          ) && (row['level'] || row['Level']) === 'Warn'
                                                                                        ? '#fde68a'
                                                                                        : '#d1d5db',
                                                                        }"
                                                                    >
                                                                        {{ row[col] ?? '' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <!-- Image viewer -->
                                                    <template v-else-if="comp.type === 'image_viewer'">
                                                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                                                            <img
                                                                v-if="comp.image_src"
                                                                :src="comp.image_src"
                                                                class="h-full w-full"
                                                                style="object-fit: contain"
                                                                draggable="false"
                                                                alt=""
                                                            />
                                                            <div
                                                                v-else
                                                                class="flex h-full w-full items-center justify-center text-[9px]"
                                                                style="background: #f3f4f6; color: #9ca3af"
                                                            >
                                                                🖼 No image
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <!-- Other components: plain label -->
                                                    <div
                                                        v-else
                                                        class="pointer-events-none absolute inset-0 flex items-center gap-1.5 overflow-hidden bg-white px-2"
                                                    >
                                                        <span class="truncate text-xs font-medium text-gray-800">{{ comp.label }}</span
                                                        ><span class="flex-shrink-0 font-mono text-[9px] text-gray-400">{{ comp.type }}</span>
                                                    </div>
                                                    <template v-if="selectedComponent === comp.id">
                                                        <div
                                                            v-for="h in MODAL_RESIZE_HANDLES"
                                                            :key="h.id"
                                                            class="absolute z-20 h-2.5 w-2.5 rounded-sm border border-blue-400 bg-white"
                                                            :style="h.s + 'cursor:' + h.cursor + ';'"
                                                            @mousedown.stop.prevent="
                                                                startHandleResize(
                                                                    $event,
                                                                    comp,
                                                                    h.id,
                                                                    editingModal?.dialog_size?.width ?? 700,
                                                                    editingModal?.dialog_size?.height ?? 500,
                                                                )
                                                            "
                                                        />
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                        <!-- Log -->
                                        <template v-else-if="getTabContentType(activeModalTab) === 'log'"
                                            ><div class="h-full overflow-auto p-4">
                                                <p class="mb-2 text-xs text-gray-600">Log JSON — paste or edit rows array</p>
                                                <textarea
                                                    :value="currentContentJson()"
                                                    rows="20"
                                                    class="field w-full resize-y border-gray-300 bg-white font-mono text-[10px] text-gray-900"
                                                    spellcheck="false"
                                                    @blur="onCurrentContentBlur($event)"
                                                /></div
                                        ></template>
                                        <!-- Table -->
                                        <template v-else-if="getTabContentType(activeModalTab) === 'table'"
                                            ><div class="h-full overflow-auto p-4">
                                                <table class="min-w-max border-collapse text-xs">
                                                    <thead>
                                                        <tr>
                                                            <th class="w-6 border border-gray-300 bg-gray-100 p-1"></th>
                                                            <th
                                                                v-for="(col, ci) in tableColumns"
                                                                :key="ci"
                                                                class="border border-gray-300 bg-gray-50 p-0"
                                                            >
                                                                <div class="flex items-center">
                                                                    <input
                                                                        :value="col"
                                                                        @input="
                                                                            (e) => {
                                                                                (currentContentTarget?.content as any).columns[ci] = (
                                                                                    e.target as HTMLInputElement
                                                                                ).value;
                                                                                isDirty = true;
                                                                            }
                                                                        "
                                                                        class="w-full min-w-16 bg-transparent px-2 py-1 text-xs font-medium text-gray-800 outline-none"
                                                                        placeholder="Column"
                                                                    /><button
                                                                        @click="removeTableColumn(ci)"
                                                                        class="flex-shrink-0 px-1 text-red-400 opacity-40 hover:opacity-100"
                                                                    >
                                                                        ×
                                                                    </button>
                                                                </div>
                                                            </th>
                                                            <th class="border border-gray-300 bg-gray-50 p-1">
                                                                <button @click="addTableColumn()" class="text-xs text-indigo-500">+ Col</button>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(row, ri) in tableRows" :key="ri">
                                                            <td class="border border-gray-300 bg-gray-50 p-1 text-center">
                                                                <button
                                                                    @click="removeTableRow(ri)"
                                                                    class="text-xs text-red-400 opacity-40 hover:opacity-100"
                                                                >
                                                                    ×
                                                                </button>
                                                            </td>
                                                            <td v-for="(cell, ci) in row" :key="ci" class="border border-gray-300 p-0">
                                                                <input
                                                                    :value="cell"
                                                                    @input="
                                                                        (e) => {
                                                                            (currentContentTarget?.content as any).rows[ri][ci] = (
                                                                                e.target as HTMLInputElement
                                                                            ).value;
                                                                            isDirty = true;
                                                                        }
                                                                    "
                                                                    class="w-full min-w-20 bg-white px-2 py-1 text-xs text-gray-900 outline-none"
                                                                />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="tableColumns.length + 2" class="border border-gray-300 p-1">
                                                                <button @click="addTableRow()" class="text-xs text-indigo-500">+ Row</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p v-if="!tableColumns.length" class="mt-2 text-xs text-gray-400">Click "+ Col" to add columns</p>
                                            </div></template
                                        >
                                        <!-- Terminal -->
                                        <template v-else-if="getTabContentType(activeModalTab) === 'terminal'"
                                            ><div class="h-full overflow-auto p-4">
                                                <div class="max-w-md space-y-3">
                                                    <div class="form-group">
                                                        <label class="field-label text-gray-600">Hostname</label
                                                        ><input
                                                            :value="(currentContentTarget?.content as any)?.hostname ?? ''"
                                                            @input="
                                                                (e) => {
                                                                    if (currentContentTarget?.content) {
                                                                        (currentContentTarget.content as any).hostname = (
                                                                            e.target as HTMLInputElement
                                                                        ).value;
                                                                        isDirty = true;
                                                                    }
                                                                }
                                                            "
                                                            class="field border-gray-300 bg-white text-gray-900"
                                                            placeholder="server1"
                                                        />
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="field-label text-gray-600">Banner lines</label
                                                        ><textarea
                                                            v-model="terminalBannerText"
                                                            rows="3"
                                                            class="field resize-none border-gray-300 bg-white font-mono text-xs text-gray-900"
                                                            placeholder="One line per banner message"
                                                        />
                                                    </div>
                                                    <div>
                                                        <div class="mb-2 flex items-center justify-between">
                                                            <label class="field-label mb-0 text-gray-600">Commands</label
                                                            ><button
                                                                @click="addTerminalCommand()"
                                                                class="text-xs text-indigo-500 hover:text-indigo-400"
                                                            >
                                                                + Add
                                                            </button>
                                                        </div>
                                                        <div
                                                            v-for="(cmd, ci) in (currentContentTarget?.content as any)?.commands ?? []"
                                                            :key="ci"
                                                            class="mb-2 flex items-start gap-2 rounded border border-gray-200 bg-gray-50 p-2"
                                                        >
                                                            <div class="flex-1 space-y-1">
                                                                <input
                                                                    v-model="cmd.pattern"
                                                                    placeholder="Pattern"
                                                                    class="field w-full border-gray-300 bg-white text-xs text-gray-900"
                                                                /><textarea
                                                                    v-model="cmd.response"
                                                                    rows="2"
                                                                    placeholder="Response"
                                                                    class="field w-full resize-none border-gray-300 bg-white font-mono text-xs text-gray-900"
                                                                /><label class="flex cursor-pointer items-center gap-1.5 text-xs text-gray-600"
                                                                    ><input type="checkbox" v-model="cmd.isError" class="rounded" /> Is error</label
                                                                >
                                                            </div>
                                                            <button
                                                                @click="
                                                                    (currentContentTarget?.content as any).commands.splice(ci, 1);
                                                                    isDirty = true;
                                                                "
                                                                class="mt-1 flex-shrink-0 text-base leading-none text-red-400 hover:text-red-600"
                                                            >
                                                                ×
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div></template
                                        >
                                        <!-- Firewall rules -->
                                        <template v-else-if="getTabContentType(activeModalTab) === 'firewall_rules'"
                                            ><div class="h-full overflow-auto p-4">
                                                <p class="mb-3 text-xs text-gray-600">Firewall rules (JSON editor)</p>
                                                <textarea
                                                    :value="currentContentJson()"
                                                    rows="18"
                                                    class="field w-full resize-y border-gray-300 bg-white font-mono text-[10px] text-gray-900"
                                                    spellcheck="false"
                                                    @blur="onCurrentContentBlur($event)"
                                                /></div
                                        ></template>
                                    </template>
                                </div>
                            </template>

                            <!-- ── SINGLE / TABLESS MODE ── -->
                            <template v-else>
                                <div class="flex-1 overflow-hidden bg-white" @click.self="selectedComponent = null">
                                    <!-- Component canvas (absolute positioned rectangles) -->
                                    <template v-if="!editingModal?.content">
                                        <div
                                            class="relative h-full w-full overflow-hidden bg-white"
                                            style="min-height: 360px"
                                            @click.self="selectedComponent = null"
                                        >
                                            <div
                                                v-if="!singleModeComponents.length"
                                                class="pointer-events-none absolute inset-0 flex items-center justify-center"
                                            >
                                                <div class="rounded-lg border-2 border-dashed border-gray-300 p-8 text-center">
                                                    <p class="text-xs text-gray-400">Click a component type in the left panel to place it here</p>
                                                    <p class="mt-1 text-xs text-gray-300">Drag to reposition · Resize from bottom-right corner</p>
                                                </div>
                                            </div>
                                            <div
                                                v-for="comp in singleModeComponents"
                                                :key="comp.id"
                                                class="absolute cursor-move border-2 select-none"
                                                :class="
                                                    selectedComponent === comp.id
                                                        ? 'z-10 border-blue-500 shadow-md'
                                                        : 'z-0 border-gray-300 hover:border-blue-300'
                                                "
                                                :style="{
                                                    left: `${comp.position?.x ?? 0}px`,
                                                    top: `${comp.position?.y ?? 0}px`,
                                                    width: `${comp.size?.width ?? 120}px`,
                                                    height: `${comp.size?.height ?? 32}px`,
                                                }"
                                                @mousedown.prevent="startModalCompDrag($event, comp)"
                                                @click.stop="selectedComponent = comp.id"
                                            >
                                                <!-- Log viewer: render actual table -->
                                                <template v-if="comp.type === 'log_viewer'">
                                                    <div
                                                        class="absolute inset-0 flex flex-col overflow-hidden font-mono"
                                                        style="background: #1e1e1e; font-size: 9px"
                                                    >
                                                        <div class="flex flex-shrink-0 border-b border-gray-700" style="background: #2a2a2a">
                                                            <div
                                                                v-for="col in comp.columns ?? []"
                                                                :key="col"
                                                                class="truncate px-1.5 py-1 font-semibold text-gray-300"
                                                                style="min-width: 60px; flex: 1"
                                                            >
                                                                {{ col }}
                                                            </div>
                                                        </div>
                                                        <div class="flex-1 overflow-hidden">
                                                            <div
                                                                v-for="(row, ri) in (comp.rows ?? []).slice(0, 50)"
                                                                :key="ri"
                                                                class="flex border-b border-gray-800/40"
                                                            >
                                                                <div
                                                                    v-for="col in comp.columns ?? []"
                                                                    :key="col"
                                                                    class="truncate px-1.5 py-px"
                                                                    style="min-width: 60px; flex: 1"
                                                                    :style="{
                                                                        color:
                                                                            row[col] === 'Warn' || row[col] === 'Error'
                                                                                ? row[col] === 'Error'
                                                                                    ? '#f87171'
                                                                                    : '#fcd34d'
                                                                                : (comp.columns ?? []).some((c) => ['level', 'Level'].includes(c)) &&
                                                                                    (row['level'] || row['Level']) === 'Error'
                                                                                  ? '#f87171'
                                                                                  : (comp.columns ?? []).some((c) =>
                                                                                          ['level', 'Level'].includes(c),
                                                                                      ) && (row['level'] || row['Level']) === 'Warn'
                                                                                    ? '#fde68a'
                                                                                    : '#d1d5db',
                                                                    }"
                                                                >
                                                                    {{ row[col] ?? '' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                                <!-- Image viewer -->
                                                <template v-else-if="comp.type === 'image_viewer'">
                                                    <div class="pointer-events-none absolute inset-0 overflow-hidden">
                                                        <img
                                                            v-if="comp.image_src"
                                                            :src="comp.image_src"
                                                            class="h-full w-full"
                                                            style="object-fit: contain"
                                                            draggable="false"
                                                            alt=""
                                                        />
                                                        <div
                                                            v-else
                                                            class="flex h-full w-full items-center justify-center text-[9px]"
                                                            style="background: #f3f4f6; color: #9ca3af"
                                                        >
                                                            🖼 No image
                                                        </div>
                                                    </div>
                                                </template>
                                                <!-- Other components: plain label -->
                                                <div
                                                    v-else
                                                    class="pointer-events-none absolute inset-0 flex items-center gap-1.5 overflow-hidden bg-white px-2"
                                                >
                                                    <span class="truncate text-xs font-medium text-gray-800">{{ comp.label }}</span
                                                    ><span class="flex-shrink-0 font-mono text-[9px] text-gray-400">{{ comp.type }}</span>
                                                </div>
                                                <template v-if="selectedComponent === comp.id">
                                                    <div
                                                        v-for="h in MODAL_RESIZE_HANDLES"
                                                        :key="h.id"
                                                        class="absolute z-20 h-2.5 w-2.5 rounded-sm border border-blue-400 bg-white"
                                                        :style="h.s + 'cursor:' + h.cursor + ';'"
                                                        @mousedown.stop.prevent="
                                                            startHandleResize(
                                                                $event,
                                                                comp,
                                                                h.id,
                                                                editingModal?.dialog_size?.width ?? 700,
                                                                editingModal?.dialog_size?.height ?? 500,
                                                            )
                                                        "
                                                    />
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                    <!-- Log -->
                                    <template v-else-if="(editingModal!.content as any)?.type === 'log'"
                                        ><div class="h-full overflow-auto p-4">
                                            <p class="mb-2 text-xs text-gray-600">Log JSON — paste or edit rows array</p>
                                            <textarea
                                                :value="currentContentJson()"
                                                rows="20"
                                                class="field w-full resize-y border-gray-300 bg-white font-mono text-[10px] text-gray-900"
                                                spellcheck="false"
                                                @blur="onCurrentContentBlur($event)"
                                            /></div
                                    ></template>
                                    <!-- Table -->
                                    <template v-else-if="(editingModal!.content as any)?.type === 'table'"
                                        ><div class="h-full overflow-auto p-4">
                                            <table class="min-w-max border-collapse text-xs">
                                                <thead>
                                                    <tr>
                                                        <th class="w-6 border border-gray-300 bg-gray-100 p-1"></th>
                                                        <th v-for="(col, ci) in tableColumns" :key="ci" class="border border-gray-300 bg-gray-50 p-0">
                                                            <div class="flex items-center">
                                                                <input
                                                                    :value="col"
                                                                    @input="
                                                                        (e) => {
                                                                            (currentContentTarget?.content as any).columns[ci] = (
                                                                                e.target as HTMLInputElement
                                                                            ).value;
                                                                            isDirty = true;
                                                                        }
                                                                    "
                                                                    class="w-full min-w-16 bg-transparent px-2 py-1 text-xs font-medium text-gray-800 outline-none"
                                                                    placeholder="Column"
                                                                /><button
                                                                    @click="removeTableColumn(ci)"
                                                                    class="flex-shrink-0 px-1 text-red-400 opacity-40 hover:opacity-100"
                                                                >
                                                                    ×
                                                                </button>
                                                            </div>
                                                        </th>
                                                        <th class="border border-gray-300 bg-gray-50 p-1">
                                                            <button @click="addTableColumn()" class="text-xs text-indigo-500">+ Col</button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(row, ri) in tableRows" :key="ri">
                                                        <td class="border border-gray-300 bg-gray-50 p-1 text-center">
                                                            <button
                                                                @click="removeTableRow(ri)"
                                                                class="text-xs text-red-400 opacity-40 hover:opacity-100"
                                                            >
                                                                ×
                                                            </button>
                                                        </td>
                                                        <td v-for="(cell, ci) in row" :key="ci" class="border border-gray-300 p-0">
                                                            <input
                                                                :value="cell"
                                                                @input="
                                                                    (e) => {
                                                                        (currentContentTarget?.content as any).rows[ri][ci] = (
                                                                            e.target as HTMLInputElement
                                                                        ).value;
                                                                        isDirty = true;
                                                                    }
                                                                "
                                                                class="w-full min-w-20 bg-white px-2 py-1 text-xs text-gray-900 outline-none"
                                                            />
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td :colspan="tableColumns.length + 2" class="border border-gray-300 p-1">
                                                            <button @click="addTableRow()" class="text-xs text-indigo-500">+ Row</button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <p v-if="!tableColumns.length" class="mt-2 text-xs text-gray-400">Click "+ Col" to add columns</p>
                                        </div></template
                                    >
                                    <!-- Terminal -->
                                    <template v-else-if="(editingModal!.content as any)?.type === 'terminal'"
                                        ><div class="h-full overflow-auto p-4">
                                            <div class="max-w-md space-y-3">
                                                <div class="form-group">
                                                    <label class="field-label text-gray-600">Hostname</label
                                                    ><input
                                                        :value="(currentContentTarget?.content as any)?.hostname ?? ''"
                                                        @input="
                                                            (e) => {
                                                                if (currentContentTarget?.content) {
                                                                    (currentContentTarget.content as any).hostname = (
                                                                        e.target as HTMLInputElement
                                                                    ).value;
                                                                    isDirty = true;
                                                                }
                                                            }
                                                        "
                                                        class="field border-gray-300 bg-white text-gray-900"
                                                        placeholder="server1"
                                                    />
                                                </div>
                                                <div class="form-group">
                                                    <label class="field-label text-gray-600">Banner lines</label
                                                    ><textarea
                                                        v-model="terminalBannerText"
                                                        rows="3"
                                                        class="field resize-none border-gray-300 bg-white font-mono text-xs text-gray-900"
                                                        placeholder="One line per banner message"
                                                    />
                                                </div>
                                                <div>
                                                    <div class="mb-2 flex items-center justify-between">
                                                        <label class="field-label mb-0 text-gray-600">Commands</label
                                                        ><button @click="addTerminalCommand()" class="text-xs text-indigo-500 hover:text-indigo-400">
                                                            + Add
                                                        </button>
                                                    </div>
                                                    <div
                                                        v-for="(cmd, ci) in (currentContentTarget?.content as any)?.commands ?? []"
                                                        :key="ci"
                                                        class="mb-2 flex items-start gap-2 rounded border border-gray-200 bg-gray-50 p-2"
                                                    >
                                                        <div class="flex-1 space-y-1">
                                                            <input
                                                                v-model="cmd.pattern"
                                                                placeholder="Pattern"
                                                                class="field w-full border-gray-300 bg-white text-xs text-gray-900"
                                                            /><textarea
                                                                v-model="cmd.response"
                                                                rows="2"
                                                                placeholder="Response"
                                                                class="field w-full resize-none border-gray-300 bg-white font-mono text-xs text-gray-900"
                                                            /><label class="flex cursor-pointer items-center gap-1.5 text-xs text-gray-600"
                                                                ><input type="checkbox" v-model="cmd.isError" class="rounded" /> Is error</label
                                                            >
                                                        </div>
                                                        <button
                                                            @click="
                                                                (currentContentTarget?.content as any).commands.splice(ci, 1);
                                                                isDirty = true;
                                                            "
                                                            class="mt-1 flex-shrink-0 text-base leading-none text-red-400 hover:text-red-600"
                                                        >
                                                            ×
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div></template
                                    >
                                    <!-- Firewall rules -->
                                    <template v-else-if="(editingModal!.content as any)?.type === 'firewall_rules'"
                                        ><div class="h-full overflow-auto p-4">
                                            <p class="mb-3 text-xs text-gray-600">Firewall rules (JSON editor)</p>
                                            <textarea
                                                :value="currentContentJson()"
                                                rows="18"
                                                class="field w-full resize-y border-gray-300 bg-white font-mono text-[10px] text-gray-900"
                                                spellcheck="false"
                                                @blur="onCurrentContentBlur($event)"
                                            /></div
                                    ></template>
                                </div>
                            </template>

                            <!-- Dialog resize handle (bottom-right corner) -->
                            <div
                                class="absolute right-0 bottom-0 z-20 h-5 w-5 cursor-se-resize rounded-br-xl"
                                style="background: linear-gradient(135deg, transparent 40%, #6366f180 40%)"
                                @mousedown.prevent.stop="startResizeModalDialog($event)"
                            />
                        </div>
                    </div>
                </template>

                <!-- ═══ JSON TAB ═══ -->
                <template v-else-if="activeTab === 'json'">
                    <div
                        class="flex flex-shrink-0 items-center gap-3 border-b px-3 py-2"
                        :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <span class="flex-shrink-0 text-xs font-medium" :class="isDark ? 'text-gray-400' : 'text-gray-600'">PBQ JSON</span>
                        <span v-if="!jsonValid" class="flex-1 truncate font-mono text-xs text-red-400">{{ jsonError }}</span>
                        <span v-else class="flex-1 text-xs font-medium text-green-500">✓ Valid</span>
                        <button
                            @click="applyJson"
                            class="rounded bg-indigo-600 px-3 py-1 text-xs font-medium text-white transition-colors hover:bg-indigo-700"
                        >
                            Apply → Design
                        </button>
                        <button
                            @click="syncJsonFromData"
                            class="rounded border px-3 py-1 text-xs transition-colors"
                            :class="isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50'"
                        >
                            Reset
                        </button>
                    </div>
                    <div class="flex-1 overflow-hidden p-4">
                        <div
                            class="json-editor-wrapper flex h-full overflow-hidden rounded border"
                            :class="jsonValid ? (isDark ? 'border-gray-700' : 'border-gray-300') : 'border-red-400'"
                        >
                            <!-- Line numbers gutter -->
                            <div
                                ref="jsonLineNumbersRef"
                                class="json-line-numbers pointer-events-none flex-shrink-0 overflow-hidden py-3 pr-2 pl-2 text-right font-mono text-xs select-none"
                                :class="
                                    isDark
                                        ? 'border-r border-gray-700 bg-gray-800 text-gray-600'
                                        : 'border-r border-gray-200 bg-gray-50 text-gray-400'
                                "
                                aria-hidden="true"
                            >
                                <div v-for="n in jsonLineCount" :key="n" class="leading-[1.5]">{{ n }}</div>
                            </div>
                            <!-- Highlighted overlay + transparent textarea stacked -->
                            <div class="relative h-full flex-1">
                                <pre
                                    ref="jsonHighlightRef"
                                    class="json-highlight pointer-events-none absolute inset-0 m-0 overflow-hidden p-3 font-mono text-xs whitespace-pre select-none"
                                    :style="isDark ? 'background:rgb(17 24 39)' : 'background:#fff'"
                                    aria-hidden="true"
                                    v-html="highlightedJson"
                                />
                                <textarea
                                    ref="jsonTextareaRef"
                                    v-model="jsonText"
                                    class="json-textarea absolute inset-0 h-full w-full resize-none border-0 bg-transparent p-3 font-mono text-xs outline-none"
                                    :style="{ color: 'transparent', caretColor: isDark ? '#e5e7eb' : '#111827' }"
                                    spellcheck="false"
                                    autocomplete="off"
                                    @scroll="syncJsonLineNumberScroll"
                                    @blur="formatJsonInEditor"
                                    @keydown.tab.prevent="formatJsonInEditor"
                                    @keydown.ctrl.s.prevent="savePBQ"
                                    @keydown.meta.s.prevent="savePBQ"
                                />
                            </div>
                        </div>
                    </div>
                </template>

                <!-- ═══ PREVIEW TAB ═══ -->
                <template v-else-if="activeTab === 'preview'">
                    <div
                        class="flex flex-shrink-0 items-center gap-3 border-b px-3 py-2"
                        :class="isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-gray-50'"
                    >
                        <span class="text-xs font-medium" :class="isDark ? 'text-gray-400' : 'text-gray-600'">Live Preview</span>
                        <div class="flex-1" />
                        <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="isDark ? 'text-gray-300' : 'text-gray-600'">
                            <input type="checkbox" v-model="previewMode" true-value="review" false-value="practice" class="rounded" />
                            Review mode
                        </label>
                        <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="isDark ? 'text-gray-300' : 'text-gray-600'">
                            <input type="checkbox" v-model="previewDark" class="rounded" />
                            Dark
                        </label>
                    </div>
                    <div class="flex-1 overflow-auto" :class="previewDark ? 'bg-gray-900' : 'bg-gray-100'">
                        <PBQRenderer :pbq="pbqData as any" :mode="previewMode === 'review' ? 'review' : 'preview'" :is-theme-dark="previewDark" />
                    </div>
                </template>
            </main>

            <!-- ── RIGHT: Properties panel (hidden on JSON tab) ─────────────────── -->
            <aside
                v-show="activeTab !== 'json'"
                class="right-panel overflow-y-auto border-l"
                :class="isDark ? 'border-gray-700 bg-gray-800 text-gray-200' : 'border-gray-200 bg-white text-gray-800'"
            >
                <div class="p-3">
                    <!-- Preview tab controls -->
                    <template v-if="activeTab === 'preview'">
                        <p class="panel-heading mb-3 text-indigo-500">Preview Controls</p>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Mode</label>
                            <select v-model="previewMode" class="field" :class="fieldClass">
                                <option value="practice">Practice</option>
                                <option value="review">Review</option>
                            </select>
                        </div>
                        <label class="mb-3 flex cursor-pointer items-center gap-2 text-xs">
                            <input type="checkbox" v-model="previewDark" class="rounded" />
                            <span>Dark theme</span>
                        </label>
                        <div class="border-t pt-3" :class="isDark ? 'border-gray-700' : 'border-gray-200'">
                            <p class="text-xs italic" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                Preview reflects the current canvas state. Switch to Design to make changes.
                            </p>
                        </div>
                    </template>

                    <!-- Design tab: Modal Properties (modal selected) -->
                    <template v-else-if="selectedModal">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="panel-heading mb-0 text-amber-600">Modal Hotspot</p>
                            <button @click="deleteModal(selectedModal!.id)" class="text-xs text-red-400 hover:text-red-600">Delete</button>
                        </div>

                        <div class="form-group">
                            <label class="field-label" :class="labelClass">ID</label>
                            <input v-model="selectedModal.id" class="field font-mono" :class="fieldClass" />
                        </div>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Label</label>
                            <input v-model="selectedModal.label" class="field" :class="fieldClass" />
                        </div>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Interaction style</label>
                            <div class="flex gap-4">
                                <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                                    <input type="radio" v-model="selectedModal.style" value="hotspot" />
                                    <span>Hotspot ⊕</span>
                                </label>
                                <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                                    <input type="radio" v-model="selectedModal.style" value="magnifier" />
                                    <span>Magnifier 🔍</span>
                                </label>
                            </div>
                        </div>

                        <p class="section-heading mt-3" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Position & Size</p>
                        <div class="mb-3 grid grid-cols-2 gap-1.5">
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">X (px)</label>
                                <input type="number" v-model.number="selectedModal.position.x" min="0" class="field" :class="fieldClass" />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">Y (px)</label>
                                <input type="number" v-model.number="selectedModal.position.y" min="0" class="field" :class="fieldClass" />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">W (px)</label>
                                <input type="number" v-model.number="selectedModal.size.width" min="20" class="field" :class="fieldClass" />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">H (px)</label>
                                <input type="number" v-model.number="selectedModal.size.height" min="10" class="field" :class="fieldClass" />
                            </div>
                        </div>

                        <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Content Mode</p>
                        <div class="mb-3 flex flex-col gap-1">
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                                <input
                                    type="radio"
                                    :checked="getModalMode(selectedModal) === 'image'"
                                    @change="setModalMode(selectedModal!, 'image')"
                                />
                                <span>Image (URL)</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                                <input
                                    type="radio"
                                    :checked="getModalMode(selectedModal) === 'single'"
                                    @change="setModalMode(selectedModal!, 'single')"
                                />
                                <span>Single content</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs">
                                <input
                                    type="radio"
                                    :checked="getModalMode(selectedModal) === 'tabs'"
                                    @change="setModalMode(selectedModal!, 'tabs')"
                                />
                                <span>Multi-tab</span>
                            </label>
                        </div>

                        <!-- Image mode -->
                        <template v-if="getModalMode(selectedModal) === 'image'">
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Image URL</label>
                                <input v-model="selectedModal.src" class="field" :class="fieldClass" placeholder="https://..." />
                            </div>
                        </template>

                        <!-- Single content mode -->
                        <template v-else-if="getModalMode(selectedModal) === 'single'">
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Content type</label>
                                <select
                                    :value="(selectedModal.content as any)?.type ?? ''"
                                    class="field"
                                    :class="fieldClass"
                                    @change="(e) => setSingleContentType(selectedModal!, (e.target as HTMLSelectElement).value)"
                                >
                                    <option value="log">Log (dark terminal-style)</option>
                                    <option value="table">Table</option>
                                    <option value="firewall_rules">Firewall rules editor</option>
                                    <option value="terminal">Interactive terminal</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Content JSON</label>
                                <textarea
                                    :value="singleContentJson(selectedModal)"
                                    rows="8"
                                    class="field resize-y font-mono text-[10px]"
                                    :class="fieldClass"
                                    spellcheck="false"
                                    @blur="onSingleContentBlur(selectedModal!, $event)"
                                />
                            </div>
                        </template>

                        <!-- Multi-tab mode -->
                        <template v-else>
                            <div class="mb-2 flex items-center justify-between">
                                <p class="section-heading mb-0" :class="isDark ? 'text-gray-300' : 'text-gray-500'">
                                    Tabs ({{ selectedModal.tabs?.length ?? 0 }})
                                </p>
                                <button @click="addModalTab(selectedModal!)" class="text-xs text-indigo-500 hover:text-indigo-400">+ Add tab</button>
                            </div>
                            <p v-if="!selectedModal.tabs?.length" class="mb-2 text-xs italic" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                No tabs yet
                            </p>
                            <div
                                v-for="(tab, ti) in selectedModal.tabs ?? []"
                                :key="tab.id"
                                class="mb-1 flex cursor-pointer items-center gap-0.5 rounded px-1.5 py-1 text-xs"
                                :class="[
                                    selectedTabId === tab.id
                                        ? isDark
                                            ? 'bg-indigo-900/40 text-indigo-300 ring-1 ring-indigo-700'
                                            : 'bg-indigo-50 text-indigo-800 ring-1 ring-indigo-200'
                                        : isDark
                                          ? 'text-gray-300 hover:bg-gray-700'
                                          : 'text-gray-700 hover:bg-gray-50',
                                ]"
                                @click="selectedTabId = tab.id"
                            >
                                <span class="flex-1 truncate font-medium">{{ tab.label || tab.id }}</span>
                                <span class="mr-1 flex-shrink-0 text-[9px] opacity-50">{{ getTabContentType(tab) }}</span>
                                <button
                                    @click.stop="moveModalTab(selectedModal!, ti, -1)"
                                    class="px-0.5 text-[10px] opacity-40 hover:opacity-100"
                                    title="Move up"
                                >
                                    ↑
                                </button>
                                <button
                                    @click.stop="moveModalTab(selectedModal!, ti, 1)"
                                    class="px-0.5 text-[10px] opacity-40 hover:opacity-100"
                                    title="Move down"
                                >
                                    ↓
                                </button>
                                <button @click.stop="removeModalTab(selectedModal!, ti)" class="px-0.5 text-red-400 hover:text-red-600">×</button>
                            </div>

                            <!-- Tab editor -->
                            <template v-if="selectedModalTab">
                                <div class="mt-2 border-t pt-2" :class="isDark ? 'border-gray-700' : 'border-gray-200'">
                                    <p class="mb-2 text-[10px] font-semibold" :class="isDark ? 'text-gray-300' : 'text-gray-500'">
                                        Editing: {{ selectedModalTab.label }}
                                    </p>
                                    <div class="form-group">
                                        <label class="field-label" :class="labelClass">Tab label</label>
                                        <input v-model="selectedModalTab.label" class="field" :class="fieldClass" />
                                    </div>
                                    <div class="form-group">
                                        <label class="field-label" :class="labelClass">Tab ID</label>
                                        <input v-model="selectedModalTab.id" class="field font-mono" :class="fieldClass" />
                                    </div>
                                    <div class="form-group">
                                        <label class="field-label" :class="labelClass">Content type</label>
                                        <select
                                            :value="getTabContentType(selectedModalTab)"
                                            class="field"
                                            :class="fieldClass"
                                            @change="(e) => setTabContentType(selectedModalTab!, (e.target as HTMLSelectElement).value)"
                                        >
                                            <option value="components">Form components (placement-driven)</option>
                                            <option value="log">Log (dark terminal)</option>
                                            <option value="table">Table</option>
                                            <option value="firewall_rules">Firewall rules editor</option>
                                            <option value="terminal">Interactive terminal</option>
                                        </select>
                                    </div>
                                    <template v-if="getTabContentType(selectedModalTab) === 'components'">
                                        <label class="field-label" :class="labelClass">Assigned components</label>
                                        <p
                                            v-if="!getComponentsInModalTab(selectedModal!.id, selectedModalTab.id).length"
                                            class="mt-1 text-xs italic"
                                            :class="isDark ? 'text-gray-500' : 'text-gray-400'"
                                        >
                                            None — set Placement → Modal tab on a component
                                        </p>
                                        <div
                                            v-for="c in getComponentsInModalTab(selectedModal!.id, selectedModalTab.id)"
                                            :key="c.id"
                                            class="flex items-center gap-1 py-0.5 text-xs"
                                        >
                                            <span class="truncate">{{ c.label }}</span>
                                            <span class="font-mono text-[10px] opacity-40">{{ c.id }}</span>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <div class="form-group">
                                            <label class="field-label" :class="labelClass">Content JSON</label>
                                            <textarea
                                                :value="tabContentJson(selectedModalTab)"
                                                rows="8"
                                                class="field resize-y font-mono text-[10px]"
                                                :class="fieldClass"
                                                spellcheck="false"
                                                @blur="onTabContentBlur(selectedModalTab!, $event)"
                                            />
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </template>
                    </template>

                    <!-- Design tab: Modal mode right panel (nothing selected in modal editor) -->
                    <template v-else-if="designMode === 'modal' && !selectedComponent">
                        <!-- TABBED MODE: tab properties for active tab -->
                        <template v-if="isTabbedMode">
                            <p class="panel-heading mb-3 text-amber-600">Tab Properties</p>
                            <template v-if="activeModalTab">
                                <div class="form-group">
                                    <label class="field-label" :class="labelClass">Tab label</label>
                                    <input v-model="activeModalTab.label" class="field" :class="fieldClass" />
                                </div>
                                <div class="form-group">
                                    <label class="field-label" :class="labelClass">Tab ID</label>
                                    <input v-model="activeModalTab.id" class="field font-mono" :class="fieldClass" />
                                </div>
                                <div class="form-group">
                                    <label class="field-label" :class="labelClass">Content type</label>
                                    <select
                                        :value="getTabContentType(activeModalTab)"
                                        class="field"
                                        :class="fieldClass"
                                        @change="(e) => setTabContentType(activeModalTab!, (e.target as HTMLSelectElement).value)"
                                    >
                                        <option value="components">Form components</option>
                                        <option value="log">Log (dark terminal)</option>
                                        <option value="table">Table</option>
                                        <option value="firewall_rules">Firewall rules</option>
                                        <option value="terminal">Interactive terminal</option>
                                    </select>
                                </div>
                            </template>
                            <template v-else>
                                <p class="text-xs italic" :class="isDark ? 'text-gray-500' : 'text-gray-400'">Select a tab above</p>
                            </template>
                        </template>

                        <!-- SINGLE/TABLESS MODE: modal content type selector -->
                        <template v-else>
                            <p class="panel-heading mb-3 text-amber-600">Modal Screen</p>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Label</label>
                                <input
                                    :value="editingModal?.label"
                                    @input="
                                        (e) => {
                                            if (editingModal) {
                                                editingModal.label = (e.target as HTMLInputElement).value;
                                                isDirty = true;
                                            }
                                        }
                                    "
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Content type</label>
                                <select
                                    :value="editingModal?.content ? ((editingModal.content as any).type ?? 'components') : 'components'"
                                    class="field"
                                    :class="fieldClass"
                                    @change="(e) => editingModal && setSingleContentType(editingModal, (e.target as HTMLSelectElement).value)"
                                >
                                    <option value="components">Form components</option>
                                    <option value="log">Log (dark terminal)</option>
                                    <option value="table">Table</option>
                                    <option value="firewall_rules">Firewall rules</option>
                                    <option value="terminal">Interactive terminal</option>
                                </select>
                            </div>
                            <p class="mt-1 text-xs" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                Use "+ Add tabs" in the modal title bar to switch to a multi-tab layout.
                            </p>
                        </template>

                        <!-- Footer: dialog size + back link -->
                        <div class="mt-4 border-t pt-3" :class="isDark ? 'border-gray-700' : 'border-gray-200'">
                            <p class="section-heading mb-2" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Dialog size</p>
                            <div class="mb-3 grid grid-cols-2 gap-1.5">
                                <div>
                                    <label class="field-label text-[10px]" :class="labelClass">Width (px)</label>
                                    <input
                                        type="number"
                                        :value="editingModal?.dialog_size?.width ?? 700"
                                        min="320"
                                        max="1600"
                                        class="field"
                                        :class="fieldClass"
                                        @change="
                                            (e) => {
                                                if (editingModal) {
                                                    if (!editingModal.dialog_size) editingModal.dialog_size = { width: 700, height: 500 };
                                                    editingModal.dialog_size.width = Math.max(320, +(e.target as HTMLInputElement).value);
                                                    isDirty = true;
                                                }
                                            }
                                        "
                                    />
                                </div>
                                <div>
                                    <label class="field-label text-[10px]" :class="labelClass">Height (px)</label>
                                    <input
                                        type="number"
                                        :value="editingModal?.dialog_size?.height ?? 500"
                                        min="200"
                                        max="1200"
                                        class="field"
                                        :class="fieldClass"
                                        @change="
                                            (e) => {
                                                if (editingModal) {
                                                    if (!editingModal.dialog_size) editingModal.dialog_size = { width: 700, height: 500 };
                                                    editingModal.dialog_size.height = Math.max(200, +(e.target as HTMLInputElement).value);
                                                    isDirty = true;
                                                }
                                            }
                                        "
                                    />
                                </div>
                            </div>
                            <button
                                @click="exitModalEditor"
                                class="text-xs transition-colors"
                                :class="isDark ? 'text-indigo-400 hover:text-indigo-300' : 'text-indigo-600 hover:text-indigo-800'"
                            >
                                ← Back to canvas
                            </button>
                        </div>
                    </template>

                    <!-- Design tab: PBQ Settings (nothing selected) -->
                    <template v-else-if="!selectedComponent">
                        <p class="panel-heading mb-3 text-indigo-500">PBQ Settings</p>

                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Title</label>
                            <input v-model="pbqData.title" class="field" :class="fieldClass" />
                        </div>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Type</label>
                            <select v-model="pbqData.type" class="field" :class="fieldClass">
                                <option v-for="t in PBQ_TYPES" :key="t" :value="t">{{ formatType(t) }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Instructions</label>
                            <textarea v-model="pbqData.instructions" rows="3" class="field resize-none" :class="fieldClass" />
                        </div>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Background Image URL</label>
                            <input v-model="pbqData.background_image" class="field" :class="fieldClass" />
                        </div>

                        <p class="section-heading mt-4" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Constraints</p>
                        <label class="mb-2 flex cursor-pointer items-center gap-2 text-xs" :class="labelClass">
                            <input type="checkbox" v-model="pbqData.constraints.unique_options" class="rounded" />
                            <span>Each option once only</span>
                        </label>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Options per component</label>
                            <input
                                type="number"
                                v-model.number="pbqData.constraints.options_per_component"
                                min="1"
                                max="10"
                                class="field w-20"
                                :class="fieldClass"
                            />
                        </div>

                        <p class="section-heading mt-3" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Scoring</p>
                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Method</label>
                            <select v-model="pbqData.scoring.method" class="field" :class="fieldClass">
                                <option value="component_based">Component-based</option>
                                <option value="slot_based">Slot-based</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Correct pts</label>
                                <input
                                    type="number"
                                    v-model.number="pbqData.scoring.per_component_correct"
                                    step="0.5"
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Partial pts</label>
                                <input
                                    type="number"
                                    v-model.number="pbqData.scoring.per_component_partial"
                                    step="0.25"
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                        </div>
                    </template>

                    <!-- Design tab: Component Properties (selected) -->
                    <template v-else-if="selectedComponentData">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="panel-heading mb-0 text-indigo-500">Component</p>
                            <button @click="deleteComponent(selectedComponent!)" class="text-xs text-red-400 transition-colors hover:text-red-600">
                                Delete
                            </button>
                        </div>

                        <!-- Type chip -->
                        <span
                            class="mb-3 inline-flex items-center rounded px-2 py-0.5 text-xs font-medium"
                            :class="typeColorClass(selectedComponentData.type ?? 'dropdown')"
                            >{{ selectedComponentData.type ?? 'dropdown' }}</span
                        >

                        <div class="form-group">
                            <label class="field-label" :class="labelClass">ID</label>
                            <input
                                :value="selectedComponentData.id"
                                class="field font-mono"
                                :class="fieldClass"
                                placeholder="comp_123"
                                @change="onComponentIdChange"
                            />
                        </div>

                        <div class="form-group">
                            <label class="field-label" :class="labelClass">Label</label>
                            <input v-model="selectedComponentData.label" class="field" :class="fieldClass" />
                        </div>

                        <div class="mb-3 flex gap-4">
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input type="checkbox" v-model="selectedComponentData.label_above" class="rounded" />
                                <span>Label above</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input
                                    type="checkbox"
                                    :checked="selectedComponentData.scorable !== false"
                                    @change="selectedComponentData.scorable = ($event.target as HTMLInputElement).checked"
                                    class="rounded"
                                />
                                <span>Scorable</span>
                            </label>
                        </div>

                        <!-- Position & Size -->
                        <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Position & Size</p>
                        <div class="mb-3 grid grid-cols-2 gap-1.5">
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">X (px)</label>
                                <input
                                    type="number"
                                    v-model.number="selectedComponentData.position.x"
                                    min="0"
                                    @change="clampPosition(selectedComponentData!)"
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">Y (px)</label>
                                <input
                                    type="number"
                                    v-model.number="selectedComponentData.position.y"
                                    min="0"
                                    @change="clampPosition(selectedComponentData!)"
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">W (px)</label>
                                <input type="number" v-model.number="selectedComponentData.size.width" min="20" class="field" :class="fieldClass" />
                            </div>
                            <div>
                                <label class="field-label text-[10px]" :class="labelClass">H (px)</label>
                                <input type="number" v-model.number="selectedComponentData.size.height" min="10" class="field" :class="fieldClass" />
                            </div>
                        </div>

                        <!-- Placement -->
                        <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Placement</p>
                        <div class="mb-3 flex flex-col gap-1">
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input
                                    type="radio"
                                    :checked="getComponentPlacementType(selectedComponentData) === 'diagram'"
                                    @change="setComponentPlacement(selectedComponentData!, 'diagram')"
                                />
                                <span>Canvas (diagram)</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input
                                    type="radio"
                                    :checked="getComponentPlacementType(selectedComponentData) === 'modal'"
                                    @change="setComponentPlacement(selectedComponentData!, 'modal')"
                                />
                                <span>Modal tab</span>
                            </label>
                            <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input
                                    type="radio"
                                    :checked="getComponentPlacementType(selectedComponentData) === 'inline'"
                                    @change="setComponentPlacement(selectedComponentData!, 'inline')"
                                />
                                <span>Inline (below canvas)</span>
                            </label>
                        </div>
                        <template v-if="getComponentPlacementType(selectedComponentData) === 'modal'">
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Modal</label>
                                <select
                                    :value="getComponentModalId(selectedComponentData)"
                                    class="field"
                                    :class="fieldClass"
                                    @change="(e) => setComponentModalId(selectedComponentData!, (e.target as HTMLSelectElement).value)"
                                >
                                    <option value="">— select modal —</option>
                                    <option v-for="m in pbqData.modals" :key="m.id" :value="m.id">
                                        {{ m.label || m.id }}
                                    </option>
                                </select>
                            </div>
                            <div v-if="getComponentModalId(selectedComponentData)" class="form-group">
                                <label class="field-label" :class="labelClass">Tab</label>
                                <select
                                    :value="getComponentTabId(selectedComponentData)"
                                    class="field"
                                    :class="fieldClass"
                                    @change="(e) => setComponentTabId(selectedComponentData!, (e.target as HTMLSelectElement).value)"
                                >
                                    <option value="">— any / first tab —</option>
                                    <option v-for="t in getTabsForModal(getComponentModalId(selectedComponentData))" :key="t.id" :value="t.id">
                                        {{ t.label || t.id }}
                                    </option>
                                </select>
                            </div>
                        </template>

                        <!-- ── Dropdown ── -->
                        <template v-if="!selectedComponentData.type || selectedComponentData.type === 'dropdown'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Dropdown</p>
                            <label class="mb-3 flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                <input type="checkbox" v-model="selectedComponentData.card" class="rounded" />
                                <span>Card mode (labelled box with header)</span>
                            </label>
                            <div v-if="selectedComponentData.card" class="form-group">
                                <label class="field-label" :class="labelClass">Slots</label>
                                <input
                                    type="number"
                                    v-model.number="selectedComponentData.slots"
                                    min="1"
                                    max="10"
                                    class="field w-20"
                                    :class="fieldClass"
                                />
                            </div>

                            <!-- Options list -->
                            <div class="mb-1 flex items-center justify-between">
                                <label class="field-label mb-0" :class="labelClass">Options</label>
                                <button @click="addDropdownOption(selectedComponentData)" class="text-xs text-indigo-500 hover:text-indigo-400">
                                    + Add
                                </button>
                            </div>
                            <p
                                v-if="!selectedComponentData.options?.length"
                                class="mb-2 text-xs italic"
                                :class="isDark ? 'text-gray-500' : 'text-gray-400'"
                            >
                                No options yet — add one above
                            </p>
                            <div
                                v-for="(opt, oi) in selectedComponentData.options ?? []"
                                :key="oi"
                                class="mb-1 flex items-center gap-1 rounded px-1 py-0.5"
                                :class="[
                                    optionDragOver === oi
                                        ? isDark
                                            ? 'bg-indigo-900/50 ring-1 ring-indigo-400'
                                            : 'bg-indigo-50 ring-1 ring-indigo-400'
                                        : isDark
                                          ? 'hover:bg-gray-700/40'
                                          : 'hover:bg-gray-50',
                                ]"
                                draggable="true"
                                @dragstart="onOptionDragStart($event, oi)"
                                @dragover.prevent="optionDragOver = oi"
                                @dragleave="optionDragOver = null"
                                @drop.prevent="onOptionDrop(selectedComponentData, oi)"
                                @dragend="onOptionDragEnd"
                            >
                                <span
                                    class="flex-shrink-0 cursor-grab text-sm leading-none select-none active:cursor-grabbing"
                                    :class="isDark ? 'text-gray-500 hover:text-gray-300' : 'text-gray-300 hover:text-gray-500'"
                                    title="Drag to reorder"
                                    >⠿</span
                                >
                                <input
                                    v-model="selectedComponentData.options![oi].value"
                                    placeholder="value"
                                    class="field-xs min-w-0 flex-1"
                                    :class="fieldClass"
                                />
                                <input
                                    v-model="selectedComponentData.options![oi].label"
                                    placeholder="label"
                                    class="field-xs min-w-0 flex-1"
                                    :class="fieldClass"
                                />
                                <button
                                    @click="removeDropdownOption(selectedComponentData, oi)"
                                    class="flex-shrink-0 px-0.5 text-base leading-none text-red-400 hover:text-red-600"
                                >
                                    ×
                                </button>
                            </div>

                            <!-- Correct answers -->
                            <div class="form-group mt-2">
                                <label class="field-label" :class="labelClass">Correct answers</label>
                                <div
                                    v-for="si in Array.from(
                                        { length: selectedComponentData.card ? (selectedComponentData.slots ?? 1) : 1 },
                                        (_, i) => i,
                                    )"
                                    :key="si"
                                    class="mb-1.5"
                                >
                                    <label v-if="selectedComponentData.card" class="field-label text-[10px]" :class="labelClass"
                                        >Slot {{ si + 1 }}</label
                                    >
                                    <select v-model="selectedComponentData.correct_answers[si]" class="field" :class="fieldClass">
                                        <option value="">— none —</option>
                                        <option v-for="opt in selectedComponentData.options ?? []" :key="opt.value" :value="opt.value">
                                            {{ opt.label || opt.value }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </template>

                        <!-- ── Text Input ── -->
                        <template v-else-if="selectedComponentData.type === 'text_input'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Text Input</p>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Validation</label>
                                <select v-model="selectedComponentData.input_validation" class="field" :class="fieldClass">
                                    <option value="">None</option>
                                    <option value="ipv4">IPv4</option>
                                    <option value="ipv6">IPv6</option>
                                    <option value="ipv4_or_ipv6">IPv4 or IPv6</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Correct answer</label>
                                <input
                                    v-model="selectedComponentData.correct_answers[0]"
                                    placeholder="Expected value"
                                    class="field"
                                    :class="fieldClass"
                                />
                            </div>
                        </template>

                        <!-- ── Radio Group ── -->
                        <template v-else-if="selectedComponentData.type === 'radio_group'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Radio Buttons</p>
                            <div
                                v-for="(btn, ri) in selectedComponentData.radio_buttons ?? []"
                                :key="ri"
                                class="mb-2 rounded border p-2"
                                :class="isDark ? 'border-gray-600 bg-gray-700/40' : 'border-gray-200 bg-gray-50'"
                            >
                                <div class="mb-1 flex items-center justify-between">
                                    <span class="text-xs font-medium" :class="isDark ? 'text-gray-300' : 'text-gray-600'">Button {{ ri + 1 }}</span>
                                    <button @click="removeRadioButton(selectedComponentData, ri)" class="text-xs text-red-400">×</button>
                                </div>
                                <div class="form-group mb-1">
                                    <label class="field-label text-[10px]" :class="labelClass">Value</label>
                                    <input v-model="btn.value" class="field" :class="fieldClass" />
                                </div>
                                <div class="grid grid-cols-2 gap-1">
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">X</label>
                                        <input type="number" v-model.number="btn.position.x" class="field" :class="fieldClass" />
                                    </div>
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">Y</label>
                                        <input type="number" v-model.number="btn.position.y" class="field" :class="fieldClass" />
                                    </div>
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">W</label>
                                        <input
                                            type="number"
                                            :value="btn.size?.width ?? selectedComponentData.size.width"
                                            @input="
                                                (e) => setRadioBtnSize(btn, selectedComponentData!, 'width', +(e.target as HTMLInputElement).value)
                                            "
                                            class="field"
                                            :class="fieldClass"
                                        />
                                    </div>
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">H</label>
                                        <input
                                            type="number"
                                            :value="btn.size?.height ?? selectedComponentData.size.height"
                                            @input="
                                                (e) => setRadioBtnSize(btn, selectedComponentData!, 'height', +(e.target as HTMLInputElement).value)
                                            "
                                            class="field"
                                            :class="fieldClass"
                                        />
                                    </div>
                                </div>
                            </div>
                            <button @click="addRadioButton(selectedComponentData)" class="mb-2 block text-xs text-indigo-500 hover:text-indigo-400">
                                + Add button
                            </button>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Correct answer</label>
                                <!-- Single-button mode: the component itself is the answer -->
                                <template v-if="!selectedComponentData.radio_buttons?.length">
                                    <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                        <input
                                            type="checkbox"
                                            :checked="selectedComponentData.correct_answers.includes(selectedComponentData.id)"
                                            @change="
                                                toggleCorrectAnswer(
                                                    selectedComponentData,
                                                    selectedComponentData.id,
                                                    ($event.target as HTMLInputElement).checked,
                                                )
                                            "
                                            class="rounded"
                                        />
                                        <span>Must be selected</span>
                                    </label>
                                </template>
                                <!-- Multi-button mode: pick which value is correct -->
                                <template v-else>
                                    <select v-model="selectedComponentData.correct_answers[0]" class="field" :class="fieldClass">
                                        <option value="">— none —</option>
                                        <option v-for="btn in selectedComponentData.radio_buttons" :key="btn.value" :value="btn.value">
                                            {{ btn.value }}
                                        </option>
                                    </select>
                                </template>
                            </div>
                        </template>

                        <!-- ── Checkbox Group ── -->
                        <template v-else-if="selectedComponentData.type === 'checkbox_group'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Checkboxes</p>
                            <div
                                v-for="(cb, ci) in selectedComponentData.checkboxes ?? []"
                                :key="cb.id"
                                class="mb-2 rounded border p-2"
                                :class="isDark ? 'border-gray-600 bg-gray-700/40' : 'border-gray-200 bg-gray-50'"
                            >
                                <div class="mb-1 flex items-center justify-between">
                                    <span class="text-xs font-medium" :class="isDark ? 'text-gray-300' : 'text-gray-600'">CB {{ ci + 1 }}</span>
                                    <button @click="removeCheckbox(selectedComponentData, ci)" class="text-xs text-red-400">×</button>
                                </div>
                                <div class="form-group mb-1">
                                    <label class="field-label text-[10px]" :class="labelClass">ID / Value</label>
                                    <input v-model="cb.id" class="field" :class="fieldClass" />
                                </div>
                                <div class="grid grid-cols-2 gap-1">
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">X</label>
                                        <input type="number" v-model.number="cb.position.x" class="field" :class="fieldClass" />
                                    </div>
                                    <div>
                                        <label class="field-label text-[10px]" :class="labelClass">Y</label>
                                        <input type="number" v-model.number="cb.position.y" class="field" :class="fieldClass" />
                                    </div>
                                </div>
                            </div>
                            <button @click="addCheckbox(selectedComponentData)" class="mb-2 block text-xs text-indigo-500 hover:text-indigo-400">
                                + Add checkbox
                            </button>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Correct answers</label>
                                <!-- Single-box mode: no sub-items — the checkbox itself is the answer -->
                                <template v-if="!selectedComponentData.checkboxes?.length">
                                    <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                        <input
                                            type="checkbox"
                                            :checked="selectedComponentData.correct_answers.includes(selectedComponentData.id)"
                                            @change="
                                                toggleCorrectAnswer(
                                                    selectedComponentData,
                                                    selectedComponentData.id,
                                                    ($event.target as HTMLInputElement).checked,
                                                )
                                            "
                                            class="rounded"
                                        />
                                        <span>Must be checked</span>
                                    </label>
                                </template>
                                <!-- Multi-box mode: each sub-item can be individually correct -->
                                <template v-else>
                                    <div v-for="cb in selectedComponentData.checkboxes" :key="cb.id" class="mb-1">
                                        <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                            <input
                                                type="checkbox"
                                                :value="cb.id"
                                                :checked="selectedComponentData.correct_answers.includes(cb.id)"
                                                @change="
                                                    toggleCorrectAnswer(selectedComponentData, cb.id, ($event.target as HTMLInputElement).checked)
                                                "
                                                class="rounded"
                                            />
                                            <span>{{ cb.id }}</span>
                                        </label>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- ── Drag Target ── -->
                        <template v-else-if="selectedComponentData.type === 'drag_target'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Drag Target</p>

                            <!-- Ordered toggle -->
                            <div class="form-group">
                                <label class="flex cursor-pointer items-center gap-2 text-xs" :class="labelClass">
                                    <input
                                        type="checkbox"
                                        :checked="!!selectedComponentData.ordered"
                                        @change="selectedComponentData.ordered = ($event.target as HTMLInputElement).checked"
                                        class="rounded"
                                    />
                                    <span>Order matters (e.g. OSI layers)</span>
                                </label>
                            </div>

                            <!-- No drag items yet -->
                            <p v-if="!dragItemComponents.length" class="mt-1 text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                Add Drag Item components to the canvas first
                            </p>

                            <template v-else>
                                <!-- Ordered mode: numbered list with move controls -->
                                <template v-if="selectedComponentData.ordered">
                                    <p class="field-label mb-1" :class="labelClass">Correct order (top → bottom)</p>
                                    <!-- Selected items in order -->
                                    <div
                                        v-for="(id, idx) in selectedComponentData.correct_answers.filter(Boolean)"
                                        :key="id"
                                        class="mb-1 flex items-center gap-1 rounded px-2 py-1"
                                        :class="isDark ? 'bg-gray-700' : 'border border-amber-200 bg-amber-50'"
                                    >
                                        <span
                                            class="w-4 flex-shrink-0 text-center font-mono text-[10px]"
                                            :class="isDark ? 'text-gray-400' : 'text-amber-700'"
                                            >{{ idx + 1 }}</span
                                        >
                                        <span class="flex-1 truncate text-xs" :class="labelClass">
                                            {{ dragItemComponents.find((d) => d.id === id)?.label || id }}
                                        </span>
                                        <div class="flex flex-col gap-0.5">
                                            <button
                                                :disabled="idx === 0"
                                                @click="dragTargetMoveAnswer(selectedComponentData, idx, -1)"
                                                class="px-0.5 text-[10px] leading-none disabled:opacity-30"
                                                :class="isDark ? 'text-gray-400 hover:text-white' : 'text-gray-500 hover:text-gray-900'"
                                            >
                                                ▲
                                            </button>
                                            <button
                                                :disabled="idx === selectedComponentData.correct_answers.filter(Boolean).length - 1"
                                                @click="dragTargetMoveAnswer(selectedComponentData, idx, 1)"
                                                class="px-0.5 text-[10px] leading-none disabled:opacity-30"
                                                :class="isDark ? 'text-gray-400 hover:text-white' : 'text-gray-500 hover:text-gray-900'"
                                            >
                                                ▼
                                            </button>
                                        </div>
                                        <button
                                            @click="toggleCorrectAnswer(selectedComponentData, id, false)"
                                            class="ml-0.5 text-xs leading-none text-red-400 hover:text-red-600"
                                        >
                                            ×
                                        </button>
                                    </div>
                                    <!-- Unselected drag items to add -->
                                    <div
                                        v-for="di in dragItemComponents.filter((d) => !selectedComponentData.correct_answers.includes(d.id))"
                                        :key="di.id"
                                        class="mb-1 flex items-center gap-1"
                                    >
                                        <button
                                            @click="toggleCorrectAnswer(selectedComponentData, di.id, true)"
                                            class="text-xs text-indigo-500 hover:text-indigo-400"
                                        >
                                            + {{ di.label || di.id }}
                                        </button>
                                    </div>
                                </template>

                                <!-- Unordered mode: checkbox list -->
                                <template v-else>
                                    <p class="field-label mb-1" :class="labelClass">Correct answers (any order)</p>
                                    <div v-for="di in dragItemComponents" :key="di.id" class="mb-1">
                                        <label class="flex cursor-pointer items-center gap-1.5 text-xs" :class="labelClass">
                                            <input
                                                type="checkbox"
                                                :checked="selectedComponentData.correct_answers.includes(di.id)"
                                                @change="
                                                    toggleCorrectAnswer(selectedComponentData, di.id, ($event.target as HTMLInputElement).checked)
                                                "
                                                class="rounded"
                                            />
                                            <span>{{ di.label || di.id }}</span>
                                        </label>
                                    </div>
                                </template>
                            </template>
                        </template>

                        <!-- ── Log Viewer ── -->
                        <template v-else-if="selectedComponentData.type === 'log_viewer'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Log Viewer</p>

                            <!-- Columns -->
                            <div class="form-group">
                                <div class="mb-1 flex items-center justify-between">
                                    <label class="field-label mb-0" :class="labelClass">Columns</label>
                                    <button @click="addLogViewerColumn" class="text-xs text-indigo-500 hover:text-indigo-400">+ Add</button>
                                </div>
                                <div v-for="(col, ci) in logViewerColumns" :key="ci" class="mb-1 flex items-center gap-1">
                                    <input
                                        :value="col"
                                        @change="renameLogViewerColumn(ci, ($event.target as HTMLInputElement).value)"
                                        class="field flex-1 text-xs"
                                        :class="fieldClass"
                                        placeholder="Column name"
                                    />
                                    <button
                                        @click="removeLogViewerColumn(ci)"
                                        class="flex-shrink-0 px-0.5 text-base leading-none text-red-400 hover:text-red-600"
                                    >
                                        ×
                                    </button>
                                </div>
                                <p v-if="!logViewerColumns.length" class="text-[10px] italic" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                    No columns — add one above
                                </p>
                            </div>

                            <!-- Import mode tabs -->
                            <div class="form-group">
                                <div
                                    class="mb-2 flex w-fit items-center gap-0 overflow-hidden rounded border text-xs font-medium"
                                    :class="isDark ? 'border-gray-600' : 'border-gray-300'"
                                >
                                    <button
                                        v-for="tab in ['visual', 'json', 'csv'] as const"
                                        :key="tab"
                                        @click="
                                            logViewerTab = tab;
                                            logViewerImportText = '';
                                        "
                                        class="px-3 py-1 capitalize transition-colors"
                                        :class="
                                            logViewerTab === tab
                                                ? 'bg-indigo-600 text-white'
                                                : isDark
                                                  ? 'text-gray-300 hover:bg-gray-700'
                                                  : 'text-gray-600 hover:bg-gray-100'
                                        "
                                    >
                                        {{ tab === 'csv' ? 'CSV' : tab.charAt(0).toUpperCase() + tab.slice(1) }}
                                    </button>
                                </div>

                                <!-- Visual -->
                                <template v-if="logViewerTab === 'visual'">
                                    <div
                                        v-for="(row, ri) in logViewerRows"
                                        :key="ri"
                                        class="mb-2 rounded border p-2"
                                        :class="isDark ? 'border-gray-700 bg-gray-800/50' : 'border-gray-200 bg-gray-50'"
                                    >
                                        <div class="mb-1 flex items-center justify-between">
                                            <span class="font-mono text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'"
                                                >#{{ ri + 1 }}</span
                                            >
                                            <button @click="removeLogViewerRow(ri)" class="text-xs text-red-400 hover:text-red-600">× Remove</button>
                                        </div>
                                        <div v-for="col in logViewerColumns" :key="col" class="mb-1 flex items-center gap-2">
                                            <span
                                                class="w-20 flex-shrink-0 truncate text-[10px] font-medium"
                                                :class="isDark ? 'text-gray-400' : 'text-gray-500'"
                                                :title="col"
                                                >{{ col }}</span
                                            >
                                            <template v-if="col === 'Level' || col === 'level'">
                                                <select
                                                    :value="row[col]"
                                                    @change="
                                                        row[col] = ($event.target as HTMLSelectElement).value;
                                                        isDirty = true;
                                                    "
                                                    class="field flex-1 text-xs"
                                                    :class="fieldClass"
                                                >
                                                    <option value="Info">Info</option>
                                                    <option value="Warn">Warn</option>
                                                    <option value="Error">Error</option>
                                                </select>
                                            </template>
                                            <template v-else>
                                                <input
                                                    :value="row[col]"
                                                    @input="
                                                        row[col] = ($event.target as HTMLInputElement).value;
                                                        isDirty = true;
                                                    "
                                                    class="field flex-1 font-mono text-xs"
                                                    :class="fieldClass"
                                                />
                                            </template>
                                        </div>
                                    </div>
                                    <button
                                        @click="addLogViewerRow"
                                        class="w-full rounded border border-dashed py-1.5 text-xs transition-colors"
                                        :class="
                                            isDark
                                                ? 'border-gray-600 text-gray-400 hover:border-indigo-500 hover:text-indigo-400'
                                                : 'border-gray-300 text-gray-500 hover:border-indigo-400 hover:text-indigo-600'
                                        "
                                    >
                                        + Add row
                                    </button>
                                    <p v-if="!logViewerColumns.length" class="mt-1 text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                        Add columns first
                                    </p>
                                </template>

                                <!-- JSON import -->
                                <template v-else-if="logViewerTab === 'json'">
                                    <p class="mb-1 text-[10px]" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                        Paste an array <code>[{"{"}…{"}"}]</code> or bare objects without the surrounding <code>[ ]</code>
                                    </p>
                                    <textarea
                                        v-model="logViewerImportText"
                                        @input="logViewerImportError = ''"
                                        rows="10"
                                        class="field w-full resize-y font-mono text-[10px]"
                                        :class="[fieldClass, logViewerImportError ? 'border-red-400' : '']"
                                        spellcheck="false"
                                        placeholder='{"timestamp":"…","level":"Info","message":"…"},&#10;{"timestamp":"…","level":"Warn","message":"…"}'
                                    />
                                    <p v-if="logViewerImportError" class="mt-1 font-mono text-[10px] text-red-400">{{ logViewerImportError }}</p>
                                    <button
                                        @click="applyLogViewerJson"
                                        class="mt-1.5 w-full rounded bg-indigo-600 py-1.5 text-xs text-white transition-colors hover:bg-indigo-700"
                                    >
                                        Apply JSON
                                    </button>
                                    <p class="mt-1 text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                        Columns auto-detected from first row if none defined
                                    </p>
                                </template>

                                <!-- CSV import -->
                                <template v-else>
                                    <p class="mb-1 text-[10px]" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                        First row = headers. Columns auto-detected if none defined.
                                    </p>
                                    <textarea
                                        v-model="logViewerImportText"
                                        rows="10"
                                        class="field w-full resize-y font-mono text-[10px]"
                                        :class="fieldClass"
                                        spellcheck="false"
                                        placeholder="Timestamp,Level,Message&#10;4/17/2019 14:30,Info,Scan started"
                                    />
                                    <button
                                        @click="applyLogViewerCsv"
                                        class="mt-1.5 w-full rounded bg-indigo-600 py-1.5 text-xs text-white transition-colors hover:bg-indigo-700"
                                    >
                                        Apply CSV
                                    </button>
                                </template>
                            </div>

                            <p class="text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                {{ logViewerRows.length }} row{{ logViewerRows.length !== 1 ? 's' : '' }}
                            </p>
                        </template>

                        <!-- ── Image Viewer ── -->
                        <template v-else-if="selectedComponentData.type === 'image_viewer'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Image</p>

                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Image URL</label>
                                <input
                                    v-model="selectedComponentData.image_src"
                                    class="field"
                                    :class="fieldClass"
                                    placeholder="https://… or /storage/pbq/images/…"
                                    @input="isDirty = true"
                                />
                            </div>

                            <div class="form-group">
                                <label class="field-label mb-1" :class="labelClass">Upload image</label>
                                <label
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded border px-3 py-1.5 text-xs font-medium transition-colors"
                                    :class="
                                        isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-600 hover:bg-gray-50'
                                    "
                                >
                                    {{ imageViewerUploading ? 'Uploading…' : 'Choose file' }}
                                    <input
                                        v-if="!imageViewerUploading"
                                        type="file"
                                        accept="image/png,image/jpeg,image/gif,image/webp"
                                        class="hidden"
                                        @change="onImageViewerFileChange($event, selectedComponentData)"
                                    />
                                </label>
                                <p v-if="imageViewerUploadError" class="mt-1 text-[10px] text-red-400">{{ imageViewerUploadError }}</p>
                            </div>

                            <div v-if="selectedComponentData.image_src" class="form-group">
                                <label class="field-label" :class="labelClass">Preview</label>
                                <div
                                    class="w-full overflow-hidden rounded border"
                                    style="height: 120px"
                                    :class="isDark ? 'border-gray-700 bg-gray-900' : 'border-gray-200 bg-gray-50'"
                                >
                                    <img :src="selectedComponentData.image_src" class="h-full w-full" style="object-fit: contain" alt="" />
                                </div>
                            </div>
                        </template>

                        <!-- ── Drag Item ── -->
                        <template v-else-if="selectedComponentData.type === 'drag_item'">
                            <p class="section-heading" :class="isDark ? 'text-gray-300' : 'text-gray-500'">Drag Item</p>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass">Color</label>
                                <div class="flex items-center gap-2">
                                    <input
                                        type="color"
                                        :value="selectedComponentData.color || '#5eead4'"
                                        @input="
                                            (e) => {
                                                selectedComponentData.color = (e.target as HTMLInputElement).value;
                                            }
                                        "
                                        class="h-7 w-9 cursor-pointer rounded border p-0.5"
                                        :class="isDark ? 'border-gray-600 bg-gray-700' : 'border-gray-300 bg-white'"
                                        title="Pick a color"
                                    />
                                    <input
                                        type="text"
                                        :value="selectedComponentData.color || '#5eead4'"
                                        @change="
                                            (e) => {
                                                const v = (e.target as HTMLInputElement).value.trim();
                                                if (/^#[0-9a-fA-F]{6}$/.test(v)) selectedComponentData.color = v;
                                            }
                                        "
                                        class="field flex-1 font-mono text-xs"
                                        :class="fieldClass"
                                        placeholder="#5eead4"
                                        maxlength="7"
                                    />
                                    <button
                                        v-if="selectedComponentData.color"
                                        @click="selectedComponentData.color = undefined"
                                        class="flex-shrink-0 text-sm leading-none transition-colors"
                                        :class="isDark ? 'text-gray-500 hover:text-gray-300' : 'text-gray-400 hover:text-gray-600'"
                                        title="Reset to default"
                                    >
                                        ↺
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="field-label" :class="labelClass"
                                    >Chip display <span class="font-normal opacity-60">(optional)</span></label
                                >
                                <input
                                    v-model="selectedComponentData.chip_display"
                                    class="field"
                                    :class="fieldClass"
                                    placeholder="Short text on chip"
                                />
                                <p class="mt-0.5 text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                    If set, shown on the chip instead of Label
                                </p>
                            </div>
                            <div class="form-group">
                                <label class="flex cursor-pointer items-center gap-2" :class="labelClass">
                                    <input type="checkbox" v-model="selectedComponentData.reusable" class="h-3.5 w-3.5 rounded border-gray-400" />
                                    <span class="text-xs font-medium">Reusable</span>
                                </label>
                                <p class="mt-0.5 text-[10px]" :class="isDark ? 'text-gray-500' : 'text-gray-400'">
                                    Item stays in the drag bank after being placed once
                                </p>
                            </div>
                        </template>
                    </template>
                </div>
            </aside>
        </div>
    </div>
</template>

<script setup lang="ts">
// ── TABLE OF CONTENTS ─────────────────────────────────────────────────────────
//
//  Props & theme          Props from Inertia, dark mode
//  PBQ data               pbqData reactive state, normalization on load
//  Image state            Background image load/error, natural size tracking
//  Canvas                 Component overlay positioning, drag-item chip rendering
//  Selection              Selected component/modal/tab, right-click context menu
//  Design mode            PBQ canvas vs. modal-interior editor switching
//  Drag & resize          useBuilderDrag — canvas, modal interior, hotspot
//  Component palette      COMPONENT_TYPES registry, add/delete components
//  Modal CRUD             Add/delete modals and tabs
//  Modal helpers          Mode detection, placement routing, content JSON
//  Log viewer             Column/row editing, CSV/JSON import
//  Image viewer           Upload flow
//  Table editor           Column/row editing for table content type
//  Terminal               Banner and command list editing
//  Dropdown options       Inline option list with drag-reorder
//  Radio buttons          Radio button child management
//  Checkboxes             Checkbox children + correct-answer toggling
//  Tabs & JSON editor     Tab switching, JSON text sync, apply-from-JSON
//  Styling helpers        Type colour map, field/label CSS class helpers
//  Save & dirty tracking  HTTP save (PUT/POST), dirty flag, back URL
//  Keyboard shortcuts     Ctrl+S save, Delete, Escape, arrow nudge
//
// ─────────────────────────────────────────────────────────────────────────────

import PBQRenderer from '@/components/pbq/PBQRenderer.vue';
import { useBuilderDrag } from '@/composables/useBuilderDrag';
import { useTheme } from '@/composables/useTheme';
import type { BuilderComponent, BuilderModal, BuilderModalTab, BuilderPBQ, DesignMode, ModalMode, TabId } from '@/types/builder';
import type { PBQMode, PBQRadioButton } from '@/types/pbq';
import { Head } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { route } from 'ziggy-js';

// ── Props ──────────────────────────────────────────────────────────────────────

const props = defineProps<{ pbq: BuilderPBQ | null }>();

// ── Theme ──────────────────────────────────────────────────────────────────────

const { isDark } = useTheme();

// ── PBQ Data ──────────────────────────────────────────────────────────────────

function makeDefaults(): BuilderPBQ {
    return {
        title: 'Untitled PBQ',
        type: 'diagram_control_mapping',
        instructions: 'Complete the diagram by selecting the correct options.',
        background_image: '',
        constraints: { unique_options: true, options_per_component: 2, allow_partial_submission: true },
        components: [],
        modals: [],
        scoring: { method: 'component_based', per_component_correct: 1, per_component_partial: 0.5, negative_marking: false },
        metadata: { version: '1.0' },
    };
}

const pbqData = reactive<BuilderPBQ>(props.pbq ? (JSON.parse(JSON.stringify(props.pbq)) as BuilderPBQ) : makeDefaults());

// Ensure required arrays/objects
if (!Array.isArray(pbqData.components)) pbqData.components = [];
if (!Array.isArray(pbqData.modals)) pbqData.modals = [];
if (!pbqData.constraints) pbqData.constraints = { unique_options: true, options_per_component: 2, allow_partial_submission: true };
if (!pbqData.scoring) pbqData.scoring = { method: 'component_based', per_component_correct: 1, per_component_partial: 0.5, negative_marking: false };
if (!pbqData.metadata) pbqData.metadata = {};

// Normalize all component sizes/positions
for (const comp of pbqData.components) {
    if (!comp.position) comp.position = { x: 0, y: 0 };
    if (!comp.size) comp.size = { width: 120, height: 32 };
    if (!Array.isArray(comp.correct_answers)) comp.correct_answers = [];
    if (comp.type === 'drag_target') {
        comp.correct_answers = comp.correct_answers.filter((v: unknown) => v !== null && v !== undefined && v !== '');
    }
}

// Normalize modal hotspot positions/sizes
for (const m of pbqData.modals) {
    if (!m.position) m.position = { x: 0, y: 0 };
    if (!m.size) m.size = { width: 80, height: 40 };
}

// ── Image State ───────────────────────────────────────────────────────────────

const imageNaturalSize = ref({ width: 0, height: 0 });
const imageLoaded = ref(false);
const imageError = ref(false);

function onImageLoad(e: Event) {
    const img = e.target as HTMLImageElement;
    imageNaturalSize.value = { width: img.naturalWidth, height: img.naturalHeight };
    imageLoaded.value = true;
    imageError.value = false;
}

function onImageError() {
    imageLoaded.value = false;
    imageError.value = true;
    imageNaturalSize.value = { width: 0, height: 0 };
}

watch(
    () => pbqData.background_image,
    (newUrl, oldUrl) => {
        if (newUrl !== oldUrl) {
            imageLoaded.value = false;
            imageError.value = false;
            if (!newUrl) imageNaturalSize.value = { width: 0, height: 0 };
        }
    },
);

// ── Canvas ────────────────────────────────────────────────────────────────────

const canvasRef = ref<HTMLElement | null>(null);

const canvasContainerStyle = computed(() => {
    const { width, height } = imageNaturalSize.value;
    if (width > 0 && height > 0) {
        return { position: 'relative' as const, width: `${width}px`, height: `${height}px` };
    }
    return { position: 'relative' as const, width: '600px', height: '400px' };
});

const diagramComponents = computed(() =>
    pbqData.components.filter((c) => {
        const p = c.placement as { type?: string } | undefined;
        if (!p) return true;
        return p.type === 'diagram' || !p.type;
    }),
);

const dragItemComponents = computed(() => pbqData.components.filter((c) => c.type === 'drag_item'));

function componentOverlayStyle(comp: BuilderComponent) {
    const base: Record<string, string> = {
        left: `${comp.position?.x ?? 0}px`,
        top: `${comp.position?.y ?? 0}px`,
        width: `${comp.size?.width ?? 80}px`,
        height: `${comp.size?.height ?? 28}px`,
    };
    if (comp.type === 'drag_item' && comp.color) {
        base.backgroundColor = comp.color + 'cc';
        base.borderColor = comp.color;
        base.color = dragItemTextColor(comp.color);
    }
    return base;
}

function dragItemTextColor(hex: string): string {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) / 255 > 0.55 ? '#0f172a' : '#f8fafc';
}

// ── Selection ─────────────────────────────────────────────────────────────────

const selectedComponent = ref<string | null>(null);
const selectedModalId = ref<string | null>(null);
const selectedTabId = ref<string | null>(null);

interface ContextMenuState {
    x: number;
    y: number;
    componentId: string;
}
const contextMenu = ref<ContextMenuState | null>(null);

function openContextMenu(e: MouseEvent, componentId: string) {
    const canvas = canvasRef.value;
    if (!canvas) return;
    const rect = canvas.getBoundingClientRect();
    const MENU_W = 152;
    const MENU_H = 100;
    let x = e.clientX - rect.left;
    let y = e.clientY - rect.top;
    if (x + MENU_W > canvas.offsetWidth) x = Math.max(0, canvas.offsetWidth - MENU_W);
    if (y + MENU_H > canvas.offsetHeight) y = Math.max(0, canvas.offsetHeight - MENU_H);
    contextMenu.value = { x, y, componentId };
}

function closeContextMenu() {
    contextMenu.value = null;
}

function ctxDuplicate() {
    const id = contextMenu.value?.componentId;
    closeContextMenu();
    if (!id) return;
    const src = pbqData.components.find((c) => c.id === id);
    if (!src) return;
    const clone: BuilderComponent = JSON.parse(JSON.stringify(src));
    clone.id = `comp_${Date.now()}`;
    clone.position = { x: src.position.x + 16, y: src.position.y + 16 };
    pbqData.components.push(clone);
    selectedComponent.value = clone.id;
    isDirty.value = true;
}

function ctxSelect() {
    const id = contextMenu.value?.componentId;
    closeContextMenu();
    if (id) selectComponent(id);
}

function ctxDelete() {
    const id = contextMenu.value?.componentId;
    closeContextMenu();
    if (id) deleteComponent(id);
}

const selectedComponentData = computed<BuilderComponent | null>(() => {
    if (!selectedComponent.value) return null;
    return pbqData.components.find((c) => c.id === selectedComponent.value) ?? null;
});

const selectedModal = computed<BuilderModal | null>(() => pbqData.modals.find((m) => m.id === selectedModalId.value) ?? null);

const selectedModalTab = computed<BuilderModalTab | null>(() => {
    if (!selectedModal.value || !selectedTabId.value) return null;
    return selectedModal.value.tabs?.find((t) => t.id === selectedTabId.value) ?? null;
});

function selectComponent(id: string) {
    selectedComponent.value = id;
    selectedModalId.value = null;
}

function selectModal(id: string) {
    selectedModalId.value = id;
    selectedTabId.value = null;
    selectedComponent.value = null;
}

function deselectAll() {
    selectedComponent.value = null;
    selectedModalId.value = null;
}

// ── Design Mode (Layer 2: Modal Interior Editor) ──────────────────────────────

const designMode = ref<DesignMode>('pbq');
const editingModalId = ref<string | null>(null);
const activeModalTabId = ref<string | null>(null);

const editingModal = computed<BuilderModal | null>(() => pbqData.modals.find((m) => m.id === editingModalId.value) ?? null);

const activeModalTab = computed<BuilderModalTab | null>(() => {
    if (!editingModal.value || !activeModalTabId.value) return null;
    return editingModal.value.tabs?.find((t) => t.id === activeModalTabId.value) ?? null;
});

const activeModalTabComponents = computed<BuilderComponent[]>(() => {
    if (!editingModal.value || !activeModalTabId.value) return [];
    return pbqData.components.filter((c) => {
        const p = c.placement;
        return p?.type === 'modal' && p.modal_id === editingModalId.value && (p.tab_id === activeModalTabId.value || !p.tab_id);
    });
});

/** True when the modal being edited has at least one tab (tabbed mode). */
const isTabbedMode = computed(() => Array.isArray(editingModal.value?.tabs) && editingModal.value!.tabs!.length > 0);

/** The object whose `.content` property is being edited — either the active tab or the modal itself. */
const currentContentTarget = computed<BuilderModal | BuilderModalTab | null>(() => {
    if (isTabbedMode.value) return activeModalTab.value;
    return editingModal.value;
});

/** Components placed in the modal with no tab_id (single/tabless screen). */
const singleModeComponents = computed<BuilderComponent[]>(() => {
    if (!editingModal.value) return [];
    return pbqData.components.filter((c) => {
        const p = c.placement;
        return p?.type === 'modal' && p.modal_id === editingModalId.value && !p.tab_id;
    });
});

function openModalEditor(modal: BuilderModal) {
    if (!modal.dialog_size) modal.dialog_size = { width: 700, height: 500 };
    designMode.value = 'modal';
    editingModalId.value = modal.id;
    activeModalTabId.value = modal.tabs?.[0]?.id ?? null;
    selectedComponent.value = null;
    selectedModalId.value = null;
}

function exitModalEditor() {
    designMode.value = 'pbq';
    editingModalId.value = null;
    activeModalTabId.value = null;
    selectedComponent.value = null;
}

/**
 * Convert a tabless modal to tabbed.
 * Creates Tab 1 (inherits existing content/components) + Tab 2 (empty) simultaneously.
 */
function addFirstTab(modal: BuilderModal) {
    const tab1: BuilderModalTab = { id: `tab_${Date.now()}`, label: 'Tab 1' };
    const tab2: BuilderModalTab = { id: `tab_${Date.now() + 1}`, label: 'Tab 2' };
    // Migrate existing structured content to Tab 1
    if (modal.content) {
        tab1.content = { ...modal.content };
        delete (modal as any).content;
    }
    // Migrate tabless components to Tab 1
    for (const comp of pbqData.components) {
        const p = comp.placement;
        if (p?.type === 'modal' && p.modal_id === modal.id && !p.tab_id) {
            p.tab_id = tab1.id;
        }
    }
    modal.tabs = [tab1, tab2];
    activeModalTabId.value = tab2.id; // focus Tab 2 — the newly created empty tab
    selectedComponent.value = null;
    isDirty.value = true;
}

function addComponentToModalTab(type: string) {
    const ct = COMPONENT_TYPES.find((t) => t.type === type);
    const sz = ct?.size ?? { width: 120, height: 32 };
    const typeDefaults: Record<string, Partial<BuilderComponent>> = {
        dropdown: { slots: 1, options: [], correct_answers: [], scorable: true, label_above: true },
        text_input: { slots: 1, correct_answers: [''], scorable: true },
        radio_group: { slots: 1, radio_buttons: [], correct_answers: [''], scorable: true },
        checkbox_group: { slots: 1, checkboxes: [], correct_answers: [], scorable: true },
        drag_target: { slots: 1, correct_answers: [], scorable: true },
        log_viewer: { slots: 0, correct_answers: [], scorable: false, columns: [], rows: [] },
        image_viewer: { slots: 0, correct_answers: [], scorable: false, image_src: '' },
    };
    const existingCount = activeModalTabComponents.value.length;
    const comp: BuilderComponent = {
        id: `comp_${Date.now()}`,
        type: type as PBQComponentType,
        label: ct?.label ?? type,
        description: '',
        position: { x: 20, y: 20 + existingCount * 44 },
        size: { ...sz },
        slots: 1,
        correct_answers: [],
        placement: {
            type: 'modal',
            modal_id: editingModalId.value!,
            tab_id: activeModalTabId.value ?? '',
        },
        ...(typeDefaults[type] ?? {}),
    };
    pbqData.components.push(comp);
    selectedComponent.value = comp.id;
    isDirty.value = true;
}

const modalTabDragFrom = ref<number | null>(null);
const modalTabDragOver = ref<number | null>(null);

function reorderModalTabComponent(fromIdx: number, toIdx: number) {
    const comps = activeModalTabComponents.value;
    if (fromIdx === toIdx || !comps.length) return;
    const fromComp = comps[fromIdx];
    const toComp = comps[toIdx];
    const fromGlobal = pbqData.components.indexOf(fromComp);
    const toGlobal = pbqData.components.indexOf(toComp);
    if (fromGlobal < 0 || toGlobal < 0) return;
    const [moved] = pbqData.components.splice(fromGlobal, 1);
    pbqData.components.splice(toGlobal, 0, moved);
    isDirty.value = true;
}

function removeComponentFromModalTab(compId: string) {
    const idx = pbqData.components.findIndex((c) => c.id === compId);
    if (idx >= 0) pbqData.components.splice(idx, 1);
    if (selectedComponent.value === compId) selectedComponent.value = null;
    isDirty.value = true;
}

function addComponentToSingleMode(type: string) {
    const ct = COMPONENT_TYPES.find((t) => t.type === type);
    const sz = ct?.size ?? { width: 120, height: 32 };
    const typeDefaults: Record<string, Partial<BuilderComponent>> = {
        dropdown: { slots: 1, options: [], correct_answers: [], scorable: true, label_above: true },
        text_input: { slots: 1, correct_answers: [''], scorable: true },
        radio_group: { slots: 1, radio_buttons: [], correct_answers: [''], scorable: true },
        checkbox_group: { slots: 1, checkboxes: [], correct_answers: [], scorable: true },
        drag_target: { slots: 1, correct_answers: [], scorable: true },
        log_viewer: { slots: 0, correct_answers: [], scorable: false, columns: [], rows: [] },
        image_viewer: { slots: 0, correct_answers: [], scorable: false, image_src: '' },
    };
    const existingCount = singleModeComponents.value.length;
    const comp: BuilderComponent = {
        id: `comp_${Date.now()}`,
        type: type as PBQComponentType,
        label: ct?.label ?? type,
        description: '',
        position: { x: 20, y: 20 + existingCount * 44 },
        size: { ...sz },
        slots: 1,
        correct_answers: [],
        placement: { type: 'modal', modal_id: editingModalId.value!, tab_id: '' },
        ...(typeDefaults[type] ?? {}),
    };
    pbqData.components.push(comp);
    selectedComponent.value = comp.id;
    isDirty.value = true;
}

function handleAddComponent(type: string) {
    if (designMode.value === 'modal' && editingModalId.value) {
        if (activeModalTabId.value) {
            addComponentToModalTab(type);
        } else if (!editingModal.value?.content) {
            // Tabless, components content type
            addComponentToSingleMode(type);
        }
        // Tabless with structured content (log/table/etc.) — left panel click ignored
    } else {
        addComponent(type);
    }
}

// ── Drag & resize ─────────────────────────────────────────────────────────────

const { startDrag, startResize, clampPosition, startModalCompDrag, startResizeModalDialog, startHandleResize, startDragModal, startResizeModal } =
    useBuilderDrag(selectedComponent, imageNaturalSize, editingModal, isDirty, selectModal);

// ── Component Palette ─────────────────────────────────────────────────────────

const COMPONENT_TYPES = [
    { type: 'dropdown', label: 'Dropdown', icon: '▽', size: { width: 150, height: 35 } },
    { type: 'text_input', label: 'Text Input', icon: '✎', size: { width: 150, height: 35 } },
    { type: 'radio_group', label: 'Radio Group', icon: '◉', size: { width: 30, height: 30 } },
    { type: 'checkbox_group', label: 'Checkbox Group', icon: '☑', size: { width: 30, height: 30 } },
    { type: 'drag_target', label: 'Drag Target', icon: '⊡', size: { width: 130, height: 60 } },
    { type: 'drag_item', label: 'Drag Item', icon: '⠿', size: { width: 120, height: 36 } },
    { type: 'log_viewer', label: 'Log Viewer', icon: '≡', size: { width: 600, height: 280 } },
    { type: 'image_viewer', label: 'Image', icon: '🖼', size: { width: 400, height: 300 } },
] as const;

function addComponent(type: string) {
    const ct = COMPONENT_TYPES.find((t) => t.type === type);
    const sz = ct?.size ?? { width: 120, height: 32 };
    const { width: imgW, height: imgH } = imageNaturalSize.value;
    const cx = imgW > 0 ? Math.round(imgW / 2 - sz.width / 2) : 50;
    const cy = imgH > 0 ? Math.round(imgH / 2 - sz.height / 2) : 50;

    const typeDefaults: Record<string, Partial<BuilderComponent>> = {
        dropdown: { slots: 1, options: [], correct_answers: [], scorable: true, label_above: true },
        text_input: { slots: 1, correct_answers: [''], scorable: true },
        radio_group: { slots: 1, radio_buttons: [], correct_answers: [''], scorable: true },
        checkbox_group: { slots: 1, checkboxes: [], correct_answers: [], scorable: true },
        drag_target: { slots: 1, correct_answers: [], scorable: true },
        drag_item: { slots: 1, correct_answers: [], scorable: false },
        log_viewer: { slots: 0, correct_answers: [], scorable: false, columns: [], rows: [] },
        image_viewer: { slots: 0, correct_answers: [], scorable: false, image_src: '' },
    };

    const comp: BuilderComponent = {
        id: `comp_${Date.now()}`,
        type: type as PBQComponentType,
        label: ct?.label ?? type,
        description: '',
        position: { x: cx, y: cy },
        size: { ...sz },
        slots: 1,
        correct_answers: [],
        ...(typeDefaults[type] ?? {}),
    };

    pbqData.components.push(comp);
    selectedComponent.value = comp.id;
    isDirty.value = true;
}

function onComponentIdChange(e: Event) {
    const newId = (e.target as HTMLInputElement).value.trim();
    if (!newId || !selectedComponent.value) return;
    const comp = pbqData.components.find((c) => c.id === selectedComponent.value);
    if (comp) {
        comp.id = newId;
        selectedComponent.value = newId;
    }
}

function deleteComponent(id: string) {
    const idx = pbqData.components.findIndex((c) => c.id === id);
    if (idx >= 0) pbqData.components.splice(idx, 1);
    if (selectedComponent.value === id) selectedComponent.value = null;
    isDirty.value = true;
}

// ── Modal CRUD ────────────────────────────────────────────────────────────────

function addModal() {
    const { width: imgW, height: imgH } = imageNaturalSize.value;
    const modal: BuilderModal = {
        id: `modal_${Date.now()}`,
        label: 'Modal',
        style: 'hotspot',
        position: {
            x: imgW > 0 ? Math.round(imgW / 2 - 40) : 100,
            y: imgH > 0 ? Math.round(imgH / 2 - 20) : 100,
        },
        size: { width: 80, height: 40 },
    };
    pbqData.modals.push(modal);
    selectModal(modal.id);
}

function deleteModal(id: string) {
    const idx = pbqData.modals.findIndex((m) => m.id === id);
    if (idx >= 0) pbqData.modals.splice(idx, 1);
    if (selectedModalId.value === id) {
        selectedModalId.value = null;
        selectedTabId.value = null;
    }
}

function addModalTab(modal: BuilderModal) {
    const existing = Array.isArray(modal.tabs) ? modal.tabs : [];
    const tab: BuilderModalTab = {
        id: `tab_${Date.now()}`,
        label: `Tab ${existing.length + 1}`,
    };
    // Replace the array entirely so Vue's property-level reactivity fires reliably
    modal.tabs = [...existing, tab];
    selectedTabId.value = tab.id;
    activeModalTabId.value = tab.id;
    selectedComponent.value = null;
    isDirty.value = true;
}

function removeModalTab(modal: BuilderModal, idx: number) {
    const tab = modal.tabs?.[idx];
    if (!tab) return;

    if (modal.tabs!.length === 1) {
        // Last tab — revert to tabless single mode
        // Move components back (clear tab_id so they stay in the modal)
        for (const comp of pbqData.components) {
            const p = comp.placement;
            if (p?.type === 'modal' && p.modal_id === modal.id && p.tab_id === tab.id) {
                p.tab_id = '';
            }
        }
        // Restore structured content if the tab had it
        if (tab.content) modal.content = { ...tab.content };
        delete (modal as any).tabs;
        activeModalTabId.value = null;
        if (selectedTabId.value === tab.id) selectedTabId.value = null;
    } else {
        // Not the last — delete components assigned to this tab
        const toDelete = pbqData.components
            .filter((c) => c.placement?.type === 'modal' && c.placement.modal_id === modal.id && c.placement.tab_id === tab.id)
            .map((c) => c.id);
        for (const id of toDelete) {
            const i = pbqData.components.findIndex((c) => c.id === id);
            if (i >= 0) pbqData.components.splice(i, 1);
        }
        if (selectedComponent.value && toDelete.includes(selectedComponent.value)) selectedComponent.value = null;
        modal.tabs!.splice(idx, 1);

        // If only 1 tab remains, collapse to single/tabless mode
        if (modal.tabs!.length === 1) {
            const survivor = modal.tabs![0];
            // Migrate survivor's content and components to modal root
            if (survivor.content) modal.content = { ...survivor.content };
            for (const comp of pbqData.components) {
                const p = comp.placement;
                if (p?.type === 'modal' && p.modal_id === modal.id && p.tab_id === survivor.id) {
                    p.tab_id = '';
                }
            }
            delete (modal as any).tabs;
            activeModalTabId.value = null;
            if (selectedTabId.value === tab.id || selectedTabId.value === survivor.id) selectedTabId.value = null;
        } else {
            if (activeModalTabId.value === tab.id) activeModalTabId.value = modal.tabs![0]?.id ?? null;
            if (selectedTabId.value === tab.id) selectedTabId.value = modal.tabs?.[0]?.id ?? null;
        }
    }
    isDirty.value = true;
}

function moveModalTab(modal: BuilderModal, idx: number, dir: -1 | 1) {
    const tabs = modal.tabs;
    if (!tabs) return;
    const to = idx + dir;
    if (to < 0 || to >= tabs.length) return;
    const [tab] = tabs.splice(idx, 1);
    tabs.splice(to, 0, tab);
}

// ── Modal Helpers ─────────────────────────────────────────────────────────────

function getModalMode(modal: BuilderModal): ModalMode {
    if (Array.isArray(modal.tabs)) return 'tabs';
    if (modal.content) return 'single';
    return 'image';
}

function setModalMode(modal: BuilderModal, mode: ModalMode) {
    if (mode === 'image') {
        delete (modal as any).content;
        delete (modal as any).tabs;
    } else if (mode === 'single') {
        delete (modal as any).tabs;
        if (!modal.content) modal.content = { type: 'log', rows: [] };
    } else {
        delete (modal as any).content;
        delete (modal as any).src;
        if (!Array.isArray(modal.tabs)) modal.tabs = [];
    }
}

const MODAL_RESIZE_HANDLES = [
    { id: 'tl', s: 'top:-5px;left:-5px;', cursor: 'nwse-resize' },
    { id: 'tc', s: 'top:-5px;left:calc(50% - 5px);', cursor: 'ns-resize' },
    { id: 'tr', s: 'top:-5px;right:-5px;', cursor: 'nesw-resize' },
    { id: 'ml', s: 'top:calc(50% - 5px);left:-5px;', cursor: 'ew-resize' },
    { id: 'mr', s: 'top:calc(50% - 5px);right:-5px;', cursor: 'ew-resize' },
    { id: 'bl', s: 'bottom:-5px;left:-5px;', cursor: 'nesw-resize' },
    { id: 'bc', s: 'bottom:-5px;left:calc(50% - 5px);', cursor: 'ns-resize' },
    { id: 'br', s: 'bottom:-5px;right:-5px;', cursor: 'nwse-resize' },
];

const CONTENT_TEMPLATES: Record<string, Record<string, unknown>> = {
    log: { type: 'log', rows: [] },
    table: { type: 'table', columns: [], rows: [] },
    firewall_rules: { type: 'firewall_rules', rules: [], columns: [], column_option_groups: {}, component_id_prefix: 'fw_' },
    terminal: { type: 'terminal', hostname: 'server1', commands: [], banner: [] },
};

function setSingleContentType(modal: BuilderModal, type: string) {
    if (type === 'components') {
        delete (modal as any).content;
    } else {
        modal.content = { ...(CONTENT_TEMPLATES[type] ?? { type }) };
    }
}

function singleContentJson(modal: BuilderModal): string {
    return modal.content ? JSON.stringify(modal.content, null, 2) : '';
}

function onSingleContentBlur(modal: BuilderModal, e: FocusEvent) {
    try {
        modal.content = JSON.parse((e.target as HTMLTextAreaElement).value);
    } catch {
        /* ignore */
    }
}

function getTabContentType(tab: BuilderModalTab): string {
    if (!tab.content) return 'components';
    return (tab.content as any).type ?? 'components';
}

function setTabContentType(tab: BuilderModalTab, type: string) {
    if (type === 'components') {
        delete (tab as any).content;
    } else {
        tab.content = CONTENT_TEMPLATES[type] ?? { type };
    }
}

function tabContentJson(tab: BuilderModalTab): string {
    return tab.content ? JSON.stringify(tab.content, null, 2) : '';
}

function onTabContentBlur(tab: BuilderModalTab, e: FocusEvent) {
    try {
        tab.content = JSON.parse((e.target as HTMLTextAreaElement).value);
    } catch {
        /* ignore */
    }
}

function getComponentsInModalTab(modalId: string, tabId: string): BuilderComponent[] {
    return pbqData.components.filter((c) => {
        const p = c.placement;
        return p?.type === 'modal' && p.modal_id === modalId && (p.tab_id === tabId || !p.tab_id);
    });
}

function getComponentPlacementType(comp: BuilderComponent): 'diagram' | 'modal' | 'inline' {
    const t = comp.placement?.type;
    if (!t || t === 'diagram') return 'diagram';
    return t;
}

function setComponentPlacement(comp: BuilderComponent, type: 'diagram' | 'modal' | 'inline') {
    if (type === 'diagram') {
        comp.placement = { type: 'diagram' };
    } else if (type === 'modal') {
        comp.placement = { type: 'modal', modal_id: pbqData.modals[0]?.id ?? '', tab_id: '' };
    } else {
        comp.placement = { type: 'inline' };
    }
}

function getComponentModalId(comp: BuilderComponent): string {
    return comp.placement?.type === 'modal' ? (comp.placement.modal_id ?? '') : '';
}

function setComponentModalId(comp: BuilderComponent, modalId: string) {
    if (comp.placement?.type !== 'modal') return;
    comp.placement.modal_id = modalId;
    comp.placement.tab_id = '';
}

function getComponentTabId(comp: BuilderComponent): string {
    return comp.placement?.type === 'modal' ? (comp.placement.tab_id ?? '') : '';
}

function setComponentTabId(comp: BuilderComponent, tabId: string) {
    if (comp.placement?.type !== 'modal') return;
    comp.placement.tab_id = tabId;
}

function getTabsForModal(modalId: string): BuilderModalTab[] {
    return pbqData.modals.find((m) => m.id === modalId)?.tabs ?? [];
}

// ── Modal Content Editors ─────────────────────────────────────────────────────

const logRows = computed<Array<{ timestamp: string; level: string; message: string }>>(
    () => (currentContentTarget.value?.content as any)?.rows ?? [],
);

function addLogRow() {
    const target = currentContentTarget.value;
    if (!target) return;
    if (!target.content) target.content = { type: 'log', rows: [] };
    (target.content as any).rows.push({ timestamp: new Date().toTimeString().slice(0, 8), level: 'Info', message: '' });
    isDirty.value = true;
}

function removeLogRow(idx: number) {
    (currentContentTarget.value?.content as any)?.rows?.splice(idx, 1);
    isDirty.value = true;
}

// ── Log Viewer Component ──────────────────────────────────────────────────────

const logViewerTab = ref<'visual' | 'json' | 'csv'>('visual');
const logViewerImportText = ref('');
const logViewerImportError = ref('');

const logViewerColumns = computed<string[]>(() => selectedComponentData.value?.columns ?? []);
const logViewerRows = computed<Array<Record<string, string>>>(() => selectedComponentData.value?.rows ?? []);

function addLogViewerColumn() {
    const comp = selectedComponentData.value;
    if (!comp) return;
    if (!comp.columns) comp.columns = [];
    comp.columns.push(`Column ${comp.columns.length + 1}`);
    isDirty.value = true;
}

function removeLogViewerColumn(idx: number) {
    const comp = selectedComponentData.value;
    if (!comp?.columns) return;
    const key = comp.columns[idx];
    comp.columns.splice(idx, 1);
    comp.rows?.forEach((row) => delete row[key]);
    isDirty.value = true;
}

function renameLogViewerColumn(idx: number, newName: string) {
    const comp = selectedComponentData.value;
    if (!comp?.columns) return;
    const oldName = comp.columns[idx];
    if (oldName === newName) return;
    comp.columns[idx] = newName;
    comp.rows?.forEach((row) => {
        if (oldName in row) {
            row[newName] = row[oldName];
            delete row[oldName];
        }
    });
    isDirty.value = true;
}

function addLogViewerRow() {
    const comp = selectedComponentData.value;
    if (!comp) return;
    if (!comp.rows) comp.rows = [];
    const emptyRow: Record<string, string> = {};
    (comp.columns ?? []).forEach((col) => {
        emptyRow[col] = '';
    });
    comp.rows.push(emptyRow);
    isDirty.value = true;
}

function removeLogViewerRow(idx: number) {
    selectedComponentData.value?.rows?.splice(idx, 1);
    isDirty.value = true;
}

function applyLogViewerJson() {
    const comp = selectedComponentData.value;
    if (!comp) return;
    logViewerImportError.value = '';
    try {
        let raw = logViewerImportText.value.trim();
        // Auto-fix: wrap bare comma-separated objects in [ ] when missing opening bracket
        if (raw.startsWith('{') || raw.startsWith('"')) raw = `[${raw}]`;
        // Remove trailing commas before ] to be lenient
        raw = raw.replace(/,\s*]/g, ']');
        const parsed = JSON.parse(raw);
        // Accept: array of objects, {rows:[...]}, {type:'log',rows:[...]}
        const arr: Record<string, string>[] = Array.isArray(parsed) ? parsed : (parsed.rows ?? []);
        if (!Array.isArray(arr) || !arr.length) throw new Error('No rows found — expected a JSON array of objects');
        // Auto-detect columns from keys of first row when none defined
        if (!comp.columns?.length) comp.columns = Object.keys(arr[0]);
        comp.rows = arr.map((r) => {
            const row: Record<string, string> = {};
            comp.columns!.forEach((col) => {
                row[col] = String(r[col] ?? '');
            });
            return row;
        });
        isDirty.value = true;
        logViewerImportText.value = '';
        logViewerTab.value = 'visual';
    } catch (e) {
        logViewerImportError.value = e instanceof Error ? e.message : 'Invalid JSON';
    }
}

function applyLogViewerCsv() {
    const comp = selectedComponentData.value;
    if (!comp) return;
    const lines = logViewerImportText.value.split(/\r?\n/).filter((l) => l.trim());
    if (!lines.length) return;
    const parseCsvLine = (line: string): string[] => line.split(',').map((c) => c.trim().replace(/^"|"$/g, ''));
    const headers = parseCsvLine(lines[0]);
    if (!comp.columns || !comp.columns.length) comp.columns = headers;
    comp.rows = lines.slice(1).map((line) => {
        const vals = parseCsvLine(line);
        const row: Record<string, string> = {};
        headers.forEach((h, i) => {
            row[h] = vals[i] ?? '';
        });
        return row;
    });
    isDirty.value = true;
    logViewerImportText.value = '';
    logViewerTab.value = 'visual';
}

// ── Image Viewer Component ────────────────────────────────────────────────────

const imageViewerUploading = ref(false);
const imageViewerUploadError = ref('');

async function onImageViewerFileChange(e: Event, comp: BuilderComponent | null) {
    if (!comp) return;
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    imageViewerUploading.value = true;
    imageViewerUploadError.value = '';
    try {
        const form = new FormData();
        form.append('image', file);
        const csrf = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null)?.content ?? '';
        const res = await fetch('/admin/catalog/pbqs/upload-modal-image', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: form,
        });
        if (res.ok) {
            const data = (await res.json()) as { url: string };
            comp.image_src = data.url;
            isDirty.value = true;
        } else {
            imageViewerUploadError.value = 'Upload failed — check file type and size (max 5 MB)';
        }
    } catch {
        imageViewerUploadError.value = 'Network error during upload';
    } finally {
        imageViewerUploading.value = false;
    }
}

const tableColumns = computed<string[]>(() => (currentContentTarget.value?.content as any)?.columns ?? []);

const tableRows = computed<string[][]>(() => (currentContentTarget.value?.content as any)?.rows ?? []);

function addTableColumn() {
    const target = currentContentTarget.value;
    if (!target) return;
    if (!target.content) target.content = { type: 'table', columns: [], rows: [] };
    (target.content as any).columns.push('Column');
    (target.content as any).rows.forEach((r: string[]) => r.push(''));
    isDirty.value = true;
}

function removeTableColumn(ci: number) {
    (currentContentTarget.value?.content as any)?.columns?.splice(ci, 1);
    (currentContentTarget.value?.content as any)?.rows?.forEach((r: string[]) => r.splice(ci, 1));
    isDirty.value = true;
}

function addTableRow() {
    const target = currentContentTarget.value;
    if (!target) return;
    if (!target.content) target.content = { type: 'table', columns: [], rows: [] };
    const cols = (target.content as any).columns?.length ?? 0;
    (target.content as any).rows.push(Array(cols).fill(''));
    isDirty.value = true;
}

function removeTableRow(ri: number) {
    (currentContentTarget.value?.content as any)?.rows?.splice(ri, 1);
    isDirty.value = true;
}

const terminalBannerText = computed({
    get: () => (((currentContentTarget.value?.content as any)?.banner ?? []) as string[]).join('\n'),
    set: (val: string) => {
        const target = currentContentTarget.value;
        if (target?.content) {
            (target.content as any).banner = val.split('\n').filter(Boolean);
            isDirty.value = true;
        }
    },
});

function addTerminalCommand() {
    const target = currentContentTarget.value;
    if (!target) return;
    if (!target.content) target.content = { type: 'terminal', hostname: 'server1', commands: [], banner: [] };
    (target.content as any).commands.push({ pattern: '', response: '', isError: false });
    isDirty.value = true;
}

function currentContentJson(): string {
    return currentContentTarget.value?.content ? JSON.stringify(currentContentTarget.value.content, null, 2) : '';
}

function onCurrentContentBlur(e: FocusEvent) {
    const target = currentContentTarget.value;
    if (!target) return;
    try {
        target.content = JSON.parse((e.target as HTMLTextAreaElement).value);
    } catch {
        /* ignore */
    }
}

// ── Dropdown Options (inline, drag-reorderable) ───────────────────────────────

const optionDragFrom = ref<number | null>(null);
const optionDragOver = ref<number | null>(null);

function addDropdownOption(comp: BuilderComponent) {
    if (!Array.isArray(comp.options)) comp.options = [];
    comp.options.push({ value: '', label: '' });
}

function removeDropdownOption(comp: BuilderComponent, i: number) {
    comp.options?.splice(i, 1);
}

function onOptionDragStart(e: DragEvent, index: number) {
    optionDragFrom.value = index;
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', String(index));
    }
}

function onOptionDrop(comp: BuilderComponent, toIndex: number) {
    const from = optionDragFrom.value;
    if (from === null || from === toIndex || !Array.isArray(comp.options)) return;
    const [moved] = comp.options.splice(from, 1);
    comp.options.splice(toIndex, 0, moved);
    isDirty.value = true;
}

function onOptionDragEnd() {
    optionDragFrom.value = null;
    optionDragOver.value = null;
}

// ── Radio Buttons ─────────────────────────────────────────────────────────────

function addRadioButton(comp: BuilderComponent) {
    if (!Array.isArray(comp.radio_buttons)) comp.radio_buttons = [];
    const idx = comp.radio_buttons.length;
    comp.radio_buttons.push({
        value: `option_${idx + 1}`,
        position: { x: comp.position.x, y: comp.position.y + idx * 30 },
        size: { width: comp.size.width, height: 28 },
    });
}

function removeRadioButton(comp: BuilderComponent, i: number) {
    comp.radio_buttons?.splice(i, 1);
}

function setRadioBtnSize(btn: PBQRadioButton, comp: BuilderComponent, dim: 'width' | 'height', val: number) {
    if (!btn.size) btn.size = { width: comp.size.width, height: comp.size.height };
    btn.size[dim] = val;
}

// ── Checkboxes ────────────────────────────────────────────────────────────────

function addCheckbox(comp: BuilderComponent) {
    if (!Array.isArray(comp.checkboxes)) comp.checkboxes = [];
    const idx = comp.checkboxes.length;
    comp.checkboxes.push({
        id: `cb_${idx + 1}`,
        position: { x: comp.position.x, y: comp.position.y + idx * 28 },
    });
}

function removeCheckbox(comp: BuilderComponent, i: number) {
    comp.checkboxes?.splice(i, 1);
}

function toggleCorrectAnswer(comp: BuilderComponent, value: string, checked: boolean) {
    if (checked) {
        if (!comp.correct_answers.includes(value)) comp.correct_answers.push(value);
    } else {
        const idx = comp.correct_answers.indexOf(value);
        if (idx >= 0) comp.correct_answers.splice(idx, 1);
    }
}

function dragTargetMoveAnswer(comp: BuilderComponent, filteredIdx: number, dir: -1 | 1) {
    const nonEmpty = comp.correct_answers.filter(Boolean);
    const a = nonEmpty[filteredIdx];
    const b = nonEmpty[filteredIdx + dir];
    if (!a || !b) return;
    const idxA = comp.correct_answers.indexOf(a);
    const idxB = comp.correct_answers.indexOf(b);
    if (idxA < 0 || idxB < 0) return;
    [comp.correct_answers[idxA], comp.correct_answers[idxB]] = [comp.correct_answers[idxB], comp.correct_answers[idxA]];
}

// ── Tabs ──────────────────────────────────────────────────────────────────────

const TABS: { id: TabId; label: string }[] = [
    { id: 'design', label: 'Design' },
    { id: 'json', label: 'JSON' },
    { id: 'preview', label: 'Preview' },
];

const activeTab = ref<TabId>('design');
const jsonText = ref('');
const jsonError = ref('');
const jsonValid = ref(true);
const previewDark = ref(false);
const jsonLineNumbersRef = ref<HTMLDivElement | null>(null);
const jsonTextareaRef = ref<HTMLTextAreaElement | null>(null);
const jsonHighlightRef = ref<HTMLPreElement | null>(null);
const jsonLineCount = computed(() => jsonText.value.split('\n').length);

function highlightJson(text: string): string {
    const esc = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const keyColor = isDark.value ? '#f87171' : '#b91c1c';
    const strColor = isDark.value ? '#86efac' : '#15803d';
    const numColor = isDark.value ? '#93c5fd' : '#1d4ed8';
    const kwColor = isDark.value ? '#fcd34d' : '#b45309';
    return esc.replace(
        /("(?:[^"\\]|\\.)*")([ \t]*:)?|(-?\d+\.?\d*(?:[eE][+-]?\d+)?)|(\btrue\b|\bfalse\b|\bnull\b)/g,
        (match, str, colon, num, kw) => {
            if (str !== undefined && colon) return `<span style="color:${keyColor}">${str}</span>${colon}`;
            if (str !== undefined) return `<span style="color:${strColor}">${str}</span>`;
            if (num !== undefined) return `<span style="color:${numColor}">${num}</span>`;
            if (kw) return `<span style="color:${kwColor}">${kw}</span>`;
            return match;
        },
    );
}
const highlightedJson = computed(() => highlightJson(jsonText.value));

function syncJsonLineNumberScroll() {
    if (jsonLineNumbersRef.value && jsonTextareaRef.value) {
        jsonLineNumbersRef.value.scrollTop = jsonTextareaRef.value.scrollTop;
    }
    if (jsonHighlightRef.value && jsonTextareaRef.value) {
        jsonHighlightRef.value.scrollTop = jsonTextareaRef.value.scrollTop;
    }
}
const previewMode = ref<PBQMode>('practice');

function switchTab(tab: TabId) {
    if (tab === 'json') {
        syncJsonFromData();
    }
    activeTab.value = tab;
}

function syncJsonFromData() {
    jsonText.value = JSON.stringify(JSON.parse(JSON.stringify(pbqData)), null, 2);
    jsonError.value = '';
    jsonValid.value = true;
}

watch(jsonText, (text) => {
    if (!text.trim()) {
        jsonValid.value = false;
        jsonError.value = 'Empty';
        return;
    }
    try {
        JSON.parse(text);
        jsonValid.value = true;
        jsonError.value = '';
    } catch (e: unknown) {
        jsonValid.value = false;
        jsonError.value = e instanceof Error ? e.message : 'Invalid JSON';
    }
});

function formatJsonInEditor() {
    if (!jsonText.value.trim() || !jsonValid.value) return;
    jsonText.value = JSON.stringify(JSON.parse(jsonText.value), null, 2);
}

function applyJson() {
    try {
        const parsed = JSON.parse(jsonText.value) as BuilderPBQ;
        Object.assign(pbqData, parsed);
        if (!Array.isArray(pbqData.components)) pbqData.components = [];
        for (const comp of pbqData.components) {
            if (!comp.position) comp.position = { x: 0, y: 0 };
            if (!comp.size) comp.size = { width: 120, height: 32 };
            if (!Array.isArray(comp.correct_answers)) comp.correct_answers = [];
            if (comp.type === 'drag_target') {
                comp.correct_answers = comp.correct_answers.filter((v: unknown) => v !== null && v !== undefined && v !== '');
            }
        }
        if (!Array.isArray(pbqData.modals)) pbqData.modals = [];
        for (const m of pbqData.modals) {
            if (!m.position) m.position = { x: 0, y: 0 };
            if (!m.size) m.size = { width: 80, height: 40 };
        }
        // Backward compat: migrate legacy top-level drag_items into components
        const legacyDragItems = (parsed as any).drag_items;
        if (Array.isArray(legacyDragItems)) {
            const maxP = (parsed as any).metadata?.drag_item_max_placements ?? {};
            for (const di of legacyDragItems) {
                if (pbqData.components.find((c) => c.id === di.id)) continue;
                pbqData.components.push({
                    id: di.id,
                    type: 'drag_item',
                    label: di.label ?? '',
                    chip_display: di.chip_display,
                    color: di.color,
                    reusable: (maxP[di.id] ?? 1) > 1,
                    description: '',
                    position: di.position ?? { x: 50, y: 50 },
                    size: { width: di.size?.width ?? 120, height: di.size?.height ?? 36 },
                    slots: 1,
                    correct_answers: [],
                    scorable: false,
                });
            }
        }
        jsonError.value = '';
        isDirty.value = true;
        activeTab.value = 'design';
    } catch (e: unknown) {
        jsonError.value = e instanceof Error ? e.message : 'Invalid JSON';
    }
}

// ── Styling Helpers ───────────────────────────────────────────────────────────

const TYPE_COLORS: Record<string, string> = {
    dropdown: 'bg-blue-200/80 text-blue-900 border-blue-400',
    text_input: 'bg-green-200/80 text-green-900 border-green-400',
    radio_group: 'bg-purple-200/80 text-purple-900 border-purple-400',
    checkbox_group: 'bg-orange-200/80 text-orange-900 border-orange-400',
    drag_target: 'bg-teal-200/80 text-teal-900 border-teal-400',
    drag_item: 'bg-teal-300/80 text-teal-950 border-teal-500',
    log_viewer: 'bg-gray-800/90 text-gray-100 border-gray-600',
};

function typeColorClass(type?: string): string {
    return TYPE_COLORS[type ?? 'dropdown'] ?? TYPE_COLORS.dropdown;
}

const PBQ_TYPES = [
    'diagram_control_mapping',
    'network_configuration',
    'architecture_fill_blank',
    'security_setup',
    'dragndrop',
    'hotspot',
    'matching',
    'ordering',
];

function formatType(t: string): string {
    return t.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}

const fieldClass = computed(() =>
    isDark.value
        ? 'bg-gray-700 border-gray-600 text-gray-100 placeholder-gray-500 focus:border-indigo-400'
        : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500',
);

const labelClass = computed(() => (isDark.value ? 'text-gray-200' : 'text-gray-600'));

// ── Back URL ──────────────────────────────────────────────────────────────────

const backUrl = computed(() => {
    if (pbqData.id && pbqData.slug) {
        try {
            return route('admin.catalog.pbqs.edit', { pbq: pbqData.slug });
        } catch {
            return '/admin/catalog/pbqs';
        }
    }
    return '/admin/catalog/pbqs';
});

// ── Dirty Tracking ────────────────────────────────────────────────────────────

const isDirty = ref(false);
const isSaving = ref(false);
const saveError = ref('');
const saveSuccess = ref(false);
const initialized = ref(false);

watch(
    pbqData,
    () => {
        if (initialized.value) isDirty.value = true;
    },
    { deep: true },
);

// ── Save ──────────────────────────────────────────────────────────────────────

async function savePBQ() {
    isSaving.value = true;
    saveError.value = '';
    saveSuccess.value = false;

    try {
        const csrf = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';
        const isUpdate = !!pbqData.id;
        const url = isUpdate ? `/admin/catalog/pbqs/${pbqData.id}` : '/admin/catalog/pbqs';
        const method = isUpdate ? 'PUT' : 'POST';
        const payload = JSON.parse(JSON.stringify(pbqData));
        // Write per-item max placements into metadata for reusable drag items
        const reusableItems = payload.components.filter((c: any) => c.type === 'drag_item' && c.reusable);
        if (reusableItems.length > 0) {
            const maxPlacements: Record<string, number> = {};
            for (const c of reusableItems) maxPlacements[c.id] = 999;
            payload.metadata = { ...(payload.metadata ?? {}), drag_item_max_placements: maxPlacements };
        } else if (payload.metadata) {
            delete payload.metadata.drag_item_max_placements;
        }

        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify(payload),
        });

        if (!res.ok) {
            const body = await res.json().catch(() => ({}));
            const errors = body?.errors ? Object.values(body.errors).flat().join('; ') : '';
            saveError.value = errors || body?.message || `HTTP ${res.status}`;
            return;
        }

        const data = await res.json();

        if (!isUpdate) {
            pbqData.id = data.id;
            pbqData.slug = data.slug;
            window.location.href = route('admin.pbq-builder', { slug: data.slug });
            return;
        }

        isDirty.value = false;
        saveSuccess.value = true;
        setTimeout(() => {
            saveSuccess.value = false;
        }, 2500);
    } catch (e: unknown) {
        saveError.value = e instanceof Error ? e.message : 'Save failed';
    } finally {
        isSaving.value = false;
    }
}

// ── Keyboard Shortcuts ────────────────────────────────────────────────────────

function onKeydown(e: KeyboardEvent) {
    const tag = (e.target as HTMLElement)?.tagName;
    const inInput = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag);

    if ((e.metaKey || e.ctrlKey) && e.key === 's') {
        e.preventDefault();
        savePBQ();
        return;
    }

    if (e.key === 'Escape' && contextMenu.value) {
        closeContextMenu();
        return;
    }

    if (inInput || activeTab.value !== 'design') return;

    if (designMode.value === 'modal' && e.key === 'Escape') {
        exitModalEditor();
        return;
    }

    const step = e.shiftKey ? 10 : 1;

    const modal = selectedModal.value;
    if (modal) {
        if (e.key === 'Escape') {
            selectedModalId.value = null;
            return;
        }
        if (e.key === 'Delete' || e.key === 'Backspace') {
            deleteModal(modal.id);
            return;
        }
        if (e.key === 'ArrowLeft') {
            modal.position.x = Math.max(0, modal.position.x - step);
            isDirty.value = true;
            e.preventDefault();
        }
        if (e.key === 'ArrowRight') {
            modal.position.x += step;
            isDirty.value = true;
            e.preventDefault();
        }
        if (e.key === 'ArrowUp') {
            modal.position.y = Math.max(0, modal.position.y - step);
            isDirty.value = true;
            e.preventDefault();
        }
        if (e.key === 'ArrowDown') {
            modal.position.y += step;
            isDirty.value = true;
            e.preventDefault();
        }
        return;
    }

    const comp = selectedComponentData.value;
    if (!comp) return;

    if (e.key === 'Escape') {
        selectedComponent.value = null;
        return;
    }
    if (e.key === 'Delete' || e.key === 'Backspace') {
        deleteComponent(comp.id);
        return;
    }

    if (e.key === 'ArrowLeft') {
        comp.position.x = Math.max(0, comp.position.x - step);
        isDirty.value = true;
        e.preventDefault();
    }
    if (e.key === 'ArrowRight') {
        comp.position.x += step;
        isDirty.value = true;
        e.preventDefault();
    }
    if (e.key === 'ArrowUp') {
        comp.position.y = Math.max(0, comp.position.y - step);
        isDirty.value = true;
        e.preventDefault();
    }
    if (e.key === 'ArrowDown') {
        comp.position.y += step;
        isDirty.value = true;
        e.preventDefault();
    }
}

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
    previewDark.value = isDark.value;
    window.addEventListener('keydown', onKeydown);
    window.addEventListener('click', closeContextMenu);
    nextTick(() => {
        initialized.value = true;
    });
});

onUnmounted(() => {
    window.removeEventListener('keydown', onKeydown);
    window.removeEventListener('click', closeContextMenu);
});
</script>

<style scoped>
.designer-root {
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow: hidden;
}

.designer-header {
    display: flex;
    align-items: center;
    gap: 8px;
    height: 48px;
    padding: 0 16px;
    flex-shrink: 0;
}

.designer-body {
    display: flex;
    flex: 1;
    min-height: 0;
    overflow: hidden;
}

.left-panel {
    width: 200px;
    flex-shrink: 0;
    overflow-y: auto;
}

.canvas-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-width: 0;
}

.right-panel {
    width: 280px;
    flex-shrink: 0;
}

.json-editor-wrapper {
    font-family: ui-monospace, 'Cascadia Code', 'Source Code Pro', Menlo, monospace;
}

.json-line-numbers {
    min-width: 2.5rem;
    line-height: 1.5;
    font-size: 0.75rem;
}

.json-textarea {
    font-family: inherit;
    line-height: 1.5;
}

.json-highlight {
    font-family: inherit;
    line-height: 1.5;
    font-size: 0.75rem;
    tab-size: 2;
    word-wrap: normal;
    overflow-wrap: normal;
}

.panel-heading {
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
}

.section-heading {
    display: block;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 6px;
}

.form-group {
    margin-bottom: 8px;
}

.field-label {
    display: block;
    font-size: 11px;
    margin-bottom: 2px;
}

.field {
    width: 100%;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 4px;
    border-width: 1px;
    outline: none;
    transition: border-color 0.15s;
}

.field-xs {
    font-size: 11px;
    padding: 2px 5px;
    border-radius: 3px;
    border-width: 1px;
    outline: none;
}

.ctx-menu {
    user-select: none;
}

.ctx-item {
    cursor: default;
    white-space: nowrap;
}

.ctx-menu-enter-active,
.ctx-menu-leave-active {
    transition:
        opacity 80ms ease,
        transform 80ms ease;
}
.ctx-menu-enter-from,
.ctx-menu-leave-to {
    opacity: 0;
    transform: scale(0.95);
}
</style>
