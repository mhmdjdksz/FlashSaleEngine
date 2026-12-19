<?php

namespace App\Services;
use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\Cache;

class ProductList
{
    private const VERSION_KEY = 'products:version';

    public function all()
    {
        $key = 'products:list:' . (int)Cache::get(self::VERSION_KEY, 0);
        $cached = Cache::get($key);
        if ($cached !== null) return $cached;
        $products = Product::query()
            ->withCount(['orders', 'reservations as reserved_count' => fn($q) => $q->active()])
            ->orderBy('id')
            ->get()
            ->map(fn(Product $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'price' => $p->price,
                'total_stock' => $p->stock,
                'stock_on_hand' => $p->stock - $p->orders_count,
                'reserved' => (int)$p->reserved_count,
                'available' => $p->stock - $p->orders_count - $p->reserved_count,
            ])->all();
        Cache::put($key, $products, $this->ttl());
        return $products;
    }

    public function invalidate(): void
    {
        Cache::increment(self::VERSION_KEY);
    }

    private function ttl(): int
    {
        $max = (int) config('flash_sale.cache_ttl');
        $next = Reservation::query()->active()->min('expires_at');
        return $next === null ? $max : max(1, min($max, (int) now()->diffInSeconds($next)));
    }
}
