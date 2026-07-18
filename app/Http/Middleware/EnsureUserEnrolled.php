<?php

namespace App\Http\Middleware;

use App\Models\Product;
use Closure;
use Illuminate\Http\Request;

class EnsureUserEnrolled
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();
        $course = $request->route('course');
        $product = $request->route('product');

        // Resolve string product slug to Product model if needed
        if (is_string($product)) {
            $product = Product::where('slug', $product)->firstOrFail();
        }

        if (! $course && $product instanceof Product) {
            $course = $product->course;
        }

        if (! $user || ! $course) {
            abort(403, 'Access denied.');
        }

        $hasAccess = $product instanceof Product
            ? $user->hasAccessToProduct($product)
            : $user->hasAccessToCourse($course);

        if (! $hasAccess) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You need to purchase this course to access its content.'], 403);
            }

            if ($product instanceof Product) {
                return redirect()->route('certifications.show', $product)->with('error', 'You need to purchase this product to access its content.');
            }

            return redirect()->route('courses.show', $course)->with('error', 'You need to purchase this course to access its content.');
        }

        return $next($request);
    }
}
