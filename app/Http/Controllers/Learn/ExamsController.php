<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class ExamsController extends Controller
{
    /**
     * Display exams for a product
     */
    public function index(Product $product): Response
    {
        $course = $product->course()->firstOrFail();

        return Inertia::render('Learn/Exams/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'examSettings' => ['canTakeExam' => true, 'cooldownEndsAt' => null],
            'userExams' => [],
        ]);
    }
}
