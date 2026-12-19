<?php

namespace App\Listeners;
use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderNotification
{
    public int $tries = 3;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        Log::info('سفارش با موفقیت ثبت شد',['order_id' => $event->order->id, 'user_id' => $event->order->user_id, 'product_id' => $event->order->product_id, 'price' => $event->order->price]);
    }
}
