@props(['stock'])
@if($stock === 0)<span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700">Out of stock</span>
@elseif($stock <= 5)<span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">Low · {{ $stock }}</span>
@else<span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">In stock · {{ $stock }}</span>@endif
