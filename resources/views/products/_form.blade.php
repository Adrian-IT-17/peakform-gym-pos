<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2"><label class="label" for="name">Product name</label><input class="field" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" maxlength="100" required><x-input-error name="name" /></div>
    <div><label class="label" for="price">Price (₱)</label><input class="field" id="price" name="price" type="number" min="0.01" step="0.01" value="{{ old('price', $product->price ?? '') }}" required><x-input-error name="price" /></div>
    <div><label class="label" for="stock_quantity">Stock quantity</label><input class="field" id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required><x-input-error name="stock_quantity" /></div>
    <div class="sm:col-span-2"><label class="label" for="image">Product image <span class="font-normal text-slate-400">(optional, JPG/PNG/WebP, max 2 MB)</span></label><input class="field file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-200 file:px-3 file:py-1 file:font-semibold file:text-zinc-800" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"><x-input-error name="image" /></div>
</div>
<div class="mt-7 flex flex-wrap gap-3"><button class="btn-primary">{{ $submitLabel }}</button><a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a></div>
