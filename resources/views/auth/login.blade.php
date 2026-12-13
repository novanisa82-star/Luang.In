<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk ke Portal | Luang.In</title>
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
        a[href], button:not(:disabled), label[for] {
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

    <header class="max-w-4xl w-full mx-auto pt-2 pb-4 flex items-center justify-between">
        <a href="/" class="inline-flex items-center gap-2 min-h-[44px] text-slate-900 font-extrabold text-lg tracking-tight focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] rounded-lg px-1">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Luang.In" width="32" height="32" class="w-8 h-8 rounded-lg object-cover shrink-0" />
            <span>Luang<span class="text-[#4E56C0]">.In</span></span>
        </a>
        <a href="/" class="min-h-[44px] px-3 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#4E56C0] inline-flex items-center gap-1 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Beranda</span>
        </a>
    </header>

    <main class="w-full max-w-4xl mx-auto my-auto">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12" data-aos="fade-up">
            <!-- Panel Brand Kiri -->
            <div class="md:col-span-5 bg-[#4E56C0] text-white p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-3">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-white/15">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">domain</span>
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight leading-snug">
                        Portal Rekrutmen Kerja Harian
                    </h2>
                    <p class="text-xs sm:text-sm text-[#EEF0FB] leading-relaxed">
                        Masuk untuk mengelola lowongan kerja, memantau pelamar masuk, atau melakukan moderasi akun mitra.
                    </p>
                </div>

                <ul class="space-y-2.5 text-xs sm:text-sm text-[#EEF0FB] pt-4 border-t border-white/20">
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Kelola lowongan &amp; upah harian</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Seleksi pelamar dalam satu layar</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        <span>Koordinasi langsung via WhatsApp</span>
                    </li>
                </ul>
            </div>

            <!-- Panel Form Kanan -->
            <div class="md:col-span-7 p-6 sm:p-8 lg:p-10">
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Masuk ke Akun
                    </h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Gunakan email dan password yang terdaftar di Luang.In.
                    </p>
                </div>

                @if(session('success'))
                    <div role="status" class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-emerald-700 shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <span class="leading-relaxed font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-red-600 shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span class="leading-relaxed font-medium">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="loginEmail" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                            Alamat Email <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">
                                mail
                            </span>
                            <input type="email" id="loginEmail" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="email@perusahaan.com"
                                   class="w-full min-h-[44px] pl-10 pr-4 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                        </div>
                    </div>

                    <div>
                        <label for="loginPassword" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                            Password <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]" aria-hidden="true">
                                lock
                            </span>
                            <input type="password" id="loginPassword" name="password" required autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full min-h-[44px] pl-10 pr-12 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4E56C0] focus:border-[#4E56C0] transition-colors" />
                            <button type="button" onclick="togglePassword('loginPassword', 'loginPasswordIcon')"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute right-1 top-1/2 -translate-y-1/2 min-w-[44px] min-h-[44px] text-slate-500 hover:text-slate-800 transition-colors flex items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                <span id="loginPasswordIcon" class="material-symbols-outlined text-[20px]" aria-hidden="true">
                                    visibility
                                </span>
                            </button>
                        </div>
                    </div>

                    @if(!empty($requireCaptcha))
                        <!-- Verifikasi Keamanan (CAPTCHA) setelah 3x gagal login -->
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label for="input-login-captcha" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-800">
                                    <span class="material-symbols-outlined text-[#4E56C0] text-[18px]" aria-hidden="true">verified_user</span>
                                    <span>Verifikasi Keamanan <span class="text-red-600">*</span></span>
                                </label>
                                <span class="px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-semibold">
                                    Anti-Brute Force
                                </span>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <div class="flex-1 h-12 rounded-lg border border-slate-300 bg-white overflow-hidden flex items-center justify-center">
                                    <canvas id="login-captcha-canvas" width="220" height="48" class="w-full h-full" aria-label="Gambar kode verifikasi keamanan"></canvas>
                                </div>
                                <button type="button" id="btn-refresh-login-captcha" onclick="refreshLoginCaptcha()"
                                        aria-label="Muat ulang kode verifikasi"
                                        title="Ganti Kode Baru"
                                        class="w-12 h-12 rounded-lg bg-[#EEF0FB] hover:bg-[#D5D8F5] border border-[#D5D8F5] text-[#4E56C0] flex items-center justify-center transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                                    <span id="icon-refresh-login-captcha" class="material-symbols-outlined text-[20px] transition-transform duration-300" aria-hidden="true">refresh</span>
                                </button>
                            </div>

                            <div>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined text-slate-400 text-[18px] absolute left-3.5" aria-hidden="true">security</span>
                                    <input type="text" name="captcha" id="input-login-captcha" maxlength="5" required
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
                    @endif

                    <div class="pt-1">
                        <button type="submit"
                                class="w-full min-h-[44px] py-3 px-4 rounded-lg bg-[#4E56C0] hover:bg-[#3F46A6] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0] focus-visible:ring-offset-2">
                            <span>Masuk Dashboard</span>
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm">
                    <span class="text-slate-600">Belum punya akun mitra?</span>
                    <a href="{{ route('register.pt') }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-3 rounded-lg font-semibold text-[#4E56C0] hover:bg-[#EEF0FB] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4E56C0]">
                        Daftar PT / UMKM
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-4xl w-full mx-auto pt-4 pb-2 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Luang.In
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
            @if(!empty($requireCaptcha) && !empty($captchaCode))
                drawLoginCaptcha("{{ $captchaCode }}");
            @endif
        });

        @if(!empty($requireCaptcha))
        function drawLoginCaptcha(code) {
            const canvas = document.getElementById('login-captcha-canvas');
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

        async function refreshLoginCaptcha() {
            const icon = document.getElementById('icon-refresh-login-captcha');
            if (icon) icon.classList.add('rotate-180');
            try {
                const res = await fetch("{{ route('login.captcha') }}");
                const data = await res.json();
                if (data.captcha_code) {
                    drawLoginCaptcha(data.captcha_code);
                    const input = document.getElementById('input-login-captcha');
                    if (input) input.value = '';
                }
            } catch (e) {
                console.error('Gagal memuat CAPTCHA baru', e);
            } finally {
                setTimeout(() => {
                    if (icon) icon.classList.remove('rotate-180');
                }, 300);
            }
        }
        @endif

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
    </script>
</body>

</html>
