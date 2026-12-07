<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Perusahaan (Admin PT) - Luang.In</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#fcf9f8] font-sans antialiased text-gray-800 min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-100 p-6 sm:p-10 my-8"
         data-aos="zoom-in-up" data-aos-duration="700">

        <!-- Logo & Header -->
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#6b21a8] text-white shadow-md mb-4 hover:scale-105 transition-transform">
                <span class="material-symbols-outlined text-[28px]">domain</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Pendaftaran Mitra Perusahaan
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1.5">
                Lengkapi 3 langkah verifikasi untuk menjaga keamanan & kepercayaan pencari kerja
            </p>
        </div>

        <!-- Stepper Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between relative">
                <div class="absolute left-0 right-0 top-5 h-0.5 bg-gray-200 -z-0 mx-8"></div>
                <div id="progressBar" class="absolute left-0 top-5 h-0.5 bg-[#6b21a8] -z-0 mx-8 transition-all duration-300" style="width: 0%;"></div>

                <!-- Step 1 -->
                <button type="button" onclick="goToStep(1)" class="relative z-10 flex flex-col items-center gap-1.5 focus:outline-none">
                    <div id="stepBadge1" class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-[#6b21a8] text-white shadow-sm ring-4 ring-purple-100 transition">1</div>
                    <span id="stepLabel1" class="text-[11px] font-bold text-[#6b21a8]">Data PIC</span>
                </button>

                <!-- Step 2 -->
                <button type="button" onclick="goToStep(2)" class="relative z-10 flex flex-col items-center gap-1.5 focus:outline-none">
                    <div id="stepBadge2" class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-gray-100 text-gray-500 border border-gray-200 transition">2</div>
                    <span id="stepLabel2" class="text-[11px] font-semibold text-gray-400">Profil Usaha</span>
                </button>

                <!-- Step 3 -->
                <button type="button" onclick="goToStep(3)" class="relative z-10 flex flex-col items-center gap-1.5 focus:outline-none">
                    <div id="stepBadge3" class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-gray-100 text-gray-500 border border-gray-200 transition">3</div>
                    <span id="stepLabel3" class="text-[11px] font-semibold text-gray-400">Verifikasi</span>
                </button>
            </div>
        </div>

        <!-- Notifikasi Error Validasi Server -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm shadow-sm flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] text-red-500 shrink-0 mt-0.5">error</span>
                <div class="space-y-1">
                    <p class="font-bold">Mohon periksa kembali data berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Notifikasi Error Client-side per Step -->
        <div id="stepAlert" class="hidden mb-5 p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs sm:text-sm flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px] text-amber-600 shrink-0">warning</span>
            <span id="stepAlertText" class="font-semibold"></span>
        </div>

        <!-- Form Pendaftaran PT (Multipart untuk Upload Dokumen) -->
        <form id="registerPtForm" action="{{ route('register.pt.process') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- ==================== STEP 1: DATA PIC & AKUN ==================== -->
            <div id="step1" class="space-y-4">
                <div class="p-3.5 rounded-2xl bg-[#f5f3ff] border border-purple-100 text-xs text-gray-700 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[#7c3aed] text-[20px] shrink-0 mt-0.5">badge</span>
                    <div>
                        <strong class="font-bold text-gray-900">Langkah 1 — Data Penanggung Jawab (PIC):</strong>
                        Isi identitas HRD / Pemilik Usaha yang akan mengelola akun perusahaan.
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                            Nama Lengkap PIC / HRD <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">person</span>
                            <input type="text" id="nama_pic" name="nama_pic" value="{{ old('nama_pic') }}" required
                                   placeholder="contoh: Budi Santoso"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                            Jabatan di Perusahaan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">work</span>
                            <input type="text" id="jabatan_pic" name="jabatan_pic" value="{{ old('jabatan_pic') }}" required
                                   placeholder="contoh: HRD / Owner / Manager"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Email Perusahaan / PIC <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">mail</span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               placeholder="hrd@perusahaan.co.id"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Disarankan menggunakan email domain resmi perusahaan jika tersedia.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">chat</span>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                               placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">lock</span>
                            <input type="password" id="regPassword" name="password" required minlength="6"
                                   placeholder="Min. 6 karakter"
                                   class="w-full pl-11 pr-11 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                            <button type="button" onclick="togglePassword('regPassword', 'regPasswordIcon')"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition focus:outline-none p-0.5">
                                <span id="regPasswordIcon" class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">lock_reset</span>
                            <input type="password" id="regPasswordConfirm" name="password_confirmation" required minlength="6"
                                   placeholder="Ulangi password"
                                   class="w-full pl-11 pr-11 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                            <button type="button" onclick="togglePassword('regPasswordConfirm', 'regPasswordConfirmIcon')"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition focus:outline-none p-0.5">
                                <span id="regPasswordConfirmIcon" class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="button" onclick="nextStep(1)"
                            class="w-full py-3.5 px-4 rounded-xl bg-[#6b21a8] hover:bg-[#581c87] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <span>Lanjut ke Profil Perusahaan</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </div>

            <!-- ==================== STEP 2: PROFIL PERUSAHAAN ==================== -->
            <div id="step2" class="hidden space-y-4">
                <div class="p-3.5 rounded-2xl bg-[#f5f3ff] border border-purple-100 text-xs text-gray-700 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[#7c3aed] text-[20px] shrink-0 mt-0.5">storefront</span>
                    <div>
                        <strong class="font-bold text-gray-900">Langkah 2 — Profil Usaha / Perusahaan:</strong>
                        Pilih kategori usaha agar persyaratan dokumen verifikasi menyesuaikan skala bisnis Anda.
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-2">
                        Kategori Usaha <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori_usaha" value="pt_cv" class="peer sr-only"
                                   {{ old('kategori_usaha', 'pt_cv') === 'pt_cv' ? 'checked' : '' }}
                                   onchange="updateKategoriUI()">
                            <div class="p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 peer-checked:border-[#6b21a8] peer-checked:bg-purple-50/60 transition flex items-start gap-3">
                                <span class="material-symbols-outlined text-[#6b21a8] text-[24px] mt-0.5">corporate_fare</span>
                                <div>
                                    <span class="block text-sm font-extrabold text-gray-900">Perusahaan (PT / CV)</span>
                                    <span class="block text-[11px] text-gray-500 mt-0.5">Badan usaha resmi dengan NIB/NPWP & PIC</span>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="kategori_usaha" value="umkm" class="peer sr-only"
                                   {{ old('kategori_usaha') === 'umkm' ? 'checked' : '' }}
                                   onchange="updateKategoriUI()">
                            <div class="p-4 rounded-2xl border-2 border-gray-200 bg-gray-50 peer-checked:border-[#6b21a8] peer-checked:bg-purple-50/60 transition flex items-start gap-3">
                                <span class="material-symbols-outlined text-[#6b21a8] text-[24px] mt-0.5">store</span>
                                <div>
                                    <span class="block text-sm font-extrabold text-gray-900">UMKM / Perorangan</span>
                                    <span class="block text-[11px] text-gray-500 mt-0.5">Kafe, toko, resto, atau usaha lokal</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Nama Perusahaan / Usaha <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">domain</span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               placeholder="contoh: PT Maju Bersama Logistik atau Kedai Kopi Senja"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Kota / Domisili Operasional <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">location_city</span>
                        <input type="text" id="domisili" name="domisili" value="{{ old('domisili') }}" required
                               placeholder="contoh: Surabaya, Jawa Timur"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Alamat Lengkap Kantor / Tempat Usaha <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-gray-400 text-[20px]">location_on</span>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="2" required
                                  placeholder="contoh: Jl. Jenderal Sudirman No. 45, Kec. Gubeng, Surabaya"
                                  class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">{{ old('alamat_lengkap') }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Website / Instagram / Google Maps Usaha <span class="text-gray-400 font-normal">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">language</span>
                        <input type="text" id="website_sosmed" name="website_sosmed" value="{{ old('website_sosmed') }}"
                               placeholder="contoh: https://perusahaan.co.id atau @kedaikopisenja"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Jejak digital membantu Superadmin memverifikasi usaha Anda lebih cepat.</p>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="goToStep(1)"
                            class="w-1/3 py-3.5 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Kembali</span>
                    </button>
                    <button type="button" onclick="nextStep(2)"
                            class="w-2/3 py-3.5 px-4 rounded-xl bg-[#6b21a8] hover:bg-[#581c87] text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                        <span>Lanjut ke Dokumen Verifikasi</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </div>

            <!-- ==================== STEP 3: VERIFIKASI DOKUMEN ==================== -->
            <div id="step3" class="hidden space-y-4">
                <div class="p-3.5 rounded-2xl bg-[#f5f3ff] border border-purple-100 text-xs text-gray-700 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[#7c3aed] text-[20px] shrink-0 mt-0.5">verified_user</span>
                    <div>
                        <strong class="font-bold text-gray-900">Langkah 3 — Verifikasi Legalitas:</strong>
                        Dokumen disimpan secara privat & hanya dapat dilihat oleh Superadmin untuk keperluan verifikasi keaslian mitra.
                    </div>
                </div>

                <!-- Nomor NIB -->
                <div>
                    <label id="nibLabel" class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Nomor Induk Berusaha (NIB) <span id="nibRequiredMark" class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">fact_check</span>
                        <input type="text" id="nib" name="nib" value="{{ old('nib') }}"
                               placeholder="contoh: 1234567890123 (13 digit NIB OSS)"
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                    </div>
                    <p id="nibHint" class="text-[11px] text-gray-400 mt-1">Wajib diisi untuk PT/CV agar Superadmin dapat mengecek keabsahan di sistem OSS.</p>
                </div>

                <!-- Upload Dokumen Legalitas -->
                <div>
                    <label id="docLegalLabel" class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Upload Dokumen NIB / NPWP Perusahaan <span class="text-red-500">*</span>
                    </label>
                    <label class="flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-purple-50/40 hover:border-purple-400 transition">
                        <span class="material-symbols-outlined text-[#6b21a8] text-[28px] mb-1">upload_file</span>
                        <span id="docLegalName" class="text-xs font-bold text-gray-700 text-center">Klik untuk pilih file (PDF, JPG, PNG • Maks 3MB)</span>
                        <span id="docLegalDesc" class="text-[11px] text-gray-400 mt-0.5 text-center">Pastikan tulisan pada dokumen terbaca jelas</span>
                        <input type="file" id="dokumen_legalitas" name="dokumen_legalitas" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                               onchange="updateFileName('dokumen_legalitas', 'docLegalName')">
                    </label>
                </div>

                <!-- Upload Dokumen PIC -->
                <div>
                    <label id="docPicLabel" class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Upload ID Card Karyawan / Surat Tugas PIC <span class="text-red-500">*</span>
                    </label>
                    <label class="flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer bg-gray-50 hover:bg-purple-50/40 hover:border-purple-400 transition">
                        <span class="material-symbols-outlined text-[#6b21a8] text-[28px] mb-1">badge</span>
                        <span id="docPicName" class="text-xs font-bold text-gray-700 text-center">Klik untuk pilih file (PDF, JPG, PNG • Maks 3MB)</span>
                        <span id="docPicDesc" class="text-[11px] text-gray-400 mt-0.5 text-center">Bukti bahwa pendaftar merupakan perwakilan resmi perusahaan</span>
                        <input type="file" id="dokumen_pic" name="dokumen_pic" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                               onchange="updateFileName('dokumen_pic', 'docPicName')">
                    </label>
                </div>

                <!-- Verifikasi Keamanan (CAPTCHA) -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-[#faf8ff] to-white border border-purple-200/80 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#6b21a8] text-[18px]">verified_user</span>
                            <span class="text-xs font-extrabold text-gray-800">Verifikasi Keamanan</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-purple-100 text-[#6b21a8] text-[10px] font-bold tracking-wide">
                            Anti-Bot
                        </span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <div class="flex-1 h-12 rounded-xl border border-gray-200 bg-white overflow-hidden relative flex items-center justify-center shadow-2xs">
                            <canvas id="pt-captcha-canvas" width="220" height="48" class="w-full h-full"></canvas>
                        </div>
                        <button type="button" id="btn-refresh-captcha" onclick="refreshPtCaptcha()" title="Ganti Kode Baru"
                                class="w-12 h-12 rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-[#6b21a8] flex items-center justify-center transition shrink-0">
                            <span id="icon-refresh-captcha" class="material-symbols-outlined text-[20px] transition-transform duration-300">refresh</span>
                        </button>
                    </div>

                    <div>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-[#6b21a8] text-[18px] absolute left-3.5">security</span>
                            <input type="text" name="captcha" id="input-captcha" maxlength="5" required
                                   autocomplete="off"
                                   oninput="this.value = this.value.toUpperCase()"
                                   placeholder="Ketik 5 kode di atas"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border {{ $errors->has('captcha') ? 'border-red-400 bg-red-50/40' : 'border-gray-200 bg-white' }} text-sm font-bold tracking-[0.25em] uppercase text-gray-800 placeholder:tracking-normal placeholder:font-normal placeholder:text-gray-400 focus:outline-none focus:border-[#6b21a8] focus:ring-2 focus:ring-purple-100 transition">
                        </div>
                        @error('captcha')
                            <p class="text-[11px] text-red-600 font-semibold mt-1.5 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">error</span>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="goToStep(2)"
                            class="w-1/3 py-3.5 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm transition flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Kembali</span>
                    </button>
                    <button type="submit"
                            class="w-2/3 py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#6b21a8] to-[#7c3aed] hover:from-[#581c87] hover:to-[#6b21a8] text-white font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                        <span>Kirim Pendaftaran & Verifikasi</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Footer -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center space-y-3">
            <p class="text-xs sm:text-sm text-gray-500">
                Sudah memiliki akun terverifikasi?
                <a href="{{ route('login') }}" class="font-bold text-[#6b21a8] hover:underline">
                    Masuk di sini
                </a>
            </p>
            <div>
                <a href="/" class="text-xs text-gray-400 hover:text-gray-700 font-semibold inline-flex items-center gap-1 transition-colors">
                    <span class="material-symbols-outlined text-[14px]">home</span>
                    <span>Kembali ke Beranda Utama</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        let currentStep = 1;

        document.addEventListener("DOMContentLoaded", function () {
            AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 20 });
            updateKategoriUI();
            goToStep(1);
        });

        function showAlert(msg) {
            const box = document.getElementById('stepAlert');
            document.getElementById('stepAlertText').innerText = msg;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function hideAlert() {
            document.getElementById('stepAlert').classList.add('hidden');
        }

        function goToStep(step) {
            hideAlert();
            currentStep = step;

            [1, 2, 3].forEach(i => {
                document.getElementById('step' + i).classList.toggle('hidden', i !== step);

                const badge = document.getElementById('stepBadge' + i);
                const label = document.getElementById('stepLabel' + i);

                if (i < step) {
                    badge.className = 'w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-emerald-500 text-white shadow-sm transition';
                    badge.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span>';
                    label.className = 'text-[11px] font-bold text-emerald-600';
                } else if (i === step) {
                    badge.className = 'w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-[#6b21a8] text-white shadow-sm ring-4 ring-purple-100 transition';
                    badge.innerText = i;
                    label.className = 'text-[11px] font-bold text-[#6b21a8]';
                } else {
                    badge.className = 'w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm bg-gray-100 text-gray-500 border border-gray-200 transition';
                    badge.innerText = i;
                    label.className = 'text-[11px] font-semibold text-gray-400';
                }
            });

            const progress = document.getElementById('progressBar');
            progress.style.width = step === 1 ? '0%' : (step === 2 ? '45%' : '90%');
        }

        function nextStep(fromStep) {
            hideAlert();
            if (fromStep === 1) {
                const pic = document.getElementById('nama_pic').value.trim();
                const jabatan = document.getElementById('jabatan_pic').value.trim();
                const email = document.getElementById('email').value.trim();
                const wa = document.getElementById('whatsapp').value.trim();
                const pass = document.getElementById('regPassword').value;
                const passConf = document.getElementById('regPasswordConfirm').value;

                if (!pic || !jabatan || !email || !wa || !pass || !passConf) {
                    showAlert('Harap lengkapi seluruh data penanggung jawab (PIC) dan password.');
                    return;
                }
                if (pass.length < 6) {
                    showAlert('Password minimal terdiri dari 6 karakter.');
                    return;
                }
                if (pass !== passConf) {
                    showAlert('Konfirmasi password tidak cocok.');
                    return;
                }
                goToStep(2);
            } else if (fromStep === 2) {
                const name = document.getElementById('name').value.trim();
                const domisili = document.getElementById('domisili').value.trim();
                const alamat = document.getElementById('alamat_lengkap').value.trim();

                if (!name || !domisili || !alamat) {
                    showAlert('Nama perusahaan, domisili, dan alamat lengkap wajib diisi.');
                    return;
                }
                goToStep(3);
            }
        }

        function updateKategoriUI() {
            const selected = document.querySelector('input[name="kategori_usaha"]:checked')?.value || 'pt_cv';
            const nibInput = document.getElementById('nib');
            const nibMark = document.getElementById('nibRequiredMark');
            const nibHint = document.getElementById('nibHint');
            const docLegalLabel = document.getElementById('docLegalLabel');
            const docLegalDesc = document.getElementById('docLegalDesc');
            const docPicLabel = document.getElementById('docPicLabel');
            const docPicDesc = document.getElementById('docPicDesc');

            if (selected === 'pt_cv') {
                nibInput.required = true;
                nibMark.classList.remove('hidden');
                nibHint.innerText = 'Wajib diisi untuk PT/CV agar Superadmin dapat mengecek keabsahan di sistem OSS.';
                docLegalLabel.innerHTML = 'Upload Dokumen NIB / NPWP Perusahaan <span class="text-red-500">*</span>';
                docLegalDesc.innerText = 'Pastikan nomor NIB/NPWP dan nama perusahaan terbaca jelas';
                docPicLabel.innerHTML = 'Upload ID Card Karyawan / Surat Tugas PIC <span class="text-red-500">*</span>';
                docPicDesc.innerText = 'Bukti bahwa pendaftar merupakan perwakilan resmi perusahaan';
            } else {
                nibInput.required = false;
                nibMark.classList.add('hidden');
                nibHint.innerText = 'Opsional untuk UMKM / usaha perorangan. Isi jika sudah memiliki NIB.';
                docLegalLabel.innerHTML = 'Upload Foto Tempat Usaha / Papan Nama <span class="text-red-500">*</span>';
                docLegalDesc.innerText = 'Foto tampak depan toko/kafe atau dokumen izin usaha jika ada';
                docPicLabel.innerHTML = 'Upload Foto KTP Pemilik Usaha <span class="text-red-500">*</span>';
                docPicDesc.innerText = 'Hanya digunakan Superadmin untuk verifikasi keaslian pemilik usaha';
            }
        }

        function updateFileName(inputId, labelId) {
            const input = document.getElementById(inputId);
            const label = document.getElementById(labelId);
            if (input.files && input.files.length > 0) {
                label.innerHTML = '<span class="text-emerald-700">Terpilih: ' + input.files[0].name + '</span>';
            }
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility_off';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility';
            }
        }

        function drawPtCaptcha(code) {
            const canvas = document.getElementById('pt-captcha-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const w = canvas.width;
            const h = canvas.height;

            // Background gradasi lembut
            const grad = ctx.createLinearGradient(0, 0, w, h);
            grad.addColorStop(0, '#f3eeff');
            grad.addColorStop(0.5, '#ffffff');
            grad.addColorStop(1, '#f5f0ff');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, w, h);

            // Garis lengkung pengacak halus
            for (let i = 0; i < 4; i++) {
                ctx.beginPath();
                ctx.strokeStyle = 'rgba(107, 33, 168, 0.18)';
                ctx.lineWidth = 1.3;
                ctx.moveTo(0, Math.random() * h);
                ctx.quadraticCurveTo(w * 0.5, Math.random() * h, w, Math.random() * h);
                ctx.stroke();
            }

            // Titik noise halus
            for (let i = 0; i < 28; i++) {
                ctx.fillStyle = 'rgba(124, 58, 237, ' + (0.12 + Math.random() * 0.18) + ')';
                ctx.beginPath();
                ctx.arc(Math.random() * w, Math.random() * h, 1 + Math.random() * 1.2, 0, Math.PI * 2);
                ctx.fill();
            }

            // Gambar tiap karakter dengan rotasi & warna kontras
            const colors = ['#5b21b6', '#7c3aed', '#1e1e2d', '#6d28d9', '#4c1d95'];
            const step = w / (code.length + 1);
            for (let i = 0; i < code.length; i++) {
                const ch = code[i];
                const angle = (Math.random() - 0.5) * 0.36;
                const yOffset = (Math.random() - 0.5) * 7;

                ctx.save();
                ctx.translate(step * (i + 1), (h / 2) + yOffset);
                ctx.rotate(angle);
                ctx.font = '900 22px Inter, system-ui, sans-serif';
                ctx.fillStyle = colors[i % colors.length];
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(ch, 0, 0);
                ctx.restore();
            }
        }

        async function refreshPtCaptcha() {
            const icon = document.getElementById('icon-refresh-captcha');
            if (icon) icon.classList.add('rotate-180');
            try {
                const res = await fetch("{{ route('register.pt.captcha') }}");
                const data = await res.json();
                if (data.captcha_code) {
                    drawPtCaptcha(data.captcha_code);
                    document.getElementById('input-captcha').value = '';
                }
            } catch (e) {
                console.error('Gagal memuat CAPTCHA baru', e);
            } finally {
                setTimeout(() => {
                    if (icon) icon.classList.remove('rotate-180');
                }, 300);
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            drawPtCaptcha("{{ $captchaCode ?? '' }}");
        });
    </script>
</body>

</html>
