<?php

use App\Models\Course;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('catalog index is reachable', function () {
    $response = $this->get(route('catalog.index'));

    $response->assertOk();
});

test('catalog index filters products by vendor query param', function () {
    $vendorA = Vendor::factory()->create();
    $vendorB = Vendor::factory()->create();
    $productA = Product::factory()->create([
        'course_id' => Course::factory()->create(['vendor_id' => $vendorA->id]),
        'is_active' => true,
    ]);
    Product::factory()->create([
        'course_id' => Course::factory()->create(['vendor_id' => $vendorB->id]),
        'is_active' => true,
    ]);

    $this->get(route('catalog.index', ['vendor' => $vendorA->id]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('catalog/Index')
            ->has('products.data', 1)
            ->where('products.data.0.id', $productA->id)
            ->where('selectedVendorId', $vendorA->id));
});

test('catalog index returns all active products when no vendor filter is applied', function () {
    Product::factory()->count(3)->create(['is_active' => true]);

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('catalog/Index')
            ->has('products.data', 3)
            ->where('selectedVendorId', null));
});

test('catalog show renders the product detail by slug', function () {
    $product = Product::factory()->create([
        'slug' => 'test-cert-catalog',
        'is_active' => true,
    ]);

    $response = $this->get(route('catalog.show', $product));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('products/Show')
        ->where('product.slug', 'test-cert-catalog')
        ->where('userEnrollment', null));
});

test('legacy certifications index redirects to catalog index', function () {
    $this->get('/certifications')->assertRedirect(route('catalog.index'));
});

test('legacy certifications show redirects to catalog show', function () {
    $product = Product::factory()->create(['slug' => 'legacy-cert', 'is_active' => true]);

    $this->get('/certifications/legacy-cert')->assertRedirect(route('catalog.show', $product));
});

test('catalog show returns 404 for inactive product', function () {
    $product = Product::factory()->inactive()->create(['slug' => 'inactive-cert']);

    $this->get(route('catalog.show', $product))->assertNotFound();
});

test('named route catalog show is registered for ziggy', function () {
    expect(array_key_exists('catalog.show', app('router')->getRoutes()->getRoutesByName()))->toBeTrue();
});
