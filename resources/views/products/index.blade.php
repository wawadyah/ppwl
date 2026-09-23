@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <h1 class="text-2xl font-bold mb-6 text-neutral-800">Manajemen Produk Elektro & IoT</h1>

    {{-- SOAL 2: TAMPILKAN 5 PRODUK TERBARU (10 Poin) --}}
    <div class="mb-8 p-5 bg-emerald-50 border border-emerald-200 rounded-xl shadow-xs">
        <h2 class="text-base font-bold text-emerald-900 mb-3 flex items-center gap-2">
            <span>⚡</span> 5 Produk Terbaru Ditambahkan
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            @foreach($produkTerbaru as $terbaru)
                <div class="bg-white p-3 rounded-lg border border-emerald-100 shadow-xs flex flex-col justify-between">
                    <div>
                        <p class="font-bold text-neutral-900 text-xs line-clamp-2">{{ $terbaru->name }}</p>
                        <span class="text-[11px] text-neutral-400 mt-1 block">{{ $terbaru->category->name ?? '-' }}</span>
                    </div>
                    <p class="text-xs font-semibold text-emerald-600 mt-2">Rp{{ number_format($terbaru->price, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- BARIS FILTER (SOAL 3) & SEARCH (SOAL 5) --}}
    <form action="{{ route('products.index') }}" method="GET" class="mb-6 bg-white p-4 rounded-xl border border-neutral-200 shadow-xs flex flex-col md:flex-row gap-4 items-center justify-between">
        
        {{-- SOAL 3: DROPDOWN FILTER KATEGORI (20 Poin) --}}
        <div class="w-full md:w-1/3 flex items-center gap-2">
            <label for="category_id" class="text-xs font-semibold text-neutral-600 shrink-0">Kategori:</label>
            <select name="category_id" id="category_id" onchange="this.form.submit()" class="w-full rounded-lg border border-neutral-300 p-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
                <option value="semua" {{ request('category_id') == 'semua' || !request('category_id') ? 'selected' : '' }}>Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- SOAL 5: FORM PENCARIAN NAMA PRODUK (20 Poin) --}}
        <div class="w-full md:w-1/2 flex items-center gap-2">
            <input 
                type="text" 
                name="cari" 
                placeholder="Cari nama produk / modul..." 
                value="{{ request('cari') }}" 
                class="w-full rounded-lg border border-neutral-300 p-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-hidden"
            >
            <button type="submit" class="rounded-lg bg-neutral-900 px-4 py-2 text-sm font-semibold text-white hover:bg-neutral-800 transition-colors">
                Cari
            </button>
            @if(request('cari') || (request('category_id') && request('category_id') !== 'semua'))
                <a href="{{ route('products.index') }}" class="rounded-lg border border-neutral-300 px-3 py-2 text-sm text-neutral-600 hover:bg-neutral-100">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- TABEL DATA PRODUK --}}
    <div class="overflow-x-auto rounded-xl border border-neutral-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm text-neutral-600">
            <thead class="border-b border-neutral-200 bg-neutral-50 text-xs font-semibold uppercase text-neutral-700">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Produk</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Berat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                @forelse($products as $index => $item)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-neutral-900">{{ $item->name }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-neutral-100 px-2.5 py-0.5 text-xs text-neutral-700">
                                {{ $item->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-semibold text-neutral-900">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->stock }} unit</td>
                        <td class="px-4 py-3">{{ $item->weight }} gr</td>
                    </tr>
                @empty
                    {{-- SOAL 5: Pesan jika hasil pencarian kosong --}}
                    <tr>
                        <td colspan="6" class="py-8 text-center text-red-500 font-medium">
                            Produk tidak ditemukan untuk kata kunci: "{{ request('cari') }}"
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- SOAL 4: KOTAK STATISTIK PRODUK (20 Poin) --}}
    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="rounded-xl border border-neutral-200 bg-white p-4 shadow-xs">
            <span class="text-xs font-semibold text-neutral-500">Total Produk</span>
            <p class="text-xl font-bold text-neutral-900 mt-1">{{ $totalProduk }} Unit</p>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-4 shadow-xs">
            <span class="text-xs font-semibold text-neutral-500">Total Nilai Semua Produk</span>
            <p class="text-xl font-bold text-neutral-900 mt-1">Rp{{ number_format($totalHarga, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-4 shadow-xs">
            <span class="text-xs font-semibold text-neutral-500">Harga Tertinggi</span>
            <p class="text-xl font-bold text-emerald-600 mt-1">Rp{{ number_format($hargaTertinggi, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-4 shadow-xs">
            <span class="text-xs font-semibold text-neutral-500">Harga Terendah</span>
            <p class="text-xl font-bold text-blue-600 mt-1">Rp{{ number_format($hargaTerendah, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection