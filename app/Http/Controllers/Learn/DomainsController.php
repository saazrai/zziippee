<?php

namespace App\Http\Controllers\Learn;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class DomainsController extends Controller
{
    /**
     * Display domains for a product
     */
    public function index(Product $product): Response
    {
        $course = $product->course()->firstOrFail();
        $domains = Domain::where('course_id', $course->id)
            ->with(['lessons' => fn ($q) => $q->orderBy('number')])
            ->orderBy('number')
            ->orderBy('name')
            ->get()
            ->map(function ($domain) {
                return [
                    'id' => $domain->id,
                    'number' => $domain->number,
                    'name' => $domain->name,
                    'slug' => $domain->slug,
                    'description' => $domain->description ?? null,
                    'questions_count' => 0,
                    'lessons' => $domain->lessons->map(function ($l) {
                        return [
                            'id' => $l->id,
                            'number' => $l->number,
                            'name' => $l->name,
                            'slug' => $l->slug,
                        ];
                    })->values()->all(),
                ];
            })->values()->all();

        return Inertia::render('learn/Domains/Index', [
            'product' => ['id' => $product->id, 'name' => $product->name, 'slug' => $product->slug],
            'course' => ['id' => $course->id, 'name' => $course->name, 'code' => $course->code],
            'domains' => $domains,
            'latestAssessments' => [],
        ]);
    }
}
