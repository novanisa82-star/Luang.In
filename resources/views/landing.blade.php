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
                            DEFAULT: '#4E56C0',
                            hover: '#3F46A6',
                            deep: '#313787',
                            soft: '#EEF0FB',
                            border: '#D5D8F5',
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
            border-color: #4E56C0;
            box-shadow: 0 14px 28px -14px rgba(78, 86, 192, 0.22);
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

<body class="bg-[#F8FAFC] font-sans antialiased text-slate-900 selection:bg-[#EEF0FB] selection:text-[#4E56C0]">

    @if(session('success'))
        <div role="status" class="bg-emerald-700 text-white px-4 py-3 text-center text-sm font-semibold flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 1. NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2 rounded-lg">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="36" height="36" class="w-9 h-9 rounded-lg object-cover shrink-0" />
                <span>
                    <span class="font-extrabold text-lg sm:text-xl text-slate-900 tracking-tight block leading-none">
                        Luang<span class="text-[#4E56C0]">.In</span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-500 block mt-0.5">Rekrutmen Kerja Harian</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="py-2 hover:text-[#4E56C0] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded">Beranda</a>
                <a href="#pintu-masuk" class="py-2 hover:text-[#4E56C0] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded">Pilihan Portal</a>
                <a href="#fitur" class="py-2 hover:text-[#4E56C0] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded">Cara Kerja</a>
                <a href="#lowongan" class="py-2 hover:text-[#4E56C0] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded">Lowongan</a>
                <a href="#faq" class="py-2 hover:text-[#4E56C0] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded">FAQ</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('login') }}"
                   class="min-h-[44px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-800 hover:border-[#4E56C0] hover:text-[#4E56C0] transition-colors inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                    Masuk
                </a>

                <a href="{{ route('register.pt') }}"
                   class="hidden sm:inline-flex min-h-[44px] px-4 py-2 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-sm font-semibold transition-colors items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                    Daftar Mitra PT/UMKM
                </a>

                <button type="button"
                        id="mobileMenuBtn"
                        aria-expanded="false"
                        aria-controls="mobileMenu"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden min-h-[44px] min-w-[44px] px-3 rounded-lg border border-slate-300 bg-white text-slate-700 hover:border-[#4E56C0] hover:text-[#4E56C0] inline-flex items-center justify-center gap-1.5 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                    <span id="mobileMenuIcon" class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white">
            <nav aria-label="Navigasi mobile" class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-1">
                <a href="#beranda" class="mobile-nav-link min-h-[44px] px-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:text-[#4E56C0] flex items-center">Beranda</a>
                <a href="#pintu-masuk" class="mobile-nav-link min-h-[44px] px-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:text-[#4E56C0] flex items-center">Pilihan Portal</a>
                <a href="#fitur" class="mobile-nav-link min-h-[44px] px-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:text-[#4E56C0] flex items-center">Cara Kerja</a>
                <a href="#lowongan" class="mobile-nav-link min-h-[44px] px-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:text-[#4E56C0] flex items-center">Lowongan</a>
                <a href="#faq" class="mobile-nav-link min-h-[44px] px-3 rounded-lg text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC] hover:text-[#4E56C0] flex items-center">FAQ</a>
                <div class="pt-2 mt-1 border-t border-slate-200 sm:hidden">
                    <a href="{{ route('register.pt') }}"
                       class="min-h-[44px] w-full px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-sm font-semibold flex items-center justify-center">
                        Daftar Mitra PT/UMKM
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="overflow-x-hidden">
        <!-- 2. HERO SECTION -->
        <section id="beranda" class="bg-white border-b border-slate-200 pt-10 pb-12 sm:pt-16 sm:pb-16 lg:pt-20 lg:pb-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6" data-aos="fade-up">
                        <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-slate-900 tracking-[-0.025em] leading-[1.1]">
                            Rekrut Pekerja Harian untuk <span class="text-[#4E56C0]">PT dan UMKM</span> dalam Satu Alur Rapi
                        </h1>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
                            Pasang lowongan kerja harian, tetapkan upah serta titik lokasi kerja di peta, lalu hubungi pelamar langsung lewat WhatsApp setelah akun usaha Anda terverifikasi.
                        </p>

                        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 pt-1">
                            <a href="{{ route('register.pt') }}"
                               class="min-h-[44px] px-6 py-3 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_business</span>
                                <span>Daftar Mitra PT / UMKM</span>
                            </a>

                            <a href="{{ route('login') }}"
                               class="min-h-[44px] px-6 py-3 rounded-lg bg-white border border-slate-300 text-slate-800 hover:border-[#4E56C0] hover:text-[#4E56C0] text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                                <span>Masuk ke Akun</span>
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Interactive Product Preview Switcher -->
                    <div class="lg:col-span-5 min-w-0" data-aos="fade-up" data-aos-delay="120">
                        @php
                            $featuredJob = ($lowongans ?? collect())->first();
                        @endphp
                        <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
                            <!-- Switcher Tabs -->
                            <div role="tablist" aria-label="Pratinjau fitur Luang.In" class="grid grid-cols-2 gap-2 p-1 bg-white rounded-xl border border-slate-200">
                                <button type="button"
                                        role="tab"
                                        id="tabPreviewJob"
                                        aria-selected="true"
                                        aria-controls="panelPreviewJob"
                                        onclick="switchHeroPreview('job')"
                                        class="min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold bg-[#4E56C0] text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                    Tampilan Lowongan
                                </button>
                                <button type="button"
                                        role="tab"
                                        id="tabPreviewWa"
                                        aria-selected="false"
                                        aria-controls="panelPreviewWa"
                                        onclick="switchHeroPreview('wa')"
                                        class="min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                    Alur WhatsApp
                                </button>
                            </div>

                            <!-- Panel 1: Job Card Preview -->
                            <div id="panelPreviewJob" role="tabpanel" aria-labelledby="tabPreviewJob" class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                                <div class="flex items-center justify-between gap-3 pb-3.5 border-b border-slate-200">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg bg-[#4E56C0] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ $featuredJob ? strtoupper(substr($featuredJob->user->name ?? 'PT', 0, 2)) : 'PT' }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-sm text-slate-900 truncate">
                                                {{ $featuredJob->user->name ?? 'Contoh Mitra Usaha' }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $featuredJob ? 'Lowongan Aktif Terbaru' : 'Contoh Tampilan Lowongan' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-md bg-[#EEF0FB] text-xs font-semibold text-[#4E56C0] shrink-0">
                                        {{ $featuredJob->durasi ?? 'Harian' }}
                                    </span>
                                </div>

                                <div class="space-y-1.5">
                                    <h2 class="font-bold text-slate-900 text-base leading-snug">
                                        {{ $featuredJob->judul ?? 'Tenaga Bantu Operasional & Gudang' }}
                                    </h2>
                                    <p class="text-base font-extrabold text-[#4E56C0]">
                                        @if($featuredJob)
                                            Rp {{ number_format((float)$featuredJob->upah, 0, ',', '.') }}
                                        @else
                                            Nominal upah ditetapkan per lowongan
                                        @endif
                                    </p>
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-2">
                                        {{ $featuredJob ? \Illuminate\Support\Str::limit($featuredJob->deskripsi, 110) : 'Deskripsi tugas, jam kerja, serta titik lokasi penjemputan tampil langsung untuk pelamar.' }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-200">
                                    <span class="text-xs text-slate-600 font-medium flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[#4E56C0] text-[18px]" aria-hidden="true">group</span>
                                        @if($featuredJob)
                                            <span>{{ $featuredJob->applications_count ?? 0 }} pelamar terdaftar</span>
                                        @else
                                            <span>Pelamar terpantau di dashboard</span>
                                        @endif
                                    </span>
                                    <a href="{{ route('login') }}"
                                       class="min-h-[44px] px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors inline-flex items-center justify-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                        Buka Portal
                                    </a>
                                </div>
                            </div>

                            <!-- Panel 2: WhatsApp Workflow Preview -->
                            <div id="panelPreviewWa" role="tabpanel" aria-labelledby="tabPreviewWa" class="hidden bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                                <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-slate-200">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-9 h-9 rounded-lg bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                                        </span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Konfirmasi Pelamar</p>
                                            <p class="text-xs text-slate-500">Contoh Alur Penerimaan</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                                        Diterima
                                    </span>
                                </div>

                                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-200 text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    Saat status pelamar diubah menjadi <strong class="text-slate-900">Diterima</strong> di dashboard mitra, sistem menyiapkan tautan WhatsApp berisi pesan konfirmasi kerja agar koordinasi jadwal langsung berjalan.
                                </div>

                                <div class="flex items-center justify-between gap-3 pt-1">
                                    <span class="text-xs text-slate-500">Siap dipakai dari dashboard PT/UMKM</span>
                                    <a href="{{ route('register.pt') }}"
                                       class="min-h-[44px] px-4 py-2 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                        Daftar Mitra
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Strip 3 Pilar Operasional -->
                <div class="pt-8 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#4E56C0] bg-[#EEF0FB] px-2.5 py-1 rounded-md shrink-0">01</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Verifikasi Usaha Terstruktur</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Dokumen PT/CV dan UMKM diperiksa Superadmin sebelum lowongan tayang.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#4E56C0] bg-[#EEF0FB] px-2.5 py-1 rounded-md shrink-0">02</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Koordinat Lokasi di Peta</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Titik kerja ditandai di peta sehingga pelamar langsung tahu lokasi tugas.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-xs font-extrabold text-[#4E56C0] bg-[#EEF0FB] px-2.5 py-1 rounded-md shrink-0">03</span>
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
                <p class="text-xs font-bold text-[#4E56C0] uppercase tracking-wide">Akses Sesuai Peran</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih Portal yang Anda Gunakan</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Alur masuk dipisahkan sesuai kebutuhan agar pengelolaan lowongan, lamaran kerja, dan moderasi tetap terstruktur.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <!-- Portal Utama: PT / CV & UMKM -->
                <div class="lg:col-span-7 bg-[#4E56C0] text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between space-y-8" data-aos="fade-up" data-aos-delay="60">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="w-12 h-12 rounded-xl bg-white/15 text-white flex items-center justify-center">
                                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">domain</span>
                            </span>
                            <span class="text-xs font-bold text-[#EEF0FB] bg-white/10 px-3 py-1 rounded-md">
                                Mitra Usaha
                            </span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Perusahaan (PT / CV) &amp; UMKM</h3>
                            <p class="text-sm text-[#EEF0FB] leading-relaxed max-w-xl">
                                Buat lowongan kerja harian, atur upah serta lokasi penugasan di peta, tinjau daftar pelamar masuk, dan hubungi kandidat terpilih via WhatsApp.
                            </p>
                        </div>
                    </div>

                    <div class="pt-5 border-t border-white/20 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('register.pt') }}"
                           class="min-h-[44px] px-5 py-2.5 rounded-lg bg-white hover:bg-[#EEF0FB] text-[#4E56C0] text-sm font-bold transition-colors inline-flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span>Daftar Mitra Baru</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="min-h-[44px] px-5 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 border border-white/25 text-white text-sm font-semibold transition-colors inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Masuk Mitra
                        </a>
                    </div>
                </div>

                <!-- Portal Pendukung: Pekerja & Superadmin -->
                <div class="lg:col-span-5 flex flex-col gap-5">
                    <div class="flex-1 bg-white rounded-2xl border border-slate-200 p-6 card-lift flex flex-col justify-between space-y-5" data-aos="fade-up" data-aos-delay="130">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">badge</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-bold text-slate-900">Pekerja Harian</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    Cari lowongan harian terdekat, kirim lamaran, dan terima instruksi kerja.
                                </p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('login') }}"
                               class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                Masuk &amp; Cari Kerja
                            </a>
                        </div>
                    </div>

                    <div class="flex-1 bg-white rounded-2xl border border-slate-200 p-6 card-lift flex flex-col justify-between space-y-5" data-aos="fade-up" data-aos-delay="190">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shield_person</span>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-lg font-bold text-slate-900">Superadmin Moderasi</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    Verifikasi legalitas PT/UMKM, moderasi lowongan, dan kelola laporan operasional.
                                </p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('admin_pt.dashboard') }}"
                               class="min-h-[44px] w-full px-4 py-2.5 rounded-lg bg-white hover:bg-[#F8FAFC] border border-slate-300 text-slate-800 text-sm font-semibold transition-colors flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                Buka Panel Superadmin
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
                    <p class="text-xs font-bold text-[#4E56C0] uppercase tracking-wide">Alur Operasional</p>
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
                            <span class="w-9 h-9 rounded-lg bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center">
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
                            <span class="w-9 h-9 rounded-lg bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center">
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
                            <span class="w-9 h-9 rounded-lg bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center">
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
                            <span class="w-9 h-9 rounded-lg bg-[#EEF0FB] text-[#4E56C0] flex items-center justify-center">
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

        <!-- 5. LOWONGAN TERKINI -->
        <section id="lowongan" class="py-12 sm:py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-aos="fade-up">
                <div>
                    <p class="text-xs font-bold text-[#4E56C0] uppercase tracking-wide mb-1">Lowongan Terkini</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Peluang Kerja Harian Aktif</h2>
                </div>
                <a href="{{ route('login') }}"
                   class="min-h-[44px] inline-flex items-center gap-1.5 text-sm text-[#4E56C0] font-semibold hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded px-1">
                    <span>Masuk untuk lihat semua</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($lowongans ?? [] as $index => $job)
                    <article class="bg-white rounded-xl border border-slate-200 p-5 card-lift flex flex-col justify-between space-y-4"
                             data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 60 }}">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#EEF0FB] text-[#4E56C0]">
                                    {{ $job->durasi ?? 'Harian' }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    {{ $job->created_at ? $job->created_at->diffForHumans() : 'Baru saja' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-base leading-snug line-clamp-1">{{ $job->judul }}</h3>
                            <p class="text-sm text-[#4E56C0] font-bold">
                                Rp {{ number_format((float)$job->upah, 0, ',', '.') }}
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit($job->deskripsi, 85) }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs text-slate-800 font-semibold truncate">
                                    {{ $job->user->name ?? 'Mitra PT' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $job->applications_count ?? ($job->applications ? $job->applications->count() : 0) }} pelamar
                                </p>
                            </div>
                            <a href="{{ route('login') }}"
                               class="min-h-[44px] px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-xs font-semibold transition-colors inline-flex items-center justify-center shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                                Lamar
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full p-8 text-center bg-white rounded-xl border border-slate-200 space-y-3" data-aos="fade-up">
                        <p class="text-sm font-semibold text-slate-700">Belum ada lowongan aktif yang ditayangkan saat ini.</p>
                        <p class="text-xs text-slate-500">Mitra PT atau UMKM dapat mendaftar dan memasang lowongan harian pertama.</p>
                        <div class="pt-1">
                            <a href="{{ route('register.pt') }}"
                               class="min-h-[44px] px-5 py-2.5 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white text-xs font-semibold inline-flex items-center justify-center">
                                Daftar &amp; Pasang Lowongan
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 6. FAQ -->
        <section id="faq" class="py-12 sm:py-16 lg:py-20 bg-white border-t border-slate-200">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
                <div class="space-y-1.5" data-aos="fade-up">
                    <p class="text-xs font-bold text-[#4E56C0] uppercase tracking-wide">Bantuan</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pertanyaan Umum</h2>
                </div>

                <div class="space-y-3" data-aos="fade-up" data-aos-delay="80">
                    <details class="group p-5 border border-slate-200 rounded-xl bg-[#F8FAFC] open:bg-white open:border-[#4E56C0] transition-colors" open>
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Bagaimana cara PT atau UMKM mulai memasang lowongan?</span>
                            <span class="material-symbols-outlined text-slate-500 group-open:rotate-180 group-open:text-[#4E56C0] transition-transform" aria-hidden="true">expand_more</span>
                        </summary>
                        <p class="text-sm text-slate-600 leading-relaxed pt-2">
                            Daftarkan akun melalui halaman <a href="{{ route('register.pt') }}" class="text-[#4E56C0] font-semibold hover:underline">Daftar Mitra PT/UMKM</a>. Setelah dokumen usaha diverifikasi oleh Superadmin, Anda dapat langsung masuk dan membuat lowongan kerja harian.
                        </p>
                    </details>

                    <details class="group p-5 border border-slate-200 rounded-xl bg-[#F8FAFC] open:bg-white open:border-[#4E56C0] transition-colors">
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Apa perbedaan syarat dokumen untuk PT/CV dan UMKM?</span>
                            <span class="material-symbols-outlined text-slate-500 group-open:rotate-180 group-open:text-[#4E56C0] transition-transform" aria-hidden="true">expand_more</span>
                        </summary>
                        <p class="text-sm text-slate-600 leading-relaxed pt-2">
                            Untuk PT/CV diperlukan NIB, dokumen NIB/NPWP, dan ID Card atau surat tugas PIC. Untuk UMKM/perorangan, NIB bersifat opsional dan cukup mengunggah foto tempat usaha serta KTP pemilik usaha.
                        </p>
                    </details>

                    <details class="group p-5 border border-slate-200 rounded-xl bg-[#F8FAFC] open:bg-white open:border-[#4E56C0] transition-colors">
                        <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base list-none min-h-[44px]">
                            <span>Bagaimana koordinasi dengan pekerja setelah lamaran diterima?</span>
                            <span class="material-symbols-outlined text-slate-500 group-open:rotate-180 group-open:text-[#4E56C0] transition-transform" aria-hidden="true">expand_more</span>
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
            <div class="bg-[#4E56C0] rounded-2xl p-6 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 text-white">
                <div class="space-y-2 max-w-xl">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Siap Merekrut Tenaga Harian untuk Usaha Anda?</h2>
                    <p class="text-sm text-[#EEF0FB] leading-relaxed">
                        Daftarkan PT, CV, atau UMKM Anda sekarang dan kelola lowongan kerja harian dalam satu dashboard.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                    <a href="{{ route('register.pt') }}"
                       class="min-h-[44px] px-6 py-3 rounded-lg bg-white hover:bg-[#EEF0FB] text-[#4E56C0] text-sm font-bold transition-colors inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Daftar Mitra PT / UMKM
                    </a>
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-white/25 text-white text-sm font-semibold transition-colors inline-flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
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
                <a href="/" class="inline-flex items-center gap-2 font-extrabold text-lg text-slate-900">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="32" height="32" class="w-8 h-8 rounded-lg object-cover shrink-0" />
                    <span>Luang.In</span>
                </a>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Portal rekrutmen tenaga kerja harian untuk PT, UMKM, dan pekerja lapangan di Indonesia.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-slate-600">
                <a href="{{ route('login') }}" class="py-2 hover:text-[#4E56C0] transition-colors">Masuk</a>
                <a href="{{ route('register.pt') }}" class="py-2 hover:text-[#4E56C0] transition-colors">Daftar Mitra PT/UMKM</a>
                <a href="{{ route('admin_pt.dashboard') }}" class="py-2 hover:text-[#4E56C0] transition-colors">Dashboard</a>
                <a href="mailto:support@luang.in" class="py-2 hover:text-[#4E56C0] transition-colors">support@luang.in</a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 mt-6 border-t border-slate-200 text-xs text-slate-500">
            &copy; {{ date('Y') }} Luang.In. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        function switchHeroPreview(mode) {
            const tabJob = document.getElementById('tabPreviewJob');
            const tabWa = document.getElementById('tabPreviewWa');
            const panelJob = document.getElementById('panelPreviewJob');
            const panelWa = document.getElementById('panelPreviewWa');

            const isJob = mode === 'job';
            tabJob.setAttribute('aria-selected', isJob ? 'true' : 'false');
            tabWa.setAttribute('aria-selected', !isJob ? 'true' : 'false');

            tabJob.className = isJob
                ? 'min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold bg-[#4E56C0] text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]'
                : 'min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]';

            tabWa.className = !isJob
                ? 'min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold bg-[#4E56C0] text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]'
                : 'min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]';

            panelJob.classList.toggle('hidden', !isJob);
            panelWa.classList.toggle('hidden', isJob);
        }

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
