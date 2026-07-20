import type { TerminalExecutionContext, TerminalResult } from '../types';

export function runWhoami(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    if (ctx.config.builtins?.whoami === false) return null;
    if (!/^\s*whoami\s*$/i.test(command.trim())) return null;
    return { lines: [ctx.config.whoami_output ?? 'root'], isError: false };
}
