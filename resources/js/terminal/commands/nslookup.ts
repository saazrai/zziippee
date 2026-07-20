import { looksLikeExternalHost } from '../hostResolve';
import type { TerminalExecutionContext, TerminalResult } from '../types';

function toResult(text: string, isError: boolean): TerminalResult {
    return { lines: text.split('\n'), isError };
}

export function runNslookup(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    if (ctx.config.builtins?.nslookup === false) return null;
    const m = command.trim().match(/^nslookup\s+(.+)$/i);
    if (!m) return null;

    const q = m[1].trim().replace(/\.$/, '').toLowerCase();
    const map = ctx.hostMap;

    if (looksLikeExternalHost(q)) {
        return toResult(`** server can't find ${q}: NXDOMAIN`, true);
    }
    if (map[q]) {
        return toResult(`Server:\t\t127.0.0.1\nAddress:\t127.0.0.1#53\n\nName:\t${q}\nAddress: ${map[q]}\n`, false);
    }
    for (const [host, ip] of Object.entries(map)) {
        if (ip === q || host === q || host.replace(/\.local$/i, '') === q) {
            return toResult(`Server:\t\t127.0.0.1\nAddress:\t127.0.0.1#53\n\nName:\t${host}\nAddress: ${ip}\n`, false);
        }
    }
    return toResult(`** server can't find ${q}: NXDOMAIN`, true);
}
