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
                    'posisi' => $pekerjaan?->judul ?? 'Pekerjaan',
                    'perusahaan' => $pekerjaan?->user?->name
                        ?? 'Perusahaan',
                    'status' => $item->status,
                    'informasi' => match ($item->status) {
                        'diterima' => 'Lamaran berhasil diterima',
                        'ditolak' => 'Lamaran belum diterima',
                        default => 'Menunggu konfirmasi perusahaan',
                    },
                    'upah' => $this->parseUpah($pekerjaan?->upah),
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

        $application = Application::create([
            'pekerjaan_id' => $pekerjaan->id,
            'user_id' => $user->id,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'message' => 'Lamaran berhasil dikirim! Menunggu konfirmasi perusahaan.',
            'data' => [
                'id' => $application->id,
                'pekerjaan_id' => $application->pekerjaan_id,
                'status' => $application->status,
                'tanggal' => $application->created_at?->toISOString(),
            ],
        ], 201);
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