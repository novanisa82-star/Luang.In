<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pekerjaan;
use App\Models\Laporan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private function ensureSchemaReady()
    {
        // Pastikan kolom suspension pada users sudah ada
        if (!Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function ($table) {
                $table->boolean('is_suspended')->default(false)->after('status_verifikasi_pt');
                $table->text('alasan_suspend')->nullable()->after('is_suspended');
            });
        }

        // Pastikan kolom verifikasi legalitas PT sudah ada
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

    public function index()
    {
        $this->ensureSchemaReady();

        $pendingPT = User::where('role', 'admin_pt')->where('status_verifikasi_pt', 'menunggu')->latest()->get();
        $pendingPekerjaan = Pekerjaan::where('status_moderasi', 'menunggu')->with('user')->get();
        
        $laporanPendingCount = 0;
        $totalLaporanCount = 0;
        if (Schema::hasTable('laporans')) {
            $laporanPendingCount = Laporan::where('status', 'menunggu')->count();
            $totalLaporanCount = Laporan::count();
        }

        $totalPTBermasalahCount = User::where('role', 'admin_pt')->where('is_suspended', true)->count();

        return view('superadmin.dashboard', compact(
            'pendingPT',
            'pendingPekerjaan',
            'laporanPendingCount',
            'totalLaporanCount',
            'totalPTBermasalahCount'
        ));
    }

    // Proses verifikasi akun PT baru (Terima / Tolak beserta alasan)
    public function prosesVerifikasiPT(Request $request, $id)
    {
        $this->ensureSchemaReady();

        $request->validate([
            'status' => 'required|in:terverifikasi,ditolak',
            'alasan_penolakan_pt' => 'nullable|string|max:1000',
        ]);

        $user = User::where('role', 'admin_pt')->findOrFail($id);
        $user->status_verifikasi_pt = $request->input('status'); // 'terverifikasi' atau 'ditolak'

        if ($user->status_verifikasi_pt === 'ditolak') {
            $user->alasan_penolakan_pt = $request->input('alasan_penolakan_pt');
        } else {
            $user->alasan_penolakan_pt = null;
        }

        $user->save();

        return back()->with('success', "Status verifikasi PT {$user->name} berhasil diperbarui menjadi {$user->status_verifikasi_pt}.");
    }

    // Preview / unduh dokumen privat milik PT (Khusus Superadmin)
    public function lihatDokumenPT($id, $jenis)
    {
        $this->ensureSchemaReady();

        $user = User::where('role', 'admin_pt')->findOrFail($id);

        $path = match ($jenis) {
            'legalitas' => $user->dokumen_legalitas,
            'pic' => $user->dokumen_pic,
            default => null,
        };

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($path));
    }

    // Proses moderasi lowongan pekerjaan (Disetujui / Ditolak)
    public function prosesModerasiPekerjaan(Request $request, $id)
    {
        $pekerjaan = Pekerjaan::findOrFail($id);
        $pekerjaan->status_moderasi = $request->input('status_moderasi'); // 'disetujui' atau 'ditolak'
        $pekerjaan->save();

        return back()->with('success', "Status moderasi lowongan '{$pekerjaan->judul}' berhasil diperbarui menjadi {$pekerjaan->status_moderasi}.");
    }
}
