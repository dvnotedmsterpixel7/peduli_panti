<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PeduliPanti</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md">

        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-blue-900 text-white px-6 py-3 rounded-xl shadow-sm mb-3">
                <h1 class="text-2xl font-bold tracking-wide">
                    Peduli<span class="text-orange-400">Panti</span>
                </h1>
            </div>
            <p class="text-slate-500 text-sm">
                Sistem Informasi Donasi & Kebutuhan Panti Asuhan
            </p>
        </div>

        <!-- Card Login -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-800">Masuk ke Akun</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Silakan masukkan email dan password Anda.
                </p>
            </div>

            <!-- Notifikasi Sukses (misal setelah registrasi / logout) -->
            @if (session('success'))
                <div class="mb-5 bg-green-100 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block font-medium text-slate-700 mb-2">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           placeholder="admin@pedulipanti.com"
                           required
                           autofocus
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('email') border-red-500 @enderror">

                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block font-medium text-slate-700 mb-2">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Masukkan password"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-3 px-5 rounded-lg transition">
                        Masuk
                    </button>
                </div>
            </form>

            <!-- Link ke Halaman Registrasi -->
            <div class="mt-6 pt-5 border-t border-slate-200 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}"
                   class="text-blue-700 hover:text-blue-900 font-semibold">
                    Daftar di sini
                </a>
            </div>

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} PeduliPanti
        </p>

    </div>

</body>
</html>