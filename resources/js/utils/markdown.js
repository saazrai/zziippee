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

const FENCED_CODE_RE = /```([a-zA-Z0-9_+-]*)\n([\s\S]*?)```/g;

function normalizeLanguageHint(rawLang) {
    const lang = String(rawLang || '')
        .trim()
        .toLowerCase();
    if (!lang) return '';
    if (['yml', 'yaml'].includes(lang)) return 'yaml';
    if (['py', 'python'].includes(lang)) return 'python';
    if (['js', 'javascript'].includes(lang)) return 'javascript';
    if (['ts', 'typescript'].includes(lang)) return 'typescript';
    if (['json'].includes(lang)) return 'json';
    if (['java'].includes(lang)) return 'java';
    if (['c', 'cpp', 'c++', 'csharp', 'cs', 'go', 'rust', 'php'].includes(lang)) return lang;
    return lang;
}

function dedentCode(code) {
    const lines = String(code || '')
        .replace(/\r\n/g, '\n')
        .split('\n');
    while (lines.length && lines[0].trim() === '') lines.shift();
    while (lines.length && lines[lines.length - 1].trim() === '') lines.pop();
    const indents = lines.filter((line) => line.trim().length > 0).map((line) => line.match(/^\s*/)?.[0]?.length || 0);
    const minIndent = indents.length ? Math.min(...indents) : 0;
    return lines.map((line) => line.replace(/\t/g, '    ').slice(minIndent)).join('\n');
}

function formatJsonCode(code) {
    const trimmed = dedentCode(code);
    try {
        return JSON.stringify(JSON.parse(trimmed), null, 2);
    } catch {
        return trimmed;
    }
}

function formatBraceLanguageCode(code) {
    const lines = dedentCode(code).split('\n');
    let indentLevel = 0;
    const out = [];

    for (const rawLine of lines) {
        const line = rawLine.trim();
        if (!line) {
            out.push('');
            continue;
        }

        const startsWithClosing = /^[}\])]/.test(line) || /^}\s*(catch|finally|else)\b/.test(line);
        const isClosingThenOpeningControl = /^}\s*(catch|finally|else)\b.*{\s*$/.test(line);
        if (startsWithClosing) {
            indentLevel = Math.max(0, indentLevel - 1);
        }

        out.push(`${'  '.repeat(indentLevel)}${line}`);

        const opens = (line.match(/{/g) || []).length;
        const closes = (line.match(/}/g) || []).length;
        indentLevel = Math.max(0, indentLevel + opens - closes);

        // For lines like `} catch (...) {`, next line should be nested once.
        if (isClosingThenOpeningControl) {
            indentLevel += 1;
        }
    }

    return out.join('\n');
}

function formatPythonCode(code) {
    const lines = dedentCode(code).split('\n');
    let indentLevel = 0;
    const out = [];

    for (const rawLine of lines) {
        const line = rawLine.trim();
        if (!line) {
            out.push('');
            continue;
        }

        if (/^(elif|else|except|finally)\b/.test(line)) {
            indentLevel = Math.max(0, indentLevel - 1);
        }

        out.push(`${'    '.repeat(indentLevel)}${line}`);

        if (line.endsWith(':') && !line.startsWith('#')) {
            indentLevel += 1;
        }
    }

    return out.join('\n');
}

