<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('catalog index is reachable', function () {
    $response = $this->get(route('catalog.index'));

    $response->assertOk();
});

test('catalog show renders an active product by slug', function () {
    $product = Product::factory()->create([
        'slug' => 'test-cert-catalog',
        'is_active' => true,
    ]);

    $response = $this->get(route('catalog.show', $product));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('Products/Show')
        ->where('product.slug', 'test-cert-catalog'));
});

test('catalog show returns 404 for inactive product', function () {
    $product = Product::factory()->inactive()->create(['slug' => 'inactive-cert']);

    $this->get(route('catalog.show', $product))->assertNotFound();
});

test('named route catalog show is registered for ziggy', function () {
    expect(array_key_exists('catalog.show', app('router')->getRoutes()->getRoutesByName()))->toBeTrue();
});
