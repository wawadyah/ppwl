@props(['product'])

<div class="group relative flex flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
    {{-- Gambar Produk & Badge --}}
    <div class="relative aspect-square w-full overflow-hidden bg-neutral-100">
        {{-- Kategori Badge --}}
        @if($product->category)
            <span class="absolute left-3 top-3 z-10 rounded-full bg-neutral-900/80 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                {{ $product->category->name }}
            </span>
        @endif

        {{-- Stok Habis Overlay --}}
        @if($product->stock <= 0)
            <div class="absolute inset-0 z-20 flex items-center justify-center bg-black/50 backdrop-blur-[2px]">
                <span class="rounded-lg bg-red-600 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white">
                    Stok Habis
                </span>
            </div>
        @endif

        {{-- Gambar Utama --}}
        <img 
            src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400/e2e8f0/1e293b?text=Electro+Product' }}" 
            alt="{{ $product->name }}"
            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
        >
    </div>

    {{-- Konten Kartu --}}
    <div class="flex flex-1 flex-col p-4 sm:p-5">
        {{-- Nama Produk --}}
        <h3 class="line-clamp-2 text-sm font-semibold text-neutral-900 group-hover:text-emerald-600 sm:text-base">
            <a href="{{ route('products.show', $product->slug) }}">
                <span class="absolute inset-0 z-0"></span>
                {{ $product->name }}
            </a>
        </h3>

        {{-- Deskripsi Singkat --}}
        <p class="mt-1.5 line-clamp-2 text-xs text-neutral-500 sm:text-sm">
            {{ $product->description }}
        </p>

        {{-- Footer Kartu (Harga, Stok, dan Tombol) --}}
        <div class="mt-auto pt-4">
            <div class="mb-3 flex items-baseline justify-between">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-neutral-400">Harga</span>
                    <p class="text-base font-extrabold text-neutral-950 sm:text-lg">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-neutral-500">
                        Stok: <strong class="text-neutral-800">{{ $product->stock }}</strong>
                    </span>
                </div>
            </div>

            {{-- Tombol Aksi Keranjang --}}
            <button 
                type="button"
                {{ $product->stock <= 0 ? 'disabled' : '' }}
                class="relative z-10 flex w-full items-center justify-center gap-2 rounded-xl bg-neutral-950 py-2.5 text-xs font-semibold text-white transition-colors duration-200 hover:bg-neutral-800 active:scale-[0.98] disabled:cursor-not-allowed disabled:bg-neutral-300 disabled:text-neutral-500 sm:text-sm"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Tambah ke Keranjang
            </button>
        </div>
    </div>
</div>