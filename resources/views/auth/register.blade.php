<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - PeduliPanti</title>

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

        <!-- Card Registrasi -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-800">Buat Akun Baru</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Lengkapi data berikut untuk mendaftar sebagai donatur.
                </p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block font-medium text-slate-700 mb-2">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-500 @enderror">

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block font-medium text-slate-700 mb-2">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('email') border-red-500 @enderror">

                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="no_hp" class="block font-medium text-slate-700 mb-2">
                        Nomor HP
                    </label>
                    <input type="text"
                           name="no_hp"
                           id="no_hp"
                           value="{{ old('no_hp') }}"
                           placeholder="Contoh: 081234567890"
                           maxlength="20"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('no_hp') border-red-500 @enderror">

                    @error('no_hp')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block font-medium text-slate-700 mb-2">
                        Alamat
                    </label>
                    <textarea name="alamat"
                              id="alamat"
                              rows="3"
                              placeholder="Masukkan alamat lengkap"
                              required
                              class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>

                    @error('alamat')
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
                           placeholder="Minimal 8 karakter"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block font-medium text-slate-700 mb-2">
                        Konfirmasi Password
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           placeholder="Ulangi password"
                           required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-3 px-5 rounded-lg transition">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <!-- Link Kembali ke Login -->
            <div class="mt-6 pt-5 border-t border-slate-200 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="text-blue-700 hover:text-blue-900 font-semibold">
                    Masuk di sini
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