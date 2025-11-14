<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Perlu untuk membuat user baru
use Illuminate\Support\Facades\Auth; // Perlu untuk proses login/logout
use Illuminate\Support\Facades\Hash; // Perlu untuk hashing password

class AuthController extends Controller
{
    // Dipanggil oleh GET /register
    public function showRegister()
    {
        return view('auth.register'); // Atau 'pages.register' jika Anda menggunakan nama itu
    }

    // Dipanggil oleh POST /register
    public function register(Request $request)
    {
        // VALIDASI DATA
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // MEMBUAT USER
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), // Hashing password
        ]);

        // LANGSUNG LOGIN USER
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    // Dipanggil oleh GET /login
    public function showLogin()
    {
        return view('auth.login'); // Atau 'pages.login'
    }

    // Dipanggil oleh POST /login
    public function login(Request $request)
    {
        // VALIDASI CREDENTIALS
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        // UPAYA LOGIN
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // Jika login gagal
        return back()->withErrors([
            'email' => 'Kredensial tidak cocok.'
        ])->onlyInput('email');
    }

    // Dipanggil oleh POST /logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}