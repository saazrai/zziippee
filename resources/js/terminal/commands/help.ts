import type { PBQTerminalContent } from '@/types/pbq';

import type { TerminalExecutionContext, TerminalResult } from '../types';

function builtinsOn(cfg: PBQTerminalContent) {
    return {
        help: cfg.builtins?.help !== false,
        ping: cfg.builtins?.ping !== false,
        nmap: cfg.builtins?.nmap !== false,
        ifconfig: cfg.builtins?.ifconfig !== false,
        nslookup: cfg.builtins?.nslookup !== false,
        whoami: cfg.builtins?.whoami !== false,
    };
}

export function runHelp(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    const cfg = ctx.config;
    if (cfg.builtins?.help === false) return null;
    if (!/^\s*help\s*$/i.test(command.trim())) return null;

    const b = builtinsOn(cfg);
    const clearCmd = cfg.clearCommand ?? 'clear';
    const lines: string[] = ['Commands available in this terminal:'];
    lines.push('  help              Show this list');
    lines.push(`  ${clearCmd.padEnd(16)}Clear scrollback`);
    if (b.ping) lines.push('  ping <host>     Reachability to hosts in this scenario');
    if (b.nmap) {
        lines.push('  nmap              Usage');
        lines.push('  nmap <host>       Port scan (default shows SSH; exact ports when configured)');
    }
    if (b.ifconfig) lines.push('  ifconfig          Network interfaces');
    if (b.nslookup) lines.push('  nslookup <host>   DNS for scenario hosts');
    if (b.whoami) lines.push('  whoami            Current user');

    return { lines, isError: false };
}
