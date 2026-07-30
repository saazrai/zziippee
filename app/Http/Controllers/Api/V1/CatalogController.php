<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CatalogController extends Controller
{
    /**
     * List active products (unified storefront), mirroring the web
     * CatalogController@index query, with per-product access flags for the
     * signed-in user computed the same way EnsureUserEnrolled/
     * User::hasAccessToProduct() does (paid OrderItem, not Enrollment
     * status) so catalog access flags never disagree with the enrollment gate.
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::with([
            'course:id,name,slug,code,vendor_id',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ])
            ->where('is_active', true)
            ->whereHas('course.vendor', function ($q) {
                $q->where('is_active', true);
            })
            ->orderByDesc('created_at')
            ->paginate((int) $request->integer('per_page', 50));

        $accessibleIds = $this->accessibleProductIds($request, collect($products->items())->pluck('id'));

        $products->getCollection()->transform(
            fn (Product $product) => $this->formatProduct($product, $accessibleIds->contains($product->id))
        );

        return ApiResponse::paginated($products, 'Catalog retrieved.');
    }

    /**
     * Product detail (transactional: pricing + access state for the
     * signed-in user). Route-model-bound on slug (Product::getRouteKeyName()).
     */
    public function show(Request $request, Product $product): JsonResponse
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'course:id,name,slug,code,vendor_id,description',
            'course.vendor:id,name,code,logo_url',
            'activePrices',
        ]);

        $hasAccess = $this->accessibleProductIds($request, collect([$product->id]))->isNotEmpty();

        $data = $this->formatProduct($product, $hasAccess);
        $data['description'] = $product->description;
        // Study modes available once enrolled (Practice, Exam, Flashcards, ...) —
        // same admin-managed list + ordering as CurriculumQueryService::getProductTypes(),
        // shown here pre-enrollment so the catalog card can advertise what's included.
        $data['product_types'] = $product->productTypes()
            ->where('is_active', true)
            ->get(['product_types.id', 'product_types.name', 'product_types.slug'])
            ->values();

        return ApiResponse::success($data, 'Product retrieved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formatProduct(Product $product, bool $hasAccess): array
    {
        $lowestPrice = $product->lowestPrice('USD');

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'short_description' => $product->short_description,
            'status' => $product->status,
            'vendor' => $product->course?->vendor ? [
                'name' => $product->course->vendor->name,
                'code' => $product->course->vendor->code,
                'logo_url' => $product->course->vendor->logo_url,
            ] : null,
            'prices' => $product->activePrices->map(fn ($price) => [
                'id' => $price->id,
                'currency_code' => $price->currency_code,
                'plan' => $price->plan,
                'duration' => $price->duration,
                'price' => $price->price,
                'discount_percent' => $price->discount_percent,
                'final_price' => $price->final_price,
            ])->values(),
            'lowest_price' => $lowestPrice ? [
                'id' => $lowestPrice->id,
                'currency_code' => $lowestPrice->currency_code,
                'final_price' => $lowestPrice->final_price,
            ] : null,
            'is_free' => $lowestPrice !== null && (float) $lowestPrice->final_price === 0.0,
            'has_access' => $hasAccess,
        ];
    }

    /**
     * Batch "does the signed-in user have paid access to these products" —
     * same OrderItem+paid-Order semantics as User::hasAccessToProduct(), so
     * the catalog's access flag agrees with the EnsureEnrolledApi gate.
     *
     * @param  Collection<int, int>  $productIds
     * @return Collection<int, int>
     */
    private function accessibleProductIds(Request $request, Collection $productIds): Collection
    {
        $user = $request->user();

        if (! $user || $productIds->isEmpty()) {
            return collect();
        }

        return OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', Order::STATUS_PAID);
            })
            ->pluck('product_id')
            ->unique();
    }
}
