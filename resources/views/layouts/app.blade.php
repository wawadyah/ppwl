<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ElectroStore') }}</title>
    
    {{-- CDN Tailwind CSS untuk kemudahan setup langsung jalan --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col bg-neutral-50 text-neutral-900 antialiased font-sans">

    {{-- Navigasi Sederhana --}}
    <header class="border-b border-neutral-200 bg-white sticky top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('products.index') }}" class="text-lg font-bold tracking-tight text-neutral-900 hover:text-emerald-600 transition-colors">
                Electro<span class="text-emerald-600">IoT</span>
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium text-neutral-600">
                <a href="{{ route('products.index') }}" class="hover:text-neutral-950 transition-colors">Katalog</a>
            </nav>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-neutral-200 bg-white py-6 text-center text-xs text-neutral-500">
        <p>&copy; {{ date('Y') }} ElectroIoT Store. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>