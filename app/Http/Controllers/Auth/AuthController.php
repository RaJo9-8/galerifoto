<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login_form()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

       if (!Auth::attempt($credentials, $request->remember)) {
            return back()->withErrors([
                'email' => 'Email atau password salah',
            ])->withInput();
        }

    $request->session()->regenerate();

    return redirect()->route('dashboard');
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register_form()
    {

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username'    => 'required|min:4|unique:users,username',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6|confirmed',
            'nama_lengkap' => 'required|min:3',
            'alamat'      => 'required'
        ], [
            'username.required' => 'Username wajib diisi',
            'username.unique'   => 'Username sudah digunakan',
            'email.unique'      => 'Email sudah terdaftar',
            'password.confirmed'=> 'Konfirmasi password tidak sama'
        ]);

        User::create([
            'username'     => $request->username,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'nama_lengkap'  => $request->nama_lengkap,
            'alamat'       => $request->alamat
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login');
    }
}
