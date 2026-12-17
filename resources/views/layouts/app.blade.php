<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PeduliPanti')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 text-white hidden md:flex flex-col">
            <div class="p-6 border-b border-blue-800">
                <h1 class="text-2xl font-bold">
                    Peduli<span class="text-orange-400">Panti</span>
                </h1>
                <p class="text-blue-200 text-sm mt-1">
                    Sistem Informasi Donasi
                </p>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="block px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-800' }}">
                    Dashboard & Donasi
                </a>

                @if (auth()->check() && auth()->user()->role === 'admin')
                    <div class="pt-4 pb-1 px-4 text-xs uppercase text-blue-300 font-semibold">
                        Menu Admin
                    </div>

                    <a href="{{ route('donatur.index') }}"
                       class="block px-4 py-3 rounded-lg {{ request()->routeIs('donatur.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-800' }}">
                        Data Donatur
                    </a>

                    <a href="{{ route('pedulipanti.show') }}"
                       class="block px-4 py-3 rounded-lg {{ request()->routeIs('pedulipanti.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-800' }}">
                        Data Donasi Uang
                    </a>

                    <a href="{{ route('donasi-barangs.index') }}"
                       class="block px-4 py-3 rounded-lg {{ request()->routeIs('donasi-barangs.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-800' }}">
                        Data Donasi Barang
                    </a>

                    <a href="{{ route('kebutuhan-panti.index') }}"
                       class="block px-4 py-3 rounded-lg {{ request()->routeIs('kebutuhan-panti.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-800' }}">
                        Kebutuhan Panti
                    </a>
                @endif
            </nav>

            <div class="mt-auto p-5 text-sm text-blue-200">
                © {{ date('Y') }} PeduliPanti
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0">
            <header class="bg-white shadow-sm px-6 py-5 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-lg">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-slate-500">Sistem Informasi Donasi Panti Asuhan</p>
                </div>

                @auth
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-blue-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </header>

            <div class="p-6 md:p-8">
                @if (session('error'))
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>