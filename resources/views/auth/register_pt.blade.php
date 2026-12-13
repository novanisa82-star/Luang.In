<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Mitra PT / UMKM | Luang.In</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0..1,0" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#4E56C0',
                            hover: '#3F46A6',
                            soft: '#EEF0FB',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        a[href], button:not(:disabled), label[for], label.cursor-pointer {
            cursor: pointer;
        }
        button:disabled {
            cursor: not-allowed;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body class="bg-[#F8FAFC] font-sans antialiased text-slate-900 min-h-screen flex flex-col justify-between p-4 sm:p-6">

    <header class="max-w-5xl w-full mx-auto pt-2 pb-4 flex items-center justify-between">
        <a href="/" class="inline-flex items-center gap-2 min-h-[44px] text-slate-900 font-extrabold text-lg tracking-tight focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded-lg px-1">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="32" height="32" class="w-8 h-8 rounded-lg object-cover shrink-0" />
            <span>Luang<span class="text-[#4E56C0]">.In</span></span>
        </a>
        <a href="/" class="min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#4E56C0] inline-flex items-center gap-1 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Beranda</span>
        </a>
    </header>

    <main class="w-full max-w-5xl mx-auto my-auto">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12" data-aos="fade-up">
            <!-- Panel Info Kiri -->
            <aside class="lg:col-span-4 bg-[#4E56C0] text-white p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-3">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-white/15">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">add_business</span>
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight leading-snug">
                        Pendaftaran Mitra PT &amp; UMKM
                    </h2>
                    <p class="text-xs sm:text-sm text-[#EEF0FB] leading-relaxed">
                        Kami memverifikasi identitas setiap mitra usaha agar pencari kerja merasa aman saat melamar.
                    </p>
                </div>

                <div class="space-y-3 pt-4 border-t border-white/20 text-xs sm:text-sm text-[#EEF0FB]">
                    <div class="flex items-start gap-2.5">
                        <span class="font-bold text-white shrink-0">01</span>
                        <span>Isi data penanggung jawab (PIC) dan akun masuk.</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="font-bold text-white shrink-0">02</span>
                        <span>Pilih skala usaha PT/CV atau UMKM beserta alamat operasional.</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="font-bold text-white shrink-0">03</span>
                        <span>Unggah dokumen legalitas dan isi verifikasi keamanan.</span>
                    </div>
                </div>
            </aside>

            <!-- Panel Form Kanan -->
            <div class="lg:col-span-8 p-5 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Daftar Mitra PT / UMKM
                    </h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Lengkapi 3 langkah di bawah ini untuk mengajukan verifikasi akun mitra.
                    </p>
                </div>

                <!-- Stepper Indicator -->
                <nav aria-label="Tahapan pendaftaran" class="mb-7">
                    <div class="grid grid-cols-3 gap-2 relative">
                        <div class="hidden sm:block absolute left-12 right-12 top-5 h-0.5 bg-slate-200 z-0"></div>
                        <div id="progressBar" class="hidden sm:block absolute left-12 top-5 h-0.5 bg-[#4E56C0] z-0 transition-all duration-200" style="width: 0%;"></div>

                        <button type="button" id="stepBtn1" onclick="goToStep(1)"
                                class="relative z-10 min-h-[44px] flex flex-col items-center gap-1.5 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                            <span id="stepBadge1" class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-[#4E56C0] text-white transition-colors">1</span>
                            <span id="stepLabel1" class="text-xs font-bold text-[#4E56C0]">Data PIC</span>
                        </button>

                        <button type="button" id="stepBtn2" onclick="goToStep(2)"
                                class="relative z-10 min-h-[44px] flex flex-col items-center gap-1.5 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                            <span id="stepBadge2" class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-slate-100 text-slate-600 border border-slate-300 transition-colors">2</span>
                            <span id="stepLabel2" class="text-xs font-semibold text-slate-500">Profil Usaha</span>
                        </button>

                        <button type="button" id="stepBtn3" onclick="goToStep(3)"
                                class="relative z-10 min-h-[44px] flex flex-col items-center gap-1.5 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                            <span id="stepBadge3" class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-slate-100 text-slate-600 border border-slate-300 transition-colors">3</span>
                            <span id="stepLabel3" class="text-xs font-semibold text-slate-500">Dokumen</span>
                        </button>
                    </div>
                </nav>

                <!-- Notifikasi Error Validasi Server -->
                @if ($errors->any())
                    <div role="alert" class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-red-600 shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <div class="space-y-1">
                            <p class="font-bold">Periksa kembali data pendaftaran berikut:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Notifikasi Error Client-side per Step -->
                <div id="stepAlert" role="alert" class="hidden mb-5 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[20px] text-amber-700 shrink-0" aria-hidden="true">warning</span>
                    <span id="stepAlertText" class="font-semibold"></span>
                </div>

                <!-- Form Pendaftaran PT / UMKM -->
                <form id="registerPtForm" action="{{ route('register.pt.process') }}" method="POST" enctype="multipart/form-data" novalidate class="space-y-5">
                    @csrf

                    <!-- STEP 1: DATA PIC & AKUN -->
                    <div id="step1" class="space-y-4">
                        <div class="p-3.5 rounded-xl bg-[#EEF0FB] border border-[#D5D8F5] text-xs sm:text-sm text-slate-800 flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[#4E56C0] text-[20px] shrink-0 mt-0.5" aria-hidden="true">badge</span>
                            <div>
                                <strong class="font-bold text-slate-900">Langkah 1: Data Penanggung Jawab (PIC).</strong>
                                Isi identitas HRD atau pemilik usaha yang mengelola akun ini.
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_pic" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Nama Lengkap PIC / HRD <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">person</span>
                                    <input type="text" id="nama_pic" name="nama_pic" value="{{ old('nama_pic') }}" required
                                           placeholder="Nama lengkap penanggung jawab"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>

                            <div>
                                <label for="jabatan_pic" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Jabatan di Usaha <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">work</span>
                                    <input type="text" id="jabatan_pic" name="jabatan_pic" value="{{ old('jabatan_pic') }}" required
                                           placeholder="HRD, Owner, atau Manager"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Email Perusahaan / PIC <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">mail</span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                           placeholder="email@perusahaan.co.id"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>

                            <div>
                                <label for="whatsapp" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Nomor WhatsApp Aktif <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">chat</span>
                                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                                           placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="regPassword" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Password <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">lock</span>
                                    <input type="password" id="regPassword" name="password" required minlength="6" autocomplete="new-password"
                                           placeholder="Minimal 6 karakter"
                                           class="w-full min-h-[44px] pl-10 pr-12 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                    <button type="button" onclick="togglePassword('regPassword', 'regPasswordIcon')"
                                            aria-label="Tampilkan atau sembunyikan password"
                                            class="absolute right-1 top-1/2 -translate-y-1/2 min-w-[44px] min-h-[44px] text-slate-500 hover:text-slate-800 flex items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                        <span id="regPasswordIcon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="regPasswordConfirm" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Konfirmasi Password <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">lock_reset</span>
                                    <input type="password" id="regPasswordConfirm" name="password_confirmation" required minlength="6" autocomplete="new-password"
                                           placeholder="Ulangi password"
                                           class="w-full min-h-[44px] pl-10 pr-12 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                    <button type="button" onclick="togglePassword('regPasswordConfirm', 'regPasswordConfirmIcon')"
                                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                            class="absolute right-1 top-1/2 -translate-y-1/2 min-w-[44px] min-h-[44px] text-slate-500 hover:text-slate-800 flex items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                        <span id="regPasswordConfirmIcon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="button" onclick="nextStep(1)"
                                    class="w-full min-h-[44px] py-3 px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                <span>Lanjut ke Profil Usaha</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: PROFIL USAHA -->
                    <div id="step2" class="hidden space-y-4">
                        <div class="p-3.5 rounded-xl bg-[#EEF0FB] border border-[#D5D8F5] text-xs sm:text-sm text-slate-800 flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[#4E56C0] text-[20px] shrink-0 mt-0.5" aria-hidden="true">storefront</span>
                            <div>
                                <strong class="font-bold text-slate-900">Langkah 2: Profil Usaha.</strong>
                                Pilih kategori usaha agar syarat dokumen menyesuaikan skala bisnis Anda.
                            </div>
                        </div>

                        <fieldset>
                            <legend class="block text-xs sm:text-sm font-semibold text-slate-800 mb-2">
                                Kategori Usaha <span class="text-red-600">*</span>
                            </legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="cursor-pointer block">
                                    <input type="radio" name="kategori_usaha" value="pt_cv" class="peer sr-only"
                                           {{ old('kategori_usaha', 'pt_cv') === 'pt_cv' ? 'checked' : '' }}
                                           onchange="updateKategoriUI()" />
                                    <div class="min-h-[44px] p-4 rounded-xl border-2 border-slate-200 bg-[#F8FAFC] peer-checked:border-[#4E56C0] peer-checked:bg-[#EEF0FB] peer-focus-visible:ring-2 peer-focus-visible:ring-[#4E56C0] transition-colors flex items-start gap-3">
                                        <span class="material-symbols-outlined text-[#4E56C0] text-[22px] mt-0.5" aria-hidden="true">corporate_fare</span>
                                        <div>
                                            <span class="block text-sm font-bold text-slate-900">Perusahaan (PT / CV)</span>
                                            <span class="block text-xs text-slate-600 mt-0.5">Badan usaha resmi dengan NIB/NPWP</span>
                                        </div>
                                    </div>
                                </label>

                                <label class="cursor-pointer block">
                                    <input type="radio" name="kategori_usaha" value="umkm" class="peer sr-only"
                                           {{ old('kategori_usaha') === 'umkm' ? 'checked' : '' }}
                                           onchange="updateKategoriUI()" />
                                    <div class="min-h-[44px] p-4 rounded-xl border-2 border-slate-200 bg-[#F8FAFC] peer-checked:border-[#4E56C0] peer-checked:bg-[#EEF0FB] peer-focus-visible:ring-2 peer-focus-visible:ring-[#4E56C0] transition-colors flex items-start gap-3">
                                        <span class="material-symbols-outlined text-[#4E56C0] text-[22px] mt-0.5" aria-hidden="true">store</span>
                                        <div>
                                            <span class="block text-sm font-bold text-slate-900">UMKM / Perorangan</span>
                                            <span class="block text-xs text-slate-600 mt-0.5">Toko, kafe, resto, atau usaha lokal</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Nama Perusahaan / Usaha <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">domain</span>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                           placeholder="Nama resmi PT, CV, atau UMKM"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>

                            <div>
                                <label for="domisili" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Kota / Domisili Operasional <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">location_city</span>
                                    <input type="text" id="domisili" name="domisili" value="{{ old('domisili') }}" required
                                           placeholder="Kota atau kabupaten operasional"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="alamat_lengkap" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                Alamat Lengkap Kantor / Tempat Usaha <span class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-3 text-slate-400 text-[18px]" aria-hidden="true">location_on</span>
                                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="2" required
                                          placeholder="Nama jalan, nomor bangunan, kecamatan, kota"
                                          class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors">{{ old('alamat_lengkap') }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label for="website_sosmed" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                Website / Instagram / Google Maps Usaha <span class="text-slate-500 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">language</span>
                                <input type="text" id="website_sosmed" name="website_sosmed" value="{{ old('website_sosmed') }}"
                                       placeholder="Tautan situs atau akun media sosial usaha"
                                       class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col-reverse sm:flex-row gap-3">
                            <button type="button" onclick="goToStep(1)"
                                    class="w-full sm:w-1/3 min-h-[44px] py-3 px-4 rounded-lg bg-white hover:bg-[#F8FAFC] border border-slate-300 text-slate-700 font-semibold text-sm transition-colors flex items-center justify-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>Kembali</span>
                            </button>
                            <button type="button" onclick="nextStep(2)"
                                    class="w-full sm:w-2/3 min-h-[44px] py-3 px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                <span>Lanjut ke Dokumen</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: VERIFIKASI DOKUMEN & CAPTCHA -->
                    <div id="step3" class="hidden space-y-4">
                        <div class="p-3.5 rounded-xl bg-[#EEF0FB] border border-[#D5D8F5] text-xs sm:text-sm text-slate-800 flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[#4E56C0] text-[20px] shrink-0 mt-0.5" aria-hidden="true">verified_user</span>
                            <div>
                                <strong class="font-bold text-slate-900">Langkah 3: Verifikasi Dokumen.</strong>
                                Dokumen hanya diakses oleh Superadmin untuk memeriksa keaslian mitra.
                            </div>
                        </div>

                        <div>
                            <label id="nibLabel" for="nib" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                Nomor Induk Berusaha (NIB) <span id="nibRequiredMark" class="text-red-600">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">fact_check</span>
                                <input type="text" id="nib" name="nib" value="{{ old('nib') }}"
                                       placeholder="13 digit nomor NIB OSS"
                                       class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                            </div>
                            <p id="nibHint" class="text-xs text-slate-500 mt-1">Wajib untuk PT/CV agar keabsahan dapat dicek di OSS.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label id="docLegalLabel" for="dokumen_legalitas" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Upload Dokumen NIB / NPWP <span class="text-red-600">*</span>
                                </label>
                                <label for="dokumen_legalitas" class="min-h-[104px] flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-[#F8FAFC] hover:bg-[#EEF0FB] hover:border-[#4E56C0] focus-within:ring-2 focus-within:ring-[#4E56C0] transition-colors">
                                    <span class="material-symbols-outlined text-[#4E56C0] text-[24px] mb-1" aria-hidden="true">upload_file</span>
                                    <span id="docLegalName" class="text-xs font-semibold text-slate-800 text-center">Pilih file (PDF/JPG/PNG, maks. 3MB)</span>
                                    <span id="docLegalDesc" class="text-[11px] text-slate-500 mt-0.5 text-center">Pastikan dokumen terbaca jelas</span>
                                    <input type="file" id="dokumen_legalitas" name="dokumen_legalitas" accept=".pdf,.jpg,.jpeg,.png" class="sr-only"
                                           onchange="updateFileName('dokumen_legalitas', 'docLegalName')" />
                                </label>
                            </div>

                            <div>
                                <label id="docPicLabel" for="dokumen_pic" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Upload ID Card / Surat Tugas PIC <span class="text-red-600">*</span>
                                </label>
                                <label for="dokumen_pic" class="min-h-[104px] flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-[#F8FAFC] hover:bg-[#EEF0FB] hover:border-[#4E56C0] focus-within:ring-2 focus-within:ring-[#4E56C0] transition-colors">
                                    <span class="material-symbols-outlined text-[#4E56C0] text-[24px] mb-1" aria-hidden="true">badge</span>
                                    <span id="docPicName" class="text-xs font-semibold text-slate-800 text-center">Pilih file (PDF/JPG/PNG, maks. 3MB)</span>
                                    <span id="docPicDesc" class="text-[11px] text-slate-500 mt-0.5 text-center">Bukti perwakilan resmi usaha</span>
                                    <input type="file" id="dokumen_pic" name="dokumen_pic" accept=".pdf,.jpg,.jpeg,.png" class="sr-only"
                                           onchange="updateFileName('dokumen_pic', 'docPicName')" />
                                </label>
                            </div>
                        </div>

                        <!-- Verifikasi Keamanan (CAPTCHA) -->
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label for="input-captcha" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-800">
                                    <span class="material-symbols-outlined text-[#4E56C0] text-[18px]" aria-hidden="true">verified_user</span>
                                    <span>Verifikasi Keamanan <span class="text-red-600">*</span></span>
                                </label>
                                <span class="px-2.5 py-0.5 rounded-md bg-[#EEF0FB] text-[#4E56C0] text-[11px] font-semibold">
                                    Anti-Bot
                                </span>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <div class="flex-1 h-12 rounded-lg border border-slate-300 bg-white overflow-hidden flex items-center justify-center">
                                    <canvas id="pt-captcha-canvas" width="220" height="48" class="w-full h-full" aria-label="Gambar kode verifikasi keamanan"></canvas>
                                </div>
                                <button type="button" id="btn-refresh-captcha" onclick="refreshPtCaptcha()"
                                        aria-label="Muat ulang kode verifikasi"
                                        title="Ganti Kode Baru"
                                        class="w-12 h-12 rounded-lg bg-[#EEF0FB] hover:bg-[#D5D8F5] border border-[#D5D8F5] text-[#4E56C0] flex items-center justify-center transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                    <span id="icon-refresh-captcha" class="material-symbols-outlined text-[20px] transition-transform duration-300" aria-hidden="true">refresh</span>
                                </button>
                            </div>

                            <div>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined text-slate-400 text-[18px] absolute left-3.5" aria-hidden="true">security</span>
                                    <input type="text" name="captcha" id="input-captcha" maxlength="5" required
                                           autocomplete="off"
                                           oninput="this.value = this.value.toUpperCase()"
                                           placeholder="Ketik 5 kode di atas"
                                           class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg border {{ $errors->has('captcha') ? 'border-red-400 bg-red-50/40' : 'border-slate-300 bg-white' }} text-sm font-bold tracking-[0.25em] uppercase text-slate-900 placeholder:tracking-normal placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:border-[#4E56C0] focus:ring-2 focus:ring-[#4E56C0] transition-colors" />
                                </div>
                                @error('captcha')
                                    <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">error</span>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col-reverse sm:flex-row gap-3">
                            <button type="button" onclick="goToStep(2)"
                                    class="w-full sm:w-1/3 min-h-[44px] py-3 px-4 rounded-lg bg-white hover:bg-[#F8FAFC] border border-slate-300 text-slate-700 font-semibold text-sm transition-colors flex items-center justify-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>Kembali</span>
                            </button>
                            <button type="submit"
                                    class="w-full sm:w-2/3 min-h-[44px] py-3 px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified</span>
                                <span>Kirim Pendaftaran</span>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm">
                    <span class="text-slate-600">Sudah punya akun terverifikasi?</span>
                    <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] px-3 rounded-lg font-semibold text-[#4E56C0] hover:bg-[#EEF0FB] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                        Masuk di sini
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-5xl w-full mx-auto pt-4 pb-2 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Luang.In
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        let currentStep = 1;

        document.addEventListener("DOMContentLoaded", function () {
            if (window.AOS) {
                AOS.init({
                    duration: 500,
                    easing: 'ease-out-cubic',
                    once: true,
                    disable: function () {
                        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    }
                });
            }
            updateKategoriUI();
            goToStep(1);
            drawPtCaptcha("{{ $captchaCode ?? '' }}");

            const form = document.getElementById('registerPtForm');
            if (form) {
                form.addEventListener('submit', function (e) {
                    hideAlert();

                    const pic = document.getElementById('nama_pic').value.trim();
                    const jabatan = document.getElementById('jabatan_pic').value.trim();
                    const emailEl = document.getElementById('email');
                    const email = emailEl.value.trim();
                    const wa = document.getElementById('whatsapp').value.trim();
                    const pass = document.getElementById('regPassword').value;
                    const passConf = document.getElementById('regPasswordConfirm').value;

                    if (!pic || !jabatan || !email || !wa || !pass || !passConf) {
                        e.preventDefault();
                        goToStep(1);
                        showAlert('Harap lengkapi seluruh data penanggung jawab (PIC) dan password.');
                        return;
                    }
                    if (!emailEl.checkValidity()) {
                        e.preventDefault();
                        goToStep(1);
                        showAlert('Format alamat email belum valid.');
                        return;
                    }
                    if (pass.length < 6) {
                        e.preventDefault();
                        goToStep(1);
                        showAlert('Password minimal terdiri dari 6 karakter.');
                        return;
                    }
                    if (pass !== passConf) {
                        e.preventDefault();
                        goToStep(1);
                        showAlert('Konfirmasi password tidak cocok.');
                        return;
                    }

                    const name = document.getElementById('name').value.trim();
                    const domisili = document.getElementById('domisili').value.trim();
                    const alamat = document.getElementById('alamat_lengkap').value.trim();
                    if (!name || !domisili || !alamat) {
                        e.preventDefault();
                        goToStep(2);
                        showAlert('Nama usaha, domisili, dan alamat lengkap wajib diisi.');
                        return;
                    }

                    const selectedKategori = document.querySelector('input[name="kategori_usaha"]:checked')?.value || 'pt_cv';
                    const nib = document.getElementById('nib').value.trim();
                    if (selectedKategori === 'pt_cv' && !nib) {
                        e.preventDefault();
                        goToStep(3);
                        showAlert('Nomor Induk Berusaha (NIB) wajib diisi untuk PT / CV.');
                        return;
                    }

                    const docLegal = document.getElementById('dokumen_legalitas');
                    const docPic = document.getElementById('dokumen_pic');
                    if (!docLegal.files || docLegal.files.length === 0) {
                        e.preventDefault();
                        goToStep(3);
                        showAlert('Dokumen legalitas / foto tempat usaha wajib diunggah.');
                        return;
                    }
                    if (!docPic.files || docPic.files.length === 0) {
                        e.preventDefault();
                        goToStep(3);
                        showAlert('Dokumen identitas PIC (ID Card / Surat Tugas / KTP) wajib diunggah.');
                        return;
                    }

                    const captchaVal = document.getElementById('input-captcha').value.trim();
                    if (!captchaVal || captchaVal.length < 5) {
                        e.preventDefault();
                        goToStep(3);
                        showAlert('Harap masukkan 5 karakter kode verifikasi keamanan.');
                        return;
                    }
                });
            }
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

                const btn = document.getElementById('stepBtn' + i);
                const badge = document.getElementById('stepBadge' + i);
                const label = document.getElementById('stepLabel' + i);

                if (btn) {
                    if (i === step) {
                        btn.setAttribute('aria-current', 'step');
                    } else {
                        btn.removeAttribute('aria-current');
                    }
                }

                if (i < step) {
                    badge.className = 'w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-emerald-600 text-white transition-colors';
                    badge.innerHTML = '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>';
                    label.className = 'text-xs font-bold text-emerald-700';
                } else if (i === step) {
                    badge.className = 'w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-[#4E56C0] text-white ring-4 ring-[#EEF0FB] transition-colors';
                    badge.innerText = i;
                    label.className = 'text-xs font-bold text-[#4E56C0]';
                } else {
                    badge.className = 'w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm bg-slate-100 text-slate-600 border border-slate-300 transition-colors';
                    badge.innerText = i;
                    label.className = 'text-xs font-semibold text-slate-500';
                }
            });

            const progress = document.getElementById('progressBar');
            progress.style.width = step === 1 ? '0%' : (step === 2 ? '42%' : '82%');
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
                    showAlert('Nama usaha, domisili, dan alamat lengkap wajib diisi.');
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
                nibHint.innerText = 'Wajib untuk PT/CV agar keabsahan dapat dicek di OSS.';
                docLegalLabel.innerHTML = 'Upload Dokumen NIB / NPWP Perusahaan <span class="text-red-600">*</span>';
                docLegalDesc.innerText = 'Pastikan nomor NIB/NPWP dan nama perusahaan terbaca jelas';
                docPicLabel.innerHTML = 'Upload ID Card Karyawan / Surat Tugas PIC <span class="text-red-600">*</span>';
                docPicDesc.innerText = 'Bukti bahwa pendaftar adalah perwakilan resmi usaha';
            } else {
                nibInput.required = false;
                nibMark.classList.add('hidden');
                nibHint.innerText = 'Opsional untuk UMKM / usaha perorangan. Isi jika sudah memiliki NIB.';
                docLegalLabel.innerHTML = 'Upload Foto Tempat Usaha / Papan Nama <span class="text-red-600">*</span>';
                docLegalDesc.innerText = 'Foto tampak depan toko/kafe atau dokumen izin usaha jika ada';
                docPicLabel.innerHTML = 'Upload Foto KTP Pemilik Usaha <span class="text-red-600">*</span>';
                docPicDesc.innerText = 'Hanya digunakan Superadmin untuk verifikasi keaslian pemilik usaha';
            }
        }

        function updateFileName(inputId, labelId) {
            const input = document.getElementById(inputId);
            const label = document.getElementById(labelId);
            if (input.files && input.files.length > 0) {
                label.innerHTML = '<span class="text-emerald-700 font-semibold">Terpilih: ' + input.files[0].name + '</span>';
            }
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        function drawPtCaptcha(code) {
            const canvas = document.getElementById('pt-captcha-canvas');
            if (!canvas || !code) return;
            const ctx = canvas.getContext('2d');
            const w = canvas.width;
            const h = canvas.height;

            ctx.fillStyle = '#F8FAFC';
            ctx.fillRect(0, 0, w, h);

            for (let i = 0; i < 4; i++) {
                ctx.beginPath();
                ctx.strokeStyle = 'rgba(78, 86, 192, 0.22)';
                ctx.lineWidth = 1.3;
                ctx.moveTo(0, Math.random() * h);
                ctx.quadraticCurveTo(w * 0.5, Math.random() * h, w, Math.random() * h);
                ctx.stroke();
            }

            for (let i = 0; i < 24; i++) {
                ctx.fillStyle = 'rgba(78, 86, 192, ' + (0.14 + Math.random() * 0.16) + ')';
                ctx.beginPath();
                ctx.arc(Math.random() * w, Math.random() * h, 1 + Math.random() * 1.1, 0, Math.PI * 2);
                ctx.fill();
            }

            const colors = ['#4E56C0', '#313787', '#0F172A', '#3F46A6', '#1E293B'];
            const step = w / (code.length + 1);
            for (let i = 0; i < code.length; i++) {
                const ch = code[i];
                const angle = (Math.random() - 0.5) * 0.32;
                const yOffset = (Math.random() - 0.5) * 6;

                ctx.save();
                ctx.translate(step * (i + 1), (h / 2) + yOffset);
                ctx.rotate(angle);
                ctx.font = '800 22px "Plus Jakarta Sans", system-ui, sans-serif';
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
    </script>
</body>

</html>
