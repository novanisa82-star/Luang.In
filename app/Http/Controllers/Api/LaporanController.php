<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Pekerjaan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $laporans = Laporan::with(['terlapor', 'pekerjaan'])
            ->where('pelapor_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function (Laporan $item) {
                return [
                    'id' => $item->id,
                    'kategori' => $item->kategori,
                    'kategori_label' => $item->kategori_label,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'status' => $item->status,
                    'tindakan_superadmin' => $item->tindakan_superadmin,
                    'pekerjaan_id' => $item->pekerjaan_id,
                    'nama_pekerjaan' => $item->pekerjaan?->judul,
                    'nama_terlapor' => $item->terlapor?->name,
                    'bukti_url' => $item->bukti_lampiran ? asset('storage/' . $item->bukti_lampiran) : null,
                    'tanggal' => $item->created_at?->toISOString(),
                ];
            });

        return response()->json([
            'message' => 'Daftar pengaduan berhasil diambil.',
            'data' => $laporans,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $request->validate([
            'pekerjaan_id' => 'nullable|integer|exists:pekerjaans,id',
            'terlapor_id' => 'nullable|integer|exists:users,id',
            'kategori' => 'required|in:penipuan_loker,upah_tidak_sesuai,pelanggaran_sop,kontak_palsu,lainnya',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:2000',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ], [
            'kategori.required' => 'Kategori pengaduan wajib dipilih.',
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'deskripsi.required' => 'Kronologi atau detail pengaduan wajib diisi.',
            'bukti.mimes' => 'Format bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran file bukti maksimal 4 MB.',
        ]);

        $terlaporId = $request->input('terlapor_id');
        if (!$terlaporId && $request->filled('pekerjaan_id')) {
            $pekerjaan = Pekerjaan::find($request->pekerjaan_id);
            $terlaporId = $pekerjaan?->user_id;
        }

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('laporan_bukti', 'public');
        }

        $laporan = Laporan::create([
            'pelapor_id' => $user->id,
            'nama_pelapor' => $user->name,
            'kontak_pelapor' => $user->whatsapp ?: $user->email,
            'terlapor_id' => $terlaporId,
            'pekerjaan_id' => $request->input('pekerjaan_id'),
            'kategori' => $request->input('kategori'),
            'judul' => $request->input('judul'),
            'deskripsi' => $request->input('deskripsi'),
            'bukti_lampiran' => $buktiPath,
            'status' => 'menunggu',
        ]);

        return response()->json([
            'message' => 'Pengaduan berhasil dikirim dan akan segera ditinjau oleh tim Superadmin.',
            'data' => [
                'id' => $laporan->id,
                'kategori' => $laporan->kategori,
                'kategori_label' => $laporan->kategori_label,
                'judul' => $laporan->judul,
                'status' => $laporan->status,
                'tanggal' => $laporan->created_at?->toISOString(),
            ],
        ], 201);
    }
}
