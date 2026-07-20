/**
 * Six-band proficiency scale (1=Foundational .. 6=Expert). See
 * LearnerProficiencyService::bandForScore() (backend) — the canonical, score-derived
 * source of the level/label itself; this module only maps that level to color.
 *
 * Colored red/amber below the 70% exam-ready line (Foundational/Emerging/Developing)
 * and green/blue at or above it (Proficient/Advanced/Expert) — Proficient shares a hue
 * with the rest of the "ready" zone rather than with Developing, and Expert gets its own
 * blue since clearing the bar by 20+ points is mastery, not just "more ready." Validated
 * CVD-safe as four hue anchors (red/amber/emerald/blue); shade within red and emerald
 * distinguishes the two levels sharing that hue without competing for hue-space.
 *
 * Single source of truth for every proficiency badge across the app — never duplicate
 * these class strings in a component.
 */

interface ProficiencyLevelStyle {
    text: string;
    textDark: string;
    border: string;
    borderDark: string;
    bg: string;
    bgDark: string;
    dot: string;
    dotDark: string;
}

const LEVEL_STYLES: Record<number, ProficiencyLevelStyle> = {
    1: {
        text: 'text-red-700',
        textDark: 'text-red-300',
        border: 'border-red-200',
        borderDark: 'border-red-700/50',
        bg: 'bg-red-50',
        bgDark: 'bg-red-900/20',
        dot: 'bg-red-700',
        dotDark: 'bg-red-300',
    },
    2: {
        text: 'text-red-500',
        textDark: 'text-red-400',
        border: 'border-red-200',
        borderDark: 'border-red-700/50',
        bg: 'bg-red-50',
        bgDark: 'bg-red-900/20',
        dot: 'bg-red-500',
        dotDark: 'bg-red-400',
    },
    3: {
        text: 'text-amber-600',
        textDark: 'text-amber-400',
        border: 'border-amber-200',
        borderDark: 'border-amber-700/50',
        bg: 'bg-amber-50',
        bgDark: 'bg-amber-900/20',
        dot: 'bg-amber-600',
        dotDark: 'bg-amber-400',
    },
    4: {
        text: 'text-emerald-500',
        textDark: 'text-emerald-300',
        border: 'border-emerald-200',
        borderDark: 'border-emerald-700/50',
        bg: 'bg-emerald-50',
        bgDark: 'bg-emerald-900/20',
        dot: 'bg-emerald-500',
        dotDark: 'bg-emerald-300',
    },
    5: {
        text: 'text-emerald-700',
        textDark: 'text-emerald-400',
        border: 'border-emerald-200',
        borderDark: 'border-emerald-700/50',
        bg: 'bg-emerald-50',
        bgDark: 'bg-emerald-900/20',
        dot: 'bg-emerald-700',
        dotDark: 'bg-emerald-400',
    },
    6: {
        text: 'text-blue-600',
        textDark: 'text-blue-400',
        border: 'border-blue-200',
        borderDark: 'border-blue-700/50',
        bg: 'bg-blue-50',
        bgDark: 'bg-blue-900/20',
        dot: 'bg-blue-600',
        dotDark: 'bg-blue-400',
    },
};

// Two-tone badge (e.g. objective row chip) — same hue anchors, bolder tint.
const BADGE_STYLES: Record<number, { light: string; dark: string }> = {
    1: { light: 'bg-red-100 text-red-800', dark: 'bg-red-900/40 text-red-300' },
    2: { light: 'bg-red-50 text-red-600', dark: 'bg-red-900/30 text-red-400' },
    3: { light: 'bg-amber-50 text-amber-600', dark: 'bg-amber-900/30 text-amber-400' },
    4: { light: 'bg-emerald-50 text-emerald-600', dark: 'bg-emerald-900/30 text-emerald-300' },
    5: { light: 'bg-emerald-100 text-emerald-800', dark: 'bg-emerald-900/40 text-emerald-400' },
    6: { light: 'bg-blue-100 text-blue-800', dark: 'bg-blue-900/40 text-blue-400' },
};

export function proficiencyLevelColor(level: number | null | undefined, isDark: boolean): string {
    if (!level || !LEVEL_STYLES[level]) return isDark ? 'text-gray-500' : 'text-gray-400';
    return isDark ? LEVEL_STYLES[level].textDark : LEVEL_STYLES[level].text;
}

export function proficiencyDotColor(level: number | null | undefined, isDark: boolean): string {
    if (!level || !LEVEL_STYLES[level]) return isDark ? 'bg-gray-600' : 'bg-gray-200';
    return isDark ? LEVEL_STYLES[level].dotDark : LEVEL_STYLES[level].dot;
}

export function proficiencyBorderColor(level: number | null | undefined, isDark: boolean): string {
    if (!level || !LEVEL_STYLES[level]) return isDark ? 'border-gray-700' : 'border-gray-200';
    return isDark ? LEVEL_STYLES[level].borderDark : LEVEL_STYLES[level].border;
}

export function proficiencyBgColor(level: number | null | undefined, isDark: boolean): string {
    if (!level || !LEVEL_STYLES[level]) return isDark ? 'bg-gray-800' : 'bg-gray-50';
    return isDark ? LEVEL_STYLES[level].bgDark : LEVEL_STYLES[level].bg;
}

export function proficiencyBadgeColor(level: number | null | undefined, isDark: boolean): string {
    if (!level || !BADGE_STYLES[level]) return isDark ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-600';
    return isDark ? BADGE_STYLES[level].dark : BADGE_STYLES[level].light;
}
