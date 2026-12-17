<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Donatur;
use App\Models\Donation;
use App\Models\DonasiBarang;
use App\Models\KebutuhanPanti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->route('donatur.index')
                : redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password yang dimasukkan salah.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 1. Simpan ke tabel users (untuk login)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        // 2. Simpan otomatis ke tabel donaturs (tampil di Data Donatur admin)
        Donatur::create([
            'nama' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di PeduliPanti.');
    }

    public function dashboard()
    {
        $totalDonasiUang = Donation::sum('nominal');
        $totalDonasiBarang = DonasiBarang::sum('jumlah_barang');
        $kebutuhanList = KebutuhanPanti::where('status', '!=', 'terpenuhi')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('totalDonasiUang', 'totalDonasiBarang', 'kebutuhanList'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil keluar dari sistem.');
    }
}