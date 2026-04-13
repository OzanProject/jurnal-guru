@extends('layouts.guru')

@section('title', 'Jadwal Hari Ini')

@section('content')
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name ?? 'Bapak/Ibu Guru' }}! 👋</h1>
    <p class="text-gray-500 mt-1">Berikut adalah jadwal mengajar Anda untuk hari <span
        class="font-bold text-blue-600">{{ $hariIni }}</span>.</p>
  </div>

  @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-sm" role="alert">
      <p class="font-medium"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
    </div>
  @endif

  @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md shadow-sm" role="alert">
      <p class="font-medium"><i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}</p>
    </div>
  @endif

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse($jadwalHariIni as $jadwal)
      <div
        class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">
        <div class="bg-blue-50 px-5 py-3 border-b border-blue-100 flex justify-between items-center text-xs">
          <div class="flex items-center text-blue-800 font-black">
            <i class="fa-regular fa-clock mr-2"></i>
            {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }} -
            {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}
          </div>
          
          @if($jadwal->journals->count() > 0)
            @php $jurnal = $jadwal->journals->first(); @endphp
            @if($jurnal->status == 'Reviewed')
              <span class="bg-emerald-100 text-emerald-700 font-black px-3 py-1 rounded-lg flex items-center">
                <i class="fa-solid fa-circle-check mr-1.5"></i> TERVERIFIKASI
              </span>
            @else
              <span class="bg-indigo-100 text-indigo-700 font-black px-3 py-1 rounded-lg flex items-center">
                <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> SUDAH DIISI
              </span>
            @endif
          @else
            <span class="bg-amber-100 text-amber-700 font-black px-3 py-1 rounded-lg flex items-center">
              <i class="fa-solid fa-triangle-exclamation mr-1.5 text-[10px]"></i> BELUM DIISI
            </span>
          @endif
        </div>

        <div class="p-5">
          <h3 class="text-xl font-bold text-gray-800 mb-1">{{ $jadwal->subject->name }}</h3>
          <div class="flex items-center text-gray-500 mb-5">
            <i class="fa-solid fa-users-rectangle mr-2 text-sm"></i>
            <span class="font-bold text-sm">Kelas {{ $jadwal->classroom->name }}</span>
          </div>

          @if($jadwal->journals->count() > 0)
            <a href="{{ route('guru.journal.index') }}"
              class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-black py-3 px-4 rounded-xl transition duration-200 border border-slate-200">
              <i class="fa-solid fa-file-invoice mr-2"></i> Lihat Detail Jurnal
            </a>
          @else
            <a href="{{ route('guru.journal.create', $jadwal->id) }}"
              class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-black py-3 px-4 rounded-xl transition duration-200 shadow-xl shadow-blue-100 transform hover:-translate-y-1">
              <i class="fa-solid fa-pen-to-square mr-2"></i> Isi Jurnal Sekarang
            </a>
          @endif
        </div>
      </div>
    @empty
      <div class="col-span-full bg-white rounded-xl shadow-sm p-8 text-center border border-gray-100">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
          <i class="fa-solid fa-mug-hot text-2xl text-gray-400"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Tidak Ada Jadwal Mengajar</h3>
        <p class="text-gray-500 max-w-sm mx-auto">Alhamdulillah, Anda tidak memiliki jadwal mengajar pada hari
          {{ $hariIni }}. Selamat beristirahat atau mengerjakan tugas lainnya!
        </p>
      </div>
    @endforelse

  </div>

  <!-- Personal Activity Trend -->
  <div class="mt-12 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <div class="flex items-center justify-between mb-8">
      <div>
        <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest">Tren Aktivitas Mengajar</h3>
        <p class="text-xs text-gray-400 mt-1">Total jurnal yang Anda isi dalam 6 bulan terakhir.</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm border border-blue-100">
        <i class="fa-solid fa-chart-line text-lg"></i>
      </div>
    </div>
    
    <div class="h-[280px]">
      <canvas id="guruActivityChart"></canvas>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('guruActivityChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($months) !!},
        datasets: [{
          label: 'Jurnal Terisi',
          data: {!! json_encode($activityCounts) !!},
          borderColor: '#2563eb',
          backgroundColor: 'rgba(37, 99, 235, 0.1)',
          fill: true,
          tension: 0.4,
          pointRadius: 6,
          pointBackgroundColor: '#fff',
          pointBorderColor: '#2563eb',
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
            backgroundColor: '#1e293b',
            padding: 12,
            titleFont: { size: 14, weight: 'bold' },
            bodyFont: { size: 13 },
            displayColors: false,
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
            grid: { borderDash: [5, 5], color: '#f1f5f9' },
            ticks: { font: { weight: 'bold', family: 'Inter' }, stepSize: 1 }
          },
          x: { 
            grid: { display: false },
            ticks: { font: { weight: 'bold', family: 'Inter' } }
          }
        }
      }
    });
  </script>
@endsection