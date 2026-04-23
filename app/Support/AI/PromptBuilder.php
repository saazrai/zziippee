<?php

namespace App\Support\AI;

class PromptBuilder
{
    public function buildGenerationPrompt(array $context): string
    {
        $example = $this->exampleBlock();
        $rules = $this->contentDesignRules();
        $template = $this->blockTemplate();

        return <<<PROMPT
You are an expert instructional designer and {$context['course_name']} exam trainer.

Generate exam-focused study note blocks for the course below. Follow the template and example exactly. Respond ONLY with valid JSON — no prose, no markdown fences.

---

COURSE CONTEXT

- Course: {$context['course_name']}
- Domain: {$context['domain']}
- Lesson: {$context['lesson']}
- Topic: {$context['topic']}
- Level: {$context['level']}
- Mode: {$context['mode']}

---

{$rules}

---

{$template}

---

EXAMPLE BLOCK

{$example}

---

OUTPUT FORMAT (strict JSON only)

{
  "study_note": {
    "title": "string",
    "level": "{$context['level']}",
    "description": "string",
    "tags": ["string"],
    "estimated_study_minutes": number
  },
  "blocks": [
    {
      "type": "text",
      "difficulty_levels": ["{$context['level']}"],
      "content": {"markdown": "string"}
    }
  ]
}

CONSTRAINTS

- Blocks: between 7 and 9 — no more, no less.
- No repeated concepts across blocks.
- No null fields.
- Estimated time: 2–4 minutes per block.
PROMPT;
    }

    public function buildBlockRegenerationPrompt(array $block, array $context): string
    {
        $content = json_encode($block['content'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $example = $this->exampleBlock();
        $rules = $this->contentDesignRules();
        $template = $this->blockTemplate();

        return <<<PROMPT
You are an expert instructional designer and {$context['course_name']} exam trainer.

Regenerate the study note block below. Follow the template and example exactly. Respond ONLY with valid JSON — no prose, no markdown fences.

---

CONTEXT

- Course: {$context['course_name']}
- Domain: {$context['domain']}
- Topic: {$context['topic']}
- Level: {$context['level']}

---

{$rules}

---

{$template}

---

EXAMPLE BLOCK

{$example}

---

CURRENT BLOCK (use as reference, not constraint — improve where needed)

{$content}

---

Return ONLY this JSON:

{
  "type": "text",
  "difficulty_levels": ["{$context['level']}"],
  "content": {"markdown": "string"}
}
PROMPT;
    }

    private function contentDesignRules(): string
    {
        return <<<'RULES'
CONTENT DESIGN RULES (NON-NEGOTIABLE)

1. One block = one examinable idea. Never mix concepts in a single block.
2. Direct, mentor-style tone. No storytelling, no textbook narration.
3. No forced definitions — define only when the concept itself requires it.
4. Exam logic over theory — prioritize what is tested, not academic depth.
5. Business context always matters — frame security decisions in terms of organizational risk and value.
6. No filler — every sentence must earn its place.
RULES;
    }

    private function blockTemplate(): string
    {
        return <<<'TEMPLATE'
BLOCK TEMPLATE

Every block must contain all required sections, in this order, inside `content.markdown`:

**[Title]**

[Opening — 1–2 sentences stating the core concept, rule, or principle.]

## Key Points
- [Supporting detail — minimum 3, maximum 5 bullets]

## Exam Focus
- What is tested: [what the exam targets for this concept]
- Commonly confused: [terms or concepts students conflate and why they differ]
- Distractor rule: [how to eliminate wrong answers in MCQs for this concept]

OPTIONAL SECTIONS — include only when they add exam value, not for completeness:

## Must Know
> [Exact wording to memorize — official definitions, canons, or rules]

## Formula
[Plain text or fenced code block]

## Mnemonic
> [Memory aid or acronym expansion]

## Comparison
| Attribute | Concept A | Concept B |
|-----------|-----------|-----------|
| [row]     | [value]   | [value]   |

## Process
1. [Step]
2. [Step]

## Table
| Header | Header |
|--------|--------|

## Example
*[Brief real-world scenario illustrating the concept.]*

## Cross-Reference
→ Related: [Topic Name]

## Caution
⚠️ [Critical warning or absolute rule.]

## Exam Tip
- [Common trap or elimination strategy.]
TEMPLATE;
    }

    private function exampleBlock(): string
    {
        $markdown = implode("\n", [
            '**Due Care vs Due Diligence**',
            '',
            'Due care and due diligence are complementary legal standards that define an organization\'s obligation to protect its assets; courts use both to determine negligence after a breach.',
            '',
            '## Key Points',
            '- **Due Care** = doing the right thing — implementing safeguards and acting responsibly',
            '- **Due Diligence** = verifying the right things are working — ongoing monitoring and investigation',
            '- Failure to exercise either can establish legal liability if a breach occurs',
            '- Outsourcing a function does not transfer due care or due diligence obligations',
            '- Senior management retains accountability for both, regardless of delegation',
            '',
            '## Exam Focus',
            '- What is tested: which standard applies when an organization fails to act vs. fails to verify',
            '- Commonly confused: students conflate the two because both relate to responsibility — due care is the *action*, due diligence is the *verification* of that action',
            '- Distractor rule: if a control was implemented but never reviewed → eliminate "due care failure"; if no control was implemented at all → eliminate "due diligence failure"',
            '',
            '## Comparison',
            '',
            '| Attribute | Due Care | Due Diligence |',
            '|-----------|----------|---------------|',
            '| Core action | Implementing safeguards | Verifying safeguards work |',
            '| Timing | Point-in-time decision | Ongoing review |',
            '| Example | Installing a firewall | Testing firewall rules quarterly |',
            '| Liability trigger | Failing to act | Failing to verify |',
            '',
            '## Exam Tip',
            '- Watch for scenarios where a control was installed but never tested — the trap answer calls it a due care failure; the correct answer is due diligence failure.',
        ]);

        return json_encode([
            'type' => 'text',
            'difficulty_levels' => ['advanced'],
            'content' => ['markdown' => $markdown],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
