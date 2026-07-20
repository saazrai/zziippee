import type { PBQTerminalContent } from '@/types/pbq';

/** Simulated shell line output (Vue joins with `\n` for display). */
export interface TerminalResult {
    lines: string[];
    isError: boolean;
}

/** Normalized execution context: raw PBQ config + merged host map. */
export interface TerminalExecutionContext {
    config: PBQTerminalContent;
    /** `maps.hosts` when present and non-empty; otherwise `ping_targets`. */
    hostMap: Record<string, string>;
}

export type ResolveLineResult = { kind: 'clear' } | { kind: 'output'; result: TerminalResult };
