<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Product::with(['course:id,name,code,vendor_id', 'course.vendor:id,name,code', 'activePrices'])
            ->withCount('enrollments');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('course', fn ($c) => $c->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Attach sales count and revenue per product
        $productIds = $products->pluck('id')->all();
        $salesData = OrderItem::whereIn('product_id', $productIds)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_PAID)
            ->select('order_items.product_id', DB::raw('COUNT(*) as sales_count'), DB::raw('SUM(order_items.subtotal) as revenue'))
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $products->getCollection()->transform(function ($product) use ($salesData) {
            $data = $salesData->get($product->id);
            $product->setAttribute('sales_count', $data ? (int) $data->sales_count : 0);
            $product->setAttribute('revenue', $data ? number_format((float) $data->revenue, 2) : '0.00');

            return $product;
        });

        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'revenue' => number_format((float) OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.status', Order::STATUS_PAID)
                ->whereNotNull('order_items.product_id')
                ->sum('order_items.subtotal'), 2),
        ];

        return Inertia::render('admin/products/Index', [
            'products' => $products,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/products/Create', [
            'courses' => Course::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'vendor_id']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'prices' => 'nullable|array',
            'prices.*.currency_code' => 'required|string|size:3',
            'prices.*.plan' => 'required|string|max:50',
            'prices.*.duration' => 'nullable|integer|min:1',
            'prices.*.price' => 'required|numeric|min:0',
            'prices.*.discount_percent' => 'integer|min:0|max:100',
        ]);

        // Validate that no duplicate plans (plan + duration + currency_code) exist
        if (! empty($validated['prices'])) {
            $planDurationCurrency = [];
            foreach ($validated['prices'] as $priceData) {
                $key = $priceData['currency_code'].':'.$priceData['plan'].':'.($priceData['duration'] ?? 'null');
                if (isset($planDurationCurrency[$key])) {
                    throw ValidationException::withMessages(['prices' => "Duplicate {$priceData['plan']} plan with {$priceData['duration']} months duration for currency {$priceData['currency_code']}."]);
                }
                $planDurationCurrency[$key] = true;
            }
        }

        $product = Product::create([
            'course_id' => $validated['course_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        foreach ($validated['prices'] ?? [] as $priceData) {
            ProductPrice::create([
                'product_id' => $product->id,
                'currency_code' => strtoupper($priceData['currency_code']),
                'plan' => $priceData['plan'],
                'duration' => $priceData['duration'] ?? null,
                'price' => $priceData['price'],
                'discount_percent' => $priceData['discount_percent'] ?? 0,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): Response
    {
        $product->load(['course.vendor', 'prices', 'enrollments' => fn ($q) => $q->with('user:id,name,email')->latest()->limit(20)]);

        $salesData = OrderItem::where('product_id', $product->id)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_PAID)
            ->selectRaw('COUNT(*) as total_sales, SUM(order_items.subtotal) as total_revenue')
            ->first();

        $monthlySales = OrderItem::where('order_items.product_id', $product->id)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_PAID)
            ->where('orders.created_at', '>=', now()->subMonths(6))
            ->selectRaw("TO_CHAR(orders.created_at, 'Mon YYYY') as month, COUNT(*) as sales, SUM(order_items.subtotal) as revenue")
            ->groupByRaw("TO_CHAR(orders.created_at, 'Mon YYYY'), DATE_TRUNC('month', orders.created_at)")
            ->orderByRaw("DATE_TRUNC('month', orders.created_at) DESC")
            ->get();

        return Inertia::render('admin/products/Show', [
            'product' => $product,
            'salesData' => [
                'total_sales' => $salesData ? (int) $salesData->total_sales : 0,
                'total_revenue' => $salesData ? number_format((float) $salesData->total_revenue, 2) : '0.00',
                'monthly' => $monthlySales,
            ],
        ]);
    }

    public function edit(Product $product): Response
    {
        $product->load('prices', 'productTypes');

        return Inertia::render('admin/products/Edit', [
            'product' => $product,
            'courses' => Course::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'productTypes' => ProductType::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
            'prices' => 'nullable|array',
            'prices.*.id' => 'nullable|exists:product_prices,id',
            'prices.*.currency_code' => 'required|string|size:3',
            'prices.*.plan' => 'required|string|max:50',
            'prices.*.duration' => 'nullable|integer|min:1',
            'prices.*.price' => 'required|numeric|min:0',
            'prices.*.discount_percent' => 'integer|min:0|max:100',
            'prices.*.is_active' => 'boolean',
            'product_type_ids' => 'nullable|array',
            'product_type_ids.*' => 'exists:product_types,id',
        ]);

        // Validate that no duplicate plans (plan + duration + currency_code) exist
        if (! empty($validated['prices'])) {
            $planDurationCurrency = [];
            foreach ($validated['prices'] as $priceData) {
                $key = $priceData['currency_code'].':'.$priceData['plan'].':'.($priceData['duration'] ?? 'null');
                if (isset($planDurationCurrency[$key])) {
                    throw ValidationException::withMessages(['prices' => "Duplicate {$priceData['plan']} plan with {$priceData['duration']} months duration for currency {$priceData['currency_code']}."]);
                }
                $planDurationCurrency[$key] = true;
            }
        }

        $product->update([
            'course_id' => $validated['course_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $validated['is_active'] ?? $product->is_active,
        ]);

        // Sync prices: upsert provided, delete removed
        /** @var array<int, array<string, mixed>> $pricesData */
        $pricesData = $validated['prices'] ?? [];
        $submittedIds = collect($pricesData)->pluck('id')->filter()->all();
        $product->prices()->whereNotIn('id', $submittedIds)->delete();

        foreach ($validated['prices'] ?? [] as $priceData) {
            ProductPrice::updateOrCreate(
                ['id' => $priceData['id'] ?? null],
                [
                    'product_id' => $product->id,
                    'currency_code' => strtoupper($priceData['currency_code']),
                    'plan' => $priceData['plan'],
                    'duration' => $priceData['duration'] ?? null,
                    'price' => $priceData['price'],
                    'discount_percent' => $priceData['discount_percent'] ?? 0,
                    'is_active' => $priceData['is_active'] ?? true,
                ]
            );
        }

        // Sync product types — preserve existing sort_order so sheet-synced values aren't reset to 1
        $existingSortOrders = DB::table('product_product_type')
            ->where('product_id', $product->id)
            ->pluck('sort_order', 'product_type_id')
            ->all();

        /** @var array<int, int> $typeIds */
        $typeIds = $validated['product_type_ids'] ?? [];
        $syncData = collect($typeIds)
            ->mapWithKeys(fn (int $id): array => [$id => ['sort_order' => $existingSortOrders[$id] ?? 1]])
            ->all();

        $product->productTypes()->sync($syncData);

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->enrollments()->exists()) {
            return back()->with('error', 'Cannot delete a product that has active enrollments.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active ? 'Product activated.' : 'Product deactivated.');
    }
}
