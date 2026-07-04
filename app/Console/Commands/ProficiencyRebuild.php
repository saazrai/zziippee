<?php

namespace App\Console\Commands;

use App\Models\Enrollment;
use App\Models\Product;
use App\Services\LearnerProficiencyService;
use Illuminate\Console\Command;

class ProficiencyRebuild extends Command
{
    protected $signature = 'proficiency:rebuild
                            {--user= : Rebuild for a specific user ID}
                            {--product= : Rebuild for a specific product ID}';

    protected $description = 'Rebuild learner proficiency from completed adaptive assessments';

    public function handle(LearnerProficiencyService $service): int
    {
        $userId = $this->option('user') ? (int) $this->option('user') : null;
        $productId = $this->option('product') ? (int) $this->option('product') : null;

        $query = Enrollment::query()->where('status', 'active');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($productId) {
            $product = Product::find($productId, ['id', 'course_id']);
            if (! $product) {
                $this->error("Product {$productId} not found.");

                return self::FAILURE;
            }
            $query->where('course_id', $product->course_id);
        }

        $pairs = $query->get(['user_id', 'course_id'])->flatMap(function ($enrollment) use ($productId) {
            if ($productId) {
                return [['user_id' => $enrollment->user_id, 'product_id' => $productId]];
            }

            return Product::where('course_id', $enrollment->course_id)
                ->pluck('id')
                ->map(fn ($pid) => ['user_id' => $enrollment->user_id, 'product_id' => $pid])
                ->all();
        });

        if ($pairs->isEmpty()) {
            $this->info('No enrollments found matching the given filters.');

            return self::SUCCESS;
        }

        $this->info("Rebuilding proficiency for {$pairs->count()} user/product pair(s)...");

        $this->withProgressBar($pairs, function (array $pair) use ($service) {
            $service->rebuildForUser($pair['user_id'], $pair['product_id']);
        });

        $this->newLine();
        $this->info('Done.');

        return self::SUCCESS;
    }
}
