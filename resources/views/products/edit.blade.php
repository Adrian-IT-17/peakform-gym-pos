@extends('layouts.app') @section('title', 'Edit Product') @section('heading', 'Edit product')
@section('content')<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="card max-w-3xl p-6">@csrf @method('PUT') @include('products._form', ['submitLabel' => 'Save changes'])</form>@endsection
