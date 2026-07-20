import DOMPurify from 'dompurify';
import { marked } from 'marked';

marked.setOptions({
    breaks: true,
    gfm: true,
});

/** DOMPurify config — `div` + `class` required for section wrappers. */
export const STUDY_NOTE_MARKDOWN_PURIFY = {
    ALLOWED_TAGS: [
        'div',
        'h1',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'p',
        'br',
        'strong',
        'em',
        'b',
        'i',
        'u',
        's',
        'del',
        'ul',
        'ol',
        'li',
        'blockquote',
        'a',
        'code',
        'pre',
        'hr',
        'span',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
        'img',
        'figure',
        'figcaption',
    ],
    ALLOWED_ATTR: ['href', 'target', 'rel', 'class', 'align', 'src', 'alt', 'title', 'loading', 'decoding'],
};

const SECTION_CANONICAL = {
    'key points': 'Key Points',
    'exam focus': 'Exam Focus',
    'must know': 'Must Know',
    caution: 'Caution',
    'exam tip': 'Exam Tip',
    formula: 'Formula',
    mnemonic: 'Mnemonic',
    comparison: 'Comparison',
    process: 'Process',
    table: 'Table',
    example: 'Example',
    'cross-reference': 'Cross-Reference',
    'cross reference': 'Cross-Reference',
};

/** Slugs (headingToSlug) for ## sections where plain lines must not become fake list items. */
const HEADINGS_SKIP_BULLETIZE = new Set(['formula', 'mnemonic', 'table', 'comparison', 'example', 'cross-reference', 'caution', 'must-know']);

function promoteSectionTitles(text) {
    return text
        .split('\n')
        .map((line) => {
            const stripped = line.trim().replace(/\*+/g, '').trim();
            const key = stripped.toLowerCase();
            if (Object.prototype.hasOwnProperty.call(SECTION_CANONICAL, key)) {
                return `## ${SECTION_CANONICAL[key]}`;
            }
            return line;
        })
        .join('\n');
}

function isListLikeLine(trimmed) {
    if (!trimmed) return false;
    if (/^#{1,6}\s/.test(trimmed)) return false;
    if (/^(\d+\.|[-*+])\s/.test(trimmed)) return true;
    if (/^>\s/.test(trimmed)) return true;
    return false;
}

/** Markdown image `![alt](url "title")` or HTML `<img` — never prefix with `-` in bulletize. */
function isImageLine(trimmed) {
    if (!trimmed) return false;
    if (/^\s*!\[[^\]]*\]\s*\([^)]+\)\s*$/.test(trimmed)) return true;
    if (/^\s*<img[\s>]/i.test(trimmed)) return true;
    return false;
}

function headingToSlug(text) {
    const t = text
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
    return t || 'section';
}

