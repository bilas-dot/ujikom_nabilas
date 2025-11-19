<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class WebAuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'kelas' => 'nullable|string|max:100',
        ]);
    
        if ($validator->fails()) {
            // Gabungkan semua error jadi satu string
            $errorMessages = implode("\n", $validator->errors()->all());
    
            // Flash error ke session agar bisa dibaca SweetAlert
            session()->flash('error', $errorMessages);
    
            return back()->withInput(); // supaya input lama tidak hilang
        }
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'kelas' => $request->kelas ?? null,
        ]);
    
        Auth::login($user);
    
        session()->flash('success_register', 'Registrasi berhasil! Selamat datang, ' . $user->name . ' 👋');
        return back();
    }
    
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session()->flash('success_login', 'Login berhasil! Senang bertemu lagi 👋');

            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('filament.admin.pages.dashboard'));
            }

            return redirect()->intended(route('welcome'));
        }

        session()->flash('error', 'Email atau password salah.');
        return back()->withInput();
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
