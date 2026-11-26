<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StoreSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $query = Sale::with(['product', 'customer', 'seller'])
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->string('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->string('to')));
        $filteredTotal = (clone $query)->sum('total_price');
        $sales = $query->latest()->paginate(15)->withQueryString();

        return view('sales.index', compact('sales', 'filteredTotal'));
    }

    public function create(): View
    {
        return view('sales.create', [
            'products' => Product::orderBy('name')->get(),
            'customers' => Customer::orderBy('full_name')->get(),
        ]);
    }

    public function store(StoreSaleRequest $request, SaleService $service): RedirectResponse
    {
        $data = $request->validated();
        try {
            $sale = $service->record((int) $data['product_id'], isset($data['customer_id']) ? (int) $data['customer_id'] : null, (int) $data['quantity'], (int) auth()->id());
        } catch (InsufficientStockException $exception) {
            return back()->withInput()->withErrors(['quantity' => $exception->getMessage()]);
        }

        return redirect()->route('sales.create')->with('success', 'Sale recorded successfully. Total: ₱'.number_format((float) $sale->total_price, 2));
    }
}
