<?php

namespace Database\Seeders;

use App\Models\PBQ;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * PBQSeeder
 *
 * Reads every public/data/pbq*.json file and inserts it into the pbqs table.
 * Run after migrate:fresh which clears the table.
 */
class PBQSeeder extends Seeder
{
    public function run(): void
    {
        $dataDir = public_path('data');

        $files = array_unique(array_merge(
            File::glob("{$dataDir}/pbq*.json"),
            File::glob("{$dataDir}/PBQ*.json"),
            File::glob("{$dataDir}/CYSA*.json"),
        ));

        if (empty($files)) {
            $this->command->warn('No PBQ/CYSA JSON files found in public/data/');

            return;
        }

        $inserted = 0;
        $skipped = 0;

        sort($files);
        foreach ($files as $file) {
            $json = File::get($file);
            $data = json_decode($json, true);

            if (! $data || ! isset($data['id'])) {
                $this->command->warn("Skipping {$file} — invalid JSON or missing 'id'");
                $skipped++;

                continue;
            }

            // Merge legacy drag_items[] into components[] as type:'drag_item' entries
            $components = $data['components'] ?? [];
            $maxPlacements = $data['metadata']['drag_item_max_placements'] ?? [];
            foreach ($data['drag_items'] ?? [] as $item) {
                if (collect($components)->firstWhere('id', $item['id'])) {
                    continue;
                }
                $components[] = array_filter([
                    'id' => $item['id'],
                    'type' => 'drag_item',
                    'label' => $item['label'] ?? '',
                    'chip_display' => $item['chip_display'] ?? null,
                    'color' => $item['color'] ?? null,
                    'reusable' => isset($maxPlacements[$item['id']]) && $maxPlacements[$item['id']] > 1,
                    'description' => '',
                    'position' => $item['position'] ?? null,
                    'size' => $item['size'] ?? ['width' => 120, 'height' => 36],
                    'slots' => 1,
                    'correct_answers' => [],
                    'scorable' => false,
                ], fn ($v) => $v !== null);
            }

            // Migrate legacy top-level options into metadata.option_groups.default
            $metadata = $data['metadata'] ?? [];
            if (! empty($data['options'])) {
                $metadata['option_groups'] = array_merge(
                    $metadata['option_groups'] ?? [],
                    ['default' => $data['options']]
                );
            }

            PBQ::create([
                'title' => $data['title'] ?? $data['id'],
                'instructions' => $data['instructions'] ?? '',
                'background_image' => $data['background_image'] ?? '',
                'scenario' => is_array($data['scenario'] ?? null)
                    ? ($data['scenario']['text'] ?? null)
                    : ($data['scenario'] ?? null),
                'modals' => $data['modals'] ?? $data['zoomable_images'] ?? null,
                'components' => $components,
                'scoring' => $data['scoring'] ?? ['method' => 'component_based', 'per_component_correct' => 1],
                'metadata' => $metadata ?: null,
                'status' => 'active',
            ]);

            $inserted++;
            $this->command->line("   <info>Inserted</info> {$data['id']}");
        }

        $this->command->newLine();
        $this->command->info("PBQ seeding complete — {$inserted} inserted, {$skipped} skipped.");
    }
}
