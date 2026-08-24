<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $appSettings['site_name'] ?? 'E-Jurnal' }} | @yield('title')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      background-color: #f3f4f6;
    }
  </style>
</head>

<body class="text-gray-800 antialiased pb-20 md:pb-0">

  <nav class="bg-blue-600 shadow-md fixed w-full z-20 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">

        <div class="flex items-center gap-8">
          <a href="{{ route('guru.dashboard') }}" class="flex items-center hover:opacity-90 transition">
            @if(isset($appSettings['logo']) && $appSettings['logo'])
              <img src="{{ asset($appSettings['logo']) }}" class="h-9 w-auto mr-2 object-contain rounded bg-white/10 p-0.5">
            @else
              <div class="bg-white/20 p-1.5 rounded-lg mr-2">
                <i class="fa-solid fa-book-open text-white text-lg"></i>
              </div>
            @endif
            <span class="font-bold text-white text-lg tracking-wide">{{ $appSettings['site_name'] ?? 'E-Jurnal Guru' }}</span>
          </a>

          <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('guru.dashboard') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('guru.dashboard') ? 'border-white text-white font-semibold' : 'border-transparent text-blue-200 hover:text-white hover:border-blue-300' }}">
              <i class="fa-solid fa-house text-sm mr-2"></i> Hari Ini
            </a>

            <a href="{{ route('guru.schedules.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('guru.schedules.*') ? 'border-white text-white font-semibold' : 'border-transparent text-blue-200 hover:text-white hover:border-blue-300' }}">
              <i class="fa-regular fa-calendar-check text-sm mr-2"></i> Jadwal Saya
            </a>

            <a href="{{ route('guru.journal.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('guru.journal.index') ? 'border-white text-white font-semibold' : 'border-transparent text-blue-200 hover:text-white hover:border-blue-300' }}">
              <i class="fa-solid fa-clock-rotate-left text-sm mr-2"></i> Riwayat Jurnal
            </a>
            
            <a href="{{ route('guru.attendance.recap') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('guru.attendance.recap') ? 'border-white text-white font-semibold' : 'border-transparent text-blue-200 hover:text-white hover:border-blue-300' }}">
              <i class="fa-solid fa-chart-pie text-sm mr-2"></i> Rekap Absensi
            </a>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <div class="hidden sm:flex flex-col text-right">
            <span class="text-white text-sm font-semibold">{{ Auth::user()->name ?? 'Bapak/Ibu Guru' }}</span>
            <span class="text-blue-200 text-xs">Pengajar</span>
          </div>

          <div class="hidden sm:block h-8 w-px bg-blue-500 mx-1"></div>

          <div class="flex items-center gap-3">
            <a href="{{ route('guru.profile.index') }}" class="group">
              @if(Auth::user()->photo)
                <img src="{{ asset(Auth::user()->photo) }}" class="h-9 w-9 rounded-full object-cover border-2 border-blue-400 group-hover:border-white transition shadow-sm">
              @else
                <div
                  class="bg-white text-blue-700 rounded-full h-9 w-9 flex items-center justify-center font-bold shadow-sm border-2 border-blue-400 group-hover:border-white transition">
                  {{ substr(Auth::user()->name ?? 'G', 0, 1) }}
                </div>
              @endif
            </a>

            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 flex items-center">
              @csrf
              <button type="submit"
                class="text-blue-100 hover:text-white hover:bg-blue-700 p-2 rounded-lg transition duration-200"
                title="Keluar dari aplikasi">
                <i class="fa-solid fa-right-from-bracket text-lg"></i>
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12">
    @yield('content')
  </main>

  <div
    class="md:hidden fixed bottom-0 w-full bg-white shadow-[0_-2px_10px_rgba(0,0,0,0.1)] z-10 flex justify-around py-3 text-sm text-gray-500">
    <a href="{{ route('guru.dashboard') }}" class="flex flex-col items-center hover:text-blue-600 transition {{ request()->routeIs('guru.dashboard') ? 'text-blue-600 font-medium' : '' }}">
      <i class="fa-solid fa-house mb-1 text-lg"></i>
      <span>Hari Ini</span>
    </a>
    <a href="{{ route('guru.schedules.index') }}"
      class="flex flex-col items-center hover:text-blue-600 transition {{ request()->routeIs('guru.schedules.*') ? 'text-blue-600 font-medium' : '' }}">
      <i class="fa-regular fa-calendar-check mb-1 text-lg"></i>
      <span>Jadwal</span>
    </a>
    <a href="{{ route('guru.journal.index') }}"
      class="flex flex-col items-center hover:text-blue-600 transition {{ request()->routeIs('guru.journal.index') ? 'text-blue-600 font-medium' : '' }}">
      <i class="fa-solid fa-clock-rotate-left mb-1 text-lg"></i>
      <span>Riwayat</span>
    </a>
    <a href="{{ route('guru.attendance.recap') }}"
      class="flex flex-col items-center hover:text-blue-600 transition {{ request()->routeIs('guru.attendance.recap') ? 'text-blue-600 font-medium' : '' }}">
      <i class="fa-solid fa-chart-pie mb-1 text-lg"></i>
      <span>Rekap</span>
    </a>
    <a href="{{ route('guru.profile.index') }}" class="flex flex-col items-center hover:text-blue-600 transition {{ request()->routeIs('guru.profile.*') ? 'text-blue-600 font-medium' : '' }}">
      <i class="fa-solid fa-user mb-1 text-lg"></i>
      <span>Profil</span>
    </a>
  </div>

  @stack('scripts')
</body>

</html>