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

function normalizeCompactMarkdownTables(content) {
    if (typeof content !== 'string') return content;

    let normalized = content.trim();

    // Convert compact row separators ("| |") into line breaks between rows.
    if (normalized.includes('|') && normalized.includes(':---')) {
        normalized = normalized.replace(/\|\s+\|/g, '|\n|');
    }

    // Ensure the first table starts on its own line for markdown-it parsing.
    const firstPipeIndex = normalized.indexOf('|');
    if (firstPipeIndex > 0 && !normalized.slice(0, firstPipeIndex).includes('\n')) {
        const before = normalized.slice(0, firstPipeIndex).trimEnd();
        const after = normalized.slice(firstPipeIndex).trimStart();
        normalized = `${before}\n\n${after}`;
    }

    return normalized;
}

// DOMPurify strips inline style attributes, so all visual styling is handled
// by scoped CSS in each component using [data-theme] :deep() selectors.
const SANITIZE_CONFIG = {
    USE_PROFILES: { html: true },
    // Permit markdown images that use data:image/*;base64,... sources.
    // Scope this allowance to <img> tags only.
    ADD_DATA_URI_TAGS: ['img'],
};

// Regex matches data URI image syntax including truncated content (no closing paren)
// and optionally line-split forms: ![alt]\n(data:image/...)
const DATA_URI_IMG_RE = /!\[([^\]]*)\]\s*\n?\s*\((data:image\/[^)\s]+)\)?/g;

function renderMarkdownWithImages(content) {
    // Extract data URI images BEFORE markdown-it so the tokenizer never sees
    // the long base64 string. They are restored as <img> tags after rendering.
    // Placeholder uses no markdown special characters (no __ * _ ~ ` etc.)
    const images = [];
    const processed = normalizeCompactMarkdownTables(content).replace(
        DATA_URI_IMG_RE,
        (_, alt, src) => {
            images.push(`<img src="${src}" alt="${alt}">`);
            return `ZDATAIMG${images.length - 1}Z`;
        }
    );

    let html = md.render(processed);

    if (images.length > 0) {
        html = html.replace(/ZDATAIMG(\d+)Z/g, (_, i) => images[parseInt(i, 10)]);
    }

    return html;
}

export function renderMarkdown(content, isDark = false) {
    if (!content) return '';
    return DOMPurify.sanitize(renderMarkdownWithImages(content), SANITIZE_CONFIG);
}

export function renderMarkdownSimple(content) {
    if (!content) return '';
    return DOMPurify.sanitize(renderMarkdownWithImages(content), SANITIZE_CONFIG);
}

export default {
    renderMarkdown,
    renderMarkdownSimple,
};
