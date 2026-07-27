<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// This migration exists only to bring already-provisioned environments (UAT, production)
// in sync with the exam_settings table schema defined in
// 2026_04_06_000003_create_exam_settings_table.php, which is the single source of truth
// per CLAUDE.md's migration rules. Dev environments get these columns via `migrate:fresh`
// against the original file; this migration is a no-op there (Schema::hasColumn guards).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('exam_settings', 'randomize_questions')) {
                $table->boolean('randomize_questions')->default(true)->after('cooldown_minutes');
            }
            if (! Schema::hasColumn('exam_settings', 'randomize_answers')) {
                $table->boolean('randomize_answers')->default(true)->after('randomize_questions');
            }
            if (! Schema::hasColumn('exam_settings', 'show_results')) {
                $table->boolean('show_results')->default(true)->after('randomize_answers');
            }
            if (! Schema::hasColumn('exam_settings', 'show_correct_answers')) {
                $table->boolean('show_correct_answers')->default(false)->after('show_results');
            }
            if (! Schema::hasColumn('exam_settings', 'allow_review')) {
                $table->boolean('allow_review')->default(true)->after('show_correct_answers');
            }
            if (! Schema::hasColumn('exam_settings', 'available_from')) {
                $table->timestamp('available_from')->nullable()->after('allow_review');
            }
            if (! Schema::hasColumn('exam_settings', 'available_until')) {
                $table->timestamp('available_until')->nullable()->after('available_from');
            }
        });
    }

    public function down(): void
    {
        Schema::table('exam_settings', function (Blueprint $table) {
            $table->dropColumn([
                'randomize_questions',
                'randomize_answers',
                'show_results',
                'show_correct_answers',
                'allow_review',
                'available_from',
                'available_until',
            ]);
        });
    }
};
