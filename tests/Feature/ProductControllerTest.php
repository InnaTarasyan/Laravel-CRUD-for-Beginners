<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the create method returns the create view.
     */
    public function test_create_returns_create_view(): void
    {
        $response = $this->get(route('product.create'));

        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    /**
     * Test the store method successfully creates a product with valid data.
     */
    public function test_store_creates_product_with_valid_data(): void
    {
        $productData = [
            'name' => 'Test Product',
            'qty' => 10,
            'price' => '99.99',
            'description' => 'Test Description'
        ];

        $response = $this->post(route('product.store'), $productData);

        $response->assertRedirect(route('product.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'qty' => 10,
            'price' => '99.99',
            'description' => 'Test Description'
        ]);
    }

    /**
     * Test the store method fails validation when name is missing.
     */
    public function test_store_fails_validation_when_name_is_missing(): void
    {
        $productData = [
            'qty' => 10,
            'price' => '99.99',
            'description' => 'Test Description'
        ];

        $response = $this->post(route('product.store'), $productData);

        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseMissing('products', $productData);
    }

    /**
     * Test the store method fails validation when qty is missing.
     */
    public function test_store_fails_validation_when_qty_is_missing(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => '99.99',
            'description' => 'Test Description'
        ];

        $response = $this->post(route('product.store'), $productData);

        $response->assertSessionHasErrors(['qty']);
        $this->assertDatabaseMissing('products', $productData);
    }

    /**
     * Test the store method fails validation when qty is not numeric.
     */
    public function test_store_fails_validation_when_qty_is_not_numeric(): void
    {
        $productData = [
            'name' => 'Test Product',
            'qty' => 'not-a-number',
            'price' => '99.99',
            'description' => 'Test Description'
        ];

        $response = $this->post(route('product.store'), $productData);

        $response->assertSessionHasErrors(['qty']);
        $this->assertDatabaseMissing('products', $productData);
    }

    /**
     * Test the store method fails validation when price is missing.
     */
    public function test_store_fails_validation_when_price_is_missing(): void
    {
        $productData = [
            'name' => 'Test Product',
            'qty' => 10,
            'description' => 'Test Description'
        ];

        $response = $this->post(route('product.store'), $productData);

        $response->assertSessionHasErrors(['price']);
        $this->assertDatabaseMissing('products', $productData);
    }


    /**
     * Test the edit method returns the edit view with the product.
     */
    public function test_edit_returns_edit_view_with_product(): void
    {
        $product = Product::create([
            'name' => 'Test Product',
            'qty' => 10,
            'price' => '99.99',
            'description' => 'Test Description'
        ]);

        $response = $this->get(route('product.edit', ['product' => $product]));

        $response->assertStatus(200);
        $response->assertViewIs('products.edit');
        $response->assertViewHas('product', $product);
    }

    /**
     * Test the update method successfully updates a product with valid data.
     */
    public function test_update_updates_product_with_valid_data(): void
    {
        $product = Product::create([
            'name' => 'Original Product',
            'qty' => 5,
            'price' => '49.99',
            'description' => 'Original Description'
        ]);

        $updateData = [
            'name' => 'Updated Product',
            'qty' => 20,
            'price' => '149.99',
            'description' => 'Updated Description'
        ];

        $response = $this->put(route('product.update', ['product' => $product]), $updateData);

        $response->assertRedirect(route('product.index'));
        $response->assertSessionHas('success', 'Product Updated Succesffully');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'qty' => 20,
            'price' => '149.99',
            'description' => 'Updated Description'
        ]);
    }

    /**
     * Test the update method fails validation when name is missing.
     */
    public function test_update_fails_validation_when_name_is_missing(): void
    {
        $product = Product::create([
            'name' => 'Original Product',
            'qty' => 5,
            'price' => '49.99',
            'description' => 'Original Description'
        ]);

        $updateData = [
            'qty' => 20,
            'price' => '149.99',
            'description' => 'Updated Description'
        ];

        $response = $this->put(route('product.update', ['product' => $product]), $updateData);

        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Original Product'
        ]);
    }

    /**
     * Test the update method fails validation when qty is missing.
     */
    public function test_update_fails_validation_when_qty_is_missing(): void
    {
        $product = Product::create([
            'name' => 'Original Product',
            'qty' => 5,
            'price' => '49.99',
            'description' => 'Original Description'
        ]);

        $updateData = [
            'name' => 'Updated Product',
            'price' => '149.99',
            'description' => 'Updated Description'
        ];

        $response = $this->put(route('product.update', ['product' => $product]), $updateData);

        $response->assertSessionHasErrors(['qty']);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'qty' => 5
        ]);
    }

    /**
     * Test the update method fails validation when qty is not numeric.
     */
    public function test_update_fails_validation_when_qty_is_not_numeric(): void
    {
        $product = Product::create([
            'name' => 'Original Product',
            'qty' => 5,
            'price' => '49.99',
            'description' => 'Original Description'
        ]);

        $updateData = [
            'name' => 'Updated Product',
            'qty' => 'not-a-number',
            'price' => '149.99',
            'description' => 'Updated Description'
        ];

        $response = $this->put(route('product.update', ['product' => $product]), $updateData);

        $response->assertSessionHasErrors(['qty']);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'qty' => 5
        ]);
    }

    /**
     * Test the update method fails validation when price is missing.
     */
    public function test_update_fails_validation_when_price_is_missing(): void
    {
        $product = Product::create([
            'name' => 'Original Product',
            'qty' => 5,
            'price' => '49.99',
            'description' => 'Original Description'
        ]);

        $updateData = [
            'name' => 'Updated Product',
            'qty' => 20,
            'description' => 'Updated Description'
        ];

        $response = $this->put(route('product.update', ['product' => $product]), $updateData);

        $response->assertSessionHasErrors(['price']);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => '49.99'
        ]);
    }

    /**
     * Test the destroy method successfully deletes a product.
     */
    public function test_destroy_deletes_product(): void
    {
        $product = Product::create([
            'name' => 'Test Product',
            'qty' => 10,
            'price' => '99.99',
            'description' => 'Test Description'
        ]);

        $response = $this->delete(route('product.destroy', ['product' => $product]));

        $response->assertRedirect(route('product.index'));
        $response->assertSessionHas('success', 'Product deleted Succesffully');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    }
}

