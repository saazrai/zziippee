/**
 * Six-band proficiency scale (1=Foundational .. 6=Expert). See
 * LearnerProficiencyService::bandForScore() / colorsForLevel() (backend) — the
 * canonical, single source of the level, label, AND color. This module does not
 * compute colors; it only turns the hex payload the backend already sent (in the
 * `proficiency_color` field of every proficiency response) into Vue :style bindings.
 * Web and mobile render from the exact same colorsForLevel() output — never
 * hand-roll a level→color mapping here.
 */

export interface ProficiencyColorSet {
    text: string;
    bg: string;
    border: string;
    dot: string;
}

export interface ProficiencyColor {
    light: ProficiencyColorSet;
    dark: ProficiencyColorSet;
}

// Matches LearnerProficiencyService::colorsForLevel(null) — used only if a
// proficiency payload is missing its color for some reason (e.g. older cached data).
const NEUTRAL_FALLBACK: ProficiencyColor = {
    light: { text: '#9CA3AF', bg: '#F9FAFB', border: '#E5E7EB', dot: '#9CA3AF' },
    dark: { text: '#6B7280', bg: '#1F2937', border: '#374151', dot: '#6B7280' },
};

// "Not enough data yet" is a UI warning state, not a proficiency level, so it isn't
// part of the server's level→color contract — this is the one color choice that
// stays client-side, matching the app's existing low-coverage amber elsewhere.
const LOW_COVERAGE_WARNING: ProficiencyColor = {
    light: { text: '#D97706', bg: '#FFFBEB', border: '#FDE68A', dot: '#D97706' },
    dark: { text: '#FBBF24', bg: '#451A03', border: '#92400E', dot: '#FBBF24' },
};

function pick(color: ProficiencyColor | null | undefined, isDark: boolean): ProficiencyColorSet {
    const set = color ?? NEUTRAL_FALLBACK;
    return isDark ? set.dark : set.light;
}

export function proficiencyTextStyle(color: ProficiencyColor | null | undefined, isDark: boolean): Record<string, string> {
    return { color: pick(color, isDark).text };
}

export function proficiencyDotStyle(color: ProficiencyColor | null | undefined, isDark: boolean): Record<string, string> {
    return { backgroundColor: pick(color, isDark).dot };
}

export function proficiencyCardStyle(color: ProficiencyColor | null | undefined, isDark: boolean, lowCoverage = false): Record<string, string> {
    const set = pick(lowCoverage ? LOW_COVERAGE_WARNING : color, isDark);
    return { backgroundColor: set.bg, borderColor: set.border };
}

export function proficiencyBadgeStyle(color: ProficiencyColor | null | undefined, isDark: boolean): Record<string, string> {
    const set = pick(color, isDark);
    return { backgroundColor: set.bg, color: set.text };
}
