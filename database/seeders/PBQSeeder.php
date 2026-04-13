<?php

namespace Database\Seeders;

use App\Models\PBQ;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * PBQSeeder
 *
 * Reads every public/data/pbq*.json file and upserts it into the pbqs table.
 * Idempotent — safe to run multiple times (uses slug as the upsert key).
 */
class PBQSeeder extends Seeder
{
    public function run(): void
    {
        $dataDir = public_path('data');

        // Collect both lowercase (pbqa.json) and uppercase (PBQ1.json) naming conventions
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
        $updated = 0;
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

            $slug = $data['id'];

            $existing = PBQ::where('slug', $slug)->first();

            $payload = [
                'slug' => $slug,
                'title' => $data['title'] ?? $slug,
                'description' => $data['description'] ?? null,
                'instructions' => $data['instructions'] ?? '',
                'background_image' => $data['background_image'] ?? '',
                'background_containers' => $data['background_containers'] ?? [],
                'scenario' => $data['scenario'] ?? null,
                'options' => $data['options'] ?? null,
                'zoomable_images' => $data['zoomable_images'] ?? null,
                'constraints' => $data['constraints'] ?? [],
                'components' => $data['components'] ?? [],
                'drag_items' => $data['drag_items'] ?? null,
                'scoring' => $data['scoring'] ?? ['method' => 'component_based', 'per_component_correct' => 1],
                'metadata' => $data['metadata'] ?? null,
                'status' => 'active',
                'is_published' => true,
                'published_at' => now(),
            ];

            if ($existing) {
                $existing->update($payload);
                $updated++;
                $this->command->line("   <comment>Updated</comment>   {$slug}");
            } else {
                PBQ::create($payload);
                $inserted++;
                $this->command->line("   <info>Inserted</info> {$slug}");
            }
        }

        $this->command->newLine();
        $this->command->info("PBQ seeding complete — {$inserted} inserted, {$updated} updated, {$skipped} skipped.");
    }
}
