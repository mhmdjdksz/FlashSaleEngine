<?php

namespace App\Http\Controllers;
use App\Http\Requests\PlacedOrderRequest;
use App\Http\Requests\ReserveProductRequest;
use App\Services\FlashSaleService;
use App\Services\ProductList;

class FlashSaleController extends Controller
{
    public function __construct(private readonly FlashSaleService $sale)
    {}

    public function products(ProductList $product)
    {
        return response()->json(['data' => $product->all()]);
    }

    public function reserve(ReserveProductRequest $request, int $id)
    {
        $data = $request->validated();
        return response()->json(['data' => $this->sale->reserve($id,(int) $data['user_id'])], 201);
    }

    public function orders(PlacedOrderRequest $request)
    {
        $data = $request->validated();
        $order = $this->sale->placeOrder((int) $data['reservation_id'],(int) $data['user_id']);
        return response()->json(['data' => $order], 201);
    }
}
