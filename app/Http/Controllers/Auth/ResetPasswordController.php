<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    public function showResetForm($token = null)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        return redirect()->route('login')->with(
            'error',
            'Reset password mandiri dinonaktifkan. Silakan login menggunakan SSO ITB atau hubungi Admin Prodi.'
        );
    }
}
