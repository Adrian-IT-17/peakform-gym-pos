@extends('layouts.app') @section('title', 'Add Product') @section('heading', 'Add product')
@section('content')<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="card max-w-3xl p-6">@csrf @include('products._form', ['submitLabel' => 'Add product'])</form>@endsection
