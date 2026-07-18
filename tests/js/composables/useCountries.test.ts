import { describe, expect, it } from 'vitest';
import { useCountries } from '@/composables/useCountries';

describe('useCountries', () => {
    it('returns a non-empty list of country codes', () => {
        const { COUNTRY_CODES } = useCountries();

        expect(COUNTRY_CODES.length).toBeGreaterThan(200);
        expect(COUNTRY_CODES).toContain('US');
        expect(COUNTRY_CODES).toContain('IN');
        expect(COUNTRY_CODES).toContain('GB');
    });

    it('displayName returns readable names for known codes', () => {
        const { displayName } = useCountries();

        expect(displayName('US')).toBe('United States');
        expect(displayName('IN')).toBe('India');
        expect(displayName('DE')).toBe('Germany');
        expect(displayName('JP')).toBe('Japan');
    });

    it('displayName returns the code itself if Intl is unavailable', () => {
        const originalDisplayNames = (globalThis as any).Intl?.DisplayNames;

        // @ts-expect-error - intentionally testing fallback
        delete (globalThis as any).Intl.DisplayNames;

        const { displayName } = useCountries();

        expect(displayName('US')).toBe('US');
        expect(displayName('ZZ')).toBe('ZZ');

        if (originalDisplayNames) {
            (globalThis as any).Intl.DisplayNames = originalDisplayNames;
        }
    });

    it('COUNTRY_CODES contains only valid 2-character uppercase strings', () => {
        const { COUNTRY_CODES } = useCountries();

        for (const code of COUNTRY_CODES) {
            expect(code).toMatch(/^[A-Z]{2}$/);
        }
    });

    it('includes common ISO 3166-1 alpha-2 codes', () => {
        const { COUNTRY_CODES } = useCountries();

        const expectedCodes = [
            'US', 'GB', 'CA', 'AU', 'IN', 'DE', 'FR', 'JP', 'BR', 'MX',
            'NG', 'KE', 'ZA', 'EG', 'NG', 'SG', 'AE', 'SA', 'PK', 'BD',
        ];

        for (const code of expectedCodes) {
            expect(COUNTRY_CODES).toContain(code);
        }
    });

    it('displayName returns readable names for valid codes', () => {
        const { displayName } = useCountries();

        // Valid codes should return proper names
        expect(displayName('US')).toBe('United States');
        expect(displayName('IN')).toBe('India');
        expect(displayName('DE')).toBe('Germany');
    });
});
