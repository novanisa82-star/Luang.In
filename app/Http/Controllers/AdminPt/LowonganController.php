<?php

namespace App\Http\Controllers\AdminPt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pekerjaan;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    public function index()
    {
        // Otomatis hapus lowongan yang lewat batas pendaftaran jika belum ada pelamar,
        // atau tutup otomatis jika sudah ada pelamar agar riwayat lamaran tetap terjaga.
        Pekerjaan::where('user_id', Auth::id())
            ->whereNotNull('deadline_pendaftaran')
            ->where('deadline_pendaftaran', '<=', now())
            ->doesntHave('applications')
            ->delete();

        Pekerjaan::where('user_id', Auth::id())
            ->where('status_loker', 'aktif')
            ->whereNotNull('deadline_pendaftaran')
            ->where('deadline_pendaftaran', '<=', now())
            ->update(['status_loker' => 'ditutup']);

        // Mengambil data lowongan berdasarkan perusahaan yang sedang login
        $lowongans = Pekerjaan::where('user_id', Auth::id())->latest()->paginate(10);
        
        return view('admin_pt.lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        return view('admin_pt.lowongan.create');
    }

    public function store(Request $request)
    {
        // Bersihkan input upah jika diformat (misal: "Rp 150.000" menjadi 150000)
        if ($request->filled('upah')) {
            $cleanedUpah = preg_replace('/[^0-9]/', '', (string)$request->upah);
            $request->merge(['upah' => $cleanedUpah ?: 0]);
        }

        // Validasi data input lowongan baru
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'upah' => 'required|numeric',
            'durasi' => 'required|string',
            'kuota' => 'nullable|integer|min:1',
            'lokasi' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $deskripsiLengkap = $request->deskripsi ?? '-';
        if ($request->filled('lokasi')) {
            $deskripsiLengkap .= "\n\nLokasi: " . $request->lokasi;
        }
        if ($request->filled('skills')) {
            $skills = is_array($request->skills) ? implode(', ', $request->skills) : $request->skills;
            $deskripsiLengkap .= "\nSkill yang dibutuhkan: " . $skills;
        }

        $isDraft = $request->input('action') === 'draft';

        $deadline = null;
        if ($request->filled('deadline_pendaftaran')) {
            try {
                $deadline = \Carbon\Carbon::parse($request->deadline_pendaftaran);
            } catch (\Exception $e) {
                $deadline = null;
            }
        } elseif ($request->filled('durasi_buka')) {
            $deadline = match ($request->durasi_buka) {
                '6_jam' => now()->addHours(6),
                '12_jam' => now()->addHours(12),
                '1_hari' => now()->addDay(),
                '2_hari' => now()->addDays(2),
                '3_hari' => now()->addDays(3),
                '7_hari' => now()->addDays(7),
                default => null,
            };
        }

        Pekerjaan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $deskripsiLengkap,
            'latitude' => $request->latitude ?? -6.200000,
            'longitude' => $request->longitude ?? 106.816666,
            'upah' => $request->upah,
            'durasi' => $request->durasi,
            'kuota' => max(1, (int) $request->input('kuota', 1)),
            'deadline_pendaftaran' => $deadline,
            'status_moderasi' => $isDraft ? 'menunggu' : 'menunggu',
            'status_loker' => $isDraft ? 'ditutup' : 'aktif',
        ]);

        $pesan = $isDraft ? 'Lowongan berhasil disimpan sebagai draf.' : 'Lowongan berhasil ditayangkan dan menunggu verifikasi.';
        return redirect()->route('admin_pt.lowongan.index')->with('success', $pesan);
    }

    public function show($id)
    {
        $lowongan = Pekerjaan::where('user_id', Auth::id())->with('applications.user')->findOrFail($id);
        return view('admin_pt.lowongan.show', compact('lowongan'));
    }

    public function edit($id)
    {
        $lowongan = Pekerjaan::where('user_id', Auth::id())->findOrFail($id);
        
        // Ekstrak lokasi & skills dari deskripsi jika ada
        $deskripsiTeks = $lowongan->deskripsi ?? '';
        $lokasi = '';
        $skills = '';

        if (preg_match('/Lokasi:\s*(.*?)(\n|$)/i', $deskripsiTeks, $matches)) {
            $lokasi = trim($matches[1]);
        }
        if (preg_match('/Skill yang dibutuhkan:\s*(.*?)(\n|$)/i', $deskripsiTeks, $matches)) {
            $skills = trim($matches[1]);
        }

        // Hapus teks lokasi dan skill dari deskripsi agar textarea bersih
        $deskripsiBersih = preg_replace('/(\n\n)?Lokasi:\s*(.*?)(\n|$)/i', '', $deskripsiTeks);
        $deskripsiBersih = preg_replace('/(\n\n)?Skill yang dibutuhkan:\s*(.*?)(\n|$)/i', '', $deskripsiBersih);
        $deskripsiBersih = trim($deskripsiBersih);

        return view('admin_pt.lowongan.edit', compact('lowongan', 'lokasi', 'skills', 'deskripsiBersih'));
    }

    public function update(Request $request, $id)
    {
        // Bersihkan input upah jika diformat
        if ($request->filled('upah')) {
            $cleanedUpah = preg_replace('/[^0-9]/', '', (string)$request->upah);
            $request->merge(['upah' => $cleanedUpah ?: 0]);
        }

        // Validasi data input lowongan yang diperbarui
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'upah' => 'required|numeric',
            'durasi' => 'required|string',
            'kuota' => 'nullable|integer|min:1',
            'lokasi' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:255',
            'status_loker' => 'nullable|in:aktif,ditutup',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $lowongan = Pekerjaan::where('user_id', Auth::id())->findOrFail($id);

        $deskripsiLengkap = $request->deskripsi ?? '-';
        if ($request->filled('lokasi')) {
            $deskripsiLengkap .= "\n\nLokasi: " . $request->lokasi;
        }
        if ($request->filled('skills')) {
            $skills = is_array($request->skills) ? implode(', ', $request->skills) : $request->skills;
            $deskripsiLengkap .= "\nSkill yang dibutuhkan: " . $skills;
        }

        $deadline = $lowongan->deadline_pendaftaran;
        if ($request->filled('deadline_pendaftaran')) {
            try {
                $deadline = \Carbon\Carbon::parse($request->deadline_pendaftaran);
            } catch (\Exception $e) {
                // biarkan nilai lama
            }
        } elseif ($request->filled('durasi_buka')) {
            $deadline = match ($request->durasi_buka) {
                '6_jam' => now()->addHours(6),
                '12_jam' => now()->addHours(12),
                '1_hari' => now()->addDay(),
                '2_hari' => now()->addDays(2),
                '3_hari' => now()->addDays(3),
                '7_hari' => now()->addDays(7),
                default => $lowongan->deadline_pendaftaran,
            };
        }

        $lowongan->update([
            'judul' => $request->judul,
            'deskripsi' => $deskripsiLengkap,
            'latitude' => $request->latitude ?? $lowongan->latitude ?? -6.200000,
            'longitude' => $request->longitude ?? $lowongan->longitude ?? 106.816666,
            'upah' => $request->upah,
            'durasi' => $request->durasi,
            'kuota' => max(1, (int) $request->input('kuota', 1)),
            'deadline_pendaftaran' => $deadline,
            'status_loker' => $request->input('status_loker', $lowongan->status_loker ?? 'aktif'),
        ]);

        return redirect()->route('admin_pt.lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lowongan = Pekerjaan::where('user_id', Auth::id())->findOrFail($id);
        $lowongan->delete();

        return redirect()->route('admin_pt.lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}