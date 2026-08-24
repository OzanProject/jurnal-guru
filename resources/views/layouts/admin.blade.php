<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $appSettings['site_name'] ?? 'E-Jurnal' }} | @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <!-- Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon Dinamis -->
    @if(isset($appSettings['logo']) && $appSettings['logo'])
        <link rel="icon" type="image/x-icon" href="{{ asset($appSettings['logo']) }}">
    @endif

    @stack('styles')

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }
    </style>
</head>

<body class="text-gray-800 antialiased flex">

    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-20 hidden md:hidden transition-opacity"></div>

    <aside id="sidebar"
        class="w-64 bg-slate-800 h-screen fixed shadow-xl z-30 transition-transform duration-300 -translate-x-full md:translate-x-0 flex flex-col">

        <div class="p-6 flex items-center justify-between border-b border-slate-700 flex-shrink-0">
            <div class="flex items-center">
                @if(isset($appSettings['logo']) && $appSettings['logo'])
                    <img src="{{ asset($appSettings['logo']) }}" class="h-9 w-auto mr-3 object-contain rounded">
                @else
                    <div class="h-9 w-9 bg-emerald-500/10 rounded-lg flex items-center justify-center mr-3">
                        <i class="fa-solid fa-graduation-cap text-emerald-500 text-xl"></i>
                    </div>
                @endif
                <span
                    class="text-white font-bold text-xl tracking-wider uppercase leading-tight">{{ $appSettings['site_name'] ?? 'E-JURNAL' }}</span>
            </div>
            <button id="closeSidebarBtn" class="text-slate-400 hover:text-white md:hidden">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>

        <div class="flex-1 px-4 py-6 overflow-y-auto sidebar-scroll">

            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[2px] mb-4 ml-2">Main Menu</p>
            <nav class="space-y-1 mb-8">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/20' : '' }}">
                    <i class="fa-solid fa-gauge-high w-6"></i>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
            </nav>

            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[2px] mb-4 ml-2">Master Data & User</p>
            <nav class="space-y-1 mb-8">
                <a href="{{ route('admin.admins.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.admins.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-user-shield w-6"></i>
                    <span class="text-sm font-medium">Manajemen Admin</span>
                </a>
                <a href="{{ route('admin.kepsek-manage.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.kepsek-manage.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-user-tie w-6"></i>
                    <span class="text-sm font-medium">Manajemen Kepsek</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-user-tie w-6"></i>
                    <span class="text-sm font-medium">Data Guru</span>
                </a>
                <a href="{{ route('admin.levels.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.levels.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-layer-group w-6"></i>
                    <span class="text-sm font-medium">Tingkatan / Level</span>
                </a>
                <a href="{{ route('admin.subjects.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.subjects.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-book w-6"></i>
                    <span class="text-sm font-medium">Mata Pelajaran</span>
                </a>
                <a href="{{ route('admin.classrooms.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.classrooms.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-door-open w-6"></i>
                    <span class="text-sm font-medium">Ruang Kelas</span>
                </a>
                <a href="{{ route('admin.students.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.students.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-users-rectangle w-6"></i>
                    <span class="text-sm font-medium">Data Murid</span>
                </a>
            </nav>

            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[2px] mb-4 ml-2">Sistem</p>
            <nav class="space-y-1">
                <a href="{{ route('admin.schedules.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.schedules.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-calendar-days w-6"></i>
                    <span class="text-sm font-medium">Jadwal Mengajar</span>
                </a>
                <a href="{{ route('admin.academic-years.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.academic-years.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-calendar-check w-6"></i>
                    <span class="text-sm font-medium">Tahun Ajaran</span>
                </a>
                <a href="{{ route('admin.reports.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-file-contract w-6"></i>
                    <span class="text-sm font-medium">Rekap Data Jurnal</span>
                </a>
                <a href="{{ route('admin.announcements.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.announcements.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-bullhorn w-6"></i>
                    <span class="text-sm font-medium">Pengumuman</span>
                </a>
                <a href="{{ route('admin.activity-logs.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.activity-logs.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left w-6"></i>
                    <span class="text-sm font-medium">Log Aktivitas</span>
                </a>
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center text-slate-300 hover:text-white hover:bg-slate-700 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-slate-700 text-white border-l-4 border-emerald-500' : '' }}">
                    <i class="fa-solid fa-gears w-6"></i>
                    <span class="text-sm font-medium">Pengaturan Umum</span>
                </a>
            </nav>
        </div>

        <a href="{{ route('admin.profile.index') }}" class="p-4 border-t border-slate-700 bg-slate-900/50 block hover:bg-slate-700 transition group">
            <div class="flex items-center mb-4 px-2">
                @if(Auth::user()->photo)
                    <img src="{{ asset(Auth::user()->photo) }}" class="w-8 h-8 rounded-full object-cover border border-slate-600 shadow-sm group-hover:border-emerald-500 transition">
                @else
                    <div
                        class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white font-bold text-xs group-hover:bg-emerald-400 transition">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
                <div class="ml-3 overflow-hidden">
                    <p class="text-xs font-bold text-white truncate group-hover:text-emerald-400 transition">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Administrator</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-4 py-2.5 rounded-xl transition text-xs font-bold">
                    <i class="fa-solid fa-power-off mr-2"></i> LOGOUT SISTEM
                </button>
            </form>
        </a>
    </aside>

    <main class="flex-1 min-w-0 md:ml-64 min-h-screen flex flex-col">

        <header
            class="bg-white h-16 flex items-center justify-between px-4 md:px-8 shadow-sm border-b sticky top-0 z-10">
            <div class="flex items-center">
                <button id="openSidebarBtn" class="md:hidden text-slate-600 mr-4 focus:outline-none">
                    <i class="fa-solid fa-bars-staggered text-2xl"></i>
                </button>

                <h2 class="hidden md:block text-sm font-semibold text-slate-500 uppercase tracking-wider">
                    Panel Kendali Sistem
                </h2>
            </div>

            <div class="flex items-center gap-3 md:gap-6">
                <!-- Notification Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative text-slate-400 hover:text-emerald-500 transition focus:outline-none py-2">
                        <i class="fa-regular fa-bell text-xl"></i>
                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span class="absolute top-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 text-[10px] text-white items-center justify-center font-bold">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" x-cloak @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                        <div class="p-4 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Notifikasi Terbaru</h3>
                            @if(Auth::user()->unreadNotifications->count() > 0)
                                <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700">Tandai Semua Dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            @forelse(Auth::user()->unreadNotifications->take(5) as $notification)
                                <div class="p-4 border-b border-slate-50 hover:bg-slate-50 transition">
                                    <div class="flex gap-4">
                                        <div class="h-10 w-10 flex-shrink-0 rounded-xl bg-rose-50 flex items-center justify-center">
                                            <i class="fa-solid {{ $notification->data['icon'] ?? 'fa-bell' }} {{ $notification->data['color'] ?? 'text-emerald-500' }}"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-slate-800 leading-tight mb-1 line-clamp-2">
                                                {{ $notification->data['message'] }}
                                            </p>
                                            <div class="flex items-center justify-between mt-2">
                                                <span class="text-[9px] text-slate-400 font-medium">{{ $notification->created_at->diffForHumans() }}</span>
                                                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="text-[9px] font-bold text-indigo-600 hover:underline">Selesai</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center">
                                    <i class="fa-solid fa-bell-slash text-slate-200 text-3xl mb-3"></i>
                                    <p class="text-[11px] text-slate-400 italic">Belum ada notifikasi baru</p>
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('admin.notifications.index') }}" class="block p-3 text-center bg-slate-50 text-[10px] font-black text-slate-500 hover:text-emerald-600 uppercase tracking-widest transition">
                            Lihat Semua Notifikasi
                        </a>
                    </div>
                </div>

                <div class="h-8 w-px bg-slate-200 hidden md:block"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden md:block">
                        <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-emerald-600 font-medium">Online</p>
                    </div>
                    @if(Auth::user()->photo)
                        <img src="{{ asset(Auth::user()->photo) }}" class="w-10 h-10 rounded-xl object-cover border border-slate-700 shadow-sm">
                    @else
                        <div
                            class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-emerald-400 border border-slate-700 shadow-sm">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    @endif
                </div>
            </div>
        </header>

        <div class="p-4 md:p-10 flex-1">
            @yield('content')
        </div>

        <footer class="bg-white border-t border-slate-200 py-6 px-4 md:px-10">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <p class="text-sm text-slate-500">
                        &copy; {{ date('Y') }} <span
                            class="font-bold text-slate-700 italic">{{ $appSettings['footer_text'] ?? 'E-Jurnal Guru' }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-6">
                    <span class="flex items-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 mr-2"></span>
                        System Version 1.0.4-Stable
                    </span>
                </div>
            </div>
        </footer>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
                document.body.classList.toggle('overflow-hidden');
            }

            openBtn?.addEventListener('click', toggleSidebar);
            closeBtn?.addEventListener('click', toggleSidebar);
            overlay?.addEventListener('click', toggleSidebar);
        });
    </script>

    @stack('scripts')
</body>

</html>