<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class ResourcesController extends Controller
{
    /**
     * Display resources for a product
     */
    public function index(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $domainIds = Domain::where('course_id', $course->id)->pluck('id');

        $totalVideos = Schema::hasTable('videos') ? DB::table('videos')->where('course_id', $course->id)->count() : 0;
        $totalFlashcards = Schema::hasTable('flashcards') ? DB::table('flashcards')->where('course_id', $course->id)->count() : 0;

        return Inertia::render('Learn/Resources/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'stats' => ['videos' => $totalVideos, 'documents' => 0, 'flashcards' => $totalFlashcards],
        ]);
    }
}
