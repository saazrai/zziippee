<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    /**
     * Display the unified product catalog listing (public + members).
     *
     * When a user is signed in, each product carries its enrollment status so
     * the card can offer "Start Learning" instead of "View & Enroll".
     */
    public function index(Request $request): Response
    {
        $selectedVendorId = $request->integer('vendor') ?: null;

        $products = Product::with([
            'course:id,name,slug,code,vendor_id',
            'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ])
            ->where('is_active', true)
            ->whereHas('course.vendor', function ($q) use ($selectedVendorId) {
                $q->where('is_active', true);

                if ($selectedVendorId !== null) {
                    $q->where('id', $selectedVendorId);
                }
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        if ($user = auth()->user()) {
            $enrollments = Enrollment::where('user_id', $user->id)
                ->whereIn('product_id', $products->pluck('id'))
                ->whereIn('status', ['active', 'completed'])
                ->get(['id', 'product_id', 'status', 'purchased_at'])
                ->keyBy('product_id');

            $products->each(function ($product) use ($enrollments) {
                $product->setRelation('user_enrollment', $enrollments->get($product->id));
            });
        }

        $vendors = Vendor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'logo_url']);

        return Inertia::render('catalog/Index', [
            'products' => $products,
            'vendors' => $vendors,
            'selectedVendorId' => $selectedVendorId,
        ]);
    }

    /**
     * Display a specific product detail page (transactional: pricing, checkout,
     * and enrollment state for the signed-in user).
     */
    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'course:id,name,slug,code,vendor_id,description',
            'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ]);

        $enrollment = null;
        if ($user = auth()->user()) {
            $enrollment = Enrollment::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->whereIn('status', ['active', 'completed'])
                ->first(['id', 'status', 'purchased_at']);
        }

        return Inertia::render('products/Show', [
            'product' => $product,
            'userEnrollment' => $enrollment,
        ]);
    }
}
