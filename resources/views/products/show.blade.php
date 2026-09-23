@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    {{-- Breadcrumb --}}
    <nav class="mb-6 flex items-center space-x-2 text-xs text-neutral-500 sm:text-sm">
        <a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition-colors">Katalog</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-emerald-600 transition-colors">
                {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-neutral-900 font-medium truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</span>
    </nav>

    {{-- Detail Produk Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        {{-- Kolom Gambar (Kiri) --}}
        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-3xl border border-neutral-200 bg-neutral-100 shadow-sm">
                <img 
                    src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x600/e2e8f0/1e293b?text=' . urlencode($product->name) }}" 
                    alt="{{ $product->name }}"
                    class="h-full w-full object-cover aspect-square transition-all duration-300 hover:scale-105"
                >
            </div>
        </div>

        {{-- Kolom Info & Transaksi (Kanan) --}}
        <div class="lg:col-span-6 flex flex-col justify-between">
            <div>
                {{-- Kategori & Status --}}
                <div class="flex items-center gap-2 mb-3">
                    @if($product->category)
                        <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-xs font-semibold">
                            {{ $product->category->name }}
                        </span>
                    @endif

                    @if($product->stock > 0)
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Stok Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                            Stok Habis
                        </span>
                    @endif
                </div>

                {{-- Judul Produk --}}
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-900">
                    {{ $product->name }}
                </h1>

                {{-- Harga --}}
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-extrabold text-neutral-950">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>

                <div class="my-6 border-t border-neutral-200"></div>

                {{-- Ringkasan Spesifikasi --}}
                <div class="grid grid-cols-2 gap-4 rounded-2xl bg-neutral-50 p-4 border border-neutral-100 text-xs sm:text-sm mb-6">
                    <div>
                        <span class="text-neutral-500">Berat Pengiriman:</span>
                        <p class="font-semibold text-neutral-800">{{ $product->weight ? $product->weight . ' gram' : 'Standar paket' }}</p>
                    </div>
                    <div>
                        <span class="text-neutral-500">Sisa Stok:</span>
                        <p class="font-semibold text-neutral-800">{{ $product->stock }} unit</p>
                    </div>
                </div>

                {{-- Deskripsi Produk --}}
                <div class="space-y-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-neutral-900">Deskripsi Produk</h3>
                    <div class="prose prose-neutral text-sm leading-relaxed text-neutral-600">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>
            </div>

            {{-- Formulir Tambah ke Keranjang --}}
            <div class="mt-8 border-t border-neutral-200 pt-6">
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex items-center gap-4">
                        {{-- Counter Jumlah --}}
                        <div class="flex items-center rounded-xl border border-neutral-300 bg-white">
                            <button 
                                type="button" 
                                onclick="decrementQty()"
                                class="px-3.5 py-2 text-neutral-600 hover:text-neutral-900 transition-colors"
                            >-</button>
                            <input 
                                type="number" 
                                id="quantity" 
                                name="quantity" 
                                value="1" 
                                min="1" 
                                max="{{ $product->stock }}"
                                class="w-12 border-0 p-0 text-center font-semibold text-neutral-900 focus:ring-0 text-sm [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            >
                            <button 
                                type="button" 
                                onclick="incrementQty()"
                                class="px-3.5 py-2 text-neutral-600 hover:text-neutral-900 transition-colors"
                            >+</button>
                        </div>

                        {{-- Tombol Submit Keranjang --}}
                        <button 
                            type="submit" 
                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                            class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-neutral-950 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-neutral-800 active:scale-[0.99] disabled:cursor-not-allowed disabled:bg-neutral-300 disabled:text-neutral-500"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Rekomendasi Produk Terkait --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-16 border-t border-neutral-200 pt-12">
            <h2 class="text-xl font-bold tracking-tight text-neutral-900 mb-6">Produk Terkait Lainnya</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Script Sederhana Counter Kuantitas --}}
<script>
    function incrementQty() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.getAttribute('max')) || 999;
        let val = parseInt(input.value);
        if (val < max) input.value = val + 1;
    }

    function decrementQty() {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value);
        if (val > 1) input.value = val - 1;
    }
</script>
@endsection