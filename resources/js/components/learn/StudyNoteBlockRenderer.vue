<script setup>
import { renderStudyNoteMarkdown } from '@/utils/studyNoteMarkdown';
import DOMPurify from 'dompurify';
import { marked } from 'marked';
import { computed } from 'vue';

const props = defineProps({
    content: {
        type: Object,
        required: true,
    },
    isDarkMode: {
        type: Boolean,
        default: false,
    },
});

const hasItems = (value) => Array.isArray(value) && value.length > 0;
const asText = (value) => (typeof value === 'string' ? value.trim() : '');

const primaryMarkdown = computed(() => {
    const raw = props.content?.markdown ?? props.content?.body;
    return typeof raw === 'string' ? raw.trim() : '';
});

const hasPrimaryMarkdown = computed(() => primaryMarkdown.value.length > 0);
const sectionTitle = (customTitle, fallbackTitle) => asText(customTitle) || fallbackTitle;
const titleizeKey = (key) => key.replace(/_/g, ' ').replace(/\b\w/g, (char) => char.toUpperCase());

/** LLMs often emit JSON-safe escapes like \\*\\*word\\*\\* which should render as bold. */
const normalizeMarkdownEscapes = (text) => {
    if (typeof text !== 'string') return '';
    return text.replace(/\\([*#`_~[\]()])/g, '$1');
};

const renderInlineMarkdown = (value) => {
    const text = typeof value === 'string' ? value.trim() : '';
    if (!text) return '';
    const normalized = normalizeMarkdownEscapes(text);
    const html = marked.parseInline(normalized, { gfm: true });
    return DOMPurify.sanitize(html);
};

const renderBlockMarkdown = (value) => {
    const text = typeof value === 'string' ? value.trim() : '';
    if (!text) return '';
    return renderStudyNoteMarkdown(normalizeMarkdownEscapes(text));
};

const knownKeys = new Set([
    'subtopic_id',
    'markdown',
    'body',
    'opening',
    'key_points',
    'key_points_title',
    'exam_focus',
    'exam_focus_title',
    'must_know',
    'formula',
    'mnemonic',
    'comparison',
    'process',
    'process_title',
    'table',
    'example',
    'cross_reference',
    'caution',
    'exam_tip',
]);

const dynamicEntries = computed(() => {
    const content = props.content || {};
    return Object.entries(content)
        .filter(([key, value]) => {
            if (knownKeys.has(key) || key.endsWith('_title')) return false;
            if (typeof value === 'string') return asText(value).length > 0;
            if (Array.isArray(value)) return value.length > 0;
            return false;
        })
        .map(([key, value]) => {
            const customTitle = asText(content[`${key}_title`]);
            return {
                key,
                title: customTitle || titleizeKey(key),
                value,
            };
        });
});
</script>

<template>
    <div v-if="hasPrimaryMarkdown" class="space-y-4">
        <div
            v-if="asText(props.content.subtopic_id)"
            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
            :class="props.isDarkMode ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700'"
        >
            {{ asText(props.content.subtopic_id) }}
        </div>
        <div
            class="sn-study-prose markdown-content block-prose-content prose prose-base max-w-none [&_a]:underline"
            :class="props.isDarkMode ? 'prose-invert' : ''"
            v-html="renderBlockMarkdown(primaryMarkdown)"
        />
    </div>
    <div v-else class="space-y-5">
        <div
            v-if="asText(props.content.subtopic_id)"
            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
            :class="props.isDarkMode ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700'"
        >
            {{ asText(props.content.subtopic_id) }}
        </div>

        <p
            v-if="asText(props.content.opening)"
            class="text-base leading-relaxed font-medium"
            :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'"
        >
            <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.opening))" />
        </p>

        <section
            v-if="hasItems(props.content.key_points)"
            class="space-y-2 rounded-lg p-4"
            :class="props.isDarkMode ? 'border border-white/15 bg-white/10' : 'border border-slate-200 bg-slate-50'"
        >
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-100' : 'text-gray-800'">
                {{ sectionTitle(props.content.key_points_title, 'Key Points') }}
            </h4>
            <ul class="list-disc space-y-1 pl-5" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'">
                <li
                    v-for="(point, index) in props.content.key_points"
                    :key="`kp-${index}`"
                    class="[&_a]:underline [&_strong]:font-semibold"
                    v-html="renderInlineMarkdown(typeof point === 'string' ? point : String(point ?? ''))"
                />
            </ul>
        </section>

        <section
            v-if="hasItems(props.content.exam_focus)"
            class="space-y-2 rounded-lg p-4"
            :class="props.isDarkMode ? 'border border-blue-700/55 bg-blue-900/45' : 'border border-blue-100 bg-blue-50'"
        >
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-blue-200' : 'text-blue-800'">
                {{ sectionTitle(props.content.exam_focus_title, 'Exam Focus') }}
            </h4>
            <ul class="list-disc space-y-1 pl-5" :class="props.isDarkMode ? 'text-blue-100' : 'text-blue-900'">
                <li
                    v-for="(focus, index) in props.content.exam_focus"
                    :key="`ef-${index}`"
                    class="[&_a]:underline [&_strong]:font-semibold"
                    v-html="renderInlineMarkdown(typeof focus === 'string' ? focus : String(focus ?? ''))"
                />
            </ul>
        </section>

        <div
            v-if="asText(props.content.must_know)"
            class="rounded-lg border px-4 py-3"
            :class="props.isDarkMode ? 'border-amber-500/65 bg-amber-900/35 text-amber-100' : 'border-amber-300 bg-amber-50 text-amber-900'"
        >
            <p class="mb-1 text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-amber-300' : 'text-amber-700'">
                Must Know
            </p>
            <p class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.must_know))" />
        </div>

        <section v-if="asText(props.content.formula)" class="space-y-2">
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-800'">Formula</h4>
            <pre
                class="overflow-x-auto rounded-md p-3 text-sm"
                :class="props.isDarkMode ? 'bg-gray-900 text-gray-100' : 'bg-gray-100 text-gray-900'"
            ><code>{{ asText(props.content.formula) }}</code></pre>
        </section>

        <blockquote
            v-if="asText(props.content.mnemonic)"
            class="border-l-4 pl-4 italic"
            :class="props.isDarkMode ? 'border-purple-400 text-purple-100' : 'border-purple-500 text-purple-900'"
        >
            <p>
                <strong>Mnemonic:</strong>
                <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.mnemonic))" />
            </p>
        </blockquote>

        <section v-if="hasItems(props.content.comparison)" class="space-y-2">
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-800'">Comparison</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full border text-sm" :class="props.isDarkMode ? 'border-gray-700' : 'border-gray-200'">
                    <thead :class="props.isDarkMode ? 'bg-gray-800 text-gray-200' : 'bg-gray-50 text-gray-700'">
                        <tr>
                            <th class="px-3 py-2 text-left">Attribute</th>
                            <th class="px-3 py-2 text-left">Concept A</th>
                            <th class="px-3 py-2 text-left">Concept B</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(row, index) in props.content.comparison"
                            :key="`cmp-${index}`"
                            :class="props.isDarkMode ? 'border-t border-gray-700' : 'border-t border-gray-200'"
                        >
                            <td class="px-3 py-2 font-medium [&_strong]:font-semibold" v-html="renderInlineMarkdown(String(row.attribute ?? ''))" />
                            <td class="px-3 py-2 [&_strong]:font-semibold" v-html="renderInlineMarkdown(String(row.concept_a ?? ''))" />
                            <td class="px-3 py-2 [&_strong]:font-semibold" v-html="renderInlineMarkdown(String(row.concept_b ?? ''))" />
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section v-if="hasItems(props.content.process)" class="space-y-2">
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-800'">
                {{ sectionTitle(props.content.process_title, 'Process') }}
            </h4>
            <ol class="list-decimal space-y-1 pl-5" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'">
                <li
                    v-for="(step, index) in props.content.process"
                    :key="`proc-${index}`"
                    class="[&_a]:underline [&_strong]:font-semibold"
                    v-html="renderInlineMarkdown(typeof step === 'string' ? step : String(step ?? ''))"
                />
            </ol>
        </section>

        <section v-if="hasItems(props.content.table)" class="space-y-3">
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-800'">
                Reference Table
            </h4>
            <div v-for="(item, tableIndex) in props.content.table" :key="`tbl-${tableIndex}`" class="overflow-x-auto">
                <table class="min-w-full border text-sm" :class="props.isDarkMode ? 'border-gray-700' : 'border-gray-200'">
                    <thead :class="props.isDarkMode ? 'bg-gray-800 text-gray-200' : 'bg-gray-50 text-gray-700'">
                        <tr>
                            <th
                                v-for="(header, headerIndex) in item.headers || []"
                                :key="`th-${tableIndex}-${headerIndex}`"
                                class="px-3 py-2 text-left [&_strong]:font-semibold"
                                v-html="renderInlineMarkdown(String(header ?? ''))"
                            />
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(row, rowIndex) in item.rows || []"
                            :key="`tr-${tableIndex}-${rowIndex}`"
                            :class="props.isDarkMode ? 'border-t border-gray-700' : 'border-t border-gray-200'"
                        >
                            <td
                                v-for="(cell, cellIndex) in row"
                                :key="`td-${tableIndex}-${rowIndex}-${cellIndex}`"
                                class="px-3 py-2 [&_strong]:font-semibold"
                                v-html="renderInlineMarkdown(String(cell ?? ''))"
                            />
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <p v-if="asText(props.content.example)" class="italic" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'">
            <strong>Example:</strong>
            <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.example))" />
        </p>

        <div
            v-if="asText(props.content.cross_reference)"
            class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-sm"
            :class="props.isDarkMode ? 'border-gray-600 bg-gray-800 text-gray-300' : 'border-gray-300 bg-gray-50 text-gray-600'"
        >
            <span class="text-xs">&#8594;</span>
            <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.cross_reference))" />
        </div>

        <div
            v-if="asText(props.content.caution)"
            class="rounded-lg border px-4 py-3"
            :class="props.isDarkMode ? 'border-red-600/65 bg-red-900/35 text-red-100' : 'border-red-200 bg-red-50 text-red-900'"
        >
            <p>
                <strong>⚠ Caution:</strong>
                <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.caution))" />
            </p>
        </div>

        <div
            v-if="asText(props.content.exam_tip)"
            class="rounded-lg border px-4 py-3"
            :class="
                props.isDarkMode ? 'border-emerald-600/65 bg-emerald-900/35 text-emerald-100' : 'border-emerald-200 bg-emerald-50 text-emerald-900'
            "
        >
            <p>
                <strong>Exam Tip:</strong>
                <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(asText(props.content.exam_tip))" />
            </p>
        </div>

        <section v-for="entry in dynamicEntries" :key="`dyn-${entry.key}`" class="space-y-2">
            <h4 class="text-sm font-semibold tracking-wide uppercase" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-800'">
                {{ entry.title }}
            </h4>
            <ul v-if="Array.isArray(entry.value)" class="list-disc space-y-1 pl-5" :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'">
                <li
                    v-for="(item, idx) in entry.value"
                    :key="`dyn-item-${entry.key}-${idx}`"
                    class="[&_a]:underline [&_strong]:font-semibold"
                    v-html="renderInlineMarkdown(typeof item === 'string' ? item : String(item ?? ''))"
                />
            </ul>
            <p v-else :class="props.isDarkMode ? 'text-gray-200' : 'text-gray-700'">
                <span class="[&_strong]:font-semibold" v-html="renderInlineMarkdown(String(entry.value ?? ''))" />
            </p>
        </section>
    </div>
</template>
