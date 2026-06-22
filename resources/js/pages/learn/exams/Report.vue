<template>
    <LearnLayout
        :back-url="route('learn.exams.index', product.slug)"
        back-text="Back to exams"
    >
        <Head :title="`${Math.round(assessment.score)}% · Exam Results`" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDarkMode ? 'text-white' : 'text-gray-900']">

            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="flex-1 min-w-0">
                <div class="rp-shell space-y-5">

                    <!-- ══════════════════════════════════
                         HERO · VERDICT + SCORE RING
                    ══════════════════════════════════ -->
                    <div
                        class="rp-card relative overflow-hidden rounded-3xl border"
                        :class="isDarkMode
                            ? 'border-white/[0.08] bg-[#0a101f]'
                            : 'border-slate-200 bg-white'"
                    >
                        <!-- Ambient atmosphere: blueprint grid + glow + score watermark -->
                        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                            <div
                                class="rp-grid-texture absolute inset-0 opacity-50"
                                :style="{ '--rp-grid-line': isDarkMode ? 'rgba(148,163,184,0.05)' : 'rgba(55,48,107,0.045)' }"
                            />
                            <div
                                class="absolute -right-20 -top-20 h-72 w-72 rounded-full opacity-[0.07] blur-3xl"
                                :style="isPassing ? 'background:#22d3ee' : 'background:#f43f5e'"
                            />
                            <div
                                class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full opacity-[0.05] blur-3xl"
                                style="background:#6366f1"
                            />
                            <span
                                class="rp-watermark absolute -bottom-9 -right-1 select-none leading-none"
                                :class="isDarkMode ? 'rp-watermark-dark' : 'rp-watermark-light'"
                            >{{ Math.round(assessment.score) }}%</span>
                        </div>

                        <div class="relative flex flex-col items-center gap-6 p-6 sm:flex-row sm:gap-10 sm:p-8">

                            <!-- Score ring -->
                            <div class="relative flex-shrink-0">
                                <svg
                                    width="176" height="176"
                                    viewBox="0 0 200 200"
                                    class="block overflow-visible"
                                    aria-label="`Score: ${Math.round(assessment.score)}%`"
                                >
                                    <defs>
                                        <linearGradient id="rp-grad-pass" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#22d3ee" />
                                            <stop offset="100%" stop-color="#818cf8" />
                                        </linearGradient>
                                        <linearGradient id="rp-grad-fail" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#f59e0b" />
                                            <stop offset="100%" stop-color="#f43f5e" />
                                        </linearGradient>
                                    </defs>

                                    <!-- Track ring -->
                                    <circle
                                        cx="100" cy="100" r="82"
                                        fill="none"
                                        :stroke="isDarkMode ? '#1e293b' : '#e2e8f0'"
                                        stroke-width="13"
                                    />

                                    <!-- Passing threshold marker -->
                                    <circle
                                        cx="100" cy="100" r="82"
                                        fill="none"
                                        :stroke="isDarkMode ? 'rgba(255,255,255,0.18)' : 'rgba(0,0,0,0.18)'"
                                        stroke-width="13"
                                        :stroke-dasharray="`3 ${CIRCUMFERENCE - 3}`"
                                        :stroke-dashoffset="`${-CIRCUMFERENCE * (passingScore / 100)}`"
                                        transform="rotate(-90 100 100)"
                                    />

                                    <!-- Animated score arc -->
                                    <circle
                                        cx="100" cy="100" r="82"
                                        fill="none"
                                        :stroke="`url(#rp-grad-${isPassing ? 'pass' : 'fail'})`"
                                        stroke-width="13"
                                        stroke-linecap="round"
                                        :stroke-dasharray="`${currentArc} ${CIRCUMFERENCE}`"
                                        transform="rotate(-90 100 100)"
                                    />
                                </svg>

                                <!-- Centre label -->
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span
                                        class="rp-score-number leading-none"
                                        :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                                    >
                                        {{ Math.round(animatedScore) }}<span class="text-2xl font-bold">%</span>
                                    </span>
                                    <span
                                        class="rp-mono mt-1 text-[10px] font-bold tracking-widest"
                                        :class="isPassing ? 'text-cyan-400' : 'text-rose-400'"
                                    >
                                        {{ isPassing ? '✓ PASS' : '✗ FAIL' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Verdict panel -->
                            <div class="flex flex-1 flex-col items-center gap-5 text-center sm:items-start sm:text-left">

                                <p class="rp-kicker" :class="isDarkMode ? 'text-cyan-400/90' : 'text-indigo-600'">
                                    After-action report
                                </p>

                                <!-- Status badge -->
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1 text-xs font-semibold"
                                    :class="isPassing
                                        ? (isDarkMode
                                            ? 'border-cyan-500/30 bg-cyan-500/10 text-cyan-300'
                                            : 'border-cyan-300 bg-cyan-50 text-cyan-700')
                                        : (isDarkMode
                                            ? 'border-rose-500/30 bg-rose-500/10 text-rose-300'
                                            : 'border-rose-300 bg-rose-50 text-rose-700')"
                                >
                                    <svg v-if="isPassing" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <svg v-else class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                    </svg>
                                    {{ isPassing ? 'Passing score achieved' : `${passingScore}% required to pass` }}
                                </span>

                                <!-- Exam name + date -->
                                <div>
                                    <h1
                                        class="rp-heading text-2xl font-bold"
                                        :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                                    >
                                        {{ examTypeName || 'Practice Exam' }}
                                    </h1>
                                    <p class="mt-1 text-sm" :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'">
                                        {{ verdictMessage }} · {{ formattedDate }}
                                    </p>
                                </div>

                                <!-- Stats trio -->
                                <div class="grid w-full grid-cols-3 gap-3">
                                    <div
                                        v-for="(stat, i) in heroStats" :key="i"
                                        class="rounded-2xl border p-3"
                                        :class="isDarkMode
                                            ? 'border-white/[0.07] bg-white/[0.04]'
                                            : 'border-slate-100 bg-slate-50'"
                                    >
                                        <div
                                            class="rp-mono text-xl font-bold"
                                            :class="stat.colorClass"
                                        >{{ stat.value }}</div>
                                        <div
                                            class="mt-0.5 text-[11px]"
                                            :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'"
                                        >{{ stat.label }}</div>
                                    </div>
                                </div>

                                <!-- Review CTA -->
                                <Link
                                    v-if="can_review"
                                    :href="route('learn.exams.review', [product.slug, assessment.id])"
                                    class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-lg transition-all duration-200"
                                    :class="isPassing
                                        ? 'bg-indigo-600 shadow-indigo-900/30 hover:bg-indigo-500'
                                        : 'bg-violet-700 shadow-violet-900/30 hover:bg-violet-600'"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Review Questions & Answers
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- ══════════════════════════════════
                         DOMAIN PERFORMANCE MAP
                    ══════════════════════════════════ -->
                    <div
                        class="rp-card rounded-3xl border p-6"
                        :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                    >
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                            <h2
                                class="rp-heading text-lg font-bold"
                                :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                            >Domain Performance</h2>
                            <div class="flex items-center gap-4 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                <span class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500" />≥75%
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 rounded-full bg-amber-500" />55–74%
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 rounded-full bg-rose-500" />&lt;55%
                                </span>
                                <span
                                    class="flex items-center gap-1"
                                    :title="`Passing threshold at ${passingScore}%`"
                                >
                                    <span class="inline-block h-3 w-px opacity-40" :class="isDarkMode ? 'bg-white' : 'bg-slate-700'" />
                                    Pass line
                                </span>
                            </div>
                        </div>

                        <div v-if="sortedDomains.length === 0" class="py-8 text-center text-sm text-slate-500">
                            No domain data available for this exam
                        </div>

                        <div v-else class="space-y-3">
                            <div
                                v-for="(domain, i) in sortedDomains"
                                :key="domain.id"
                            >
                                <div class="mb-1.5 flex items-center justify-between">
                                    <span
                                        class="truncate pr-3 text-sm font-medium"
                                        :class="isDarkMode ? 'text-slate-200' : 'text-slate-700'"
                                    >{{ domain.name }}</span>
                                    <div class="flex flex-shrink-0 items-center gap-2">
                                        <span class="text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                            {{ domain.correct }}/{{ domain.total }}
                                        </span>
                                        <span
                                            class="rp-mono w-11 text-right text-sm font-bold"
                                            :class="domain.accuracy >= 75
                                                ? 'text-emerald-400'
                                                : domain.accuracy >= 55
                                                    ? 'text-amber-400'
                                                    : 'text-rose-400'"
                                        >{{ domain.accuracy }}%</span>
                                    </div>
                                </div>
                                <div
                                    class="relative h-2.5 overflow-hidden rounded-full"
                                    :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                >
                                    <!-- Filled bar -->
                                    <div
                                        class="absolute inset-y-0 left-0 rounded-full"
                                        :class="domain.accuracy >= 75
                                            ? 'bg-emerald-500'
                                            : domain.accuracy >= 55
                                                ? 'bg-amber-500'
                                                : 'bg-rose-500'"
                                        :style="{
                                            width: showBars ? `${domain.accuracy}%` : '0%',
                                            transition: `width 800ms cubic-bezier(0.25, 0.46, 0.45, 0.94) ${i * 55}ms`,
                                        }"
                                    />
                                    <!-- Pass threshold hairline -->
                                    <div
                                        class="absolute inset-y-0 w-px"
                                        :class="isDarkMode ? 'bg-white/25' : 'bg-slate-500/25'"
                                        :style="{ left: `${passingScore}%` }"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ══════════════════════════════════
                         STRENGTHS vs FOCUS AREAS
                    ══════════════════════════════════ -->
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                        <!-- Topic Strengths -->
                        <div
                            class="rp-card rounded-3xl border p-6"
                            :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                        >
                            <h3
                                class="rp-heading mb-4 flex items-center gap-2 text-base font-bold"
                                :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                            >
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-500/15 text-xs font-bold text-emerald-400">↑</span>
                                Your Strengths
                            </h3>
                            <div v-if="!summary.topics.strengths.length" class="py-4 text-center text-sm text-slate-500">
                                Not enough topic data yet
                            </div>
                            <div v-else class="space-y-2.5">
                                <div
                                    v-for="(item, i) in summary.topics.strengths"
                                    :key="item.id"
                                    class="flex items-center gap-3"
                                >
                                    <span
                                        class="rp-mono w-5 flex-shrink-0 text-center text-[11px] font-bold"
                                        :class="isDarkMode ? 'text-slate-600' : 'text-slate-300'"
                                    >{{ i + 1 }}</span>
                                    <span
                                        class="min-w-0 flex-1 truncate text-sm"
                                        :class="isDarkMode ? 'text-slate-300' : 'text-slate-600'"
                                    >{{ item.name }}</span>
                                    <div
                                        class="h-1.5 w-16 flex-shrink-0 overflow-hidden rounded-full"
                                        :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                    >
                                        <div
                                            class="h-full rounded-full bg-emerald-500"
                                            :style="{ width: `${item.accuracy}%` }"
                                        />
                                    </div>
                                    <span class="rp-mono w-10 flex-shrink-0 text-right text-xs font-semibold text-emerald-400">
                                        {{ item.accuracy }}%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Topic Weaknesses -->
                        <div
                            class="rp-card rounded-3xl border p-6"
                            :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                        >
                            <h3
                                class="rp-heading mb-4 flex items-center gap-2 text-base font-bold"
                                :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                            >
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-rose-500/15 text-xs font-bold text-rose-400">↓</span>
                                Focus Areas
                            </h3>
                            <div v-if="!summary.topics.weaknesses.length" class="py-4 text-center text-sm text-slate-500">
                                Not enough topic data yet
                            </div>
                            <div v-else class="space-y-2.5">
                                <div
                                    v-for="(item, i) in summary.topics.weaknesses"
                                    :key="item.id"
                                    class="flex items-center gap-3"
                                >
                                    <span
                                        class="rp-mono w-5 flex-shrink-0 text-center text-[11px] font-bold"
                                        :class="isDarkMode ? 'text-slate-600' : 'text-slate-300'"
                                    >{{ i + 1 }}</span>
                                    <span
                                        class="min-w-0 flex-1 truncate text-sm"
                                        :class="isDarkMode ? 'text-slate-300' : 'text-slate-600'"
                                    >{{ item.name }}</span>
                                    <div
                                        class="h-1.5 w-16 flex-shrink-0 overflow-hidden rounded-full"
                                        :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                    >
                                        <div
                                            class="h-full rounded-full bg-rose-500"
                                            :style="{ width: `${item.accuracy}%` }"
                                        />
                                    </div>
                                    <span class="rp-mono w-10 flex-shrink-0 text-right text-xs font-semibold text-rose-400">
                                        {{ item.accuracy }}%
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ══════════════════════════════════
                         COGNITIVE PROFILE + TIME INTEL
                    ══════════════════════════════════ -->
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                        <!-- Bloom Taxonomy -->
                        <div
                            class="rp-card rounded-3xl border p-6"
                            :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                        >
                            <h3
                                class="rp-heading text-base font-bold"
                                :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                            >Cognitive Profile</h3>
                            <p class="mb-4 mt-0.5 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                Performance by Bloom's Taxonomy level
                            </p>

                            <div v-if="!bloomData.length" class="py-4 text-center text-sm text-slate-500">
                                No Bloom taxonomy data available
                            </div>
                            <div v-else class="space-y-2.5">
                                <div
                                    v-for="(item, i) in bloomData"
                                    :key="item.id"
                                    class="flex items-center gap-3"
                                >
                                    <span
                                        class="w-24 flex-shrink-0 text-[11px]"
                                        :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'"
                                    >{{ item.name }}</span>
                                    <div
                                        class="relative h-2 flex-1 overflow-hidden rounded-full"
                                        :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                    >
                                        <div
                                            class="absolute inset-y-0 left-0 rounded-full"
                                            :class="item.accuracy >= 75
                                                ? 'bg-indigo-500'
                                                : item.accuracy >= 55
                                                    ? 'bg-violet-500'
                                                    : 'bg-purple-800'"
                                            :style="{
                                                width: showBars ? `${item.accuracy}%` : '0%',
                                                transition: `width 700ms cubic-bezier(0.25, 0.46, 0.45, 0.94) ${i * 90 + 200}ms`,
                                            }"
                                        />
                                    </div>
                                    <span
                                        class="rp-mono w-9 flex-shrink-0 text-right text-[11px] font-semibold"
                                        :class="isDarkMode ? 'text-slate-300' : 'text-slate-600'"
                                    >{{ item.accuracy }}%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Time Intelligence -->
                        <div
                            class="rp-card rounded-3xl border p-6"
                            :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                        >
                            <h3
                                class="rp-heading text-base font-bold"
                                :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                            >Time Intelligence</h3>
                            <p class="mb-5 mt-0.5 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                Response speed patterns &amp; confidence signals
                            </p>

                            <div class="space-y-4">
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <span class="text-xs" :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'">
                                            Avg time · correct answers
                                        </span>
                                        <span class="rp-mono text-xs font-bold text-emerald-400">
                                            {{ formatDuration(advancedAnalytics.time_analysis.avg_correct_seconds) }}
                                        </span>
                                    </div>
                                    <div
                                        class="h-2 overflow-hidden rounded-full"
                                        :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                    >
                                        <div
                                            class="h-full rounded-full bg-emerald-500"
                                            :style="{ width: `${correctTimeBarWidth}%` }"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <span class="text-xs" :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'">
                                            Avg time · incorrect answers
                                        </span>
                                        <span class="rp-mono text-xs font-bold text-rose-400">
                                            {{ formatDuration(advancedAnalytics.time_analysis.avg_incorrect_seconds) }}
                                        </span>
                                    </div>
                                    <div
                                        class="h-2 overflow-hidden rounded-full"
                                        :class="isDarkMode ? 'bg-white/[0.06]' : 'bg-slate-100'"
                                    >
                                        <div
                                            class="h-full rounded-full bg-rose-500"
                                            :style="{ width: `${incorrectTimeBarWidth}%` }"
                                        />
                                    </div>
                                </div>

                                <!-- Confidence signal cards -->
                                <div class="mt-1 grid grid-cols-2 gap-3 pt-1">
                                    <div
                                        class="rounded-2xl border p-3.5"
                                        :class="isDarkMode
                                            ? 'border-white/[0.07] bg-white/[0.04]'
                                            : 'border-slate-100 bg-slate-50'"
                                    >
                                        <div class="rp-heading text-2xl font-bold text-amber-400">
                                            {{ advancedAnalytics.confidence_signals.high_confidence_wrong }}
                                        </div>
                                        <div class="mt-0.5 text-[11px] leading-snug" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                            Fast wrong answers
                                            <span class="block opacity-70">answered &lt; 20 s</span>
                                        </div>
                                    </div>
                                    <div
                                        class="rounded-2xl border p-3.5"
                                        :class="isDarkMode
                                            ? 'border-white/[0.07] bg-white/[0.04]'
                                            : 'border-slate-100 bg-slate-50'"
                                    >
                                        <div class="rp-heading text-2xl font-bold text-indigo-400">
                                            {{ advancedAnalytics.confidence_signals.low_confidence_correct }}
                                        </div>
                                        <div class="mt-0.5 text-[11px] leading-snug" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                            Slow correct answers
                                            <span class="block opacity-70">answered &gt; 90 s</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ══════════════════════════════════
                         SCORE TRAJECTORY (multi-attempt)
                    ══════════════════════════════════ -->
                    <div
                        v-if="historicalSummary.hasPrevious"
                        class="rp-card rounded-3xl border p-6"
                        :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                    >
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3
                                    class="rp-heading text-base font-bold"
                                    :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                                >Score Trajectory</h3>
                                <p class="mt-0.5 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                    {{ historicalSummary.attempts }} completed attempts
                                </p>
                            </div>
                            <div class="flex items-center gap-4 text-xs" :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'">
                                <span>Best
                                    <span
                                        class="rp-mono ml-1 font-bold"
                                        :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                                    >{{ historicalSummary.bestScore }}%</span>
                                </span>
                                <span>Avg
                                    <span
                                        class="rp-mono ml-1 font-bold"
                                        :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                                    >{{ historicalSummary.averageScore }}%</span>
                                </span>
                                <span
                                    class="rp-mono font-bold"
                                    :class="historicalSummary.scoreImprovement >= 0 ? 'text-emerald-400' : 'text-rose-400'"
                                >
                                    {{ historicalSummary.scoreImprovement >= 0 ? '+' : '' }}{{ historicalSummary.scoreImprovement }}% trend
                                </span>
                            </div>
                        </div>

                        <!-- Line chart (2+ attempts) -->
                        <div v-if="isMounted && trendData.length >= 2" class="h-44">
                            <VisXYContainer
                                :data="trendData"
                                :margin="{ top: 10, right: 16, bottom: 28, left: 40 }"
                            >
                                <VisArea
                                    :x="trendX"
                                    :y="trendY"
                                    :color="isDarkMode ? 'rgba(34, 211, 238, 0.08)' : 'rgba(99, 102, 241, 0.10)'"
                                    :curve-type="CurveType.MonotoneX"
                                />
                                <VisLine
                                    :x="trendX"
                                    :y="trendY"
                                    :color="isDarkMode ? '#22d3ee' : '#6366f1'"
                                    :curve-type="CurveType.MonotoneX"
                                />
                                <VisAxis
                                    type="x"
                                    :tick-format="(v: number) => `#${v + 1}`"
                                    :grid-line="false"
                                    :tick-line="false"
                                    :tick-text-color="isDarkMode ? '#64748b' : '#94a3b8'"
                                />
                                <VisAxis
                                    type="y"
                                    :tick-format="(v: number) => `${Math.round(v)}%`"
                                    :tick-line="false"
                                    :domain-line="false"
                                    :tick-text-color="isDarkMode ? '#64748b' : '#94a3b8'"
                                />
                            </VisXYContainer>
                        </div>
                        <div v-else-if="trendData.length < 2" class="py-4 text-center text-xs text-slate-500">
                            Complete one more attempt to see trajectory visualization
                        </div>

                        <!-- Attempt chips -->
                        <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                            <div
                                v-for="(attempt, i) in historicalSummary.trend"
                                :key="attempt.id"
                                class="flex-shrink-0 rounded-xl border px-3 py-2 text-center"
                                :class="[
                                    isDarkMode
                                        ? 'border-white/[0.07] bg-white/[0.04]'
                                        : 'border-slate-100 bg-slate-50',
                                    attempt.id === assessment.id
                                        ? (isDarkMode
                                            ? '!border-cyan-500/35 !bg-cyan-500/10'
                                            : '!border-cyan-300 !bg-cyan-50')
                                        : '',
                                ]"
                            >
                                <div
                                    class="rp-mono text-sm font-bold"
                                    :class="attempt.score >= passingScore ? 'text-emerald-400' : 'text-rose-400'"
                                >{{ attempt.score }}%</div>
                                <div class="mt-0.5 text-[10px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                    #{{ i + 1 }}{{ attempt.id === assessment.id ? ' · now' : '' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ══════════════════════════════════
                         STUDY ACTION PLAN
                    ══════════════════════════════════ -->
                    <div
                        v-if="actionPlan.length > 0 || allRecommendations.length > 0"
                        class="rp-card rounded-3xl border p-6"
                        :class="isDarkMode ? 'border-white/[0.08] bg-[#0a101f]' : 'border-slate-200 bg-white'"
                    >
                        <h3
                            class="rp-heading text-base font-bold"
                            :class="isDarkMode ? 'text-white' : 'text-slate-900'"
                        >Study Action Plan</h3>
                        <p class="mb-5 mt-0.5 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                            {{ actionPlan.length > 0
                                ? 'Your weakest objectives, each one click from its practice quiz'
                                : 'Prioritised next steps based on your performance gaps' }}
                        </p>

                        <!-- Objective-level plan with practice-quiz links -->
                        <div v-if="actionPlan.length > 0" class="space-y-5">
                            <div v-for="d in actionPlan" :key="d.id">
                                <div class="mb-2 flex items-baseline justify-between gap-3">
                                    <span
                                        class="text-[11px] font-semibold uppercase tracking-wide"
                                        :class="isDarkMode ? 'text-slate-400' : 'text-slate-500'"
                                    >{{ d.name }}</span>
                                    <span
                                        class="rp-mono shrink-0 text-xs font-bold"
                                        :class="d.accuracy >= 70 ? 'text-emerald-400' : d.accuracy >= 50 ? 'text-amber-400' : 'text-rose-400'"
                                    >{{ d.accuracy }}% · {{ d.correct }}/{{ d.total }}</span>
                                </div>
                                <div class="space-y-2">
                                    <div
                                        v-for="o in d.objectives"
                                        :key="o.id"
                                        class="flex flex-col gap-3 rounded-2xl border p-4 sm:flex-row sm:items-center"
                                        :class="isDarkMode
                                            ? 'border-white/[0.07] bg-white/[0.04]'
                                            : 'border-slate-100 bg-slate-50'"
                                    >
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium" :class="isDarkMode ? 'text-slate-200' : 'text-slate-700'">
                                                <span v-if="o.number" class="rp-mono mr-1 opacity-60">{{ o.number }}</span>{{ o.name }}
                                            </p>
                                            <p class="mt-0.5 text-[11px]" :class="isDarkMode ? 'text-slate-500' : 'text-slate-400'">
                                                {{ o.correct }}/{{ o.total }} correct
                                            </p>
                                            <div v-if="o.missedTopics.length > 0" class="mt-2 flex flex-wrap gap-1.5">
                                                <Link
                                                    v-for="t in o.missedTopics"
                                                    :key="t.slug"
                                                    :href="route('learn.study-notes.slug', [product.slug, t.slug])"
                                                    class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-[10px] font-medium transition-all"
                                                    :class="isDarkMode
                                                        ? 'border-white/10 bg-white/[0.04] text-slate-400 hover:bg-white/[0.1] hover:text-slate-200'
                                                        : 'border-slate-200 bg-white text-slate-500 hover:bg-slate-100 hover:text-slate-700'"
                                                >
                                                    <svg class="h-2.5 w-2.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                                                    </svg>
                                                    {{ t.name }}
                                                </Link>
                                            </div>
                                        </div>
                                        <Link
                                            :href="route('learn.objectives.test.show', [product.slug, o.slug])"
                                            class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold text-white transition-all"
                                            :class="isDarkMode ? 'bg-indigo-600 hover:bg-indigo-500' : 'bg-indigo-600 hover:bg-indigo-700'"
                                        >
                                            Practice quiz
                                            <svg class="h-3.5 w-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                            </svg>
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fallback: text recommendations when no objective mapping exists -->
                        <div v-else class="space-y-2.5">
                            <div
                                v-for="(rec, i) in allRecommendations"
                                :key="i"
                                class="flex items-start gap-3 rounded-2xl border p-4"
                                :class="isDarkMode
                                    ? 'border-white/[0.07] bg-white/[0.04]'
                                    : 'border-slate-100 bg-slate-50'"
                            >
                                <span
                                    class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full text-[10px] font-bold"
                                    :class="i === 0
                                        ? 'bg-rose-500/20 text-rose-400'
                                        : i === 1
                                            ? 'bg-amber-500/20 text-amber-400'
                                            : 'bg-indigo-500/20 text-indigo-400'"
                                >{{ i + 1 }}</span>
                                <p class="text-sm leading-relaxed" :class="isDarkMode ? 'text-slate-300' : 'text-slate-600'">
                                    {{ rec }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ══════════════════════════════════
                         BOTTOM ACTIONS
                    ══════════════════════════════════ -->
                    <div class="flex items-center justify-between pb-2">
                        <Link
                            :href="route('learn.exams.index', product.slug)"
                            class="inline-flex items-center gap-1.5 rounded-xl border px-4 py-2 text-sm font-medium transition-all"
                            :class="isDarkMode
                                ? 'border-white/10 bg-white/[0.04] text-slate-300 hover:bg-white/[0.08]'
                                : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                        >
                            <svg class="h-4 w-4 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                            </svg>
                            Back to exams
                        </Link>
                        <Link
                            v-if="can_review"
                            :href="route('learn.exams.review', [product.slug, assessment.id])"
                            class="inline-flex items-center gap-1.5 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition-all"
                            :class="isDarkMode ? 'bg-indigo-600 hover:bg-indigo-500' : 'bg-indigo-600 hover:bg-indigo-700'"
                        >
                            Review Answers
                            <svg class="h-4 w-4 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </Link>
                    </div>

                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { useTheme } from '@/composables/useTheme';
import { useMounted } from '@vueuse/core';
import { CurveType } from '@unovis/ts';
import { VisArea, VisAxis, VisLine, VisXYContainer } from '@unovis/vue';
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';

// ─── Types ─────────────────────────────────────────────────────────

interface ProductType {
    id: number;
    name: string;
    slug: string;
    route: string | null;
}

interface PerfItem {
    id: number;
    name: string;
    total: number;
    correct: number;
    accuracy: number;
}

interface TrendPoint {
    id: string;
    score: number;
    completed_at: string | null;
}

// ─── Props ─────────────────────────────────────────────────────────

interface ActionPlanObjective {
    id: number;
    number: string | null;
    name: string;
    slug: string;
    accuracy: number;
    correct: number;
    total: number;
    missedTopics: { name: string; slug: string }[];
}

interface ActionPlanDomain {
    id: number;
    name: string;
    accuracy: number;
    correct: number;
    total: number;
    objectives: ActionPlanObjective[];
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] };
    can_review: boolean;
    actionPlan: ActionPlanDomain[];
    passing_percentage: number;
    exam_type_name: string | null;
    assessment: {
        id: string;
        status: string;
        score: number;
        correct_answers: number;
        total_questions: number;
        answered_questions: number;
        duration_seconds: number;
        started_at: string | null;
        completed_at: string | null;
    };
    summary: {
        domains: { performance: PerfItem[] };
        topics: { strengths: PerfItem[]; weaknesses: PerfItem[] };
        objectives: { strengths: PerfItem[]; weaknesses: PerfItem[] };
        blooms: { performance: PerfItem[]; strengths: PerfItem[]; weaknesses: PerfItem[] };
    };
    advancedAnalytics: {
        time_analysis: { avg_correct_seconds: number; avg_incorrect_seconds: number };
        confidence_signals: { high_confidence_wrong: number; low_confidence_correct: number };
    };
    historicalSummary: {
        attempts: number;
        hasPrevious: boolean;
        averageScore: number;
        bestScore: number;
        latestScore: number;
        scoreImprovement: number;
        trend: TrendPoint[];
        overall: {
            domains: { strengths: PerfItem[]; weaknesses: PerfItem[] };
            topics: { strengths: PerfItem[]; weaknesses: PerfItem[] };
            objectives: { strengths: PerfItem[]; weaknesses: PerfItem[] };
            blooms: { strengths: PerfItem[]; weaknesses: PerfItem[] };
        };
        recommendations: string[];
    };
}>();

