<?php

namespace App\Console\Commands;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Services\FlashSaleService;

#[Signature('reservations:expire')]
#[Description('Expire overdue reservations and refresh the product cache')]
class ExpireReservations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(FlashSaleService $sale): int
    {
        $this->info("Expired: {$sale->expireOverdue()}");
        return self::SUCCESS;
    }
}
