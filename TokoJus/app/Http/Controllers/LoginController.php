<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    // Simpan data user (dalam production, ini akan disimpan di database)
    private $users = [
        'admin@juicefresh.com' => [
            'password' => 'Admin123!',
            'name' => 'Admin JuiceFresh',
            'role' => 'admin'
        ],
        'user@gmail.com' => [
            'password' => 'Password123!',
            'name' => 'User Demo',
            'role' => 'user'
        ],
        'user@outlook.com' => [
            'password' => 'Password123!', 
            'name' => 'User Microsoft',
            'role' => 'user'
        ],
        // User dari social login yang sudah terdaftar
        'user.google@gmail.com' => [
            'password' => 'Google123!',
            'name' => 'Google User',
            'role' => 'user'
        ],
        'user.microsoft@outlook.com' => [
            'password' => 'Microsoft123!',
            'name' => 'Microsoft User',
            'role' => 'user'
        ]
    ];

    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (Session::get('is_logged_in')) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except('password'));
        }

        $email = $request->email;
        $password = $request->password;
        
        // Cek apakah email terdaftar
        if (!array_key_exists($email, $this->users)) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar.',
            ])->withInput($request->except('password'));
        }

        // Cek password
        if ($this->users[$email]['password'] !== $password) {
            return back()->withErrors([
                'password' => 'Password salah.',
            ])->withInput($request->except('password'));
        }

        // Login berhasil - simpan data user di session
        Session::put('user', [
            'email' => $email,
            'name' => $this->users[$email]['name'],
            'role' => $this->users[$email]['role']
        ]);

        Session::put('is_logged_in', true);
        Session::save();

        // Setelah login berhasil, sebelum redirect
Session::put('user', [
    'email' => $email,
    'name' => $this->users[$email]['name'],
    'role' => $this->users[$email]['role'],
    'login_method' => 'google'
]);
Session::put('is_logged_in', true);
Session::save();

// Debug: cek session
logger('Session after login: ' . json_encode(Session::all()));

