import { ref } from 'vue'
import { route } from 'ziggy-js'

// ─── Types ───────────────────────────────────────────────────────────
export interface FlashState {
    value: Record<string, boolean>
}

// ─── Flash state (inline button feedback) ────────────────────────────
/**
 * Create a reactive flash state object for inline button feedback animations.
 */
export function useFlashState(): FlashState {
    return {
        value: ref<Record<string, boolean>>({}),
    }
}

/** Trigger a flash animation on a button key for ms milliseconds. */
export function flashButton(flash: FlashState, key: string, ms = 2000): void {
    flash.value = { ...flash.value, [key]: true }
    setTimeout(() => {
        const next = { ...flash.value }
        delete next[key]
        flash.value = next
    }, ms)
}

// ─── Clipboard & download helpers ────────────────────────────────────

/** Copy text to clipboard with execCommand fallback. Calls flashButton on success. */
export async function copyText(
    flash: FlashState,
    text: string,
    key: string,
    onFail?: (msg: string) => void,
): Promise<void> {
    try {
        await navigator.clipboard.writeText(text)
        flashButton(flash, key)
    } catch {
        const ta = document.createElement('textarea')
        ta.value = text
        ta.style.cssText = 'position:fixed;opacity:0'
        document.body.appendChild(ta)
        ta.select()
        try {
            document.execCommand('copy')
            flashButton(flash, key)
        } catch {
            onFail?.('Clipboard copy failed.')
        } finally {
            document.body.removeChild(ta)
        }
    }
}

/** Download content as a .txt file using a temporary blob URL. */
export function downloadText(
    flash: FlashState,
    content: string,
    filename: string,
    key: string,
): void {
    const blob = new Blob([content], { type: 'text/plain' })
    const url = URL.createObjectURL(blob)
    const a = Object.assign(document.createElement('a'), { href: url, download: filename })
    document.body.appendChild(a)
    a.click()
    document.body.removeChild(a)
    URL.revokeObjectURL(url)
    flashButton(flash, key)
}

// ─── HTTP helpers ────────────────────────────────────────────────────

/**
 * Read the CSRF token from the HTML meta tag.
 *
 * @returns The token string or empty string if meta tag is missing
 */
function csrfToken(): string {
    return (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? ''
}

/**
 * Send a POST request with JSON body and CSRF header via Ziggy route helper.
 *
 * @param  string   routeName  Ziggy route name
 * @param  Record<string, unknown>  body  Request payload
 * @returns The fetch Response object
 */
export async function post(
    routeName: string,
    body: Record<string, unknown>,
): Promise<Response> {
    return fetch(route(routeName), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(body),
    })
}

// ─── Validators ──────────────────────────────────────────────────────

/** Check if a string starts with a PEM header like '-----BEGIN RSA PRIVATE KEY-----'. */
export function isPem(key: string): boolean {
    return /^-----BEGIN[\w\s]+----- *\r?\n/.test(key.trim())
}

// ─── String utils ────────────────────────────────────────────────────

/** Truncate a string to len characters, appending '…'. */
export function truncate(str: string, len = 20): string {
    if (!str) return ''
    if (str.length <= len) return str
    return str.slice(0, len) + '…'
}
