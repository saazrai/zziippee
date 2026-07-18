<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductTypeController extends Controller
{
    public function index(Request $request): JsonResponse|Response
    {
        $productTypes = ProductType::withCount('products')
            ->orderBy('name')
            ->get();

        // Return JSON for API requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'data' => $productTypes,
            ]);
        }

        // Return Inertia for web requests
        return Inertia::render('admin/master/product-types/Index', [
            'productTypes' => $productTypes,
            'filters' => [
                'search' => $request->input('search'),
                'status' => $request->input('status', 'all'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('admin/master/product-types/Create');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductType $productType): Response
    {
        return Inertia::render('admin/master/product-types/Show', [
            'productType' => ProductType::withCount('products')->find($productType->id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductType $productType): Response
    {
        return Inertia::render('admin/master/product-types/Edit', [
            'productType' => $productType,
        ]);
    }

    /**
     * Store a newly created product type
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', new ProductType);

        $request->validate([
            'name' => 'required|string|max:255|unique:product_types',
            'is_active' => 'boolean',
        ]);

        $productType = ProductType::create([
            'name' => $request->name,
            'is_active' => $request->boolean('is_active'),
            'slug' => str()->slug($request->name),
        ]);

        // Return JSON for API requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'data' => $productType,
                'message' => 'Product type created successfully',
            ], 201);
        }

        return redirect()->back()->with('success', 'Product type created successfully');
    }

    /**
     * Update the specified product type
     */
    public function update(Request $request, ProductType $productType): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $productType);

        $request->validate([
            'name' => 'required|string|max:255|unique:product_types,name,'.$productType->id,
            'is_active' => 'boolean',
        ]);

        $productType->update($request->only(['name', 'is_active']));

        // Return JSON for API requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'data' => $productType,
                'message' => 'Product type updated successfully',
            ]);
        }

        return redirect()->route('admin.master.product-types.show', $productType->id)->with('success', 'Product type updated successfully');
    }

    /**
     * Remove the specified product type
     */
    public function destroy(Request $request, ProductType $productType): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $productType);

        // Check if product type is being used
        if ($productType->products()->exists()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Cannot delete product type that is being used by products',
                ], 422);
            }

            return redirect()->back()->with('error', 'Cannot delete product type that is being used by products');
        }

        $productType->delete();

        // Return JSON for API requests
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Product type deleted successfully',
            ]);
        }

        return redirect()->back()->with('success', 'Product type deleted successfully');
    }

    /**
     * Toggle the status of the specified product type
     */
    public function toggleStatus(ProductType $productType): RedirectResponse
    {
        $this->authorize('toggleStatus', $productType);

        $productType->update([
            'is_active' => ! $productType->is_active,
        ]);

        return redirect()->back()->with('success', 'Product type status updated successfully');
    }
}
