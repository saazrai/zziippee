import DOMPurify from 'dompurify';
import MarkdownIt from 'markdown-it';

// html:false — raw HTML in source is escaped rather than passed through.
const md = new MarkdownIt({
    html: false,
    xhtmlOut: false,
    breaks: true,
    langPrefix: 'language-',
    linkify: true,
    typographer: true,
    quotes: '""\'\'',
});

// DOMPurify strips inline style attributes, so all visual styling is handled
// by scoped CSS in each component using [data-theme] :deep() selectors.
export function renderMarkdown(content, isDark = false) {
    if (!content) return '';
    return DOMPurify.sanitize(md.render(content), { USE_PROFILES: { html: true } });
}

export function renderMarkdownSimple(content) {
    if (!content) return '';
    return DOMPurify.sanitize(md.render(content), { USE_PROFILES: { html: true } });
}

export default {
    renderMarkdown,
    renderMarkdownSimple,
};
