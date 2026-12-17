<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Peduli Panti')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-white min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-blue-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('donatur.index') : route('kebutuhan-panti.index') }}"
               class="text-2xl font-bold tracking-wide">
                PEDULI <span class="text-orange-400">PANTI</span>
            </a>

            <div class="flex items-center gap-6">
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('donatur.index') }}"
                       class="text-white hover:text-orange-300 transition">
                        Data Donatur
                    </a>
                @endif

                <a href="{{ route('kebutuhan-panti.index') }}"
                   class="text-white hover:text-orange-300 transition font-semibold underline underline-offset-4">
                    Kebutuhan Panti
                </a>

                @auth
                    <div class="flex items-center gap-3 pl-4 border-l border-blue-500">
                        <span class="text-sm text-blue-100 hidden sm:inline">
                            {{ auth()->user()->name }}
                        </span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </div>

        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-6 py-8">

        <!-- Notifikasi Berhasil -->
        @if (session('success'))
            <div class="mb-6 bg-green-600 text-white px-5 py-4 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mb-6 bg-red-600 text-white px-5 py-4 rounded-lg shadow">
                <p class="font-bold mb-2">
                    Terdapat kesalahan pada input:
                </p>

                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="text-center text-gray-400 py-6 border-t border-slate-300">
        &copy; {{ date('Y') }} Peduli Panti.
        Sistem Pengelolaan Kebutuhan Panti.
    </footer>

</body>
</html>