/** Treat prose lines under ## headings as list items when the model omits `-`. */
function bulletizePlainLinesUnderH2(text) {
    const lines = text.split('\n');
    const out = [];
    let i = 0;
    while (i < lines.length) {
        const line = lines[i];
        const trimmed = line.trim();
        out.push(line);
        if (/^##\s+/.test(trimmed)) {
            const sectionTitle = trimmed.replace(/^##\s+/, '').trim();
            const skipBullets = HEADINGS_SKIP_BULLETIZE.has(headingToSlug(sectionTitle));
            i++;
            while (i < lines.length) {
                const L = lines[i];
                const T = L.trim();
                if (T === '') {
                    out.push(L);
                    i++;
                    continue;
                }
                if (/^##\s+/.test(T) || /^###\s+/.test(T)) {
                    break;
                }
                if (skipBullets) {
                    out.push(L);
                    i++;
                    continue;
                }
                if (isListLikeLine(T)) {
                    out.push(L);
                    i++;
                    continue;
                }
                if (isImageLine(T)) {
                    out.push(L);
                    i++;
                    continue;
                }
                if (T.endsWith('.') && T.length > 160) {
                    out.push(L);
                    i++;
                    continue;
                }
                out.push(`- ${T}`);
                i++;
            }
            continue;
        }
        i++;
    }
    return out.join('\n');
}

const KNOWN_SECTION_TITLES = new Set(Object.values(SECTION_CANONICAL).map((t) => t.toLowerCase()));

/**
 * When `**Title**` was not promoted (e.g. wrapped in extra markup), turn a lone
 * `<p><strong>Title</strong></p>` into `<h2>Title</h2>` so section wrappers apply.
 */
function promoteBoldOnlyParagraphsToH2(html) {
    if (typeof DOMParser === 'undefined' || !html || !html.includes('<p')) {
        return html;
    }
    try {
        const parser = new DOMParser();
        const doc = parser.parseFromString(`<div class="sn-md-post">${html}</div>`, 'text/html');
        const root = doc.body.querySelector('.sn-md-post');
        if (!root) {
            return html;
        }

        for (const p of Array.from(root.querySelectorAll(':scope > p'))) {
            const strong = p.querySelector(':scope > strong');
            if (!strong || p.children.length !== 1) {
                continue;
            }
            const label = (p.textContent || '').trim();
            if (!label || label.toLowerCase() !== (strong.textContent || '').trim().toLowerCase()) {
                continue;
            }
            if (!KNOWN_SECTION_TITLES.has(label.toLowerCase())) {
                continue;
            }
            const h2 = doc.createElement('h2');
            h2.textContent = label;
            p.replaceWith(h2);
        }
        return root.innerHTML;
    } catch {
        return html;
    }
}

/**
 * Wrap each top-level `h2` and following siblings until the next `h2` in a div
 * with class `sn-study-section sn-study-section--{slug}` for scoped styling.
 */
function wrapStudyNoteSectionDivs(html) {
    if (typeof DOMParser === 'undefined' || !html || !html.includes('<h2')) {
        return html;
    }
    try {
        const parser = new DOMParser();
        const doc = parser.parseFromString(`<div class="sn-study-md-root">${html}</div>`, 'text/html');
        const root = doc.body.querySelector('.sn-study-md-root');
        if (!root) {
            return html;
        }

        const topLevelH2 = Array.from(root.children).filter((el) => el.tagName === 'H2');
        for (const h2 of topLevelH2) {
            const slug = headingToSlug(h2.textContent || '');
            const wrap = doc.createElement('div');
            wrap.className = `sn-study-section sn-study-section--${slug}`;
            h2.replaceWith(wrap);
            wrap.appendChild(h2);
            let n = wrap.nextSibling;
            while (n) {
                const next = n.nextSibling;
                if (n.nodeType === 1 && n.tagName === 'H2') {
                    break;
                }
                wrap.appendChild(n);
                n = next;
            }
        }
        return root.innerHTML;
    } catch {
        return html;
    }
}

function isImageOnlyBlock(el) {
    if (!el || el.nodeType !== 1) {
        return false;
    }
    if (el.tagName === 'IMG') {
        return true;
    }
    if (el.tagName === 'FIGURE' && el.querySelector('img')) {
        return true;
    }
    if (el.tagName === 'P' && el.children.length === 1 && el.firstElementChild?.tagName === 'IMG') {
        return true;
    }
    return false;
}

/** Blank `<p>` / `<p><br></p>` between list and image — skip without breaking trailing chain. */
function isIgnorableTrailingSpacer(el) {
    if (!el || el.tagName !== 'P') {
        return false;
    }
    if (el.children.length > 1) {
        return false;
    }
    if (el.children.length === 1 && el.firstElementChild?.tagName !== 'BR') {
        return false;
    }
    const text = (el.textContent || '').replace(/\s+/g, '').trim();
    return text === '';
}

/**
 * Move trailing image-only blocks (and blank spacer paragraphs before them) out of every
 * `sn-study-section` so `![...](...)` between ## sections is not trapped inside the previous panel.
 */
function unwrapTrailingMediaBelowSections(html) {
    if (typeof DOMParser === 'undefined' || !html || !html.includes('sn-study-section')) {
        return html;
    }
    try {
        const parser = new DOMParser();
        const doc = parser.parseFromString(`<div class="sn-unwrap-media-root">${html}</div>`, 'text/html');
        const root = doc.body.querySelector('.sn-unwrap-media-root');
        if (!root) {
            return html;
        }

        const sections = Array.from(root.querySelectorAll('.sn-study-section'));

        for (const section of sections) {
            const blocks = [];
            for (let i = section.children.length - 1; i >= 0; i--) {
                const el = section.children[i];
                if (isImageOnlyBlock(el)) {
                    blocks.unshift(el);
                    continue;
                }
                if (isIgnorableTrailingSpacer(el)) {
                    blocks.unshift(el);
                    continue;
                }
                break;
            }
            while (blocks.length && isIgnorableTrailingSpacer(blocks[0])) {
                blocks.shift();
            }
            while (blocks.length && isIgnorableTrailingSpacer(blocks[blocks.length - 1])) {
                blocks.pop();
            }
            if (!blocks.length || !blocks.some(isImageOnlyBlock) || !section.parentNode) {
                continue;
            }
            const parent = section.parentNode;
            const wrapper = doc.createElement('div');
            wrapper.className = 'sn-study-media-below';
            for (const el of blocks) {
                wrapper.appendChild(el);
            }
            parent.insertBefore(wrapper, section.nextSibling);
        }

        return root.innerHTML;
    } catch {
        return html;
    }
}

export function preprocessStudyNoteMarkdown(src) {
    if (!src || typeof src !== 'string') {
        return '';
    }
    let text = src.replace(/\r\n/g, '\n');
    text = text.replace(/^• /gm, '- ');
    text = promoteSectionTitles(text);
    text = bulletizePlainLinesUnderH2(text);
    return text;
}

/**
 * Markdown → HTML for study notes: normalize lists, wrap `##` sections, sanitize.
 */
/**
 * Same-origin fix: relative `/images/study-notes/...` works when APP_URL omits port.
 */
function rewriteStudyNoteImageSrcs(html) {
    if (typeof window === 'undefined' || typeof DOMParser === 'undefined' || !html || !html.includes('<img')) {
        return html;
    }
    try {
        const parser = new DOMParser();
        const doc = parser.parseFromString(`<div class="sn-img-root">${html}</div>`, 'text/html');
        const root = doc.body.querySelector('.sn-img-root');
        if (!root) {
            return html;
        }
        root.querySelectorAll('img[src]').forEach((img) => {
            const src = img.getAttribute('src');
            if (!src || !src.startsWith('/images/study-notes/')) {
                return;
            }
            img.setAttribute('src', new URL(src, window.location.origin).toString());
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
            if (!img.hasAttribute('decoding')) {
                img.setAttribute('decoding', 'async');
            }
        });
        return root.innerHTML;
    } catch {
        return html;
    }
}

export function renderStudyNoteMarkdown(markdown) {
    if (!markdown || typeof markdown !== 'string') {
        return '';
    }
    const processed = preprocessStudyNoteMarkdown(markdown);
    let html;
    try {
        html = marked.parse(processed);
    } catch {
        return '';
    }
    html = promoteBoldOnlyParagraphsToH2(html);
    html = wrapStudyNoteSectionDivs(html);
    html = unwrapTrailingMediaBelowSections(html);
    html = DOMPurify.sanitize(html, STUDY_NOTE_MARKDOWN_PURIFY);
    return rewriteStudyNoteImageSrcs(html);
}
