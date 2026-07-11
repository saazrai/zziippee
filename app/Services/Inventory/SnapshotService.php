<?php

namespace App\Services\Inventory;

use App\Models\InventoryCourse;
use App\Models\Worksheet;
use Illuminate\Support\Facades\Storage;

class SnapshotService
{
    /**
     * Export course inventory snapshot to a JSON file.
     *
     * Writes vendor name, course name, worksheet summary (title/type/ontology_kind/row_count),
     * and statistics for each question worksheet to storage/runtime/{CODE}.json.
     *
     * This is a disposable export artifact — not tracked in the DB, never read back by the app.
     *
     * @return string The path of the written file (relative to storage/app).
     */
    public function export(InventoryCourse $course): string
    {
        $vendor = $course->vendor;

        $worksheets = Worksheet::where('inventory_course_id', $course->id)
            ->with('statistic')
            ->get();

        $snapshot = [
            'exported_at' => now()->toIso8601String(),
            'vendor' => [
                'name' => $vendor?->name,
                'code' => $vendor?->code,
            ],
            'course' => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'spreadsheet_id' => $course->spreadsheet_id,
                'status' => $course->status->value,
            ],
            'worksheets' => $worksheets->map(function (Worksheet $worksheet) {
                $data = [
                    'title' => $worksheet->title,
                    'gid' => $worksheet->gid,
                    'type' => $worksheet->type->value,
                    'ontology_kind' => $worksheet->ontology_kind?->value,
                    'row_count' => $worksheet->row_count,
                ];

                if ($worksheet->statistic) {
                    $data['statistics'] = [
                        'rows' => $worksheet->statistic->rows,
                        'mapped' => $worksheet->statistic->mapped,
                        'ready' => $worksheet->statistic->ready,
                        'importable' => $worksheet->statistic->importable,
                        'needs_mapping' => $worksheet->statistic->needs_mapping,
                        'needs_validation' => $worksheet->statistic->needs_validation,
                        'needs_regeneration' => $worksheet->statistic->needs_regeneration,
                        'progress' => (float) $worksheet->statistic->progress,
                    ];
                }

                return $data;
            })->toArray(),
        ];

        $filename = $course->code.'.json';
        $path = 'runtime/'.$filename;

        Storage::put($path, json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $path;
    }
}
