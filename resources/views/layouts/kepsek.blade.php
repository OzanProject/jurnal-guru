<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $appSettings['site_name'] ?? 'Panel Kepsek' }} | @yield('title')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Charts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Favicon Dinamis -->
  @if(isset($appSettings['logo']) && $appSettings['logo'])
    <link rel="icon" type="image/x-icon" href="{{ asset($appSettings['logo']) }}">
  @endif
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
    }
  </style>
</head>

<body class="text-gray-800 antialiased pb-20 md:pb-0">

  <nav class="bg-indigo-700 shadow-md fixed w-full z-20 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">

        <div class="flex items-center gap-8">
          <a href="{{ route('kepsek.dashboard') }}" class="flex items-center hover:opacity-90 transition">
            @if(isset($appSettings['logo']) && $appSettings['logo'])
              <img src="{{ asset($appSettings['logo']) }}" class="h-9 w-auto mr-2 object-contain rounded bg-white/10 p-0.5">
            @else
              <div class="bg-white/20 p-1.5 rounded-lg mr-2">
                <i class="fa-solid fa-chart-pie text-white text-lg"></i>
              </div>
            @endif
            <span class="font-bold text-white text-lg tracking-wide hidden sm:block">{{ $appSettings['site_name'] ?? 'Panel Kepsek' }}</span>
          </a>

            <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('kepsek.dashboard') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.dashboard') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-chart-line text-sm mr-2"></i> Monitoring
            </a>
            <a href="{{ route('kepsek.performance.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.performance.*') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-chart-simple text-sm mr-2"></i> Analitik Kinerja
            </a>
            <a href="{{ route('kepsek.verification.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.verification.*') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-file-circle-check text-sm mr-2"></i> Verifikasi Jurnal
            </a>
            <a href="{{ route('kepsek.edit-requests.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.edit-requests.*') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-lock-open text-sm mr-2"></i> Izin Edit Jurnal
            </a>
            <a href="{{ route('kepsek.attendance.recap') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.attendance.*') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-clipboard-list text-sm mr-2"></i> Rekap Absensi
            </a>
            <a href="{{ route('kepsek.users.index') }}"
              class="flex items-center py-2 border-b-2 transition-all duration-200 {{ request()->routeIs('kepsek.users.*') ? 'border-white text-white font-semibold' : 'border-transparent text-indigo-200 hover:text-white hover:border-indigo-300' }}">
              <i class="fa-solid fa-users text-sm mr-2"></i> Data Guru
            </a>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <div class="hidden sm:flex flex-col text-right">
            <span class="text-white text-sm font-semibold">{{ Auth::user()->name }}</span>
            <span class="text-indigo-200 text-xs">Kepala Sekolah</span>
          </div>
          <div class="hidden sm:block h-8 w-px bg-indigo-500 mx-1"></div>
          <div class="flex items-center gap-3">
            <a href="{{ route('kepsek.profile.index') }}" class="group">
              @if(Auth::user()->photo)
                <img src="{{ asset(Auth::user()->photo) }}" class="h-9 w-9 rounded-full object-cover border-2 border-indigo-400 group-hover:border-white transition shadow-sm">
              @else
                <div
                  class="bg-white text-indigo-800 rounded-full h-9 w-9 flex items-center justify-center font-bold shadow-sm group-hover:bg-indigo-50 transition">
                  {{ substr(Auth::user()->name, 0, 1) }}
                </div>
              @endif
            </a>
            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 flex items-center">
              @csrf
              <button type="submit"
                class="text-indigo-100 hover:text-white hover:bg-indigo-800 p-2 rounded-lg transition duration-200"
                title="Keluar">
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
    <a href="{{ route('kepsek.dashboard') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.dashboard') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-chart-line mb-1 text-lg"></i>
      <span>Monitoring</span>
    </a>
    <a href="{{ route('kepsek.performance.index') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.performance.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-chart-simple mb-1 text-lg"></i>
      <span>Kinerja</span>
    </a>
    <a href="{{ route('kepsek.verification.index') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.verification.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-file-circle-check mb-1 text-lg"></i>
      <span>Verifikasi</span>
    </a>
    <a href="{{ route('kepsek.edit-requests.index') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.edit-requests.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-lock-open mb-1 text-lg"></i>
      <span>Izin Edit</span>
    </a>
    <a href="{{ route('kepsek.attendance.recap') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.attendance.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-clipboard-list mb-1 text-lg"></i>
      <span>Rekap</span>
    </a>
    <a href="{{ route('kepsek.users.index') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.users.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-users mb-1 text-lg"></i>
      <span>Guru</span>
    </a>
    <a href="{{ route('kepsek.profile.index') }}" class="flex flex-col items-center hover:text-indigo-700 transition {{ request()->routeIs('kepsek.profile.*') ? 'text-indigo-700 font-medium' : '' }}">
      <i class="fa-solid fa-user-gear mb-1 text-lg"></i>
      <span>Profil</span>
    </a>
  </div>

</body>

</html>