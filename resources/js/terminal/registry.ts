import type { PBQTerminalContent } from '@/types/pbq';

import { runHelp } from './commands/help';
import { runIfconfig } from './commands/ifconfig';
import { runNmapScan, runNmapUsage } from './commands/nmap';
import { runNslookup } from './commands/nslookup';
import { runPing } from './commands/ping';
import { runWhoami } from './commands/whoami';
import type { TerminalExecutionContext, TerminalResult } from './types';

function shellVerbs(config: PBQTerminalContent): Set<string> {
    const s = new Set<string>();
    const b = config.builtins ?? {};
    if (b.help !== false) s.add('help');
    if (b.ping !== false) s.add('ping');
    if (b.nmap !== false) s.add('nmap');
    if (b.ifconfig !== false) s.add('ifconfig');
    if (b.nslookup !== false) s.add('nslookup');
    if (b.whoami !== false) s.add('whoami');
    const clearTok = (config.clearCommand ?? 'clear').trim().split(/\s+/)[0]?.toLowerCase();
    if (clearTok) s.add(clearTok);
    for (const v of config.additional_shell_verbs ?? []) {
        const t = v.trim().split(/\s+/)[0]?.toLowerCase();
        if (t) s.add(t);
    }
    return s;
}

/**
 * Built-in command chain registered for Terminal.vue.
 */
export function dispatchBuiltins(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    const runners: Array<(c: string, x: TerminalExecutionContext) => TerminalResult | null> = [
        runPing,
        runIfconfig,
        runNslookup,
        runWhoami,
        runHelp,
        runNmapUsage,
        runNmapScan,
    ];
    for (const run of runners) {
        const r = run(command, ctx);
        if (r) return r;
    }
    return null;
}

export function resolveCommandNotFound(command: string, ctx: TerminalExecutionContext): TerminalResult {
    const shell = ctx.config.shell ?? 'bash';
    const first = command.split(/\s+/)[0]?.toLowerCase() ?? '';
    if (first && !shellVerbs(ctx.config).has(first)) {
        const tmpl = ctx.config.errorMessages?.commandNotFound ?? `${shell}: $COMMAND: command not found`;
        return { lines: [tmpl.replace(/\$COMMAND/g, first)], isError: true };
    }
    return { lines: [`${shell}: ${command}: command not found`], isError: true };
}
