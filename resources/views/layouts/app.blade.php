<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Monitoring WFH') - BLSDM Komdigi Banjarmasin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    @php
        $user = auth()->user();
        $roleName = $user->role->nama_role ?? '';

        if ($roleName === 'Admin') {
            $dashboardRoute = 'admin.dashboard';
            $panelName = 'Panel Admin';
        } elseif ($roleName === 'Kepala Balai') {
            $dashboardRoute = 'kepala-balai.dashboard';
            $panelName = 'Panel Kepala Balai';
        } else {
            $dashboardRoute = 'pegawai.dashboard';
            $panelName = 'Panel Pegawai';
        }

        $displayName = $user->pegawai?->nama
            ?? $user->username
            ?? 'Pengguna';

        $initialName = strtoupper(substr($displayName, 0, 1));
    @endphp


    <!-- ====================================== -->
    <!-- DESKTOP SIDEBAR -->
    <!-- ====================================== -->

    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-slate-200 bg-white lg:block">

        @if ($roleName === 'Admin')
            @include('components.sidebar-admin')

        @elseif ($roleName === 'Kepala Balai')
            @include('components.sidebar-kepala-balai')

        @else
            @include('components.sidebar-pegawai')
        @endif

    </aside>


    <!-- ====================================== -->
    <!-- MOBILE SIDEBAR OVERLAY -->
    <!-- ====================================== -->

    <div
        id="sidebar-overlay"
        class="fixed inset-0 z-40 hidden bg-slate-900/50 transition-opacity lg:hidden"
    ></div>


    <!-- ====================================== -->
    <!-- MOBILE SIDEBAR DRAWER -->
    <!-- ====================================== -->

    <aside
        id="mobile-sidebar"
        class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] -translate-x-full transform bg-white shadow-xl transition-transform duration-300 ease-in-out lg:hidden"
    >

        <!-- CLOSE BUTTON -->
        <button
            type="button"
            id="close-sidebar"
            class="absolute right-3 top-5 z-10 flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>

        @if ($roleName === 'Admin')
            @include('components.sidebar-admin')

        @elseif ($roleName === 'Kepala Balai')
            @include('components.sidebar-kepala-balai')

        @else
            @include('components.sidebar-pegawai')
        @endif

    </aside>


    <!-- ====================================== -->
    <!-- MAIN CONTENT -->
    <!-- ====================================== -->

    <div class="min-h-screen lg:pl-64">

        <!-- HEADER -->
        <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">

            <!-- LEFT HEADER -->
            <div class="flex min-w-0 items-center gap-3">

                <!-- MOBILE MENU BUTTON -->
                <button
                    type="button"
                    id="open-sidebar"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 lg:hidden"
                    aria-label="Buka menu"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="min-w-0">
                    <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">
                        Monitoring WFH
                    </h1>

                    <p class="truncate text-xs text-slate-500 sm:text-sm">
                        {{ $panelName }}
                    </p>
                </div>

            </div>


            <!-- RIGHT HEADER -->
            <div class="flex shrink-0 items-center gap-3 sm:gap-5">

                <!-- USER INFORMATION -->
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $displayName }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $roleName }}
                    </p>
                </div>

                <!-- AVATAR -->
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                    {{ $initialName }}
                </div>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="flex h-10 items-center gap-2 rounded-xl border border-slate-200 px-3 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/>
                        </svg>

                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <main class="min-h-[calc(100vh-72px)] px-4 py-6 sm:px-6 lg:px-8">

            <!-- NOTIFICATIONS -->
            @yield('notifications')

            <!-- MAIN VIEW -->
            @yield('content')

        </main>


        <!-- FOOTER -->
        <footer class="border-t border-slate-200 bg-white px-4 py-5 sm:px-6 lg:px-8">

            <div class="flex flex-col items-center justify-between gap-2 text-center sm:flex-row sm:text-left">

                <p class="text-xs text-slate-500">
                    &copy; {{ date('Y') }} BLSDM Komdigi Banjarmasin
                </p>

                <p class="text-xs text-slate-400">
                    Sistem Informasi Internal
                </p>

            </div>

        </footer>

    </div>


    <!-- ====================================== -->
    <!-- MOBILE SIDEBAR SCRIPT -->
    <!-- ====================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            const openButton = document.getElementById('open-sidebar');
            const closeButton = document.getElementById('close-sidebar');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openButton) {
                openButton.addEventListener('click', openSidebar);
            }

            if (closeButton) {
                closeButton.addEventListener('click', closeSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

        });
    </script>

    @stack('scripts')

</body>
</html>
