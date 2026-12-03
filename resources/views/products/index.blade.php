@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Daftar Produk</h1>
    <a href="{{ route('products.create') }}"
       class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
        + Tambah Produk
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
            <tr>
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Nama Produk</th>
                <th class="px-6 py-3">Deskripsi</th>
                <th class="px-6 py-3">Harga</th>
                <th class="px-6 py-3">Stok</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                        {{ $product->description ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-gray-900">
                        Rp {{ number_format($product->price, 2, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('products.edit', $product) }}"
                           class="inline-block rounded-md bg-amber-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-amber-600">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block"
                              onsubmit="return confirm(@js('Apakah Anda yakin ingin menghapus produk '.$product->name.'?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection