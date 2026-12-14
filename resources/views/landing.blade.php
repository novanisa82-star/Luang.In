<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Luang.In | Portal Kerja Harian &amp; Rekrutmen PT/UMKM</title>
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
                            DEFAULT: '#6D28D9',
                            hover: '#5B21B6',
                            deep: '#4C1D95',
                            soft: '#F5F3FF',
                            border: '#DDD6FE',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <style>
        a[href], button:not(:disabled), summary, select, label[for] {
            cursor: pointer;
        }
        button:disabled {
            cursor: not-allowed;
        }
        .card-lift {
            transition: transform 220ms cubic-bezier(0.16, 1, 0.3, 1), border-color 220ms ease, box-shadow 220ms ease;
        }
        .card-lift:hover {
            transform: translateY(-4px);
            border-color: #C4B5FD;
            box-shadow: 0 14px 28px -14px rgba(109, 40, 217, 0.20);
        }
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .card-lift:hover {
                transform: none;
            }
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body class="bg-[#FAFAFC] font-sans antialiased text-slate-900 selection:bg-[#F5F3FF] selection:text-[#6D28D9]">

    @if(session('success'))
        <div role="status" class="bg-emerald-700 text-white px-4 py-3 text-center text-sm font-semibold flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 1. FLOATING PILL NAVBAR -->
    <div class="sticky top-3 sm:top-4 z-50 px-3 sm:px-6">
        <header id="mainNavbar" class="max-w-6xl mx-auto rounded-full bg-[#0F0E17]/95 backdrop-blur-md border border-white/10 shadow-xl shadow-slate-950/15 px-2.5 sm:px-3.5 h-14 sm:h-16 flex items-center justify-between gap-3 transition-all duration-200">
            <a href="/" class="flex items-center gap-2.5 min-h-[40px] rounded-full pr-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA]">
                <div class="w-10 h-10 rounded-full bg-white p-1.5 flex items-center justify-center shrink-0 shadow-xs">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="28" height="28" class="w-full h-full rounded-full object-cover" />
                </div>
                <span class="font-extrabold text-base sm:text-lg text-white tracking-tight leading-none">
                    Luang<span class="text-[#A78BFA]">.In</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-7 text-[13px] font-semibold text-slate-300">
                <a href="#beranda" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA] rounded">Beranda</a>
                <a href="#pintu-masuk" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA] rounded">Pilihan Portal</a>
                <a href="#fitur" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA] rounded">Cara Kerja</a>
                <a href="#aplikasi" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA] rounded">Aplikasi Mobile</a>
                <a href="#faq" class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA] rounded">FAQ</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex min-h-[40px] px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-all items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA]">
                    Masuk
                </a>

                <a href="{{ route('register.pt') }}"
                   class="min-h-[40px] px-4 sm:px-5 py-2 rounded-full bg-white hover:bg-[#F5F3FF] text-slate-950 hover:text-[#6D28D9] text-xs sm:text-sm font-bold shadow-sm transition-all inline-flex items-center justify-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span>Daftar Mitra</span>
                </a>

                <button type="button"
                        id="mobileMenuBtn"
                        aria-expanded="false"
                        aria-controls="mobileMenu"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden min-h-[40px] min-w-[40px] w-10 h-10 rounded-full bg-white/10 text-white hover:bg-white/20 inline-flex items-center justify-center transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A78BFA]">
                    <span id="mobileMenuIcon" class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                </button>
            </div>
        </header>

        <!-- Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden max-w-6xl mx-auto mt-2 rounded-2xl bg-[#0F0E17]/95 backdrop-blur-md border border-white/10 shadow-xl p-3">
            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                <a href="#beranda" class="mobile-nav-link min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white flex items-center">Beranda</a>
                <a href="#pintu-masuk" class="mobile-nav-link min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white flex items-center">Pilihan Portal</a>
                <a href="#fitur" class="mobile-nav-link min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white flex items-center">Cara Kerja</a>
                <a href="#aplikasi" class="mobile-nav-link min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white flex items-center">Aplikasi Mobile</a>
                <a href="#faq" class="mobile-nav-link min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white flex items-center">FAQ</a>
                <div class="pt-2.5 mt-1 border-t border-white/10 sm:hidden">
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] w-full px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold flex items-center justify-center">
                        Masuk ke Akun
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <main class="overflow-x-hidden">
        <!-- 2. HERO SECTION -->
        <section id="beranda" class="bg-white border-b border-slate-200 pt-10 pb-12 sm:pt-16 sm:pb-16 lg:pt-20 lg:pb-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6" data-aos="fade-up">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F5F3FF] border border-[#DDD6FE] text-xs font-bold text-[#6D28D9]">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Platform Rekrutmen Harian • PT &amp; UMKM</span>
                        </div>
                        <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-slate-900 tracking-[-0.025em] leading-[1.1]">
                            Rekrut Pekerja Harian untuk <span class="text-[#6D28D9]">PT dan UMKM</span> dalam Satu Alur Rapi
                        </h1>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
                            Pasang lowongan kerja harian, tetapkan upah serta titik lokasi kerja di peta, lalu hubungi pelamar langsung lewat WhatsApp setelah akun usaha Anda terverifikasi.
                        </p>

                        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 pt-1">
                            <a href="{{ route('register.pt') }}"
                               class="min-h-[44px] px-6 py-3 rounded-lg bg-[#6D28D9] hover:bg-[#5B21B6] text-white text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6D28D9] focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_business</span>
                                <span>Daftar Mitra PT / UMKM</span>
                            </a>

                            <a href="{{ route('login') }}"
                               class="min-h-[44px] px-6 py-3 rounded-lg bg-white border border-slate-300 text-slate-800 hover:border-[#6D28D9] hover:text-[#6D28D9] text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6D28D9] focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                                <span>Masuk ke Akun</span>
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Ilustrasi Pekerja & Mitra Usaha -->
                    <div class="lg:col-span-5 min-w-0" data-aos="fade-up" data-aos-delay="120">
                        <div class="relative rounded-3xl bg-[#F5F3FF] border border-[#DDD6FE] p-2.5 sm:p-3 shadow-sm">
                            <img src="{{ asset('images/hero-worker.jpg') }}"
                                 alt="Ilustrasi pekerja harian dan pemilik usaha berkolaborasi melalui Luang.In"
                                 class="w-full h-auto rounded-2xl object-cover" />
                            <div class="mt-3 sm:mt-0 sm:absolute sm:bottom-5 sm:left-5 sm:right-5 bg-white/95 backdrop-blur-sm border border-slate-200/80 rounded-2xl px-4 py-3 shadow-md flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified_user</span>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-slate-900 truncate">Siap Kerja Harian</p>
                                        <p class="text-[11px] text-slate-500 truncate">Mitra &amp; pekerja terverifikasi</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold shrink-0">
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Strip 3 Pilar Operasional -->
                <div class="pt-8 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#6D28D9] bg-[#F5F3FF] px-2.5 py-1 rounded-md shrink-0">01</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Verifikasi Usaha Terstruktur</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Dokumen PT/CV dan UMKM diperiksa Superadmin sebelum lowongan tayang.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#6D28D9] bg-[#F5F3FF] px-2.5 py-1 rounded-md shrink-0">02</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Koordinat Lokasi di Peta</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Titik kerja ditandai di peta sehingga pelamar langsung tahu lokasi tugas.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#6D28D9] bg-[#F5F3FF] px-2.5 py-1 rounded-md shrink-0">03</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Tautan WhatsApp Otomatis</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Hubungi pelamar yang diterima langsung dengan format pesan siap kirim.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. PILIHAN PORTAL (ASIMETRIS: PT/UMKM UTAMA + 2 PERAN PENDUKUNG) -->
        <section id="pintu-masuk" class="py-12 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="max-w-2xl space-y-2" data-aos="fade-up">
                <p class="text-xs font-bold text-[#6D28D9] uppercase tracking-wide">Akses Sesuai Peran</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih Portal yang Anda Gunakan</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Alur masuk dipisahkan sesuai kebutuhan agar pengelolaan lowongan, lamaran kerja, dan moderasi tetap terstruktur.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <!-- Portal Utama: PT / CV & UMKM -->
                <div class="lg:col-span-7 bg-[#0F0E17] text-white rounded-3xl p-6 sm:p-8 flex flex-col justify-between space-y-6 border border-slate-800 shadow-sm" data-aos="fade-up" data-aos-delay="60">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between gap-3">
                            <span class="w-11 h-11 rounded-2xl bg-white/10 border border-white/15 text-[#C4B5FD] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">domain</span>
                            </span>
                            <span class="text-[11px] font-bold text-[#DDD6FE] bg-[#6D28D9] px-3 py-1 rounded-full">
                                Portal Mitra Usaha (Web)
                            </span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Perusahaan (PT / CV) &amp; UMKM</h3>
                            <p class="text-sm text-slate-300 leading-relaxed max-w-xl">
                                Kelola lowongan kerja harian, tentukan upah serta titik lokasi kerja di peta, dan seleksi kandidat dalam satu dashboard web terintegrasi.
                            </p>
                        </div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs sm:text-[13px] text-slate-200">
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-400 text-[18px]" aria-hidden="true">check_circle</span>
                                <span>Pasang loker &amp; pin peta GPS</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-400 text-[18px]" aria-hidden="true">check_circle</span>
                                <span>Seleksi pelamar &amp; CV instan</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-400 text-[18px]" aria-hidden="true">check_circle</span>
                                <span>Tautan WhatsApp otomatis</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-emerald-400 text-[18px]" aria-hidden="true">check_circle</span>
                                <span>Verifikasi legalitas resmi</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pt-5 border-t border-white/10 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('register.pt') }}"
                           class="min-h-[44px] px-6 py-2.5 rounded-full bg-white hover:bg-[#F5F3FF] text-slate-950 hover:text-[#6D28D9] text-sm font-bold transition-all inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span>Daftar Mitra Baru</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="min-h-[44px] px-6 py-2.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 text-white text-sm font-semibold transition-all inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Masuk Mitra
                        </a>
                    </div>
                </div>

                <!-- Portal Pendukung: Pekerja (Mobile) & Superadmin -->
                <div class="lg:col-span-5 flex flex-col gap-5">
                    <div class="flex-1 bg-white rounded-3xl border border-slate-200/90 p-6 card-lift flex flex-col justify-between space-y-5" data-aos="fade-up" data-aos-delay="130">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-[#F5F3FF] border border-[#DDD6FE] text-[#6D28D9] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">smartphone</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Pekerja Harian</h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Pencarian lowongan, pengiriman lamaran &amp; CV, serta pantauan status penerimaan dilakukan langsung melalui aplikasi mobile Luang.In.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs font-semibold text-slate-500">Khusus Aplikasi Android</span>
                            <a href="#aplikasi"
                               class="min-h-[40px] px-4 py-2 rounded-full bg-[#F5F3FF] hover:bg-[#EDE9FE] text-[#6D28D9] text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5">
                                <span>Download Aplikasi</span>
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                            </a>
                        </div>
                    </div>

                    <div class="flex-1 bg-white rounded-3xl border border-slate-200/90 p-6 card-lift flex flex-col justify-between space-y-5" data-aos="fade-up" data-aos-delay="190">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shield_person</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Superadmin Moderasi</h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Verifikasi legalitas PT/UMKM, moderasi lowongan, dan kelola laporan operasional platform.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <span class="text-xs font-medium text-slate-500">Khusus Tim Moderasi</span>
                            <a href="{{ route('admin_pt.dashboard') }}"
                               class="min-h-[40px] px-5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold transition-colors inline-flex items-center justify-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6D28D9]">
                                <span>Buka Panel</span>
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CARA KERJA & FITUR -->
        <section id="fitur" class="py-12 sm:py-16 lg:py-20 bg-white border-y border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-5 space-y-3 lg:sticky lg:top-28" data-aos="fade-up">
                    <p class="text-xs font-bold text-[#6D28D9] uppercase tracking-wide">Alur Operasional</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Dirancang untuk Kebutuhan Rekrutmen Harian
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Dari verifikasi usaha hingga koordinasi di hari kerja, seluruh proses dibuat ringkas agar tim operasional tidak kehilangan waktu.
                    </p>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-xl bg-[#F8FAFC] border border-slate-200 card-lift space-y-2.5" data-aos="fade-up" data-aos-delay="50">
                        <div class="flex items-center justify-between">
                            <span class="w-9 h-9 rounded-lg bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span>
                            </span>
                            <span class="text-xs font-bold text-slate-400">01</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Titik Lokasi Peta Akurat</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Tentukan koordinat lokasi kerja langsung di peta agar pekerja tahu titik kumpul atau penjemputan.
                        </p>
                    </div>

                    <div class="p-5 rounded-xl bg-[#F8FAFC] border border-slate-200 card-lift space-y-2.5" data-aos="fade-up" data-aos-delay="110">
                        <div class="flex items-center justify-between">
                            <span class="w-9 h-9 rounded-lg bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">forum</span>
                            </span>
                            <span class="text-xs font-bold text-slate-400">02</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Koordinasi WhatsApp Otomatis</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Tautan WhatsApp dengan pesan konfirmasi siap pakai tersedia saat status pelamar diubah menjadi diterima.
                        </p>
                    </div>

                    <div class="p-5 rounded-xl bg-[#F8FAFC] border border-slate-200 card-lift space-y-2.5" data-aos="fade-up" data-aos-delay="170">
                        <div class="flex items-center justify-between">
                            <span class="w-9 h-9 rounded-lg bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fact_check</span>
                            </span>
                            <span class="text-xs font-bold text-slate-400">03</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Seleksi Pelamar Ringkas</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Pantau daftar pelamar masuk dan perbarui status penerimaan langsung dari satu halaman dashboard.
                        </p>
                    </div>

                    <div class="p-5 rounded-xl bg-[#F8FAFC] border border-slate-200 card-lift space-y-2.5" data-aos="fade-up" data-aos-delay="230">
                        <div class="flex items-center justify-between">
                            <span class="w-9 h-9 rounded-lg bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified_user</span>
                            </span>
                            <span class="text-xs font-bold text-slate-400">04</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Moderasi Superadmin</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Setiap akun PT/UMKM dan penayangan lowongan melewati pemeriksaan dokumen oleh Superadmin.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        @php
            $mobileRelease = \Illuminate\Support\Facades\Cache::remember('luangin_mobile_latest_release', 600, function () {
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(3)
                        ->withHeaders(['Accept' => 'application/vnd.github+json'])
                        ->get('https://api.github.com/repos/novanisa82-star/Luang.in_mobile/releases/latest');

                    if ($response->successful()) {
                        $json = $response->json();
                        $apkAsset = collect($json['assets'] ?? [])->first(function ($asset) {
                            return str_ends_with(strtolower($asset['name'] ?? ''), '.apk');
                        });

                        return [
                            'version' => $json['tag_name'] ?? 'Terbaru',
                            'download_url' => $apkAsset['browser_download_url'] ?? ($json['html_url'] ?? 'https://github.com/novanisa82-star/Luang.in_mobile/releases/latest'),
                            'release_url' => $json['html_url'] ?? 'https://github.com/novanisa82-star/Luang.in_mobile/releases/latest',
                            'file_name' => $apkAsset['name'] ?? 'LuangIn-latest.apk',
                            'size_mb' => isset($apkAsset['size']) ? number_format($apkAsset['size'] / 1048576, 1) . ' MB' : null,
                        ];
                    }
                } catch (\Throwable $e) {
                    // Fallback ke halaman releases GitHub jika request gagal/offline
                }

                return [
                    'version' => 'Terbaru',
                    'download_url' => 'https://github.com/novanisa82-star/Luang.in_mobile/releases/latest',
                    'release_url' => 'https://github.com/novanisa82-star/Luang.in_mobile/releases/latest',
                    'file_name' => 'LuangIn.apk',
                    'size_mb' => null,
                ];
            });
        @endphp

        <!-- 5. APLIKASI MOBILE PELAMAR (AUTO-SYNC GITHUB RELEASES) -->
        <section id="aplikasi" class="py-12 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center" data-aos="fade-up">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F5F3FF] border border-[#DDD6FE] text-xs font-bold text-[#6D28D9]">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">android</span>
                        <span>Aplikasi Pelamar Kerja (Android)</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Cari &amp; Lamar Kerja Lebih Cepat Lewat Aplikasi Mobile Luang.In
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed max-w-xl">
                        Seluruh proses pencarian lowongan harian, unggah CV, verifikasi KTP, hingga pantauan status lamaran dilakukan langsung dari smartphone Anda.
                    </p>

                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 pt-1">
                        <li class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[18px]" aria-hidden="true">check_circle</span>
                            <span>Peta lokasi kerja interaktif &amp; filter upah harian</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[18px]" aria-hidden="true">check_circle</span>
                            <span>Lamar pekerjaan cukup sekali klik dengan CV tersimpan</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[18px]" aria-hidden="true">check_circle</span>
                            <span>Riwayat lamaran, kontak WhatsApp PT, &amp; fitur pengaduan</span>
                        </li>
                    </ul>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-3">
                        <a href="{{ $mobileRelease['download_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="min-h-[46px] px-6 py-3 rounded-full bg-[#6D28D9] hover:bg-[#5B21B6] text-white text-sm font-bold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6D28D9] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                            <span>Download APK ({{ $mobileRelease['version'] }})</span>
                        </a>

                        <a href="{{ $mobileRelease['release_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="min-h-[46px] px-5 py-3 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors inline-flex items-center justify-center gap-1.5">
                            <span>Catatan Rilis GitHub</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#FAFAFC] rounded-2xl border border-slate-200 p-6 space-y-5">
                        <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-200">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-2xl bg-[#6D28D9] text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">install_mobile</span>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-900">Luang.In Mobile</p>
                                    <p class="text-xs text-slate-500">Sinkron otomatis dengan GitHub Releases</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                {{ $mobileRelease['version'] }}
                            </span>
                        </div>

                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="flex items-center justify-between py-2 border-b border-slate-200/70">
                                <span class="text-slate-500">Nama File</span>
                                <span class="font-bold text-slate-900 truncate max-w-[190px]">{{ $mobileRelease['file_name'] }}</span>
                            </div>
                            @if($mobileRelease['size_mb'])
                                <div class="flex items-center justify-between py-2 border-b border-slate-200/70">
                                    <span class="text-slate-500">Ukuran APK</span>
                                    <span class="font-bold text-slate-900">{{ $mobileRelease['size_mb'] }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between py-2">
                                <span class="text-slate-500">Kompatibilitas</span>
                                <span class="font-bold text-slate-900">Android 6.0+</span>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500 leading-relaxed bg-white border border-slate-200 rounded-xl p-3">
                            Setiap kali pembaruan aplikasi mobile dirilis di GitHub, tautan unduhan di halaman ini otomatis mengarah ke versi APK terbaru.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. FAQ -->
        <section id="faq" class="py-12 sm:py-16 lg:py-20 bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-4 space-y-3" data-aos="fade-up">
                    <p class="text-xs font-bold text-[#6D28D9] uppercase tracking-wide">Bantuan</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pertanyaan Umum</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ringkasan jawaban untuk mitra usaha dan pekerja mengenai alur pendaftaran, verifikasi, hingga koordinasi kerja.
                    </p>
                    <div class="pt-1">
                        <a href="mailto:support@luang.in" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#6D28D9] hover:underline">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                            <span>Butuh bantuan lain? Hubungi kami</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-up" data-aos-delay="80">
                    <details class="group p-5 border border-slate-200 rounded-2xl bg-[#FAFAFC] open:bg-white open:border-[#DDD6FE] open:shadow-sm transition-all" open>
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Bagaimana cara PT atau UMKM mulai memasang lowongan?</span>
                            <span class="material-symbols-outlined text-slate-400 group-open:rotate-180 group-open:text-[#6D28D9] transition-transform shrink-0" aria-hidden="true">expand_more</span>
                        </summary>
                        <p class="text-sm text-slate-600 leading-relaxed pt-2">
                            Daftarkan akun melalui halaman <a href="{{ route('register.pt') }}" class="text-[#6D28D9] font-semibold hover:underline">Daftar Mitra PT/UMKM</a>. Setelah dokumen usaha diverifikasi oleh Superadmin, Anda dapat langsung masuk dan membuat lowongan kerja harian.
                        </p>
                    </details>

                    <details class="group p-5 border border-slate-200 rounded-2xl bg-[#FAFAFC] open:bg-white open:border-[#DDD6FE] open:shadow-sm transition-all">
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Apa perbedaan syarat dokumen untuk PT/CV dan UMKM?</span>
                            <span class="material-symbols-outlined text-slate-400 group-open:rotate-180 group-open:text-[#6D28D9] transition-transform shrink-0" aria-hidden="true">expand_more</span>
                        </summary>
                        <p class="text-sm text-slate-600 leading-relaxed pt-2">
                            Untuk PT/CV diperlukan NIB, dokumen NIB/NPWP, dan ID Card atau surat tugas PIC. Untuk UMKM/perorangan, NIB bersifat opsional dan cukup mengunggah foto tempat usaha serta KTP pemilik usaha.
                        </p>
                    </details>

                    <details class="group p-5 border border-slate-200 rounded-2xl bg-[#FAFAFC] open:bg-white open:border-[#DDD6FE] open:shadow-sm transition-all">
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Bagaimana koordinasi dengan pekerja setelah lamaran diterima?</span>
                            <span class="material-symbols-outlined text-slate-400 group-open:rotate-180 group-open:text-[#6D28D9] transition-transform shrink-0" aria-hidden="true">expand_more</span>
                        </summary>
                        <p class="text-sm text-slate-600 leading-relaxed pt-2">
                            Ketika status pelamar diubah menjadi diterima di dashboard mitra, sistem menyiapkan tautan WhatsApp dengan format pesan konfirmasi agar Anda bisa langsung menghubungi pekerja.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        <!-- 7. CTA PENUTUP -->
        <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6" data-aos="fade-up">
            <div class="bg-[#0F0E17] rounded-3xl p-7 sm:p-11 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 text-white border border-slate-800 shadow-sm">
                <div class="space-y-2 max-w-xl">
                    <p class="text-xs font-bold text-[#C4B5FD] uppercase tracking-wider">Mulai Sekarang</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Siap Merekrut Tenaga Harian untuk Usaha Anda?</h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Daftarkan PT, CV, atau UMKM Anda sekarang dan kelola lowongan kerja harian dalam satu dashboard yang rapi.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto shrink-0">
                    <a href="{{ route('register.pt') }}"
                       class="min-h-[44px] px-6 py-3 rounded-full bg-white hover:bg-[#F5F3FF] text-slate-950 hover:text-[#6D28D9] text-sm font-bold transition-all inline-flex items-center justify-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span>Daftar Mitra PT / UMKM</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] px-6 py-3 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 text-white text-sm font-semibold transition-all inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- 8. FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-sm">
                <a href="/" class="inline-flex items-center gap-2.5 font-extrabold text-lg text-slate-900">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="32" height="32" class="w-8 h-8 rounded-lg object-cover shrink-0" />
                    <span>Luang<span class="text-[#6D28D9]">.In</span></span>
                </a>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Portal rekrutmen tenaga kerja harian untuk PT, UMKM, dan pekerja lapangan di Indonesia.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-slate-600">
                <a href="{{ route('login') }}" class="py-2 hover:text-[#6D28D9] transition-colors">Masuk</a>
                <a href="{{ route('register.pt') }}" class="py-2 hover:text-[#6D28D9] transition-colors">Daftar Mitra PT/UMKM</a>
                <a href="{{ route('admin_pt.dashboard') }}" class="py-2 hover:text-[#6D28D9] transition-colors">Dashboard</a>
                <a href="mailto:support@luang.in" class="py-2 hover:text-[#6D28D9] transition-colors">support@luang.in</a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 mt-6 border-t border-slate-200 text-xs text-slate-500 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} Luang.In. Seluruh hak cipta dilindungi.</span>
            <span>Dibangun untuk rekrutmen kerja harian di Indonesia.</span>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.AOS) {
                AOS.init({
                    duration: 550,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 30,
                    disable: function () {
                        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    }
                });
            }

            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                window.addEventListener('scroll', function () {
                    navbar.classList.toggle('shadow-sm', window.scrollY > 12);
                }, { passive: true });
            }

            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileMenuIcon');
            if (!btn || !menu) return;

            function setMenu(open) {
                menu.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (icon) icon.textContent = open ? 'close' : 'menu';
            }

            btn.addEventListener('click', function () {
                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                setMenu(!isOpen);
            });

            menu.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMenu(false);
                });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setMenu(false);
                    btn.focus();
                }
            });
        });
    </script>
</body>

</html>
