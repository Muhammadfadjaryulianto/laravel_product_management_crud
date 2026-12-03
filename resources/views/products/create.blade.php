@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <h1 class="text-xl font-semibold text-gray-900 mb-6">Tambah Produk Baru</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @include('products._form', ['submitLabel' => 'Simpan Produk'])
    </form>
</div>
@endsection