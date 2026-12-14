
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
                <a href="{{ route('donatur.index') }}"
                   class="block px-4 py-3 rounded-lg bg-blue-800 hover:bg-blue-700">
                    Data Donatur
                </a>

                <a href="#"
                   class="block px-4 py-3 rounded-lg hover:bg-blue-800">
                    Donasi Uang
                </a>

                <a href="{{ route('donasi-barangs.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-blue-800">
                    Donasi Barang
                </a>

                <a href="#"
                   class="block px-4 py-3 rounded-lg hover:bg-blue-800">
                    Kebutuhan Panti
                </a>
            </nav>

            <div class="mt-auto p-5 text-sm text-blue-200">
                © 2026 PeduliPanti
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0">

            <header class="bg-white shadow-sm px-6 py-5 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-lg">
                        @yield('page-title', 'Dashboard')
                    </h2>
                    <p class="text-sm text-slate-500">
                        Sistem Informasi Donasi Panti Asuhan
                    </p>
                </div>

                <div class="text-sm font-medium text-blue-900">
                    Admin
                </div>
            </header>

            <div class="p-6 md:p-8">
                @yield('content')
            </div>

        </main>
    </div>

</body>
</html>
