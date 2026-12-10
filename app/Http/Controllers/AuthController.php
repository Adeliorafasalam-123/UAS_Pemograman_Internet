<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) { //bernilai true jika user sudah login, dan bernilai false jika user belum login
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.seminar.index')//jika sudah login admin akan di alihkan ke halaman admin.seminar.index
                : redirect()->route('user.home'); //jika sudah login user akan di alihkan ke halaman user.home
        }

        return view('auth.login'); //jika belum login tampilkan halaman auth.login
    }

    public function login(Request $request)
    {
        //email dan password di validasi, jika tidak sesuai maka akan menampilkan error
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) { //mencari user dengan email tersebut lalu membandingkan password terhadap hash di database
                return redirect()->route('admin.seminar.index')->with('success', 'Selamat datang, Admin Seminarku!');
            }

            return redirect()->route('user.home')->with('success', 'Selamat datang, ' . Auth::user()->name);
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.seminar.index')
                : redirect()->route('user.home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email', //tidak boleh ada email yang sama di database
            // 'role' => 'required|in:user,admin',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'user',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate(); //menghapus semua data session yang tersimpan
        $request->session()->regenerateToken(); //membuat token baru untuk mencegah serangan CSRF

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
