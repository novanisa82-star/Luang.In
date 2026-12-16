<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SkillProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class MobileAuthController extends Controller
{
    public function generateCaptcha()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $token = (string) Str::uuid();
        Cache::put("mobile_captcha_{$token}", $code, now()->addMinutes(5));

        return response()->json([
            'captcha_token' => $token,
            'captcha_code' => $code,
        ]);
    }

    public function verifyCaptchaEndpoint(Request $request)
    {
        $request->validate([
            'captcha_token' => ['required', 'string'],
            'captcha_answer' => ['required', 'string'],
        ], [
            'captcha_token.required' => 'Token verifikasi tidak ditemukan.',
            'captcha_answer.required' => 'Kode CAPTCHA wajib diisi.',
        ]);

        $expected = Cache::get("mobile_captcha_{$request->captcha_token}");

        if (!$expected || strtoupper(trim($request->captcha_answer)) !== strtoupper($expected)) {
            return response()->json([
                'message' => 'Kode verifikasi keamanan (CAPTCHA) salah atau sudah kedaluwarsa.',
            ], 422);
        }

        Cache::forget("mobile_captcha_{$request->captcha_token}");

        return response()->json([
            'message' => 'Verifikasi keamanan berhasil.',
        ]);
    }
    public function register(Request $request)
    {
        return response()->json([
            'message' => 'Gunakan formulir Skill Profile untuk menyelesaikan registrasi.',
        ], 409);
    }

    public function completeRegistration(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'whatsapp' => ['required', 'string', 'max:20'],
            'domisili' => ['nullable', 'string', 'max:255'],
            'primary_role' => ['required', 'string', 'max:255'],
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['required', 'string', 'max:100'],
            'experience' => [
                'required',
                'in:Non Pengalaman,< 1 Tahun,1 - 2 Tahun,2 - 4 Tahun,> 4 Tahun',
            ],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'primary_role.required' => 'Pekerjaan utama wajib diisi.',
            'skills.required' => 'Tambahkan minimal satu keahlian.',
            'skills.min' => 'Tambahkan minimal satu keahlian.',
            'experience.required' => 'Pengalaman kerja wajib dipilih.',
        ]);

        $result = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'whatsapp' => $data['whatsapp'],
                'domisili' => $data['domisili'] ?? null,
                'role' => 'user',
            ]);

            $profile = SkillProfile::create([
                'user_id' => $user->id,
                'whatsapp' => $data['whatsapp'],
                'domisili' => $data['domisili'] ?? null,
                'primary_role' => $data['primary_role'],
                'skills' => $data['skills'],
                'experience' => $data['experience'],
            ]);

            return [
                'user' => $user,
                'profile' => $profile,
            ];
        });

        $token = $result['user']
            ->createToken('luangin-mobile')
            ->plainTextToken;

        return response()->json([
            'message' => 'Registrasi dan profil keahlian berhasil disimpan.',
            'user' => $result['user'],
            'profile' => $result['profile'],
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha_token' => ['nullable', 'string'],
            'captcha_answer' => ['nullable', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $attemptKey = 'login_attempts_' . strtolower($data['email']) . '_' . $request->ip();
        $attempts = (int) Cache::get($attemptKey, 0);

        if ($attempts >= 3) {
            if (empty($data['captcha_token']) || empty($data['captcha_answer'])) {
                return response()->json([
                    'message' => 'Terlalu banyak percobaan gagal. Silakan masukkan kode verifikasi keamanan (CAPTCHA).',
                    'require_captcha' => true,
                ], 422);
            }

            $expected = Cache::pull("mobile_captcha_{$data['captcha_token']}");
            if (!$expected || strtoupper(trim($data['captcha_answer'])) !== strtoupper($expected)) {
                return response()->json([
                    'message' => 'Kode verifikasi keamanan (CAPTCHA) salah atau sudah kedaluwarsa.',
                    'require_captcha' => true,
                ], 422);
            }
        }

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            $newAttempts = $attempts + 1;
            Cache::put($attemptKey, $newAttempts, now()->addMinutes(15));

            return response()->json([
                'message' => 'Email atau password salah.',
                'require_captcha' => $newAttempts >= 3,
                'errors' => [
                    'email' => ['Email atau password salah.'],
                ],
            ], 422);
        }

        Cache::forget($attemptKey);

        if ($user->role !== 'user') {
            return response()->json([
                'message' => 'Akun ini tidak memiliki akses login pelamar.',
            ], 403);
        }

        $token = $user->createToken('luangin-mobile')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function googleLogin(Request $request)
    {
        $data = $request->validate([
            'id_token' => ['required', 'string'],
        ], [
            'id_token.required' => 'Token Google tidak ditemukan.',
        ]);

        try {
            $verifyRes = Http::timeout(8)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $data['id_token'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal memverifikasi akun Google ke server.',
            ], 502);
        }

        if (!$verifyRes->successful()) {
            return response()->json([
                'message' => 'Token Google tidak valid atau sudah kedaluwarsa.',
            ], 401);
        }

        $info = $verifyRes->json();
        $email = $info['email'] ?? null;
        $verified = ($info['email_verified'] ?? false) === true || ($info['email_verified'] ?? '') === 'true';

        if (!$email || !$verified) {
            return response()->json([
                'message' => 'Email Google belum terverifikasi.',
            ], 422);
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            if ($user->role !== 'user') {
                return response()->json([
                    'message' => 'Akun ini tidak memiliki akses login pelamar.',
                ], 403);
            }
        } else {
            $user = User::create([
                'name' => $info['name'] ?? explode('@', $email)[0],
                'email' => $email,
                'password' => Hash::make(Str::random(24)),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        $token = $user->createToken('luangin-mobile')->plainTextToken;
        $hasSkillProfile = SkillProfile::where('user_id', $user->id)->exists();

        return response()->json([
            'message' => 'Login dengan Google berhasil.',
            'user' => $user,
            'token' => $token,
            'needs_skill_profile' => !$hasSkillProfile,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'domisili' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $user->name = $data['name'];
        $user->whatsapp = $data['whatsapp'] ?? null;
        $user->domisili = $data['domisili'] ?? null;
        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user' => $user->fresh(),
        ]);
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $user = $request->user();

        $path = $request->file('foto_profil')->store('profil', 'public');

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->foto_profil = $path;
        $user->save();

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui.',
            'user' => $user->fresh(),
        ]);
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        return response()->json([
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    public function ktpStatus(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'nik' => $user->nik,
            'status_verifikasi_ktp' => $user->status_verifikasi_ktp ?? 'belum',
            'alasan_penolakan_ktp' => $user->alasan_penolakan_ktp,
            'has_foto_ktp' => !empty($user->foto_ktp),
        ]);
    }

    public function uploadKtp(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16'],
            'foto_ktp' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'nik.required' => 'Nomor NIK wajib diisi.',
            'nik.digits' => 'Nomor NIK harus terdiri dari 16 digit angka.',
            'foto_ktp.required' => 'Foto KTP wajib diunggah.',
            'foto_ktp.image' => 'File KTP harus berupa gambar.',
            'foto_ktp.mimes' => 'Format foto KTP harus JPG, PNG, atau WEBP.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 5 MB.',
        ]);

        $user = $request->user();

        if ($user->status_verifikasi_ktp === 'terverifikasi') {
            return response()->json([
                'message' => 'Akun Anda sudah terverifikasi KTP.',
            ], 422);
        }

        $path = $request->file('foto_ktp')->store('ktp', 'local');

        if ($user->foto_ktp) {
            Storage::disk('local')->delete($user->foto_ktp);
        }

        $user->nik = $data['nik'];
        $user->foto_ktp = $path;
        $user->status_verifikasi_ktp = 'menunggu';
        $user->alasan_penolakan_ktp = null;
        $user->save();

        return response()->json([
            'message' => 'Dokumen KTP berhasil dikirim dan sedang menunggu verifikasi.',
            'user' => $user->fresh(),
        ]);
    }
}
