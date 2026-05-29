<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Vendor;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    /**
     * Display the public product catalog listing.
     */
    public function index(): Response
    {
        $products = Product::with([
            'course:id,name,slug,code,vendor_id',
            'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ])
            ->where('is_active', true)
            ->whereHas('course.vendor', fn ($q) => $q->where('is_active', true))
            ->orderByDesc('created_at')
            ->paginate(12);

        $vendors = Vendor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'logo_url']);

        return Inertia::render('catalog/Index', [
            'products' => $products,
            'vendors' => $vendors,
        ]);
    }

    /**
     * Display a specific product detail page.
     */
    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'course:id,name,slug,code,vendor_id,description',
            'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count',
            'course.vendor:id,name,code,logo_url',
            'course.domains:id,course_id,name,weight_percentage',
            'activePrices',
        ]);

        return Inertia::render('catalog/Show', [
            'product' => $product,
        ]);
    }
}
