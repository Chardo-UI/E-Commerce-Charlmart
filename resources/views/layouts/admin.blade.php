<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CharlMart Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-5 font-bold text-lg">CharlMart Admin</div>

            <nav class="px-3 space-y-1">
                <a href="{{ route('admin.products.index') }}"
                   class="block px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.products.*') ? 'bg-gray-100 font-semibold' : '' }}">
                    Produk
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="block px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-100 font-semibold' : '' }}">
                    Kategori
                </a>

                <a href="{{ route('admin.stats.index') }}"
                   class="block px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.stats.*') ? 'bg-gray-100 font-semibold' : '' }}">
                    Statistik
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="block px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-100 font-semibold' : '' }}">
                    Orders

                <div class="my-3 border-t"></div>

                <a href="{{ route('shop.index') }}"
                   class="block px-3 py-2 rounded-lg hover:bg-gray-100">
                    Kembali ke Shop
                </a>
            </nav>
        </aside>

        <!-- Main -->
        <main class="flex-1">
            <!-- Topbar -->
            <div class="bg-white border-b">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
                    <div class="font-semibold">Admin Panel</div>
                    <div class="flex items-center gap-3">
                        <div class="text-sm text-gray-600">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="px-3 py-2 rounded-lg border bg-white hover:bg-gray-50 text-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="max-w-7xl mx-auto p-4">
                @if(session('success'))
                    <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
