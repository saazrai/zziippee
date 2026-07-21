# Practice Quiz Inactivity Auto-Pause — Design Spec

**Date:** 2026-07-22
**Status:** Approved
**Owner:** Saaz Rai
**Related:** `resources/js/pages/learn/exams/Exam.vue`, `resources/js/pages/learn/lessons/Quiz.vue`, `resources/js/pages/learn/objectives/Quiz.vue`, `resources/js/components/QuizTimer.vue`

---

## 1. Purpose

Practice Quiz (`objectives/Quiz.vue`) has no inactivity-based auto-pause, unlike Exam Simulation, which pauses after 5 minutes of inactivity on the current question. Add the same behavior to Practice Quiz, and extract it into a shared composable rather than writing a third copy-pasted implementation — Exam.vue and Lesson Quiz.vue already each have their own near-duplicate version, and the duplication is exactly how Lesson Quiz's copy ended up with a stray `30` second "for testing" threshold that was never corrected.

## 2. Scope

### In scope

- New composable `resources/js/composables/useInactivityAutoPause.ts`.
- Wire it into `objectives/Quiz.vue` only.
- Fix the "Continue" button so it actually continues (see Decision D1) — in the new code only.

### Out of scope

- Touching `Exam.vue` or `Lesson Quiz.vue`'s existing implementations. They keep their current (differing) behavior. A follow-up could migrate them onto the same composable, but that's a separate, opt-in cleanup, not bundled here.
- Any backend/route changes — this reuses Practice Quiz's existing pause endpoint (`learn.objectives.test.pause`) and `confirmPause()` method as-is.

## 3. Decisions (from brainstorming)

| # | Decision | Choice |
|---|----------|--------|
| D1 | "Continue" button behavior | Fix it for the new code: "Continue" resumes the timer and lets the quiz keep going; "Pause Quiz Now" pauses. (Exam.vue's current code is `if (result.isConfirmed \|\| !result.isConfirmed)` — a tautology that always pauses regardless of which button is clicked. Not replicated here.) |
| D2 | Duplicate vs. shared composable | Shared composable (`useInactivityAutoPause.ts`), consumed by Practice Quiz now. Framework-agnostic where possible; only the dialog call (`showConfirm`) ties it to this app's dialog service. |
| D3 | Re-trigger prevention after "Continue" | Double the threshold each time "Continue" is chosen (same trick Lesson Quiz's *working* `showAutoPauseWarning()` already uses), so the warning doesn't fire again on the very next tick. Reset to the base threshold when the user moves to a new question. |
| D4 | Vue API style | Options API component, Composition API composable — matches this exact file's existing pattern for `useTheme` (called inside a plain `setup()` hook, not `<script setup>`). No rewrite of the component's API style. |

## 4. Component Design

`useInactivityAutoPause(options)`:

```ts
interface InactivityAutoPauseOptions {
    thresholdSeconds?: number; // default 300
    dialogCopy: { title: string; message: string; pauseLabel: string; continueLabel: string };
    onWarn?: () => void; // called once, right when the threshold is first hit
    onContinue?: () => void; // called when the user picks "continue"
    onPause: () => void | Promise<void>; // called when the user picks "pause"
}
```

Returns `{ handleQuestionTick(questionSeconds: number), resetForNewQuestion() }`.

Internal state: `warningShown` (ref, prevents re-entering the dialog while one tick's check is still resolving) and `currentThreshold` (ref, starts at `thresholdSeconds`, doubles on "continue", resets on `resetForNewQuestion()`).

`handleQuestionTick` is the `@question-tick` listener target — `QuizTimer.vue` already emits `(questionTimer, totalTimer)` unconditionally on every tick, so no changes needed there.

## 5. Integration into `objectives/Quiz.vue`

- Add `@question-tick="handleQuestionTick"` to the existing `<Timer ref="timer">`.
- Extend the existing `setup()` (currently only wires `useTheme`) to also call `useInactivityAutoPause` with:
  - `onWarn`: `this.$refs.timer?.pause()`
  - `onContinue`: `this.$refs.timer?.resume()`
  - `onPause`: `this.confirmPause()` (existing method — posts `elapsed_seconds`, navigates to the objective overview)
  - `dialogCopy`: title `"Paused due to Inactivity"`, message `"You were inactive for too long. The quiz will be paused."`, matching Exam.vue's copy.
  - Return `handleQuestionTick` from `setup()` so the template listener can call it directly.
- Call `resetForNewQuestion()` alongside each of the 4 existing `this.$refs.timer?.resetQuestionTimer()` call sites, so every new question gets a fresh 5-minute allowance regardless of what happened on the previous question.

## 6. Error Handling

No new failure modes: `onPause` delegates to the existing `confirmPause()`, which already swallows request errors and navigates away regardless (existing behavior, unchanged). If `showConfirm` itself rejects/throws (not expected in normal use), the tick handler's `warningShown` flag would stay `true`, permanently suppressing further warnings for that question — acceptable given this mirrors existing risk already present in Exam.vue/Lesson Quiz.vue's dialog calls, and quizzes are typically finished well within a single sitting.

## 7. Testing

- Vitest unit test for `useInactivityAutoPause` in isolation (no component mounting — it only takes plain callbacks): fires `onWarn` at the threshold and not before; "continue" calls `onContinue`, clears `warningShown`, and does not re-fire on the immediately following tick; "pause" calls `onPause` exactly once; `resetForNewQuestion()` clears both the flag and any doubled threshold.
- No new backend/Pest test — no server-side behavior changes.
- Manual verification: run Practice Quiz locally, let a question sit past 5 minutes, confirm the dialog appears, "Continue" resumes and the quiz keeps going, "Pause Quiz Now" pauses and returns to the objective overview.

## 8. Phasing

Single phase — small enough to land in one PR.
