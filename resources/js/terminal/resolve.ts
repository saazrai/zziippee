import type { PBQTerminalContent } from '@/types/pbq';

import { matchLegacyRegexCommands } from './legacy/matchRegexCommands';
import { buildHostMap } from './normalizeConfig';
import { dispatchBuiltins, resolveCommandNotFound } from './registry';
import type { ResolveLineResult, TerminalExecutionContext } from './types';

/**
 * Build context once per config (call from Vue when `config` reference changes; memoize in parent if needed).
 */
export function createExecutionContext(config: PBQTerminalContent): TerminalExecutionContext {
    return {
        config,
        hostMap: buildHostMap(config),
    };
}

/**
 * Resolve one user input line. Order: **clear** → **legacy regex** (`commands`) → **built-ins** → not-found.
 * (Legacy first preserves CYSA-style JSON nmap output before generic stub.)
 */
export function resolveTerminalLine(raw: string, ctx: TerminalExecutionContext): ResolveLineResult {
    const command = raw.trim().replace(/\s+/g, ' ');
    if (!command) {
        return { kind: 'output', result: { lines: [], isError: false } };
    }

    const clearCmd = ctx.config.clearCommand ?? 'clear';
    if (command.toLowerCase() === clearCmd.toLowerCase()) {
        return { kind: 'clear' };
    }

    const legacy = matchLegacyRegexCommands(command, ctx.config.commands ?? []);
    if (legacy) {
        return { kind: 'output', result: legacy };
    }

    const builtin = dispatchBuiltins(command, ctx);
    if (builtin) {
        return { kind: 'output', result: builtin };
    }

    return { kind: 'output', result: resolveCommandNotFound(command, ctx) };
}
