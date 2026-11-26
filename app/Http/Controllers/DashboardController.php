<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'todayTotal' => Sale::whereDate('created_at', today())->sum('total_price'),
            'productCount' => Product::count(),
            'lowStockProducts' => Product::where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->get(),
            'latestSales' => Sale::with(['product', 'customer', 'seller'])->latest()->limit(5)->get(),
        ]);
    }
}