function formatYamlCode(code) {
    const lines = dedentCode(code).split('\n');
    const out = [];
    let indentLevel = 0;

    for (const rawLine of lines) {
        const line = rawLine.trim();
        if (!line) {
            out.push('');
            continue;
        }

        if (/^- /.test(line)) {
            out.push(`${'  '.repeat(Math.max(0, indentLevel - 1))}${line}`);
            if (/:$/.test(line)) indentLevel += 1;
            continue;
        }

        const isKeyOnly = /^[^:#][^:]*:\s*$/.test(line);
        const hasInlineValue = /^[^:#][^:]*:\s+.+$/.test(line);

        if (hasInlineValue) {
            out.push(`${'  '.repeat(indentLevel)}${line}`);
            continue;
        }

        if (isKeyOnly) {
            out.push(`${'  '.repeat(indentLevel)}${line}`);
            indentLevel += 1;
            continue;
        }

        out.push(`${'  '.repeat(indentLevel)}${line}`);
    }

    return out.join('\n');
}

function formatCodeByLanguage(code, languageHint = '') {
    const lang = normalizeLanguageHint(languageHint);
    if (lang === 'json') return formatJsonCode(code);
    if (lang === 'python') return formatPythonCode(code);
    if (lang === 'yaml') return formatYamlCode(code);
    if (['java', 'javascript', 'typescript', 'c', 'cpp', 'c++', 'cs', 'csharp', 'go', 'rust', 'php'].includes(lang)) {
        return formatBraceLanguageCode(code);
    }
    return dedentCode(code);
}

function looksLikeCodeLine(line) {
    const t = String(line || '').trim();
    if (!t) return true;
    if (/^(\/\/|#|\/\*|\*\/|\*)/.test(t)) return true;
    if (/^[{}()[\];,]+$/.test(t)) return true;
    if (/[{}();=]/.test(t)) return true;
    if (
        /^(try|catch|finally|if|else|for|while|switch|case|default|class|def|import|from|return|throw|throws|public|private|protected|static)\b/.test(
            t,
        )
    )
        return true;
    if (/^[\w$.]+\s*\(.*\)\s*;?$/.test(t)) return true;
    const words = t.split(/\s+/).length;
    return words <= 8;
}

function normalizeLanguageCallBlocks(content) {
    const lines = String(content || '')
        .replace(/\r\n/g, '\n')
        .split('\n');
    const out = [];
    let i = 0;

    while (i < lines.length) {
        const langMatch = lines[i].match(/^\s*Language:\s*([A-Za-z0-9_#+-]+)/i);
        if (!langMatch) {
            out.push(lines[i]);
            i += 1;
            continue;
        }

        let callIdx = -1;
        for (let j = i + 1; j < Math.min(lines.length, i + 8); j += 1) {
            if (/^\s*Call:\s*$/i.test(lines[j])) {
                callIdx = j;
                break;
            }
        }

        if (callIdx === -1) {
            out.push(lines[i]);
            i += 1;
            continue;
        }

        out.push(...lines.slice(i, callIdx + 1));
        let k = callIdx + 1;
        const codeLines = [];
        while (k < lines.length) {
            const current = lines[k];
            const trimmed = current.trim();
            if (trimmed === '' && codeLines.length === 0) {
                k += 1;
                continue;
            }
            if (trimmed === '' && codeLines.length > 0) {
                break;
            }
            if (!looksLikeCodeLine(current)) {
                break;
            }
            codeLines.push(current);
            k += 1;
        }

        if (codeLines.length >= 2) {
            const language = normalizeLanguageHint(langMatch[1]);
            const formatted = formatCodeByLanguage(codeLines.join('\n'), language);
            out.push(`\`\`\`${language || ''}`.trimEnd());
            out.push(formatted);
            out.push('```');
            i = k;
            continue;
        }

        i = callIdx + 1;
    }

    return out.join('\n');
}

function normalizeCodeFormatting(content) {
    const fencedSegments = [];
    const withoutFencedBlocks = String(content || '').replace(FENCED_CODE_RE, (match) => {
        const token = `__CODE_FENCE_TOKEN_${fencedSegments.length}__`;
        fencedSegments.push(match);
        return token;
    });

    // Only convert Language/Call prose outside existing fenced code blocks.
    const languageCallNormalized = normalizeLanguageCallBlocks(withoutFencedBlocks);
    const restoredWithConvertedCalls = languageCallNormalized.replace(/__CODE_FENCE_TOKEN_(\d+)__/g, (_, idx) => fencedSegments[Number(idx)] || '');

    // Normalize the content of all fenced blocks once.
    return restoredWithConvertedCalls.replace(FENCED_CODE_RE, (_, lang, code) => {
        const normalizedLang = normalizeLanguageHint(lang);
        const formattedCode = formatCodeByLanguage(code, normalizedLang);
        return `\`\`\`${normalizedLang}\n${formattedCode}\n\`\`\``;
    });
}

function renderMarkdownWithImages(content) {
    // Extract data URI images BEFORE markdown-it so the tokenizer never sees
    // the long base64 string. They are restored as <img> tags after rendering.
    // Placeholder uses no markdown special characters (no __ * _ ~ ` etc.)
    const images = [];
    const processed = normalizeCodeFormatting(normalizeCompactMarkdownTables(content)).replace(DATA_URI_IMG_RE, (_, alt, src) => {
        images.push(`<img src="${src}" alt="${alt}">`);
        return `ZDATAIMG${images.length - 1}Z`;
    });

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