// ─── Theme ─────────────────────────────────────────────────────────

const { isDark: isDarkMode } = useTheme();
const isMounted = useMounted();

// ─── Constants ─────────────────────────────────────────────────────

const RADIUS = 82;
const CIRCUMFERENCE = 2 * Math.PI * RADIUS;

// ─── Reactive state ────────────────────────────────────────────────

const animatedScore = ref(0);
const showBars = ref(false);

// ─── Computed ──────────────────────────────────────────────────────

const passingScore = computed(() => props.passing_percentage ?? 70);

const isPassing = computed(() => props.assessment.score >= passingScore.value);

const currentArc = computed(() => (animatedScore.value / 100) * CIRCUMFERENCE);

const examTypeName = computed(() => props.exam_type_name);

const sortedDomains = computed(() =>
    [...(props.summary?.domains?.performance ?? [])].sort((a, b) => b.accuracy - a.accuracy),
);

const bloomData = computed(() => props.summary?.blooms?.performance ?? []);

const formattedDate = computed(() => {
    if (!props.assessment.completed_at) return '';
    return new Date(props.assessment.completed_at).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
});

const verdictMessage = computed(() => {
    const gap = props.assessment.score - passingScore.value;
    if (gap >= 10) return 'Strong certification-ready performance';
    if (gap >= 0) return 'Passing — keep reinforcing weak areas';
    if (gap >= -5) return 'Very close — one more focused session';
    if (gap >= -15) return 'More revision needed across key domains';
    return 'Focused study plan required';
});

