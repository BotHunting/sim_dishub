<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /**
     * Pendaftaran pegawai — sama seperti versi lama: formulir WhatsApp,
     * tidak ada mutasi data (akun dibuat admin via panel).
     */
    public function showRegister()
    {
        return view('auth.register');
    }
}
