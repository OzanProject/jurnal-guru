@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
  <div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Dashboard Administrator</h1>
    <p class="text-slate-500">Selamat datang, {{ Auth::user()->name }}. Kelola data master sistem di sini.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-emerald-500">
      <p class="text-sm font-semibold text-slate-500 mb-1">Total Guru</p>
      <h3 class="text-3xl font-bold text-slate-800">{{ $totalGuru }}</h3>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
      <p class="text-sm font-semibold text-slate-500 mb-1">Mata Pelajaran</p>
      <h3 class="text-3xl font-bold text-slate-800">{{ $totalMapel }}</h3>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-amber-500">
      <p class="text-sm font-semibold text-slate-500 mb-1">Ruang Kelas</p>
      <h3 class="text-3xl font-bold text-slate-800">{{ $totalKelas }}</h3>
    </div>
  </div>

  <!-- Analytics Row 1 -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
    <!-- Attendance Trend Chart -->
    <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-indigo-50/50 transition duration-500 group">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Tren Ketidakhadiran Siswa</h3>
          <p class="text-lg font-bold text-slate-800 mt-1">Sakit, Izin & Alpha (14 Hari)</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500 group-hover:scale-110 transition-transform">
            <i class="fa-solid fa-chart-area text-xl"></i>
        </div>
      </div>
      <div class="h-[300px]">
        <canvas id="attendanceChart"></canvas>
      </div>
    </div>

    <!-- User Distribution Chart -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-indigo-50/50 transition duration-500 group text-center">
      <div class="flex items-center justify-between mb-8">
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Distribusi Akun</h3>
        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500">
            <i class="fa-solid fa-users-gear text-lg"></i>
        </div>
      </div>
      <div class="h-[250px] flex items-center justify-center relative">
        <canvas id="userChart"></canvas>
      </div>
      <div class="mt-6 pt-6 border-t border-slate-50 grid grid-cols-3 gap-2">
          <div>
              <p class="text-[10px] text-slate-400 font-bold uppercase">Admin</p>
              <p class="font-bold text-indigo-600">{{ $userDistribution['admin'] }}</p>
          </div>
          <div>
              <p class="text-[10px] text-slate-400 font-bold uppercase">Kepsek</p>
              <p class="font-bold text-emerald-600">{{ $userDistribution['kepsek'] }}</p>
          </div>
          <div>
              <p class="text-[10px] text-slate-400 font-bold uppercase">Guru</p>
              <p class="font-bold text-amber-600">{{ $userDistribution['guru'] }}</p>
          </div>
      </div>
    </div>
  </div>

  <!-- Analytics Row 2 -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8 pb-12">
    <!-- Teacher Performance -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-indigo-50/50 transition duration-500">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Performa Pengisian Jurnal</h3>
          <p class="text-lg font-bold text-slate-800 mt-1">Guru Teraktif Bulan Ini</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
            <i class="fa-solid fa-trophy text-xl"></i>
        </div>
      </div>
      <div class="h-[300px]">
        <canvas id="teacherChart"></canvas>
      </div>
    </div>

    <!-- Monthly Journal Trend -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-indigo-50/50 transition duration-500">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Aktivitas Sistem</h3>
          <p class="text-lg font-bold text-slate-800 mt-1">Tren Jurnal (6 Bulan)</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-500">
            <i class="fa-solid fa-timeline text-xl"></i>
        </div>
      </div>
      <div class="h-[300px]">
        <canvas id="trendChart"></canvas>
      </div>
    </div>
  </div>

  <script>
    const commonScales = {
        y: { 
            beginAtZero: true, 
            grid: { borderDash: [5, 5], color: '#f1f5f9', drawBorder: false }, 
            ticks: { font: { weight: '600', size: 10, family: 'Inter' }, padding: 10 } 
        },
        x: { 
            grid: { display: false }, 
            ticks: { font: { weight: '600', size: 10, family: 'Inter' }, padding: 10 } 
        }
    };

    // 1. Attendance Trend Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendanceCtx, {
      type: 'line',
      data: {
        labels: {!! json_encode($days) !!},
        datasets: [
            {
                label: 'Sakit',
                data: {!! json_encode($attendanceTrend['S']) !!},
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3
            },
            {
                label: 'Izin',
                data: {!! json_encode($attendanceTrend['I']) !!},
                borderColor: '#fbbf24',
                backgroundColor: 'rgba(251, 191, 36, 0.1)',
                fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3
            },
            {
                label: 'Alpha',
                data: {!! json_encode($attendanceTrend['A']) !!},
                borderColor: '#f43f5e',
                backgroundColor: 'rgba(244, 63, 94, 0.1)',
                fill: true, tension: 0.4, pointRadius: 0, borderWidth: 3
            }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { 
                position: 'top', 
                align: 'end',
                labels: { boxWidth: 8, usePointStyle: true, font: { weight: 'bold', size: 10 } } 
            } 
        },
        scales: commonScales
      }
    });

    // 2. User Distribution Chart
    const userCtx = document.getElementById('userChart').getContext('2d');
    new Chart(userCtx, {
      type: 'doughnut',
      data: {
        labels: ['Admin', 'Kepsek', 'Guru'],
        datasets: [{
          data: [{{ $userDistribution['admin'] }}, {{ $userDistribution['kepsek'] }}, {{ $userDistribution['guru'] }}],
          backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
          borderWidth: 4,
          borderColor: '#ffffff',
          hoverOffset: 15
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        cutout: '75%'
      }
    });

    // 3. Teacher Chart
    const teacherCtx = document.getElementById('teacherChart').getContext('2d');
    new Chart(teacherCtx, {
      type: 'bar',
      data: {
        labels: {!! json_encode($topTeachers->pluck('name')) !!},
        datasets: [{
          label: 'Total Jurnal',
          data: {!! json_encode($topTeachers->pluck('count')) !!},
          backgroundColor: '#fbbf24',
          borderRadius: 8,
          barThickness: 20
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: commonScales
      }
    });

    // 4. Monthly Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
      type: 'line',
      data: {
        labels: {!! json_encode($months) !!},
        datasets: [{
          label: 'Total Jurnal',
          data: {!! json_encode($journalCounts) !!},
          borderColor: '#10b981',
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#10b981',
          pointBorderWidth: 2,
          pointRadius: 4,
          fill: false,
          tension: 0.4,
          borderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: commonScales
      }
    });
  </script>
@endsection