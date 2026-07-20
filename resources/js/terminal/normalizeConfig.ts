import type { PBQTerminalContent } from '@/types/pbq';

type ConfigWithMaps = PBQTerminalContent & {
    maps?: { hosts?: Record<string, string> };
};

/**
 * Single host map for resolution: prefer `maps.hosts` when provided and non-empty;
 * otherwise `ping_targets` (Section C contract).
 */
export function buildHostMap(config: PBQTerminalContent): Record<string, string> {
    const mapsHosts = (config as ConfigWithMaps).maps?.hosts;
    if (mapsHosts && Object.keys(mapsHosts).length > 0) {
        return { ...mapsHosts };
    }
    return { ...(config.ping_targets ?? {}) };
}
