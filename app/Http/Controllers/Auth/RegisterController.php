<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\DummyAuthService;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    protected DummyAuthService $auth;

    public function __construct(DummyAuthService $auth)
    {
        $this->auth = $auth;
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255|unique:t_user,EMAIL',
            'username' => 'required|string|min:3|max:100|unique:t_user,USERNAME',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
            'akun_ina' => 'required|string|max:255|unique:t_user,AKUN_INA',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'username.unique' => 'Username sudah digunakan.',
            'akun_ina.unique' => 'Akun INA sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = $this->auth->register($request->only(['name', 'email', 'username', 'password', 'akun_ina']));

        // Tidak insert notifikasi ke DB — hanya notifikasi pengajuan sidang/approve yang tampil.

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan tunggu persetujuan admin.');
    }
}
