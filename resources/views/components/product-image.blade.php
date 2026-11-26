@props(['product', 'class' => 'h-12 w-12'])
@if($product->image)<img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" {{ $attributes->merge(['class' => "$class rounded-xl object-cover"]) }}>@else<span {{ $attributes->merge(['class' => "$class inline-flex items-center justify-center rounded-xl bg-slate-100 text-xl text-slate-400"]) }} aria-hidden="true">◆</span>@endif
