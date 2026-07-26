<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\CourseScan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScanController extends Controller
{
    public function status(Request $request, CourseScan $scan): JsonResponse
    {
        return response()->json($this->formatPayload($scan));
    }

    public function stream(Request $request, CourseScan $scan): StreamedResponse
    {
        return response()->stream(function () use ($scan): void {
            if (function_exists('set_time_limit')) {
                @set_time_limit(0);
            }
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', '0');
            ignore_user_abort(true);
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            ob_implicit_flush(true);

            for ($i = 0; $i < 300; $i++) {
                if (connection_aborted()) {
                    break;
                }

                $currentScan = CourseScan::find($scan->id);

                if (! $currentScan) {
                    break;
                }

                echo "event: progress\n";
                echo 'data: '.json_encode($this->formatPayload($currentScan))."\n\n";

                if (in_array($currentScan->status->value, ['completed', 'failed'], true)) {
                    break;
                }

                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=utf-8',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPayload(CourseScan $scan): array
    {
        return [
            'scanId' => $scan->id,
            'level' => $scan->level->value,
            'status' => $scan->status->value,
            'stage' => $scan->stage,
            'message' => $scan->message,
            'progress' => (int) $scan->progress,
            'stats' => $scan->stats,
            'error' => $scan->error,
            'started_at' => $scan->started_at,
            'finished_at' => $scan->finished_at,
        ];
    }
}