const heroStats = computed(() => [
    {
        value: `${props.assessment.correct_answers}/${props.assessment.total_questions}`,
        label: 'Correct answers',
        colorClass: isDarkMode.value ? 'text-white' : 'text-slate-900',
    },
    {
        value: formatDuration(props.assessment.duration_seconds),
        label: 'Time taken',
        colorClass: isDarkMode.value ? 'text-white' : 'text-slate-900',
    },
    {
        value: `${passingScore.value}%`,
        label: 'Pass threshold',
        colorClass: isDarkMode.value ? 'text-slate-400' : 'text-slate-500',
    },
]);

const maxTime = computed(() =>
    Math.max(
        props.advancedAnalytics.time_analysis.avg_correct_seconds,
        props.advancedAnalytics.time_analysis.avg_incorrect_seconds,
        1,
    ),
);

const correctTimeBarWidth = computed(() =>
    Math.round((props.advancedAnalytics.time_analysis.avg_correct_seconds / maxTime.value) * 100),
);

const incorrectTimeBarWidth = computed(() =>
    Math.round((props.advancedAnalytics.time_analysis.avg_incorrect_seconds / maxTime.value) * 100),
);

const trendData = computed(() =>
    props.historicalSummary.trend.map((t, i) => ({ x: i, y: t.score, id: t.id })),
);

