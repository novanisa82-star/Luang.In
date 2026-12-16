@extends('admin_pt.layouts.app')

@section('header-title', 'Edit Lowongan Kerja Serabutan')

@section('content')
<div class="w-full px-6 lg:px-10 py-6">
    
    <!-- 1. Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <a href="{{ route('admin_pt.lowongan.index') }}" class="text-gray-500 hover:text-purple-700 transition">Lowongan Saya</a>
        <span class="text-gray-400">&gt;</span>
        <span class="font-bold text-purple-900">Edit Lowongan</span>
    </nav>

    <!-- 2. Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl lg:text-[28px] font-extrabold text-gray-900 tracking-tight">Edit Lowongan Kerja Serabutan</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui detail pekerjaan dan titik koordinat peta untuk pelamar</p>
        </div>
        <div>
            <a href="{{ route('admin_pt.lowongan.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Kembali
            </a>
        </div>
    </div>

    <!-- 3. Grid 2 Kolom (Formulir & Pratinjau/Tips) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- KOLOM KIRI: FORMULIR INPUT (7 Kolom) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] border border-gray-100 p-6 sm:p-8">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <p class="font-semibold mb-1">Periksa kembali data formulir:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin_pt.lowongan.update', $lowongan->id) }}" method="POST" id="form-lowongan" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- 1. Judul Lowongan -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="input-judul" class="text-sm font-bold text-gray-800">
                                Judul Lowongan <span class="text-red-500">*</span>
                            </label>
                            <span class="text-xs text-gray-400">Maks. 80 karakter</span>
                        </div>
                        <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                            <span class="material-symbols-outlined text-gray-400 text-[20px]">description</span>
                            <input type="text" id="input-judul" name="judul" maxlength="80" required
                                value="{{ old('judul', $lowongan->judul) }}"
                                placeholder="contoh: Tukang Angkut Barang Pindahan Kantor"
                                class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                        </div>
                    </div>

                    <!-- 2. Deskripsi Tugas -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="input-deskripsi" class="text-sm font-bold text-gray-800">
                                Deskripsi Tugas <span class="text-red-500">*</span>
                            </label>
                            <span class="text-xs text-gray-400">Jelaskan perlengkapan &amp; kondisi</span>
                        </div>
                        <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl p-4 flex items-start gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                            <span class="material-symbols-outlined text-gray-400 text-[20px] mt-0.5">segment</span>
                            <textarea id="input-deskripsi" name="deskripsi" rows="4" required
                                placeholder="Jelaskan rincian pekerjaan, tanggung jawab, dan kondisi kerja serabutan secara jelas..."
                                class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 resize-none font-medium leading-relaxed">{{ old('deskripsi', $deskripsiBersih ?? $lowongan->deskripsi) }}</textarea>
                        </div>
                    </div>

                    <!-- 3. Lokasi Kerja & Peta Interaktif (Map, Click, Long & Lat) -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="input-lokasi" class="text-sm font-bold text-gray-800">
                                Lokasi Kerja &amp; Titik Peta <span class="text-red-500">*</span>
                            </label>
                            <button type="button" id="btn-current-location" class="text-xs font-semibold text-purple-700 hover:text-purple-900 flex items-center gap-1 transition">
                                <span class="material-symbols-outlined text-[16px]">my_location</span>
                                Gunakan Lokasi Saya
                            </button>
                        </div>
                        
                        <!-- Input Alamat Lokasi -->
                        <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition mb-3">
                            <span class="material-symbols-outlined text-gray-400 text-[20px]">location_on</span>
                            <input type="text" id="input-lokasi" name="lokasi" required
                                value="{{ old('lokasi', $lokasi ?? 'Lokasi Perusahaan') }}"
                                placeholder="contoh: Pergudangan Margomulyo Blok B-12"
                                class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                        </div>

                        <!-- Cari Lokasi di Peta -->
                        <div class="flex gap-2 mb-3">
                            <div class="flex-1 bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-3.5 py-2.5 flex items-center gap-2 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                                <span class="material-symbols-outlined text-gray-400 text-[18px]">search</span>
                                <input type="text" id="input-search-map"
                                    placeholder="Cari nama jalan, kecamatan, atau kota di peta..."
                                    class="w-full bg-transparent text-xs sm:text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                            </div>
                            <button type="button" id="btn-search-map"
                                class="px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold transition shrink-0 flex items-center gap-1.5">
                                <span>Cari di Peta</span>
                            </button>
                        </div>

                        <!-- Peta Interaktif Leaflet -->
                        <div class="rounded-xl overflow-hidden border border-gray-200 shadow-sm relative">
                            <div id="map" class="w-full h-64 z-10"></div>
                            <button type="button" id="btn-map-my-location" title="Pusatkan peta ke lokasi saya"
                                class="absolute top-2.5 right-2.5 z-20 bg-white/95 hover:bg-purple-50 text-purple-700 border border-gray-200 shadow-sm px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition">
                                <span class="material-symbols-outlined text-[16px]">my_location</span>
                                <span>Lokasi Saya</span>
                            </button>
                            <div class="absolute bottom-2 left-2 z-20 bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg text-[11px] text-gray-600 font-medium border border-gray-200 shadow-sm pointer-events-none flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-purple-600">touch_app</span>
                                <span>Klik pada peta atau geser pin untuk mengubah koordinat</span>
                            </div>
                        </div>

                        <!-- Grid Latitude & Longitude Inputs -->
                        <div class="grid grid-cols-2 gap-3 mt-3">
                            <div>
                                <label for="input-latitude" class="block text-[11px] font-bold text-gray-600 mb-1">
                                    Latitude (Garis Lintang)
                                </label>
                                <div class="bg-[#f8f9fa] border border-gray-200 rounded-lg px-3 py-2 flex items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-gray-400">LAT:</span>
                                    <input type="text" id="input-latitude" name="latitude" required
                                        value="{{ old('latitude', $lowongan->latitude ?? '-6.200000') }}"
                                        class="w-full bg-transparent text-xs font-mono font-semibold text-gray-800 focus:outline-none">
                                </div>
                            </div>
                            <div>
                                <label for="input-longitude" class="block text-[11px] font-bold text-gray-600 mb-1">
                                    Longitude (Garis Bujur)
                                </label>
                                <div class="bg-[#f8f9fa] border border-gray-200 rounded-lg px-3 py-2 flex items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-gray-400">LNG:</span>
                                    <input type="text" id="input-longitude" name="longitude" required
                                        value="{{ old('longitude', $lowongan->longitude ?? '106.816666') }}"
                                        class="w-full bg-transparent text-xs font-mono font-semibold text-gray-800 focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Grid Upah, Durasi & Kuota Pekerja -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="input-upah" class="block text-sm font-bold text-gray-800 mb-2">
                                Upah / Pembayaran <span class="text-red-500">*</span>
                            </label>
                            <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                                <span class="material-symbols-outlined text-gray-400 text-[20px]">payments</span>
                                <input type="text" id="input-upah" name="upah" required
                                    value="{{ old('upah', $lowongan->upah) }}"
                                    placeholder="contoh: 150000"
                                    class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                            </div>
                        </div>
                        <div>
                            <label for="input-durasi" class="block text-sm font-bold text-gray-800 mb-2">
                                Durasi Kerja (Shift) <span class="text-red-500">*</span>
                            </label>
                            <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                                <span class="material-symbols-outlined text-gray-400 text-[20px]">schedule</span>
                                <input type="text" id="input-durasi" name="durasi" required
                                    value="{{ old('durasi', $lowongan->durasi) }}"
                                    placeholder="contoh: 1 Hari (08.00 - 16.00)"
                                    class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                            </div>
                        </div>
                        <div>
                            <label for="input-kuota" class="block text-sm font-bold text-gray-800 mb-2">
                                Jumlah Pekerja (Kuota) <span class="text-red-500">*</span>
                            </label>
                            <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                                <span class="material-symbols-outlined text-gray-400 text-[20px]">group</span>
                                <input type="number" id="input-kuota" name="kuota" min="1" required
                                    value="{{ old('kuota', $lowongan->kuota ?? 1) }}"
                                    placeholder="contoh: 3"
                                    class="w-full bg-transparent text-sm text-gray-800 focus:outline-none placeholder:text-gray-400 font-medium">
                            </div>
                        </div>
                    </div>

                    <!-- Batas Waktu Pembukaan Lowongan (Deadline) -->
                    <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="input-deadline" class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-amber-600 text-[18px]">timer</span>
                                <span>Batas Waktu Pembukaan Lowongan (Kadaluarsa)</span>
                            </label>
                            @if($lowongan->is_expired)
                                <span class="text-[11px] text-red-700 font-bold bg-red-100 px-2.5 py-0.5 rounded-full">
                                    Kadaluarsa / Lewat Batas
                                </span>
                            @else
                                <span class="text-[11px] text-emerald-700 font-bold bg-emerald-100 px-2.5 py-0.5 rounded-full">
                                    {{ $lowongan->sisa_waktu }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500">
                            Perpanjang atau ubah batas waktu pembukaan pendaftaran bagi pelamar.
                        </p>
                        
                        <!-- Pilihan Cepat Preset Waktu -->
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <span class="text-xs font-semibold text-gray-600 mr-1">Perpanjang cepat:</span>
                            <button type="button" onclick="setDeadlinePreset(12)"
                                class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-semibold text-gray-700 hover:bg-amber-100 transition shadow-2xs">
                                +12 Jam
                            </button>
                            <button type="button" onclick="setDeadlinePreset(24)"
                                class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-semibold text-gray-700 hover:bg-amber-100 transition shadow-2xs">
                                +1 Hari
                            </button>
                            <button type="button" onclick="setDeadlinePreset(72)"
                                class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-semibold text-gray-700 hover:bg-amber-100 transition shadow-2xs">
                                +3 Hari
                            </button>
                            <button type="button" onclick="setDeadlinePreset(168)"
                                class="px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-semibold text-gray-700 hover:bg-amber-100 transition shadow-2xs">
                                +7 Hari
                            </button>
                        </div>

                        <!-- Input Datetime -->
                        <div class="bg-white border border-amber-300 rounded-xl px-4 py-2.5 flex items-center gap-3 focus-within:ring-2 focus-within:ring-amber-200 transition">
                            <span class="material-symbols-outlined text-amber-600 text-[20px]">event</span>
                            <input type="datetime-local" id="input-deadline" name="deadline_pendaftaran"
                                value="{{ old('deadline_pendaftaran', $lowongan->deadline_pendaftaran ? $lowongan->deadline_pendaftaran->format('Y-m-d\TH:i') : '') }}"
                                class="w-full bg-transparent text-sm text-gray-800 focus:outline-none font-medium">
                        </div>
                    </div>

                    <!-- 5. Status Lowongan -->
                    <div>
                        <label for="status_loker" class="block text-sm font-bold text-gray-800 mb-2">
                            Status Lowongan
                        </label>
                        <div class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl px-4 py-3 flex items-center gap-3 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                            <span class="material-symbols-outlined text-gray-400 text-[20px]">toggle_on</span>
                            <select id="status_loker" name="status_loker" class="w-full bg-transparent text-sm text-gray-800 focus:outline-none font-medium">
                                <option value="aktif" {{ old('status_loker', $lowongan->status_loker) === 'aktif' ? 'selected' : '' }}>Aktif (Menerima Lamaran)</option>
                                <option value="ditutup" {{ old('status_loker', $lowongan->status_loker) === 'ditutup' ? 'selected' : '' }}>Ditutup (Draf / Nonaktif)</option>
                            </select>
                        </div>
                    </div>

                    <!-- 6. Skill yang Dibutuhkan -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-sm font-bold text-gray-800">Skill yang Dibutuhkan</label>
                            <span class="text-xs text-gray-400">Tekan Enter untuk menambah</span>
                        </div>
                        <div id="skills-container" class="bg-[#f8f9fa] border border-gray-200/90 rounded-xl p-3 min-h-[85px] flex flex-wrap items-center gap-2 focus-within:bg-white focus-within:border-purple-600 focus-within:ring-2 focus-within:ring-purple-100 transition">
                            @php
                                $existingSkills = array_filter(array_map('trim', explode(',', $skills ?? 'Fisik Kuat, Tepat Waktu')));
                            @endphp
                            @foreach($existingSkills as $skill)
                                <span class="tag-chip inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#ede9fe] text-[#6b21a8] text-xs font-semibold">
                                    <span class="material-symbols-outlined text-[14px]">local_offer</span>
                                    <span>{{ $skill }}</span>
                                    <button type="button" onclick="removeTag(this, '{{ $skill }}')" class="text-purple-400 hover:text-purple-800 ml-1 font-bold">&times;</button>
                                </span>
                            @endforeach
                            <!-- Input Tambah Tag -->
                            <input type="text" id="skill-input" placeholder="+ Tambah skill lalu tekan Enter"
                                class="bg-transparent text-xs text-gray-700 focus:outline-none placeholder:text-gray-400 py-1 min-w-[200px] flex-1">
                        </div>
                        <input type="hidden" name="skills" id="skills-hidden" value="{{ implode(', ', $existingSkills) }}">
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100">
                        <a href="{{ route('admin_pt.lowongan.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-sm font-bold shadow-md shadow-purple-600/25 transition">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- KOLOM KANAN: PRATINJAU KARTU PUBLIK (5 Kolom) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Card Pratinjau Publik -->
            <div>
                <div class="flex items-center justify-between mb-3 px-1">
                    <span class="text-[11px] font-bold tracking-wider text-gray-500 uppercase">PRATINJAU KARTU PUBLIK</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif Cepat
                    </span>
                </div>

                <div class="bg-white border border-gray-200/90 rounded-2xl p-6 shadow-sm">
                    <!-- Top Info -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#5b21b6] text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'MB', 0, 2)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-gray-900 leading-tight">
                                    {{ auth()->user()->name ?? 'PT Maju Bersama' }}
                                </h4>
                                <p class="text-[11px] text-gray-400 mt-0.5">Baru saja</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-100 text-[11px] font-bold shrink-0">
                            Harian
                        </span>
                    </div>

                    <!-- Job Title Preview -->
                    <h3 id="preview-judul" class="font-bold text-gray-900 text-base mt-4 leading-snug">
                        {{ $lowongan->judul }}
                    </h3>

                    <!-- Job Snippet Preview -->
                    <p id="preview-deskripsi" class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit($deskripsiBersih ?? $lowongan->deskripsi, 100) }}
                    </p>

                    <!-- Meta Details -->
                    <div class="mt-4 space-y-2.5 text-xs text-gray-600 border-t border-gray-100 pt-3.5">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#7c3aed] text-[17px] shrink-0">location_on</span>
                            <span id="preview-lokasi" class="truncate font-medium text-gray-700">{{ $lokasi ?: 'Pergudangan Margomulyo Blok B-12,...' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-emerald-600 text-[17px] shrink-0">payments</span>
                            <span id="preview-upah" class="font-bold text-emerald-700">Rp {{ number_format((float)$lowongan->upah, 0, ',', '.') }} / hari</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-gray-400 text-[17px] shrink-0">schedule</span>
                            <span id="preview-durasi" class="truncate font-medium text-gray-600">{{ $lowongan->durasi }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-purple-700 font-mono pl-6">
                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                            <span id="preview-koordinat">[{{ number_format((float)($lowongan->latitude ?? -6.200000), 6) }}, {{ number_format((float)($lowongan->longitude ?? 106.816666), 6) }}]</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Tips -->
            <div class="bg-[#fcf8ff] border border-purple-100/90 rounded-2xl p-5 space-y-3">
                <div class="flex items-center gap-2 text-[#6b21a8] font-bold text-sm">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    <span>Informasi Titik Lokasi Peta</span>
                </div>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Titik koordinat (Latitude &amp; Longitude) akan digunakan oleh aplikasi pekerja untuk menghitung jarak pelamar ke tempat kerja dan navigasi Google Maps.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. Live update pratinjau kartu publik ---
        const inputJudul = document.getElementById('input-judul');
        const inputDeskripsi = document.getElementById('input-deskripsi');
        const inputLokasi = document.getElementById('input-lokasi');
        const inputUpah = document.getElementById('input-upah');
        const inputDurasi = document.getElementById('input-durasi');

        const previewJudul = document.getElementById('preview-judul');
        const previewDeskripsi = document.getElementById('preview-deskripsi');
        const previewLokasi = document.getElementById('preview-lokasi');
        const previewUpah = document.getElementById('preview-upah');
        const previewDurasi = document.getElementById('preview-durasi');
        const previewKoordinat = document.getElementById('preview-koordinat');

        function formatRupiah(val) {
            const num = val.toString().replace(/[^0-9]/g, '');
            if (!num) return 'Rp 0 / hari';
            return 'Rp ' + parseInt(num, 10).toLocaleString('id-ID') + ' / hari';
        }

        inputJudul.addEventListener('input', function() {
            previewJudul.textContent = this.value.trim() || 'Judul Lowongan';
        });

        inputDeskripsi.addEventListener('input', function() {
            previewDeskripsi.textContent = this.value.trim() || 'Deskripsi rincian pekerjaan...';
        });

        inputLokasi.addEventListener('input', function() {
            previewLokasi.textContent = this.value.trim() || 'Lokasi pekerjaan';
        });

        inputUpah.addEventListener('input', function() {
            previewUpah.textContent = formatRupiah(this.value);
        });

        inputDurasi.addEventListener('input', function() {
            previewDurasi.textContent = this.value.trim() || 'Durasi kerja';
        });

        // --- 2. Leaflet Map Interactive (Click & Drag for Lat/Long) ---
        const inputLat = document.getElementById('input-latitude');
        const inputLng = document.getElementById('input-longitude');

        let initialLat = parseFloat(inputLat.value) || -6.200000;
        let initialLng = parseFloat(inputLng.value) || 106.816666;

        const map = L.map('map').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        function updateCoordinates(lat, lng) {
            inputLat.value = lat.toFixed(6);
            inputLng.value = lng.toFixed(6);
            if (previewKoordinat) {
                previewKoordinat.textContent = `[${lat.toFixed(6)}, ${lng.toFixed(6)}]`;
            }
        }

        // Event saat klik pada peta
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            updateCoordinates(lat, lng);
        });

        // Event saat marker digeser
        marker.on('dragend', function(e) {
            const pos = marker.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
        });

        // Event perubahan manual input Lat/Long
        inputLat.addEventListener('change', function() {
            const lat = parseFloat(this.value);
            const lng = parseFloat(inputLng.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                marker.setLatLng([lat, lng]);
                map.panTo([lat, lng]);
                updateCoordinates(lat, lng);
            }
        });

        inputLng.addEventListener('change', function() {
            const lat = parseFloat(inputLat.value);
            const lng = parseFloat(this.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                marker.setLatLng([lat, lng]);
                map.panTo([lat, lng]);
                updateCoordinates(lat, lng);
            }
        });

        // Cari Alamat di Peta (Nominatim OpenStreetMap)
        const inputSearchMap = document.getElementById('input-search-map');
        const btnSearchMap = document.getElementById('btn-search-map');

        function searchMapLocation() {
            if (!inputSearchMap) return;
            const query = inputSearchMap.value.trim();
            if (!query) return;

            const origText = btnSearchMap ? btnSearchMap.innerHTML : '';
            if (btnSearchMap) {
                btnSearchMap.disabled = true;
                btnSearchMap.innerHTML = '<span>Mencari...</span>';
            }

            fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&countrycodes=id&limit=1&q=${encodeURIComponent(query)}`)
                .then(r => r.json())
                .then(results => {
                    if (results && results.length > 0) {
                        const lat = parseFloat(results[0].lat);
                        const lng = parseFloat(results[0].lon);
                        marker.setLatLng([lat, lng]);
                        map.setView([lat, lng], 15);
                        updateCoordinates(lat, lng);

                        const inputLokasi = document.getElementById('input-lokasi');
                        if (inputLokasi && !inputLokasi.value.trim()) {
                            inputLokasi.value = results[0].display_name;
                            inputLokasi.dispatchEvent(new Event('input'));
                        }
                    } else {
                        alert('Lokasi "' + query + '" tidak ditemukan. Coba gunakan nama kecamatan atau kota terdekat.');
                    }
                })
                .catch(() => {
                    alert('Gagal mencari lokasi di peta. Pastikan koneksi internet aktif.');
                })
                .finally(() => {
                    if (btnSearchMap) {
                        btnSearchMap.disabled = false;
                        btnSearchMap.innerHTML = origText;
                    }
                });
        }

        if (btnSearchMap) {
            btnSearchMap.addEventListener('click', searchMapLocation);
        }
        if (inputSearchMap) {
            inputSearchMap.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchMapLocation();
                }
            });
        }

        // Tombol Gunakan Lokasi GPS Saya (Header & Floating di Map + Fallback IP untuk HTTP)
        const btnGps = document.getElementById('btn-current-location');
        const btnMapGps = document.getElementById('btn-map-my-location');

        function applyLocatedPosition(lat, lng, fallbackName, triggerBtn, defaultHtml, statusText) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 15);
            updateCoordinates(lat, lng);

            const inputLokasi = document.getElementById('input-lokasi');
            if (inputLokasi && !inputLokasi.value.trim()) {
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                    .then(r => r.ok ? r.json() : null)
                    .then(geo => {
                        if (geo && geo.display_name && !inputLokasi.value.trim()) {
                            inputLokasi.value = geo.display_name;
                            inputLokasi.dispatchEvent(new Event('input'));
                        } else if (fallbackName && !inputLokasi.value.trim()) {
                            inputLokasi.value = fallbackName;
                            inputLokasi.dispatchEvent(new Event('input'));
                        }
                    })
                    .catch(() => {
                        if (fallbackName && !inputLokasi.value.trim()) {
                            inputLokasi.value = fallbackName;
                            inputLokasi.dispatchEvent(new Event('input'));
                        }
                    });
            }

            if (triggerBtn) {
                triggerBtn.disabled = false;
                triggerBtn.innerHTML = `<span class="material-symbols-outlined text-[16px]">check</span> <span>${statusText}</span>`;
                setTimeout(() => {
                    triggerBtn.innerHTML = defaultHtml;
                }, 2500);
            }
        }

        function fallbackIpLocation(triggerBtn, defaultHtml) {
            fetch('https://get.geojs.io/v1/ip/geo.json')
                .then(r => r.ok ? r.json() : null)
                .then(geo => {
                    if (geo && geo.latitude && geo.longitude) {
                        const lat = parseFloat(geo.latitude);
                        const lng = parseFloat(geo.longitude);
                        const city = [geo.city, geo.region, geo.country].filter(Boolean).join(', ');
                        applyLocatedPosition(lat, lng, city, triggerBtn, defaultHtml, 'Perkiraan Kota');
                    } else {
                        throw new Error('Data IP kosong');
                    }
                })
                .catch(() => {
                    alert('Lokasi GPS diblokir browser (biasanya karena akses HTTP atau izin lokasi dimatikan). Silakan gunakan kolom "Cari di Peta" atau klik langsung pada peta.');
                    if (triggerBtn) {
                        triggerBtn.disabled = false;
                        triggerBtn.innerHTML = defaultHtml;
                    }
                });
        }

        function handleUseMyLocation(triggerBtn, defaultHtml) {
            if (triggerBtn) {
                triggerBtn.disabled = true;
                triggerBtn.innerHTML = '<span class="material-symbols-outlined text-[16px] animate-spin">sync</span> <span>Mencari...</span>';
            }

            if (window.isSecureContext && navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        applyLocatedPosition(pos.coords.latitude, pos.coords.longitude, '', triggerBtn, defaultHtml, 'Lokasi Ditemukan');
                    },
                    function() {
                        fallbackIpLocation(triggerBtn, defaultHtml);
                    },
                    { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }
                );
            } else {
                fallbackIpLocation(triggerBtn, defaultHtml);
            }
        }

        if (btnGps) {
            const defaultTopHtml = btnGps.innerHTML;
            btnGps.addEventListener('click', () => handleUseMyLocation(btnGps, defaultTopHtml));
        }
        if (btnMapGps) {
            const defaultMapHtml = btnMapGps.innerHTML;
            btnMapGps.addEventListener('click', () => handleUseMyLocation(btnMapGps, defaultMapHtml));
        }

        // --- 3. Pengelolaan tags skill ---
        const skillInput = document.getElementById('skill-input');
        const skillsContainer = document.getElementById('skills-container');
        const skillsHidden = document.getElementById('skills-hidden');
        let skills = skillsHidden.value ? skillsHidden.value.split(',').map(s => s.trim()).filter(Boolean) : [];

        function updateHiddenInput() {
            skillsHidden.value = skills.join(', ');
        }

        window.removeTag = function(button, tagText) {
            skills = skills.filter(s => s !== tagText);
            button.closest('.tag-chip').remove();
            updateHiddenInput();
        };

        skillInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const newTag = this.value.trim();
                if (newTag && !skills.includes(newTag)) {
                    skills.push(newTag);
                    updateHiddenInput();

                    const span = document.createElement('span');
                    span.className = 'tag-chip inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#ede9fe] text-[#6b21a8] text-xs font-semibold';
                    span.innerHTML = `<span class="material-symbols-outlined text-[14px]">local_offer</span><span>${newTag}</span><button type="button" onclick="removeTag(this, '${newTag}')" class="text-purple-400 hover:text-purple-800 ml-1 font-bold">&times;</button>`;
                    skillsContainer.insertBefore(span, skillInput);
                    this.value = '';
                }
            }
        });
        window.setDeadlinePreset = function(hours) {
            const now = new Date();
            now.setHours(now.getHours() + hours);
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const inputDeadline = document.getElementById('input-deadline');
            if (inputDeadline) {
                inputDeadline.value = `${year}-${month}-${day}T${h}:${m}`;
            }
        };
    });
</script>
@endpush
