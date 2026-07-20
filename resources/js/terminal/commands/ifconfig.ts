import { DEFAULT_IFCONFIG } from '../formatOutput';
import type { TerminalExecutionContext, TerminalResult } from '../types';

export function runIfconfig(command: string, ctx: TerminalExecutionContext): TerminalResult | null {
    if (ctx.config.builtins?.ifconfig === false) return null;
    if (!/^\s*ifconfig\s*$/i.test(command.trim())) return null;
    const text = ctx.config.ifconfig_output ?? DEFAULT_IFCONFIG;
    return { lines: text.split('\n'), isError: false };
}
