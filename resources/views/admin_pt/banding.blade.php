<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Status Suspend &amp; Aju Banding | Luang.In</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-[#FAFAFC] font-sans antialiased text-slate-900 min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" class="w-9 h-9 rounded-xl object-contain bg-[#F5F3FF] p-1 border border-[#DDD6FE]" />
                <div>
                    <span class="font-extrabold text-base text-slate-900 block leading-none">Luang<span class="text-[#6D28D9]">.In</span></span>
                    <span class="text-[11px] font-medium text-slate-500 block mt-0.5">Portal Mitra Perusahaan</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 text-xs font-bold transition">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[20px] text-emerald-600 shrink-0">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold space-y-1">
                @foreach($errors->all() as $err)
                    <p>• {{ $err }}</p>
                @endforeach
            </div>
        @endif

        <!-- Banner Status Suspend -->
        <div class="bg-white rounded-3xl border border-rose-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[26px]">block</span>
                </div>
                <div class="space-y-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-[11px] font-bold text-rose-700">
                        Akun Dinonaktifkan (Suspended)
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Akun {{ $user->name }} Sedang Ditangguhkan
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Akses pembuatan lowongan dan pengelolaan pelamar sementara ditutup hingga pengajuan banding disetujui oleh Superadmin.
                    </p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200/80 space-y-1">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-800 block">Alasan Penangguhan dari Superadmin:</span>
                <p class="text-sm font-semibold text-rose-950 leading-relaxed">
                    {{ $user->alasan_suspend ?: 'Pelanggaran ketentuan operasional atau laporan pelamar yang perlu ditindaklanjuti.' }}
                </p>
            </div>

            @if($user->banding_status === 'menunggu')
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3">
                    <span class="material-symbols-outlined text-amber-600 text-[22px] shrink-0 mt-0.5">hourglass_top</span>
                    <div class="space-y-1">
                        <p class="text-sm font-extrabold text-amber-900">Pengajuan Banding Sedang Ditinjau</p>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            Dikirim pada {{ $user->banding_diajukan_at ? \Carbon\Carbon::parse($user->banding_diajukan_at)->translatedFormat('d M Y, H:i') : '-' }} WIB. Anda dapat memperbarui penjelasan atau bukti di bawah jika diperlukan.
                        </p>
                    </div>
                </div>
            @elseif($user->banding_status === 'ditolak')
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 flex items-start gap-3">
                    <span class="material-symbols-outlined text-red-600 text-[22px] shrink-0 mt-0.5">cancel</span>
                    <div class="space-y-1">
                        <p class="text-sm font-extrabold text-red-900">Pengajuan Banding Sebelumnya Ditolak</p>
                        @if($user->catatan_banding_admin)
                            <p class="text-xs text-red-800 leading-relaxed">
                                <span class="font-bold">Catatan Superadmin:</span> {{ $user->catatan_banding_admin }}
                            </p>
                        @endif
                        <p class="text-xs text-red-700">Silakan lengkapi penjelasan dan bukti perbaikan untuk mengajukan banding kembali.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Pengajuan Banding -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Formulir Pengajuan Banding</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Jelaskan klarifikasi, penyelesaian masalah dengan pelamar, atau langkah perbaikan yang sudah dilakukan.
                </p>
            </div>

            <form action="{{ route('admin_pt.banding.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="alasan_banding" class="block text-xs font-bold text-slate-800 mb-1.5">
                        Penjelasan / Alasan Banding <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alasan_banding" name="alasan_banding" rows="4" required
                        placeholder="Contoh: Kami telah menyelesaikan pembayaran upah pekerja terkait dan melampirkan bukti transfer penyelesaian..."
                        class="w-full rounded-2xl border border-slate-200 bg-[#FAFAFC] focus:bg-white focus:border-[#6D28D9] focus:ring-2 focus:ring-purple-100 p-4 text-sm text-slate-800 outline-none transition">{{ old('alasan_banding', $user->alasan_banding) }}</textarea>
                </div>

                <div>
                    <label for="bukti_banding" class="block text-xs font-bold text-slate-800 mb-1.5">
                        Bukti Pendukung (Opsional — JPG, PNG, PDF maks. 3 MB)
                    </label>
                    <input type="file" id="bukti_banding" name="bukti_banding" accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full rounded-2xl border border-slate-200 bg-[#FAFAFC] px-4 py-3 text-xs text-slate-700 file:mr-4 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#F5F3FF] file:text-[#6D28D9] hover:file:bg-[#EDE9FE]" />
                    @if($user->bukti_banding)
                        <p class="text-xs text-slate-500 mt-1.5">
                            Bukti tersimpan saat ini:
                            <a href="{{ asset('storage/' . $user->bukti_banding) }}" target="_blank" class="text-[#6D28D9] font-bold hover:underline">Lihat Dokumen Bukti</a>
                        </p>
                    @endif
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="px-6 py-3 rounded-full bg-[#6D28D9] hover:bg-[#5B21B6] text-white text-sm font-bold shadow-sm transition inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        <span>{{ $user->banding_status === 'menunggu' ? 'Perbarui Pengajuan Banding' : 'Kirim Pengajuan Banding' }}</span>
                    </button>
                </div>
            </form>
        </div>

    </main>

</body>

</html>
