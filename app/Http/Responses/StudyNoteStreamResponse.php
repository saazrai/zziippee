<?php

namespace App\Http\Responses;

use App\Services\StudyNoteGenerationService;
use Closure;
use Illuminate\Http\StreamedResponse;
use Throwable;

class StudyNoteStreamResponse
{
    public function __invoke(
        StudyNoteGenerationService $generationService,
        array $validated,
    ): StreamedResponse {
        return new StreamedResponse(function () use ($generationService, $validated) {
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');
            header('X-Accel-Buffering: disabled');

            while (ob_get_level() > 0) { ob_end_flush(); }
            ob_implicit_flush(true);

            try {
                $generationService->streamForGeneration($validated, function (string $event, array $data) {
                    echo "event: {$event}\ndata: " . json_encode($data) . "\n\n";
                    flush();
                });
            } catch (Throwable $e) {
                // streamForGeneration emits 'failed' internally on its own
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'disabled',
        ]);
    }
}
