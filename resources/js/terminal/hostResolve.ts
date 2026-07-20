/** Public Internet / non-lab hostnames — lab policy applies. */
const PUBLIC_HOST_RE = /(?:^|[.@])(?:com|org|net|edu|gov|io|co|uk|de|fr|jp|au|ca|mil|int)(?:\.)?$/i;

export function looksLikeExternalHost(q: string): boolean {
    const s = q.toLowerCase().replace(/^www\./, '');
    if (s === 'localhost' || s === '127.0.0.1') return false;
    if (s.endsWith('.local')) return false;
    if (/^\d{1,3}(\.\d{1,3}){3}$/.test(s)) return false;
    if (PUBLIC_HOST_RE.test(s)) return true;
    if (/\.(com|org|net|edu|gov|io)\b/i.test(s)) return true;
    return false;
}

export type PingResolve = { kind: 'internal'; host: string; ip: string } | { kind: 'external' } | { kind: 'unknown' };

export function resolvePingTarget(hostMap: Record<string, string>, arg: string): PingResolve {
    const raw = arg
        .trim()
        .replace(/\.+$/g, '')
        .replace(/^www\./i, '');
    if (!raw) return { kind: 'unknown' };

    const lower = raw.toLowerCase();

    if (looksLikeExternalHost(lower)) {
        return { kind: 'external' };
    }

    if (hostMap[lower]) {
        return { kind: 'internal', host: lower, ip: hostMap[lower] };
    }

    for (const [host, ip] of Object.entries(hostMap)) {
        if (ip === raw || ip === lower) {
            return { kind: 'internal', host, ip };
        }
        const short = host.replace(/\.local$/i, '');
        if (lower === short || lower === host.toLowerCase()) {
            return { kind: 'internal', host: host.toLowerCase(), ip };
        }
    }

    if (looksLikeExternalHost(lower)) return { kind: 'external' };
    return { kind: 'unknown' };
}
