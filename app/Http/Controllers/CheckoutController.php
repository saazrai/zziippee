<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function show(Request $request, Product $product): Response|RedirectResponse
    {
        abort_unless($product->is_active && $product->status === 'available', 404);

        $product->load([
            'course:id,name,slug,code,vendor_id',
            'course.vendor:id,name,code',
            'activePrices',
        ]);

        // Already enrolled → send to library
        $alreadyEnrolled = Enrollment::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->whereIn('status', ['active', 'completed'])
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()->route('library.index');
        }

        $prices = $product->activePrices;

        // Respect price_id from query string, fall back to first price
        $selectedPrice = $request->query('price_id')
            ? $prices->firstWhere('id', (int) $request->query('price_id'))
            : $prices->first();

        return Inertia::render('Commerce/Checkout', [
            'productIds'      => [$product->id],
            'selectedPriceId' => $selectedPrice?->id,
            'allPrices'       => $prices->values(),
            'items'           => [[
                'id'    => $product->id,
                'name'  => $product->name,
                'image' => null,
            ]],
        ]);
    }
}
