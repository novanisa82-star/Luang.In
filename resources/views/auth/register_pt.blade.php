<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Perusahaan (Admin PT) - Luang.In</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    
    <!-- AOS (Animate On Scroll) Library CSS -->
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
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-100 p-8 sm:p-10 my-8"
         data-aos="zoom-in-up" data-aos-duration="700">
        
        <!-- Logo & Header -->
        <div class="text-center mb-8" data-aos="fade-up" data-aos-delay="100">
            <a href="/" class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#6b21a8] text-white shadow-md mb-4 hover:scale-105 transition-transform">
                <span class="material-symbols-outlined text-[28px]">domain</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Pendaftaran Mitra Perusahaan
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1.5">
                Daftarkan perusahaan Anda untuk mulai merekrut tenaga kerja serabutan harian
            </p>
        </div>

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm shadow-sm flex items-start gap-2.5" data-aos="fade-up">
                <span class="material-symbols-outlined text-[20px] text-red-500 shrink-0 mt-0.5">error</span>
                <div class="space-y-1">
                    <p class="font-bold">Mohon perbaiki data berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Banner Informasi Alur Verifikasi Superadmin -->
        <div class="mb-6 p-4 rounded-2xl bg-[#f5f3ff] border border-purple-100 text-xs sm:text-sm text-gray-700 flex items-start gap-3 shadow-sm" data-aos="fade-up" data-aos-delay="150">
            <span class="material-symbols-outlined text-[#7c3aed] text-[22px] shrink-0 mt-0.5">verified_user</span>
            <div class="leading-relaxed">
                <strong class="font-bold text-gray-900">Alur Verifikasi Superadmin:</strong>
                Akun yang didaftarkan akan berstatus <span class="font-bold text-[#6b21a8]">Menunggu Persetujuan (ACC)</span> dan perlu diverifikasi terlebih dahulu oleh Superadmin sebelum dapat digunakan untuk login.
            </div>
        </div>

        <!-- Form Pendaftaran PT -->
        <form action="{{ route('register.pt.process') }}" method="POST" class="space-y-5" data-aos="fade-up" data-aos-delay="200">
            @csrf

            <!-- 1. Nama Perusahaan -->
            <div>
                <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                    Nama Perusahaan / PT <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                        corporate_fare
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="contoh: PT Maju Bersama Logistik"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                </div>
            </div>

            <!-- 2. Email Resmi Perusahaan -->
            <div>
                <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                    Email Resmi Perusahaan <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                        mail
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="admin@perusahaan.com"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                </div>
            </div>

            <!-- 3. Nomor WhatsApp Resmi -->
            <div>
                <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                    Nomor WhatsApp Resmi PT <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                        chat
                    </span>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                           placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                </div>
                <p class="text-[11px] text-gray-400 mt-1">Nomor ini akan digunakan untuk koordinasi penjemputan pekerja.</p>
            </div>

            <!-- 4. Domisili / Wilayah Operasional -->
            <div>
                <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                    Kota / Domisili Operasional <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                        location_on
                    </span>
                    <input type="text" name="domisili" value="{{ old('domisili') }}" required
                           placeholder="contoh: Surabaya, Jawa Timur"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                </div>
            </div>

            <!-- 5. Password & Konfirmasi Password (Grid 2 Kolom) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                            lock
                        </span>
                        <input type="password" id="regPassword" name="password" required minlength="6"
                               placeholder="Min. 6 karakter"
                               class="w-full pl-11 pr-11 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                        <button type="button" onclick="togglePassword('regPassword', 'regPasswordIcon')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition focus:outline-none flex items-center justify-center p-0.5"
                                title="Tampilkan / Sembunyikan Password">
                            <span id="regPasswordIcon" class="material-symbols-outlined text-[20px]">
                                visibility
                            </span>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-1.5">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-[20px]">
                            lock_reset
                        </span>
                        <input type="password" id="regPasswordConfirm" name="password_confirmation" required minlength="6"
                               placeholder="Ulangi password"
                               class="w-full pl-11 pr-11 py-3 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-600 transition">
                        <button type="button" onclick="togglePassword('regPasswordConfirm', 'regPasswordConfirmIcon')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition focus:outline-none flex items-center justify-center p-0.5"
                                title="Tampilkan / Sembunyikan Konfirmasi Password">
                            <span id="regPasswordConfirmIcon" class="material-symbols-outlined text-[20px]">
                                visibility
                            </span>
                        </button>
                    </div>
                </div>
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

            <!-- Tombol Submit -->
            <button type="submit"
                    class="w-full mt-2 py-3.5 px-4 rounded-xl bg-gradient-to-r from-[#6b21a8] to-[#7c3aed] hover:from-[#581c87] hover:to-[#6b21a8] text-white font-bold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 group">
                <span class="material-symbols-outlined text-[20px] group-hover:rotate-12 transition-transform">person_add</span>
                <span>Daftar Menjadi Mitra PT</span>
            </button>
        </form>

        <!-- Footer / Tautan Login & Landing Page -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center space-y-3" data-aos="fade-up" data-aos-delay="300">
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

    <!-- AOS JS & Init -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            AOS.init({
                duration: 700,
                easing: 'ease-out-cubic',
                once: true,
                offset: 20
            });
        });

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