const trendX = (d: { x: number }) => d.x;
const trendY = (d: { y: number }) => d.y;

const allRecommendations = computed(() => {
    const recs = [...(props.historicalSummary.recommendations ?? [])];
    if (recs.length === 0 && !isPassing.value) {
        sortedDomains.value
            .filter((d) => d.accuracy < 60)
            .slice(0, 3)
            .forEach((d) => {
                recs.push(
                    `Prioritise "${d.name}": ${d.accuracy}% accuracy (${d.correct}/${d.total} correct). Review study notes and retry practice questions in this domain.`,
                );
            });
    }
    return recs.slice(0, 5);
});

// ─── Helpers ───────────────────────────────────────────────────────

function formatDuration(seconds: number): string {
    const s = Math.max(0, Number(seconds || 0));
    const h = Math.floor(s / 3600);
    const m = Math.floor((s % 3600) / 60);
    const sec = s % 60;
    if (h > 0) return `${h}h ${m}m`;
    if (m > 0) return `${m}m ${sec}s`;
    return `${sec}s`;
}

// ─── Lifecycle ─────────────────────────────────────────────────────

onMounted(() => {
    const target = props.assessment.score;
    const steps = 60;
    const intervalMs = 25;
    const increment = target / steps;
    let current = 0;

    const timer = setInterval(() => {
        current = Math.min(current + increment, target);
        animatedScore.value = current;
        if (current >= target) clearInterval(timer);
    }, intervalMs);

    setTimeout(() => {
        showBars.value = true;
    }, 200);
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=JetBrains+Mono:wght@400;500;700&display=swap');

.rp-heading {
    font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
    font-optical-sizing: auto;
    font-weight: 600;
    letter-spacing: -0.015em;
}

.rp-mono {
    font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-variant-numeric: tabular-nums;
}

.rp-kicker {
    font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 11px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3em;
}

.rp-score-number {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: 2.75rem;
    font-weight: 700;
    line-height: 1;
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.04em;
}

.rp-watermark {
    font-family: 'JetBrains Mono', ui-monospace, monospace;
    font-size: clamp(7rem, 16vw, 12rem);
    font-weight: 700;
    letter-spacing: -0.05em;
    color: transparent;
}

.rp-watermark-dark {
    -webkit-text-stroke: 1px rgba(148, 163, 184, 0.14);
}

.rp-watermark-light {
    -webkit-text-stroke: 1px rgba(79, 70, 229, 0.12);
}

.rp-grid-texture {
    background-image:
        linear-gradient(var(--rp-grid-line) 1px, transparent 1px),
        linear-gradient(90deg, var(--rp-grid-line) 1px, transparent 1px);
    background-size: 28px 28px;
}

/* Entrance animation for cards */
.rp-card {
    animation: rp-fade-up 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) both;
}
.rp-card:nth-child(1) { animation-delay: 0ms; }
.rp-card:nth-child(2) { animation-delay: 60ms; }
.rp-card:nth-child(3) { animation-delay: 120ms; }
.rp-card:nth-child(4) { animation-delay: 180ms; }
.rp-card:nth-child(5) { animation-delay: 240ms; }

@keyframes rp-fade-up {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Ensure child grids also fade in */
.grid .rp-card {
    animation-delay: inherit;
}

@media (prefers-reduced-motion: reduce) {
    .rp-card {
        animation: none;
    }
}
</style>
