<?php

namespace App\Http\Controllers\AdminPt;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BandingController extends Controller
{
    /**
     * Halaman status suspend dan formulir pengajuan banding untuk Admin PT.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin_pt') {
            return redirect()->route('login');
        }

        if (!$user->is_suspended) {
            return redirect()->route('admin_pt.dashboard');
        }

        return view('admin_pt.banding', compact('user'));
    }

    /**
     * Simpan pengajuan banding dari Admin PT yang disuspend.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin_pt' || !$user->is_suspended) {
            return redirect()->route('admin_pt.dashboard');
        }

        $data = $request->validate([
            'alasan_banding' => ['required', 'string', 'min:15', 'max:2000'],
            'bukti_banding' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], [
            'alasan_banding.required' => 'Penjelasan / alasan banding wajib diisi.',
            'alasan_banding.min' => 'Jelaskan kronologi atau perbaikan minimal 15 karakter.',
            'bukti_banding.mimes' => 'Bukti pendukung harus berformat JPG, PNG, atau PDF.',
            'bukti_banding.max' => 'Ukuran file bukti maksimal 3 MB.',
        ]);

        if ($request->hasFile('bukti_banding')) {
            if ($user->bukti_banding) {
                Storage::disk('public')->delete($user->bukti_banding);
            }
            $user->bukti_banding = $request->file('bukti_banding')->store('banding_pt', 'public');
        }

        $user->alasan_banding = $data['alasan_banding'];
        $user->banding_status = 'menunggu';
        $user->catatan_banding_admin = null;
        $user->banding_diajukan_at = now();
        $user->save();

        return back()->with('success', 'Pengajuan banding berhasil dikirim. Tim Superadmin akan meninjau permohonan Anda.');
    }

    /**
     * Kirim klarifikasi PT atas laporan pengaduan aktif sebelum terkena suspend.
     */
    public function kirimKlarifikasi(Request $request, $id)
    {
        $user = Auth::user();

        $laporan = Laporan::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('terlapor_id', $user->id)
                  ->orWhereHas('pekerjaan', function ($pq) use ($user) {
                      $pq->where('user_id', $user->id);
                  });
            })
            ->firstOrFail();

        $data = $request->validate([
            'klarifikasi_pt' => ['required', 'string', 'min:10', 'max:1500'],
            'bukti_klarifikasi_pt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], [
            'klarifikasi_pt.required' => 'Isi klarifikasi wajib diisi.',
            'klarifikasi_pt.min' => 'Klarifikasi minimal 10 karakter.',
            'bukti_klarifikasi_pt.mimes' => 'Bukti klarifikasi harus berformat JPG, PNG, atau PDF.',
            'bukti_klarifikasi_pt.max' => 'Ukuran file bukti maksimal 3 MB.',
        ]);

        if ($request->hasFile('bukti_klarifikasi_pt')) {
            if ($laporan->bukti_klarifikasi_pt) {
                Storage::disk('public')->delete($laporan->bukti_klarifikasi_pt);
            }
            $laporan->bukti_klarifikasi_pt = $request->file('bukti_klarifikasi_pt')->store('klarifikasi_pt', 'public');
        }

        $laporan->klarifikasi_pt = $data['klarifikasi_pt'];
        $laporan->klarifikasi_pt_at = now();
        $laporan->save();

        return back()->with('success', "Klarifikasi untuk laporan #LAP-{$laporan->id} berhasil dikirim ke Superadmin.");
    }
}
