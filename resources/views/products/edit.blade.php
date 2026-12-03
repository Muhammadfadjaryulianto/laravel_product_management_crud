@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <h1 class="text-xl font-semibold text-gray-900 mb-6">Edit Produk</h1>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @method('PUT')
        @include('products._form', ['submitLabel' => 'Perbarui Produk'])
    </form>
</div>
@endsection