<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects the home page to the product list', function () {
    $this->get('/')->assertRedirect(route('products.index'));
});

it('lists products', function () {
    $product = Product::factory()->create(['name' => 'Produk Uji']);

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee($product->name);
});

it('creates a product with valid data', function () {
    $this->post(route('products.store'), [
        'name' => 'Kopi',
        'description' => null,
        'price' => '15000.50',
        'stock' => 10,
    ])->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', ['name' => 'Kopi', 'stock' => 10]);
});

it('rejects invalid input', function (array $data, string $field) {
    $this->post(route('products.store'), $data)->assertSessionHasErrors($field);
    $this->assertDatabaseCount('products', 0);
})->with([
    'name is required' => [['name' => '', 'price' => 1000, 'stock' => 1], 'name'],
    'name too long' => [['name' => str_repeat('a', 101), 'price' => 1000, 'stock' => 1], 'name'],
    'price is not numeric' => [['name' => 'Kopi', 'price' => 'abc', 'stock' => 1], 'price'],
    'price is negative' => [['name' => 'Kopi', 'price' => -1, 'stock' => 1], 'price'],
    'stock is negative' => [['name' => 'Kopi', 'price' => 1000, 'stock' => -1], 'stock'],
]);

it('updates a product', function () {
    $product = Product::factory()->create();

    $this->put(route('products.update', $product), [
        'name' => 'Nama Baru',
        'description' => 'Deskripsi baru',
        'price' => 2000,
        'stock' => 3,
    ])->assertRedirect(route('products.index'));

    expect($product->fresh()->name)->toBe('Nama Baru');
});

it('deletes a product', function () {
    $product = Product::factory()->create();

    $this->delete(route('products.destroy', $product))
        ->assertRedirect(route('products.index'));

    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});