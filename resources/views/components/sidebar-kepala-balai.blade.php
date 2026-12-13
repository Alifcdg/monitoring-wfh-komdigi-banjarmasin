<div class="flex h-full flex-col">

    <!-- BRAND -->
    <div class="border-b border-slate-200 px-5 h-[72.5px] flex items-center">
        <a href="{{ route('kepala-balai.dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-white shadow-sm shadow-blue-200">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1m4 0h1M9 11h1m4 0h1m-5 10v-5a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v5"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-sm font-bold leading-5 text-slate-900">
                    BLSDM Komdigi
                </p>
                <p class="mt-0.5 text-xs text-slate-500">
                    Banjarmasin
                </p>
            </div>
        </a>
    </div>

    <!-- NAVIGATION -->
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">

        <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400">
            Menu Utama
        </p>

        <!-- DASHBOARD -->
        <a
            href="{{ route('kepala-balai.dashboard') }}"
            @class([
                'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition',
                'bg-blue-50 text-blue-700' => request()->routeIs('kepala-balai.dashboard'),
                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !request()->routeIs('kepala-balai.dashboard'),
            ])
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                <rect x="3" y="13" width="8" height="8" rx="1.5"/>
            </svg>
            Dashboard
        </a>

        <!-- MONITORING WFH -->
        <a
            href="{{ route('kepala-balai.monitoring-wfh.index') }}"
            @class([
                'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition',
                'bg-blue-50 text-blue-700' => request()->routeIs('kepala-balai.monitoring-wfh.*'),
                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !request()->routeIs('kepala-balai.monitoring-wfh.*'),
            ])
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 3 3 6-7"/>
            </svg>
            Monitoring WFH
        </a>

        <div class="my-5 border-t border-slate-100"></div>

        <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400">
            Akun
        </p>

        <!-- PROFILE -->
        <a
            href="{{ route('kepala-balai.profil.index') }}"
            @class([
                'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition',
                'bg-blue-50 text-blue-700' => request()->routeIs('kepala-balai.profil.*'),
                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !request()->routeIs('kepala-balai.profil.*'),
            ])
        >
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="8" r="4"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/>
            </svg>
            Profil Saya
        </a>

    </nav>

    <!-- SIDEBAR FOOTER -->
    <div class="border-t border-slate-200 p-4">
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-xs font-semibold text-slate-700">
                Sistem Monitoring WFH
            </p>
            <p class="mt-1 text-[11px] leading-5 text-slate-500">
                BLSDM Komdigi Banjarmasin
            </p>
        </div>
    </div>

</div>
