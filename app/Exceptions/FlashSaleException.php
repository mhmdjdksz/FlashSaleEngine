<?php

namespace App\Exceptions;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class FlashSaleException extends RuntimeException
{
    private function __construct(string $message, private readonly string $error, private readonly int $status)
    {
        parent::__construct($message);
    }

    public static function soldOut(): self
    {
        return new self('موجودی محصول به اتمام رسید', 'sold_out', 409);
    }

    public static function expired(): self
    {
        return new self('رزرو شما به پایان رسید', 'reservation_expired', 410);
    }

    public static function alreadyUsed(): self
    {
        return new self('رزرو به سفارش تبدیل شد', 'reservation_used', 409);
    }

    public function render(): JsonResponse
    {
        return response()->json(['error' => $this->error, 'message' => $this->getMessage()], $this->status);
    }

    /** Returning true marks these expected outcomes as handled, so they are not logged. */
    public function report(): bool
    {
        return true;
    }
}
