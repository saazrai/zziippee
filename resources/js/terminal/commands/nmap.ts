import { formatGenericNmapScan } from '../formatOutput';
import { resolvePingTarget } from '../hostResolve';
import type { TerminalExecutionContext, TerminalResult } from '../types';

function toResult(text: string, isError: boolean): TerminalResult {
    return { lines: text.split('\n'), isError };
}

export function runNmapUsage(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    if (ctx.config.builtins?.nmap === false) return null;
    const t = command.trim();
    if (!/^nmap\s*$/i.test(t)) return null;
    const ex = ctx.config.nmap_usage_example ?? 'hostname.local';
    return toResult(`Nmap 7.94 ( https://nmap.org )\nUsage: nmap <hostname>\nExample: nmap ${ex}`, true);
}

export function runNmapScan(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    if (ctx.config.builtins?.nmap === false) return null;
    const t = command.trim();
    if (!/^nmap\s+/i.test(t) || /^nmap\s*$/i.test(t)) return null;
    const m = t.match(/^nmap\s+(.+)$/i);
    if (!m) return null;
    const tokens = m[1].trim().split(/\s+/).filter(Boolean);
    const target = tokens.find((x) => !x.startsWith('-'));
    if (!target) {
        return toResult('nmap: missing target host\nExample: nmap hostname.local', true);
    }
    const resolved = resolvePingTarget(ctx.hostMap, target);
    if (resolved.kind === 'external') {
        const msg = ctx.config.nmap_external_message ?? 'nmap: destination not available in this simulation.';
        return toResult(msg, true);
    }
    if (resolved.kind === 'unknown') {
        const msg = ctx.config.nmap_unknown_message ?? `nmap: could not resolve "${target}"`;
        return toResult(msg, true);
    }
    return toResult(formatGenericNmapScan(resolved.host, resolved.ip), false);
}
