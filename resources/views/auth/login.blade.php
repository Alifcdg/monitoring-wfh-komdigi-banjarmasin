<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring WFH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 md:p-8">

    <main class="w-full max-w-6xl min-h-[650px] bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- SISI KIRI: INFORMASI APLIKASI -->
        <section class="relative bg-gradient-to-br from-blue-950 via-blue-800 to-blue-700 text-white p-8 md:p-12 flex flex-col justify-between overflow-hidden">

            <!-- Dekorasi Background -->
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-20 w-72 h-72 bg-cyan-400/20 rounded-full blur-3xl"></div>

            <!-- Identitas -->
            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center font-bold text-lg">
                        WFH
                    </div>

                    <div>
                        <h1 class="font-bold text-lg">Monitoring WFH</h1>
                        <p class="text-blue-200 text-xs">BLSDM Komdigi Banjarmasin</p>
                    </div>
                </div>
            </div>

            <!-- Konten Utama -->
            <div class="relative z-10 my-12 md:my-0">

                <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-white/20 text-blue-100 text-xs font-medium mb-6">
                    WORK FROM HOME MONITORING SYSTEM
                </span>

                <h2 class="text-3xl md:text-4xl font-bold leading-tight mb-5">
                    Pantau Efisiensi,
                    <span class="text-blue-200">Tingkatkan Produktivitas.</span>
                </h2>

                <p class="text-blue-100 leading-relaxed text-sm md:text-base max-w-md">
                    Sistem monitoring untuk membantu pengelolaan dan pemantauan pelaksanaan Work From Home (WFH), serta melihat estimasi efisiensi penggunaan sumber daya.
                </p>

                <!-- Fitur -->
                <div class="mt-10 space-y-5">

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 018 0v2M12 11a3 3 0 100-6 3 3 0 000 6zM4 19h16"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Monitoring WFH</h3>
                            <p class="text-blue-200 text-xs mt-1">Pantau data pengajuan dan pelaksanaan WFH.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M8 15l4-4 4 4 5-7"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Informasi Efisiensi</h3>
                            <p class="text-blue-200 text-xs mt-1">Lihat estimasi penghematan BBM dan pengurangan emisi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">Akses Berdasarkan Peran</h3>
                            <p class="text-blue-200 text-xs mt-1">Akses sistem sesuai hak dan tanggung jawab pengguna.</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer Kiri -->
            <div class="relative z-10 border-t border-white/15 pt-5">
                <p class="text-xs text-blue-200">
                    Balai Pelatihan SDM Komunikasi dan Digital Banjarmasin
                </p>
            </div>

        </section>


        <!-- SISI KANAN: FORM LOGIN -->
        <section class="flex flex-col justify-center px-7 py-12 md:px-12 lg:px-16">

            <div class="w-full max-w-md mx-auto">

                <!-- Judul -->
                <div class="mb-9">
                    <p class="text-sm font-semibold text-blue-700 mb-3">
                        SELAMAT DATANG KEMBALI
                    </p>

                    <h2 class="text-3xl font-bold text-slate-800">
                        Masuk ke Akun
                    </h2>

                    <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                        Silakan masukkan username dan password untuk melanjutkan ke sistem Monitoring WFH.
                    </p>
                </div>

                <!-- Pesan Error -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            required
                            autofocus
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3.5 text-sm text-slate-800 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100"
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            class="w-4 h-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"
                        >

                        <label for="remember" class="ml-2 text-sm text-slate-600">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Tombol -->
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-700 hover:bg-blue-800 active:scale-[0.99] text-white font-semibold py-3.5 text-sm shadow-lg shadow-blue-700/20 transition duration-200"
                    >
                        Masuk ke Sistem
                    </button>

                </form>

                <!-- Informasi Lupa Password -->
                <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-700">
                        Lupa Password?
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Jika Anda lupa password, silakan hubungi Admin untuk mengajukan reset password.
                    </p>
                </div>

                <!-- Kembali ke Guest -->
                <div class="mt-8 text-center">
                    <a
                        href="{{ route('guest.dashboard') }}"
                        class="text-sm font-medium text-blue-700 hover:text-blue-900 transition"
                    >
                        &larr; Kembali ke halaman publik
                    </a>
                </div>

            </div>

            <!-- Footer Kanan -->
            <div class="mt-12 text-center">
                <p class="text-xs text-slate-400">
                    &copy; {{ date('Y') }} Balai Pelatihan SDM Komdigi Banjarmasin
                </p>
            </div>

        </section>

    </main>

</body>
</html>
