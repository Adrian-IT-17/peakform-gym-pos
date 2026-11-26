@extends('layouts.app')
@section('title', 'Products') @section('heading', 'Products')
@section('actions')<a href="{{ route('products.create') }}" class="btn-primary">＋ Add product</a>@endsection
@section('content')
<div class="card overflow-hidden">
    <form method="GET" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row"><label class="sr-only" for="search">Search products</label><input id="search" name="search" value="{{ $search }}" class="field mt-0 max-w-md" placeholder="Search products…"><button class="btn-secondary">Search</button>@if($search)<a href="{{ route('products.index') }}" class="btn-secondary">Clear</a>@endif</form>
    @if($products->isEmpty())<x-empty message="No products found." />@else
    <div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="table-th">Product</th><th class="table-th">Price</th><th class="table-th">Stock</th><th class="table-th">Added</th><th class="table-th text-right">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">@foreach($products as $product)<tr class="table-row">
        <td class="table-td"><div class="flex items-center gap-3"><x-product-image :product="$product"/><span class="font-bold text-slate-900">{{ $product->name }}</span></div></td><td class="table-td font-semibold">₱{{ number_format((float)$product->price, 2) }}</td><td class="table-td"><x-stock-badge :stock="$product->stock_quantity" /></td><td class="table-td">{{ $product->created_at->format('M j, Y') }}</td><td class="table-td"><div class="flex justify-end gap-1"><a href="{{ route('products.edit', $product) }}" class="btn-secondary !px-3 !py-2">Edit</a><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn-danger">Delete</button></form></div></td>
    </tr>@endforeach</tbody></table></div><div class="border-t border-slate-100 p-4">{{ $products->links() }}</div>@endif
</div>
@endsection
