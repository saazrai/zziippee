import { formatRealisticPing } from '../formatOutput';
import { resolvePingTarget } from '../hostResolve';
import type { TerminalExecutionContext, TerminalResult } from '../types';

function toResult(text: string, isError: boolean): TerminalResult {
    return { lines: text.split('\n'), isError };
}

export function runPing(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    const cfg = ctx.config;
    if (cfg.builtins?.ping === false) return null;

    const trimmed = command.trim();
    if (/^ping\s*$/i.test(trimmed)) {
        return toResult('ping: usage error: Destination address required\nTry: ping candymancarl.local', true);
    }
    const m = trimmed.match(/^ping\s+(.+)$/i);
    if (!m) return null;

    const target = m[1].trim();
    const resolved = resolvePingTarget(ctx.hostMap, target);

    if (resolved.kind === 'external') {
        const msg = cfg.ping_external_message ?? 'ping: connect: Network is unreachable';
        return toResult(msg, true);
    }
    if (resolved.kind === 'unknown') {
        const msg = cfg.ping_unknown_message ?? `ping: ${target}: Name or service not known`;
        return toResult(msg, true);
    }
    return toResult(formatRealisticPing(resolved.host, resolved.ip), false);
}