return redirect()->route('dashboard')->with('success', 'Login dengan Google berhasil!');

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang di JuiceFresh!');
    }

    public function dashboard()
    {
        // Cek apakah user sudah login
        if (!Session::get('is_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('dashboard');
    }

    public function logout(Request $request)
    {
        // Hapus session
        Session::flush();
        Session::regenerate();
        
        return redirect()->route('welcome')->with('success', 'Logout berhasil!');
    }

    public function redirectToGoogle()
    {
        // Simulasi OAuth Google - TAMPILKAN FORM VERIFIKASI
        return view('social-login', [
            'provider' => 'google',
            'provider_name' => 'Google',
            'provider_color' => '#4285F4',
            'expected_domain' => 'gmail.com'
        ]);
    }

    public function processGoogleLogin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $email = $request->email;
    $password = $request->password;

    // Validasi email Google
    if (!str_contains($email, 'gmail.com')) {
        return back()->withErrors([
            'email' => 'Email harus berupa alamat Gmail yang valid.',
        ])->withInput();
    }

    // Cek apakah email terdaftar sebagai user Google
    if (!array_key_exists($email, $this->users)) {
        return back()->withErrors([
            'email' => 'Akun Google ini belum terdaftar. Silakan daftar terlebih dahulu.',
        ])->withInput();
    }

    // Cek password
    if ($this->users[$email]['password'] !== $password) {
        return back()->withErrors([
            'password' => 'Password untuk akun Google salah.',
        ])->withInput();
    }

    // Login berhasil
    Session::put('user', [
        'email' => $email,
        'name' => $this->users[$email]['name'],
        'role' => $this->users[$email]['role'],
        'login_method' => 'google'
    ]);
    Session::put('is_logged_in', true);
    Session::save();

    // REDIRECT KE DASHBOARD
    return redirect()->route('dashboard')->with('success', 'Login dengan Google berhasil!');
}

    public function redirectToMicrosoft()
    {
        // Simulasi OAuth Microsoft - TAMPILKAN FORM VERIFIKASI
        return view('social-login', [
            'provider' => 'microsoft',
            'provider_name' => 'Microsoft',
            'provider_color' => '#00A4EF',
            'expected_domain' => 'outlook.com'
        ]);
    }

    public function processMicrosoftLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $password = $request->password;

        // Validasi email Microsoft
        if (!str_contains($email, 'outlook.com') && !str_contains($email, 'hotmail.com')) {
            return back()->withErrors([
                'email' => 'Email harus berupa alamat Outlook/Hotmail yang valid.',
            ])->withInput();
        }

        // Cek apakah email terdaftar sebagai user Microsoft
        if (!array_key_exists($email, $this->users)) {
            return back()->withErrors([
                'email' => 'Akun Microsoft ini belum terdaftar. Silakan daftar terlebih dahulu.',
            ])->withInput();
        }

        // Cek password
        if ($this->users[$email]['password'] !== $password) {
            return back()->withErrors([
                'password' => 'Password untuk akun Microsoft salah.',
            ])->withInput();
        }

        // Login berhasil
        Session::put('user', [
            'email' => $email,
            'name' => $this->users[$email]['name'],
            'role' => $this->users[$email]['role'],
            'login_method' => 'microsoft'
        ]);
        Session::put('is_logged_in', true);
        Session::save();

        return redirect()->route('dashboard')->with('success', 'Login dengan Microsoft berhasil!');
    }

    // Method untuk menampilkan form registrasi
    public function showRegisterForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (Session::get('is_logged_in')) {
            return redirect()->route('dashboard');
        }
        return view('register');
    }

    // Method untuk proses registrasi
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        
        // Cek apakah email sudah terdaftar
        if (array_key_exists($email, $this->users)) {
            return back()->withErrors([
                'email' => 'Email sudah terdaftar.',
            ])->withInput();
        }

        // Tambahkan user baru
        $this->users[$email] = [
            'password' => $request->password,
            'name' => $request->name,
            'role' => 'user'
        ];

        // Auto login setelah registrasi
        Session::put('user', [
            'email' => $email,
            'name' => $request->name,
            'role' => 'user'
        ]);
        Session::put('is_logged_in', true);
        Session::save();

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di JuiceFresh!');
    }

    // TAMBAHKAN METHOD INI UNTUK HANDLE SOCIAL LOGIN FORM
    public function handleSocialLogin(Request $request, $provider)
    {
        $action = $request->input('action');
        
        if ($action === 'login') {
            if ($provider === 'google') {
                return $this->processGoogleLogin($request);
            } else {
                return $this->processMicrosoftLogin($request);
            }
        } elseif ($action === 'register') {
            return $this->registerSocialUser($request, $provider);
        }
        
        return back()->with('error', 'Aksi tidak valid');
    }

    // Method untuk registrasi user social
    private function registerSocialUser(Request $request, $provider)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        
        // Validasi domain email sesuai provider
        if ($provider === 'google' && !str_contains($email, 'gmail.com')) {
            return back()->withErrors([
                'email' => 'Email harus berupa alamat Gmail yang valid.',
            ])->withInput();
        }
        
        if ($provider === 'microsoft' && !str_contains($email, 'outlook.com') && !str_contains($email, 'hotmail.com')) {
            return back()->withErrors([
                'email' => 'Email harus berupa alamat Outlook/Hotmail yang valid.',
            ])->withInput();
        }

        // Cek apakah email sudah terdaftar
        if (array_key_exists($email, $this->users)) {
            return back()->withErrors([
                'email' => 'Email sudah terdaftar.',
            ])->withInput();
        }

        // Tambahkan user baru
        $this->users[$email] = [
            'password' => $request->password,
            'name' => $request->name,
            'role' => 'user'
        ];

        // Auto login setelah registrasi
        Session::put('user', [
            'email' => $email,
            'name' => $request->name,
            'role' => 'user',
            'login_method' => $provider
        ]);
        Session::put('is_logged_in', true);
        Session::save();

        return redirect()->route('dashboard')->with('success', "Registrasi dengan $provider berhasil! Selamat datang di JuiceFresh!");
    }
}