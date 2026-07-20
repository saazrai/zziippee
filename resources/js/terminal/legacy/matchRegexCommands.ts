import type { PBQTerminalCommandDef } from '@/types/pbq';

import type { TerminalResult } from '../types';

function responseToResult(response: string, isError: boolean): TerminalResult {
    if (response === '') {
        return { lines: [], isError };
    }
    return { lines: response.split('\n'), isError };
}

/**
 * Legacy PBQ `commands[]` regex table (runs before built-in handlers — preserves CYSA nmap JSON parity).
 */
export function matchLegacyRegexCommands(command: string, defs: PBQTerminalCommandDef[]): TerminalResult | null {
    for (const cmd of defs) {
        try {
            const regex = new RegExp(cmd.pattern, 'i');
            const match = command.match(regex);
            if (!match) continue;

            let response = cmd.response;
            if (cmd.condition) {
                const cond = new RegExp(cmd.condition, 'i');
                if (!cond.test(command)) {
                    if (cmd.alternativeResponse !== undefined) {
                        response = cmd.alternativeResponse;
                        for (let i = 1; i < match.length; i++) {
                            response = response.replace(new RegExp(`\\$${i}`, 'g'), match[i] ?? '');
                        }
                    } else {
                        continue;
                    }
                }
            }

            for (let i = 1; i < match.length; i++) {
                response = response.replace(new RegExp(`\\$${i}`, 'g'), match[i] ?? '');
            }

            return responseToResult(response, cmd.isError ?? false);
        } catch {
            /* skip invalid regex */
        }
    }
    return null;
}
