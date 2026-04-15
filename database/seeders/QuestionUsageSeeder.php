<?php

namespace Database\Seeders;

use App\Models\QuestionUsage;
use Illuminate\Database\Seeder;

class QuestionUsageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['free', 'knowledge', 'exam'] as $usageName) {
            QuestionUsage::query()->firstOrCreate(['name' => $usageName]);
        }
    }
}
