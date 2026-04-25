import DOMPurify from 'dompurify';
import MarkdownIt from 'markdown-it';

// html:false — raw HTML in source is escaped rather than passed through.
// This prevents authors from embedding arbitrary HTML tags inside markdown content.
const md = new MarkdownIt({
    html: false,
    xhtmlOut: false,
    breaks: true,
    langPrefix: 'language-',
    linkify: true,
    typographer: true,
    quotes: '""\'\'',
});

function applyThemeStyling(html, isDark) {
    if (isDark) {
        return html
            .replace(/<strong>/g, '<strong style="color: white; font-weight: 600;">')
            .replace(/<b>/g, '<b style="color: white; font-weight: 600;">')
            .replace(/<p>/g, '<p style="color: #d1d5db; margin-bottom: 0.5rem;">')
            .replace(/<h([1-6])>/g, '<h$1 style="color: white; font-weight: 700;">')
            .replace(/<code>/g, '<code style="background-color: #374151; color: #e5e7eb; padding: 2px 8px; border-radius: 4px;">');
    }
    return html
        .replace(/<strong>/g, '<strong style="color: #111827; font-weight: 700;">')
        .replace(/<b>/g, '<b style="color: #111827; font-weight: 700;">')
        .replace(/<p>/g, '<p style="color: #374151; margin-bottom: 0.5rem;">')
        .replace(/<h([1-6])>/g, '<h$1 style="color: #111827; font-weight: 700;">')
        .replace(/<code>/g, '<code style="background-color: #f3f4f6; color: #1f2937; padding: 2px 4px; border-radius: 4px;">');
}

export function renderMarkdown(content, isDark = false) {
    if (!content) return '';
    const raw = md.render(content);
    const styled = applyThemeStyling(raw, isDark);
    return DOMPurify.sanitize(styled, { USE_PROFILES: { html: true } });
}

/**
 * Simple version without theme styling — CSS handles the look.
 * Still DOMPurify-sanitized; safe to use with v-html.
 */
export function renderMarkdownSimple(content) {
    if (!content) return '';
    return DOMPurify.sanitize(md.render(content), { USE_PROFILES: { html: true } });
}

export default {
    renderMarkdown,
    renderMarkdownSimple,
};
