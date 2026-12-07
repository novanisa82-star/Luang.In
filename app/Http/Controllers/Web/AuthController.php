<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login admin & mitra PT
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    private function generateWebCaptcha(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        session(['pt_captcha_code' => $code]);
        return $code;
    }

    /**
     * Tampilkan formulir pendaftaran akun Admin PT
     */
    public function showRegisterPtForm()
    {
        $captchaCode = $this->generateWebCaptcha();
        return view('auth.register_pt', compact('captchaCode'));
    }

    /**
     * Refresh kode CAPTCHA untuk pendaftaran PT via AJAX
     */
    public function refreshPtCaptcha()
    {
        return response()->json([
            'captcha_code' => $this->generateWebCaptcha(),
        ]);
    }

    /**
     * Proses pendaftaran akun Admin PT baru (status otomatis 'menunggu' verifikasi)
     */
    public function registerPt(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => 'required|string|max:20|unique:users,whatsapp',
            'domisili' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
            'captcha' => 'required|string',
        ], [
            'name.required' => 'Nama perusahaan / PT wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar sebelumnya.',
            'whatsapp.required' => 'Nomor WhatsApp resmi wajib diisi.',
            'whatsapp.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'domisili.required' => 'Kota atau domisili perusahaan wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'captcha.required' => 'Kode verifikasi keamanan (CAPTCHA) wajib diisi.',
        ]);

        $expectedCaptcha = (string) session('pt_captcha_code', '');
        if ($expectedCaptcha === '' || strtoupper(trim($request->captcha)) !== strtoupper($expectedCaptcha)) {
            $this->generateWebCaptcha();
            return back()->withInput($request->except('password', 'password_confirmation', 'captcha'))->withErrors([
                'captcha' => 'Kode verifikasi keamanan (CAPTCHA) tidak sesuai. Silakan coba lagi.',
            ]);
        }

        session()->forget('pt_captcha_code');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'domisili' => $request->domisili,
            'password' => Hash::make($request->password),
            'role' => 'admin_pt',
            'status_verifikasi_pt' => 'menunggu', // Belum bisa login sebelum di-ACC Superadmin
        ]);

        return redirect()->route('login')->with(
            'success',
            'Pendaftaran berhasil! Akun perusahaan Anda sedang menunggu persetujuan (ACC) dari Superadmin. Anda baru dapat login setelah disetujui.'
        );
    }

    /**
     * Proses autentikasi login khusus web admin & superadmin
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 1. Jika role Superadmin -> Langsung lolos ke dashboard
            if ($user->role === 'superadmin') {
                return redirect()->intended('/admin/dashboard');
            }

            // 2. Jika role Admin PT -> Cek status verifikasi Superadmin
            if ($user->role === 'admin_pt') {
                if ($user->status_verifikasi_pt === 'menunggu') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'Akun perusahaan Anda belum di-ACC oleh Superadmin (Status: Menunggu Verifikasi). Harap tunggu hingga disetujui.',
                    ]);
                }

                if ($user->status_verifikasi_pt === 'ditolak') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'Pendaftaran akun perusahaan Anda DITOLAK oleh Superadmin. Silakan hubungi admin support Luang.In.',
                    ]);
                }

                if ($user->status_verifikasi_pt === 'terverifikasi') {
                    return redirect()->intended('/admin/dashboard');
                }

                // Jika status belum terdefinisi
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Status verifikasi akun perusahaan Anda tidak valid.',
                ]);
            }

            // 3. Jika role user biasa, tolak akses web admin
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akses ditolak. Akun Anda bukan Admin atau Mitra Perusahaan.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}
