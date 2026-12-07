<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Pekerjaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    public function index(Request $request)
    {
        $lamaran = Application::with(['pekerjaan.user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function ($item) {
                $pekerjaan = $item->pekerjaan;

                return [
                    'id' => $item->id,
                    'pekerjaan_id' => $item->pekerjaan_id,
                    'pt_id' => $pekerjaan?->user_id,
                    'posisi' => $pekerjaan?->judul ?? 'Pekerjaan',
                    'perusahaan' => $pekerjaan?->user?->name
                        ?? 'Perusahaan',
                    'status' => $item->status,
                    'informasi' => match ($item->status) {
                        'diterima' => 'Lamaran berhasil diterima',
                        'ditolak' => $item->catatan_penolakan ?: 'Lamaran belum diterima',
                        default => 'Menunggu konfirmasi perusahaan',
                    },
                    'catatan_penolakan' => $item->status === 'ditolak'
                        ? $item->catatan_penolakan
                        : null,
                    'upah' => $this->parseUpah($pekerjaan?->upah),
                    'whatsapp_pt' => $item->status === 'diterima'
                        ? $this->formatWhatsappNumber($pekerjaan?->user?->whatsapp)
                        : null,
                    'cv_url' => $item->cv_path ? asset('storage/' . $item->cv_path) : null,
                    'tanggal' => $item->created_at?->toISOString(),
                ];
            });

        return response()->json([
            'message' => 'Riwayat lamaran berhasil diambil',
            'data' => $lamaran,
        ]);
    }

    public function store(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $pekerjaan = Pekerjaan::find($id);

        if (!$pekerjaan) {
            return response()->json([
                'message' => 'Lowongan pekerjaan tidak ditemukan.',
            ], 404);
        }

        if ($pekerjaan->user_id === $user->id) {
            return response()->json([
                'message' => 'Anda tidak dapat melamar lowongan yang Anda buat sendiri.',
            ], 422);
        }

        if ($pekerjaan->status_moderasi !== 'disetujui' || $pekerjaan->is_expired) {
            return response()->json([
                'message' => 'Lowongan pekerjaan ini sudah tidak menerima lamaran.',
            ], 422);
        }

        $kuota = max(1, (int) ($pekerjaan->kuota ?? 1));
        $diterimaCount = Application::where('pekerjaan_id', $pekerjaan->id)
            ->where('status', 'diterima')
            ->count();
        if ($diterimaCount >= $kuota) {
            $pekerjaan->update(['status_loker' => 'ditutup']);
            return response()->json([
                'message' => 'Kuota penerimaan untuk lowongan ini sudah terpenuhi.',
            ], 422);
        }

        $existing = Application::where('pekerjaan_id', $pekerjaan->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Anda sudah melamar pekerjaan ini sebelumnya.',
                'data' => [
                    'id' => $existing->id,
                    'status' => $existing->status,
                ],
            ], 422);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:30',
            'domisili' => 'nullable|string|max:255',
            'catatan' => 'nullable|string|max:1000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'cv.required' => 'Berkas CV wajib diunggah.',
            'cv.mimes' => 'Format CV harus berupa PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran berkas CV maksimal 5 MB.',
        ]);

        $cvPath = $request->file('cv')->store('cv_lamaran', 'public');

        $application = Application::create([
            'pekerjaan_id' => $pekerjaan->id,
            'user_id' => $user->id,
            'status' => 'menunggu',
            'cv_path' => $cvPath,
            'nama_pelamar' => $request->input('nama', $user->name),
            'whatsapp_pelamar' => $request->input('whatsapp', $user->whatsapp),
            'domisili_pelamar' => $request->input('domisili', $user->domisili),
            'catatan' => $request->input('catatan'),
        ]);

        // Sinkronkan profil user jika belum terisi
        $updates = [];
        if (empty($user->whatsapp) && $request->filled('whatsapp')) {
            $updates['whatsapp'] = $request->input('whatsapp');
        }
        if (empty($user->domisili) && $request->filled('domisili')) {
            $updates['domisili'] = $request->input('domisili');
        }
        if (!empty($updates)) {
            $user->update($updates);
        }

        return response()->json([
            'message' => 'Lamaran dan CV Anda berhasil dikirim! Menunggu konfirmasi perusahaan.',
            'data' => [
                'id' => $application->id,
                'pekerjaan_id' => $application->pekerjaan_id,
                'status' => $application->status,
                'cv_url' => asset('storage/' . $cvPath),
                'tanggal' => $application->created_at?->toISOString(),
            ],
        ], 201);
    }

    private function formatWhatsappNumber(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }
        $clean = preg_replace('/[^0-9]/', '', $raw);
        if (!$clean) {
            return null;
        }
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        return $clean;
    }

    private function parseUpah($upah): ?int
    {
        if ($upah === null || $upah === '') {
            return null;
        }

        $angka = preg_replace('/[^0-9]/', '', (string) $upah);

        return $angka !== '' ? (int) $angka : null;
    }
}