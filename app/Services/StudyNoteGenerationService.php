<?php

namespace App\Services;

use App\Exceptions\AIGenerationException;
use App\Models\Course;
use App\Services\LoggingService;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Support\AI\AIResponseValidator;
use App\Support\AI\PromptBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class StudyNoteGenerationService
{
    public function __construct(
        protected readonly AIService $aiService,
        protected readonly PromptBuilder $promptBuilder,
        protected readonly AIResponseValidator $validator,
    ) {}

    public function generatePreview(array $input, bool $includePrompt = false): array
    {
        $prompt = ! empty($input['prompt']) && is_string($input['prompt'])
            ? $input['prompt']
            : $this->buildPrompt($input);
        $maxAttempts = $this->resolveMaxAttempts($input['provider'] ?? null);
        $preview = $this->runWithRetry(
            $prompt,
            'generate',
            $input['provider'] ?? null,
            $input['model'] ?? null,
            $maxAttempts
        );

        if ($includePrompt) {
            $preview['_meta'] = [
                'prompt' => $prompt,
                'provider' => $input['provider'] ?? null,
                'model' => $input['model'] ?? null,
            ];
        }

        return $preview;
    }

    public function buildPrompt(array $input): string
    {
        $context = $input;
        $context['course_name'] = $this->resolveCourseName($input);

        return $this->promptBuilder->buildGenerationPrompt($context);
    }

    private function resolveCourseName(array $input): string
    {
        if (! empty($input['course_name']) && is_string($input['course_name'])) {
            return $input['course_name'];
        }

        $courseId = $input['course_id'] ?? null;
        if ($courseId === null || $courseId === '') {
            return 'Unknown Course';
        }

        $name = Course::query()->where('id', $courseId)->value('name');

        return $name ?? (string) $courseId;
    }

    public function persist(array $validated, int $creatorId): StudyNote
    {
        return DB::transaction(function () use ($validated, $creatorId) {
            $studyNotePayload = $validated['study_note'];
            $studyNote = StudyNote::create([
                'study_note_id' => (string) Str::uuid(),
                'topic_id' => $validated['topic_id'],
                'title' => $studyNotePayload['title'],
                'level' => $studyNotePayload['level'],
                'description' => $studyNotePayload['description'] ?? null,
                'tags' => $studyNotePayload['tags'] ?? [],
                'ai_prompt' => $validated['ai_prompt'] ?? null,
                'is_active' => true,
                'creator_id' => $creatorId,
                'slug' => Str::slug($studyNotePayload['title']).'-'.Str::lower(Str::random(8)),
            ]);

            $now = now();
            $hasBloomLevelColumn = Schema::hasColumn('study_note_blocks', 'bloom_level');
            $records = collect($validated['blocks'])->map(function ($block, $index) use ($studyNote, $now) {
                $content = is_array($block['content'] ?? null) ? $block['content'] : [];
                $difficultyLevels = $block['difficulty_levels'] ?? ['beginner'];
                if (! is_array($difficultyLevels)) {
                    $difficultyLevels = ['beginner'];
                }

               return [
                    'study_note_id' => $studyNote->study_note_id,
                    'type' => $block['type'],
                    // Bulk insert bypasses Eloquent casts/mutators, so JSON encode explicitly.
                    'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                    'sort_order' => $index,
                    'is_active' => true,
                    'difficulty_levels' => json_encode(array_values($difficultyLevels), JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })->map(function (array $record) use ($hasBloomLevelColumn) {
                if ($hasBloomLevelColumn) {
                    $record['bloom_level'] = 1;
                }

                return $record;
            })->toArray();

            if (! empty($records)) {
                StudyNoteBlock::insert($records);
             }

            return $studyNote->load(['blocks' => fn ($query) => $query->ordered()]);
        });
      }

    public function streamForGeneration(array $input, callable $emit): void
        {
             $prompt = ! empty($input['prompt']) && is_string($input['prompt'])
                 ? $input['prompt']
                 : $this->buildPrompt($input);
            $maxAttempts = $this->resolveMaxAttempts($input['provider'] ?? null);
             $provider = $input['provider'] ?? null;
            $model = $input['model'] ?? null;

             $meta = ['prompt' => $prompt, 'provider' => $provider, 'model' => $model];
            $lastError = null;

          for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
              try {
                  // Emit attempt metadata so the frontend knows progress
                  if ($attempt > 1) {
                      $emit('retry', ['attempt' => $attempt, 'delay' => 1]);
                       usleep(1_000_000); // brief pause between retries
                   }

                    $emit('attempt', ['attempt' => $attempt, 'max_attempts' => $maxAttempts]);

                    $this->aiService->streamForGeneration(
                        'generate',
                         $prompt,
                         $provider,
                         $model,
                         [
                             'json_mode' => true,
                              'temperature' => config('ai.generation.temperature', 0.7),
                             'max_tokens' => config('ai.generation.max_tokens', 8192),
                         ],
                         function ($event, $data) use ($emit, &$lastError) {
                              if ($event === 'streaming') {
                                    // Forward streaming delta to the frontend
                                  $emit('streaming', $data);
                                } elseif ($event === 'complete') {
                                    // streamToBuffer emitted the full accumulated text
                                 $rawResult = $data['result'] ?? '';
                                  if (empty($rawResult)) {
                                   throw new \InvalidArgumentException('Provider returned empty content.');
                                     }

                                      $emit('validating', ['chars' => strlen($rawResult)]);

                                      try {
                                         $parsed = $this->validator->parse($rawResult);
                                           $this->validator->validate($parsed);

                                          // Emit the parsed study note to the frontend
                                              $result = [
                                                  'study_note' => $parsed['study_note'],
                                                   'blocks' => $parsed['blocks'],
                                               ];
                                           if (! empty($input['prompt'])) {
                                                    $result['_meta'] = $meta;
                                                }

                                            // Final event — frontend receives the parsed result
                                                 $emit('result', $result);
                                          } catch (\InvalidArgumentException $e) {
                                         throw new \InvalidArgumentException(
                                              'AI response did not contain a valid study note payload.',
                                               0,
                                               $e
                                           );
                                       }
                                 } elseif ($event === 'retry') {
                                      // Bubble retry from AIService (primary failed → trying fallback)
                                        $emit('retry', ['attempt' => $data['attempt'], 'provider' => $data['provider'], 'delay' => $data['delay']]);
                                   } else {
                                       // Forward unknown events
                                          $emit($event, $data);
                                  }
                              },
                         );

                     // If we reach here the stream completed with a 'result' event — we're done
                      return;
                   } catch (\Throwable $e) {
                        LoggingService::warning('Study note generation attempt failed', [
                             'attempt' => $attempt,
                             'error' => $e->getMessage(),
                         ]);
                          $lastError = $e;
                    }
                 }

                  // All retries exhausted — emit failure to frontend
                   $emit('failed', [
                       'message' => 'Unable to generate a valid study note payload after ' . $maxAttempts . ' attempts.',
                         'detail' => $lastError?->getMessage() ?? '',
                        'prompt' => $meta['prompt'],
                          'raw_output' => '',
                      ]);

                   throw new AIGenerationException(
                        message: 'Unable to generate a valid study note payload after retries.',
                         prompt: $meta['prompt'],
                         rawOutput: '',
                          detail: $lastError?->getMessage() ?? 'Unknown error',
                           previous: $lastError
                       );
                  }

    private function runWithRetry(
        string $prompt,
        string $task,
        ?string $provider,
        ?string $model,
        int $maxAttempts = 3
    ): array {
        $lastError = null;
        $lastRawOutput = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $output = $this->aiService->run($task, $prompt, $provider, $model, ['json_mode' => true]);
                $lastRawOutput = $output;
                $parsed = $this->validator->parse($output);
                $this->validator->validate($parsed);

                return $parsed;
            } catch (InvalidArgumentException $exception) {
                $lastError = $exception;
            } catch (RuntimeException $exception) {
                throw new AIGenerationException(
                    message: $exception->getMessage(),
                    prompt: $prompt,
                    rawOutput: $lastRawOutput,
                    detail: $exception->getMessage(),
                    previous: $exception
                );
            }
        }

        throw new AIGenerationException(
            message: 'Unable to generate a valid study note payload after retries.',
            prompt: $prompt,
            rawOutput: $lastRawOutput,
            detail: $lastError?->getMessage(),
            previous: $lastError
        );
    }

    private function resolveMaxAttempts(?string $provider): int
    {
        $resolvedProvider = $provider ?: config('ai.tasks.generate.provider');
        $defaultAttempts = (int) config('ai.generation.max_retries', 3);

        if ($resolvedProvider === 'ollama') {
            return max(1, (int) config('ai.generation.ollama_max_retries', 1));
        }

        return max(1, $defaultAttempts);
    }
}
