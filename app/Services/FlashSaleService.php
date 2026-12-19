<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Events\orderPlaced;
use App\Exceptions\FlashSaleException;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class FlashSaleService
{
    public function __construct(private readonly ProductList $productList)
    {}

    public function reserve(int $productId, int $userId)
    {
        $reservation = DB::transaction(function () use ($productId, $userId) {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $taken = $product->orders()->count() + $product->reservations()->active()->count();
            if ($taken >= $product->stock) throw FlashSaleException::soldOut();
            return $product->reservations()->create([
                'user_id' => $userId,
                'quantity' => 1,
                'status' => ReservationStatus::Pending,
                'expires_at' => now()->addMinutes(5),
            ]);
        }, (int)config('flash_sale.transaction_attempts'));
        $this->productList->invalidate();
        return $reservation;
    }

    public function placeOrder(int $reservationId, int $userId): Order
    {
        $productId = Reservation::query()->lockForUpdate()->findOrFail($reservationId)->product_id;
        $order = DB::transaction(function () use ($productId, $reservationId, $userId): Order {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $reservation = Reservation::query()->lockForUpdate()->findOrFail($reservationId);
            if ($reservation->status === ReservationStatus::Converted) throw FlashSaleException::alreadyUsed();
            if ($reservation->status === ReservationStatus::Expired || $reservation->expires_at <= now()) throw FlashSaleException::expired();
            $reservation->update(['status' => ReservationStatus::Converted]);
            $order = Order::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'reservation_id' => $reservationId,
                'price' => $product->price,
            ]);
            orderPlaced::dispatch($order);
            return $order;
        }, (int)config('flash_sale.transaction_attempts'));
        $this->productList->invalidate();
        return $order;
    }

    public function expireOverdue(): int
    {
        $count = Reservation::query()
            ->where('status', ReservationStatus::Pending)
            ->where('expires_at', '<=', now())
            ->update(['status' => ReservationStatus::Expired]);
        if ($count > 0) $this->catalog->invalidate();
        return $count;
    }
}
