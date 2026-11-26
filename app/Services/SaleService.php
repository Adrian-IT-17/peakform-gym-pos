<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function record(int $productId, ?int $customerId, int $quantity, int $soldBy): Sale
    {
        return DB::transaction(function () use ($productId, $customerId, $quantity, $soldBy) {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);

            if ($quantity > $product->stock_quantity) {
                throw new InsufficientStockException(
                    "Only {$product->stock_quantity} units of '{$product->name}' are in stock — you requested {$quantity}."
                );
            }

            $product->decrement('stock_quantity', $quantity);

            return Sale::create([
                'product_id' => $product->id,
                'customer_id' => $customerId,
                'sold_by' => $soldBy,
                'quantity' => $quantity,
                'total_price' => round((float) $product->price * $quantity, 2),
            ]);
        });
    }
}
