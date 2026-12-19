<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Events\OrderPlaced;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class FlashSaleTest extends TestCase
{
    use RefreshDatabase;

    private function product(int $stock = 10): Product
    {
        return Product::create(['name' => 'Item', 'price' => 100, 'stock' => $stock]);
    }

    private function reserve(Product $product, int $userId = 1): int
    {
        return $this->postJson("/api/products/{$product->id}/reserve", ['user_id' => $userId])
            ->assertCreated()->json('data.id');
    }

    public function test_successful_purchase(): void
    {
        Event::fake([OrderPlaced::class]);
        $id = $this->reserve($this->product());

        $this->postJson('/api/orders', ['reservation_id' => $id, 'user_id' => 1])->assertCreated();

        $this->getJson('/api/products')
            ->assertJsonPath('data.0.available', 9)
            ->assertJsonPath('data.0.stock_on_hand', 9);
        Event::assertDispatched(OrderPlaced::class);
    }

    public function test_expired_reservation_cannot_be_ordered(): void
    {
        $id = $this->reserve($this->product());
        $this->travel(301)->seconds();

        $this->postJson('/api/orders', ['reservation_id' => $id, 'user_id' => 1])->assertStatus(410);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cannot_oversell_and_expiry_releases_stock(): void
    {
        $product = $this->product(1);
        $this->reserve($product);
        $this->postJson("/api/products/{$product->id}/reserve", ['user_id' => 2])->assertStatus(409);
        $this->getJson('/api/products')->assertJsonPath('data.0.available', 0);

        $this->travel(301)->seconds();
        $this->artisan('reservations:expire')->assertSuccessful();

        $this->getJson('/api/products')->assertJsonPath('data.0.available', 1);
        $this->reserve($product, 2);
    }
}
