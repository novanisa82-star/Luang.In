<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Pastikan kolom verifikasi PT tersedia jika migration belum sempat dijalankan
     */
    private function ensurePtVerificationColumns(): void
    {
        if (!Schema::hasColumn('users', 'kategori_usaha')) {
            Schema::table('users', function ($table) {
                $table->enum('kategori_usaha', ['pt_cv', 'umkm'])->default('pt_cv')->after('domisili');
                $table->string('nama_pic')->nullable()->after('kategori_usaha');
                $table->string('jabatan_pic')->nullable()->after('nama_pic');
                $table->string('nib', 50)->nullable()->after('jabatan_pic');
                $table->string('alamat_lengkap')->nullable()->after('nib');
                $table->string('website_sosmed')->nullable()->after('alamat_lengkap');
                $table->string('dokumen_legalitas')->nullable()->after('website_sosmed');
                $table->string('dokumen_pic')->nullable()->after('dokumen_legalitas');
                $table->text('alasan_penolakan_pt')->nullable()->after('status_verifikasi_pt');
            });
        }
    }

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
        $this->ensurePtVerificationColumns();

        $isPtCv = $request->input('kategori_usaha', 'pt_cv') === 'pt_cv';

        $request->validate([
            'nama_pic' => 'required|string|max:255',
            'jabatan_pic' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'whatsapp' => 'required|string|max:20|unique:users,whatsapp',
            'password' => 'required|string|min:6|confirmed',
            'kategori_usaha' => 'required|in:pt_cv,umkm',
            'name' => 'required|string|max:255',
            'domisili' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string|max:500',
            'website_sosmed' => 'nullable|string|max:255',
            'nib' => ($isPtCv ? 'required' : 'nullable') . '|string|max:50',
            'dokumen_legalitas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072',
            'dokumen_pic' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072',
            'captcha' => 'required|string',
        ], [
            'nama_pic.required' => 'Nama lengkap penanggung jawab (PIC) wajib diisi.',
            'jabatan_pic.required' => 'Jabatan PIC wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar sebelumnya.',
            'whatsapp.required' => 'Nomor WhatsApp resmi wajib diisi.',
            'whatsapp.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'kategori_usaha.required' => 'Kategori usaha wajib dipilih.',
            'name.required' => 'Nama perusahaan / usaha wajib diisi.',
            'domisili.required' => 'Kota atau domisili perusahaan wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap kantor / tempat usaha wajib diisi.',
            'nib.required' => 'Nomor Induk Berusaha (NIB) wajib diisi untuk PT / CV.',
            'dokumen_legalitas.required' => 'Dokumen legalitas / foto tempat usaha wajib diunggah.',
            'dokumen_legalitas.mimes' => 'Format dokumen legalitas harus PDF, JPG, JPEG, atau PNG.',
            'dokumen_legalitas.max' => 'Ukuran dokumen legalitas maksimal 3MB.',
            'dokumen_pic.required' => 'Dokumen identitas PIC (ID Card / Surat Tugas / KTP) wajib diunggah.',
            'dokumen_pic.mimes' => 'Format dokumen PIC harus PDF, JPG, JPEG, atau PNG.',
            'dokumen_pic.max' => 'Ukuran dokumen PIC maksimal 3MB.',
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

        // Simpan dokumen sensitif ke private storage (tidak bisa diakses publik via URL langsung)
        $legalPath = $request->file('dokumen_legalitas')->store('pt_documents/legalitas', 'local');
        $picPath = $request->file('dokumen_pic')->store('pt_documents/pic', 'local');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'domisili' => $request->domisili,
            'kategori_usaha' => $request->kategori_usaha,
            'nama_pic' => $request->nama_pic,
            'jabatan_pic' => $request->jabatan_pic,
            'nib' => $request->nib,
            'alamat_lengkap' => $request->alamat_lengkap,
            'website_sosmed' => $request->website_sosmed,
            'dokumen_legalitas' => $legalPath,
            'dokumen_pic' => $picPath,
            'password' => Hash::make($request->password),
            'role' => 'admin_pt',
            'status_verifikasi_pt' => 'menunggu', // Belum bisa login sebelum di-ACC Superadmin
        ]);

        return redirect()->route('login')->with(
            'success',
            'Pendaftaran berhasil dikirim! Dokumen perusahaan Anda sedang diverifikasi oleh Superadmin (estimasi 1x24 jam). Anda dapat login setelah disetujui.'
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
                        'email' => 'Akun perusahaan Anda sedang dalam tahap verifikasi Superadmin (Status: Menunggu Persetujuan). Harap tunggu hingga disetujui.',
                    ]);
                }

                if ($user->status_verifikasi_pt === 'ditolak') {
                    $alasan = $user->alasan_penolakan_pt;
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    $pesan = 'Pendaftaran akun perusahaan Anda DITOLAK oleh Superadmin.';
                    if (!empty($alasan)) {
                        $pesan .= ' Alasan: ' . $alasan;
                    } else {
                        $pesan .= ' Silakan hubungi admin support Luang.In.';
                    }

                    return back()->withErrors([
                        'email' => $pesan,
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
