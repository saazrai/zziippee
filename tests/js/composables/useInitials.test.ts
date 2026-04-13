import { describe, it, expect, beforeEach, vi } from 'vitest';
import { useInitials } from '@/composables/useInitials';

describe('useInitials', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('returns initials for single name', () => {
        const { getInitials } = useInitials();

        expect(getInitials('John')).toBe('J');
    });

    it('returns initials for two-word name', () => {
        const { getInitials } = useInitials();

        expect(getInitials('John Doe')).toBe('JD');
    });

    it('returns initials for multi-word name (first and last)', () => {
        const { getInitials } = useInitials();

        expect(getInitials('John Michael Doe')).toBe('JD');
    });

    it('handles empty string', () => {
        const { getInitials } = useInitials();

        expect(getInitials('')).toBe('');
    });

    it('handles null input', () => {
        const { getInitials } = useInitials();

        expect(getInitials(null as any)).toBe('');
    });

    it('handles undefined input', () => {
        const { getInitials } = useInitials();

        expect(getInitials(undefined as any)).toBe('');
    });

    it('handles single space', () => {
        const { getInitials } = useInitials();

        expect(getInitials(' ')).toBe('');
    });

    it('handles names with extra spaces', () => {
        const { getInitials } = useInitials();

        expect(getInitials('  John  Doe  ')).toBe('JD');
    });

    it('handles lowercase names', () => {
        const { getInitials } = useInitials();

        expect(getInitials('john doe')).toBe('JD');
    });

    it('handles mixed case names', () => {
        const { getInitials } = useInitials();

        expect(getInitials('jOhN dOe')).toBe('JD');
    });

    it('handles names with special characters', () => {
        const { getInitials } = useInitials();

        expect(getInitials("O'Brien Smith")).toBe('OS');
        expect(getInitials('Jean-Luc Picard')).toBe('JP');
    });

    it('returns default initials for empty input', () => {
        const { getInitials } = useInitials();

        expect(getInitials('')).toBe('');
    });
});
