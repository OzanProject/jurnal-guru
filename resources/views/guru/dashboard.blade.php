@extends('layouts.guru')

@section('title', 'Dashboard')

@section('content')

  @if($announcements && $announcements->count() > 0)
    <div class="mb-8 space-y-4">
      @foreach($announcements as $announcement)
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 p-5 rounded-2xl shadow-sm relative overflow-hidden">
          <div class="absolute right-0 top-0 text-amber-500/20 text-6xl -mt-2 -mr-2"><i class="fa-solid fa-bullhorn"></i></div>
          <div class="relative z-10">
            <h4 class="font-black text-amber-800 text-lg mb-1 flex items-center">
              <i class="fa-solid fa-bell text-amber-600 mr-2 animate-bounce"></i> {{ $announcement->title }}
            </h4>
            <div class="text-amber-700 text-sm whitespace-pre-wrap">{{ $announcement->content }}</div>
            <p class="text-xs text-amber-600/70 mt-3 font-bold uppercase tracking-widest">{{ $announcement->created_at->diffForHumans() }} • PENGUMUMAN ADMIN</p>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  <!-- Hero Section -->
  <div class="relative bg-gradient-to-r from-indigo-600 to-blue-500 rounded-3xl p-8 mb-8 overflow-hidden shadow-lg shadow-indigo-200">
      <!-- Decorative circles -->
      <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-10 blur-2xl"></div>
      <div class="absolute bottom-0 right-32 -mb-16 w-48 h-48 rounded-full bg-blue-300 opacity-20 blur-xl"></div>
      
      <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
          <div class="text-white">
              <h1 class="text-3xl font-black mb-2 drop-shadow-sm">Halo, {{ Auth::user()->name ?? 'Bapak/Ibu Guru' }}! 👋</h1>
              <p class="text-indigo-100 text-sm font-medium max-w-lg leading-relaxed">
                  Selamat datang di panel e-Jurnal. Kelola jadwal dan aktivitas mengajar Anda dengan lebih mudah dan efisien hari ini.
              </p>
          </div>
          
          <!-- Quick Stats in Hero -->
          <div class="flex gap-4">
              <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center min-w-[100px]">
                  <p class="text-3xl font-black text-white drop-shadow">{{ $totalSchedules }}</p>
                  <p class="text-[10px] uppercase tracking-widest text-indigo-100 font-bold mt-1">Total Jadwal</p>
              </div>
              <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center min-w-[100px]">
                  <p class="text-3xl font-black text-white drop-shadow">{{ $totalJournalsMonth }}</p>
                  <p class="text-[10px] uppercase tracking-widest text-indigo-100 font-bold mt-1">Jurnal Bulan Ini</p>
              </div>
          </div>
      </div>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 mb-8 rounded-2xl shadow-sm flex items-center" role="alert">
      <div class="bg-emerald-100 w-10 h-10 flex items-center justify-center rounded-xl mr-4 flex-shrink-0">
          <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
      </div>
      <div>
          <p class="font-bold text-sm text-emerald-800">Berhasil!</p>
          <p class="text-xs mt-0.5">{{ session('success') }}</p>
      </div>
    </div>
  @endif

  @if(session('error'))
    <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 mb-8 rounded-2xl shadow-sm flex items-center" role="alert">
      <div class="bg-rose-100 w-10 h-10 flex items-center justify-center rounded-xl mr-4 flex-shrink-0">
          <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg"></i>
      </div>
      <div>
          <p class="font-bold text-sm text-rose-800">Peringatan!</p>
          <p class="text-xs mt-0.5">{{ session('error') }}</p>
      </div>
    </div>
  @endif

  <!-- Quick Actions -->
  <div class="mb-10">
      <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-4">Aksi Cepat</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
          <a href="{{ route('guru.schedules.index') }}" class="group bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-indigo-100 transition-all duration-300 flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                  <i class="fa-solid fa-calendar-plus text-lg"></i>
              </div>
              <div>
                  <h4 class="font-bold text-slate-800 text-sm group-hover:text-indigo-600 transition-colors">Kelola Jadwal</h4>
                  <p class="text-xs text-slate-400 mt-0.5">Atur jadwal mandiri</p>
              </div>
          </a>
          
          <a href="{{ route('guru.journal.index') }}" class="group bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-100 transition-all duration-300 flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                  <i class="fa-solid fa-book-open text-lg"></i>
              </div>
              <div>
                  <h4 class="font-bold text-slate-800 text-sm group-hover:text-blue-600 transition-colors">Riwayat Jurnal</h4>
                  <p class="text-xs text-slate-400 mt-0.5">Lihat jurnal lama</p>
              </div>
          </a>
          
          <a href="{{ route('guru.attendance.recap') }}" class="group bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-emerald-100 transition-all duration-300 flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                  <i class="fa-solid fa-user-check text-lg"></i>
              </div>
              <div>
                  <h4 class="font-bold text-slate-800 text-sm group-hover:text-emerald-600 transition-colors">Rekap Absensi</h4>
                  <p class="text-xs text-slate-400 mt-0.5">Cek absensi murid</p>
              </div>
          </a>

          <a href="{{ route('guru.profile.index') }}" class="group bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-amber-100 transition-all duration-300 flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                  <i class="fa-solid fa-user-gear text-lg"></i>
              </div>
              <div>
                  <h4 class="font-bold text-slate-800 text-sm group-hover:text-amber-600 transition-colors">Profil Saya</h4>
                  <p class="text-xs text-slate-400 mt-0.5">Update data diri</p>
              </div>
          </a>
      </div>
  </div>

  <!-- Jadwal Hari Ini -->
  <div class="mb-10">
      <div class="flex items-center justify-between mb-6">
          <div>
              <h3 class="text-lg font-black text-slate-800 tracking-tight">Jadwal Hari Ini</h3>
              <p class="text-xs font-medium text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full inline-block mt-2">
                  <i class="fa-regular fa-calendar mr-1"></i> {{ $hariIni }}
              </p>
          </div>
          @if($pendingJournals > 0)
              <div class="animate-pulse bg-rose-50 text-rose-600 px-4 py-2 rounded-xl text-xs font-bold border border-rose-100 flex items-center shadow-sm">
                  <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ $pendingJournals }} Jurnal Menunggu
              </div>
          @else
              @if(count($jadwalHariIni) > 0)
                  <div class="bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl text-xs font-bold border border-emerald-100 flex items-center shadow-sm">
                      <i class="fa-solid fa-check-double mr-2"></i> Semua Tuntas!
                  </div>
              @endif
          @endif
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwalHariIni as $jadwal)
          <div class="group bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:border-indigo-100 transition-all duration-300 transform hover:-translate-y-1">
            <div class="bg-gradient-to-r from-slate-50 to-white px-6 py-4 border-b border-slate-100 flex justify-between items-center relative overflow-hidden">
              <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-50 rounded-bl-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
              
              <div class="flex items-center text-slate-700 font-black text-sm relative z-10">
                <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-indigo-600 mr-3 border border-slate-100">
                    <i class="fa-regular fa-clock"></i>
                </div>
                {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }} -
                {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}
              </div>
              
              <div class="relative z-10">
                  @if($jadwal->journals->count() > 0)
                    @php $jurnal = $jadwal->journals->first(); @endphp
                    @if($jurnal->status == 'Reviewed')
                      <span class="bg-emerald-100 text-emerald-700 font-black px-3 py-1.5 rounded-xl text-[10px] uppercase tracking-wider flex items-center shadow-sm">
                        <i class="fa-solid fa-circle-check mr-1.5"></i> Terverifikasi
                      </span>
                    @else
                      <span class="bg-indigo-100 text-indigo-700 font-black px-3 py-1.5 rounded-xl text-[10px] uppercase tracking-wider flex items-center shadow-sm">
                        <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Sudah Diisi
                      </span>
                    @endif
                  @else
                    <span class="bg-rose-100 text-rose-700 font-black px-3 py-1.5 rounded-xl text-[10px] uppercase tracking-wider flex items-center shadow-sm animate-pulse">
                      <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> Belum Diisi
                    </span>
                  @endif
              </div>
            </div>

            <div class="p-6">
              <h3 class="text-xl font-black text-slate-800 mb-2 group-hover:text-indigo-600 transition-colors">{{ $jadwal->subject->name }}</h3>
              <div class="flex items-center text-slate-500 mb-6 bg-slate-50 inline-block px-3 py-1.5 rounded-lg border border-slate-100">
                <i class="fa-solid fa-users-rectangle mr-2 text-indigo-500"></i>
                <span class="font-bold text-xs uppercase tracking-wider">Kelas {{ $jadwal->classroom->name }}</span>
              </div>

              @if($jadwal->journals->count() > 0)
                <a href="{{ route('guru.journal.index') }}"
                  class="block w-full text-center bg-white hover:bg-slate-50 text-slate-700 font-bold py-3.5 px-4 rounded-xl transition duration-200 border-2 border-slate-200 hover:border-indigo-200 text-sm">
                  <i class="fa-solid fa-file-invoice mr-2 text-slate-400"></i> Lihat Detail Jurnal
                </a>
              @else
                <a href="{{ route('guru.journal.create', $jadwal->id) }}"
                  class="block w-full text-center bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold py-3.5 px-4 rounded-xl transition duration-300 shadow-md shadow-indigo-200 text-sm">
                  <i class="fa-solid fa-pen-to-square mr-2"></i> Isi Jurnal Sekarang
                </a>
              @endif
            </div>
          </div>
        @empty
          <div class="col-span-full bg-white rounded-3xl shadow-sm p-12 text-center border border-slate-100 relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] opacity-30"></div>
            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-indigo-50 mb-6 shadow-sm border border-indigo-100">
                <i class="fa-solid fa-mug-hot text-4xl text-indigo-400"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-800 mb-3">Tidak Ada Jadwal Mengajar</h3>
                <p class="text-slate-500 max-w-md mx-auto text-sm leading-relaxed">
                Alhamdulillah, Anda tidak memiliki jadwal mengajar pada hari
                <span class="font-bold text-indigo-600">{{ $hariIni }}</span>. Selamat beristirahat atau mengerjakan tugas lainnya!
                </p>
                <a href="{{ route('guru.schedules.index') }}" class="inline-block mt-8 bg-white border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 text-slate-700 font-bold py-3 px-6 rounded-xl transition-all shadow-sm text-sm">
                    <i class="fa-solid fa-calendar-plus mr-2 text-indigo-500"></i> Cek & Atur Jadwal Lainnya
                </a>
            </div>
          </div>
        @endforelse

      </div>
  </div>

  <!-- Personal Activity Trend -->
  <div class="mt-12 bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-8">
      <div>
        <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Tren Aktivitas Mengajar</h3>
        <p class="text-xs text-slate-400 mt-1 font-medium">Total jurnal yang Anda isi dalam 6 bulan terakhir.</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-50 flex items-center justify-center text-indigo-600 shadow-[inset_0_2px_4px_rgba(255,255,255,0.6)] border border-indigo-100">
        <i class="fa-solid fa-chart-line text-xl"></i>
      </div>
    </div>
    
    <div class="h-[300px] w-full">
      <canvas id="guruActivityChart"></canvas>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('guruActivityChart').getContext('2d');
    
    // Create gradient for chart
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)'); // Indigo-600 with opacity
    gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($months) !!},
        datasets: [{
          label: 'Jurnal Terisi',
          data: {!! json_encode($activityCounts) !!},
          borderColor: '#4f46e5', // indigo-600
          backgroundColor: gradient,
          fill: true,
          tension: 0.4, // smooth curves
          pointRadius: 6,
          pointHoverRadius: 8,
          pointBackgroundColor: '#ffffff',
          pointBorderColor: '#4f46e5',
          pointBorderWidth: 3,
          borderWidth: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1e293b', // slate-800
            padding: 16,
            titleFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
            bodyFont: { size: 13, family: "'Inter', sans-serif" },
            displayColors: false,
            cornerRadius: 12,
            callbacks: {
              label: function(context) {
                return ' ' + context.parsed.y + ' Jurnal Berhasil Diisi';
              }
            }
          }
        },
        scales: {
          y: { 
            beginAtZero: true,
            grid: { 
                borderDash: [5, 5], 
                color: '#f1f5f9', // slate-100
                drawBorder: false
            },
            ticks: { 
                font: { weight: '600', family: "'Inter', sans-serif" }, 
                color: '#94a3b8', // slate-400
                stepSize: 1,
                padding: 10
            }
          },
          x: { 
            grid: { display: false, drawBorder: false },
            ticks: { 
                font: { weight: '600', family: "'Inter', sans-serif" },
                color: '#64748b', // slate-500
                padding: 10
            }
          }
        },
        interaction: {
            intersect: false,
            mode: 'index',
        },
      }
    });
  </script>
@endsection