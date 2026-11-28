<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Pekerjaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    public function index(): JsonResponse
    {
        // Otomatis tutup lowongan yang sudah melewati batas pendaftaran
        Pekerjaan::where('status_loker', 'aktif')
            ->whereNotNull('deadline_pendaftaran')
            ->where('deadline_pendaftaran', '<=', now())
            ->update(['status_loker' => 'ditutup']);

        $pekerjaans = Pekerjaan::with('user')
            ->withCount('applications')
            ->aktifDanTerbuka()
            ->latest()
            ->get()
            ->map(function ($pekerjaan) {
                return $this->formatPekerjaan($pekerjaan);
            });

        return response()->json([
            'message' => 'Daftar lowongan berhasil diambil.',
            'data' => $pekerjaans,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $pekerjaan = Pekerjaan::with('user')
            ->withCount('applications')
            ->find($id);

        if (!$pekerjaan) {
            return response()->json([
                'message' => 'Lowongan pekerjaan tidak ditemukan.',
            ], 404);
        }

        $user = auth('sanctum')->user();
        $application = null;

        if ($user) {
            $application = Application::where('pekerjaan_id', $pekerjaan->id)
                ->where('user_id', $user->id)
                ->first();
        }

        return response()->json([
            'message' => 'Detail lowongan berhasil diambil.',
            'data' => array_merge($this->formatPekerjaan($pekerjaan), [
                'deadline_pendaftaran' => $pekerjaan->deadline_pendaftaran?->toISOString(),
                'sisa_waktu' => $pekerjaan->sisa_waktu,
                'sudah_melamar' => $application !== null,
                'status_lamaran' => $application?->status,
            ]),
        ]);
    }

    private function formatPekerjaan(Pekerjaan $pekerjaan): array
    {
        return [
            'id' => $pekerjaan->id,
            'user_id' => $pekerjaan->user_id,
            'judul' => $pekerjaan->judul,
            'deskripsi' => $pekerjaan->deskripsi,
            'latitude' => $pekerjaan->latitude,
            'longitude' => $pekerjaan->longitude,
            'upah' => $pekerjaan->upah,
            'durasi' => $pekerjaan->durasi,
            'status_moderasi' => $pekerjaan->status_moderasi,
            'status_loker' => $pekerjaan->status_loker,
            'created_at' => $pekerjaan->created_at,
            'updated_at' => $pekerjaan->updated_at,
            'nama_pt' => $pekerjaan->user?->name,
            'rating' => null,
            'total_rating' => 0,
            'total_pelamar' => $pekerjaan->applications_count ?? 0,
            'deadline_pendaftaran' => $pekerjaan->deadline_pendaftaran?->toISOString(),
            'sisa_waktu' => $pekerjaan->sisa_waktu,
            'waktu_tayang' => $pekerjaan->created_at ? $pekerjaan->created_at->diffForHumans() : 'Baru saja',
        ];
    }
}