<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Product;
use App\Models\Vendor;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Paginated storefront listing of active certification products.
     */
    public function index(): Response
    {
        return Inertia::render('certifications/Index', $this->buildListingPayload());
    }

    /**
     * Public product detail page (slug in URL).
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

    /**
     * @return array<string, mixed>
     */
    private function buildListingPayload(): array
    {
        $products = Product::with([
            'course:id,name,slug,code,vendor_id',
            'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ])
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->paginate(12);

        // Add enrollment status for each product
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

        return [
            'products' => $products,
            'vendors' => $vendors,
        ];
    }
}
