@extends('layouts.kepsek')

@section('title', 'Kinerja Guru')

@section('content')
  <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Analitik Kinerja Guru</h1>
        <p class="text-gray-500 mt-1">Pantau kedisiplinan pengisian jurnal seluruh guru.</p>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('kepsek.performance.index') }}" class="flex flex-wrap items-center gap-3 bg-white p-3 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center gap-2">
            <select name="month" class="text-sm border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 py-2 pl-3 pr-8" onchange="this.form.submit()">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="text-sm border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 py-2 pl-3 pr-8" onchange="this.form.submit()">
                @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-max">
        <thead>
          <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
            <th class="py-4 px-6 font-semibold w-12 text-center">No</th>
            <th class="py-4 px-6 font-semibold">Nama Guru</th>
            <th class="py-4 px-6 font-semibold text-center">Target Jurnal<br><small>(Jadwal Bulan Ini)</small></th>
            <th class="py-4 px-6 font-semibold text-center">Jurnal Terisi</th>
            <th class="py-4 px-6 font-semibold w-1/4">Tingkat Kepatuhan (Compliance)</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-gray-700">
          @foreach($performanceData as $index => $data)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
              <td class="py-4 px-6 text-center text-gray-500 font-bold">{{ $index + 1 }}</td>
              <td class="py-4 px-6">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mr-3">
                        {{ substr($data->user->name, 0, 1) }}
                    </div>
                    <div>
                        <span class="font-bold text-gray-800 block">{{ $data->user->name }}</span>
                        <span class="text-xs text-gray-500">{{ $data->user->email }}</span>
                    </div>
                </div>
              </td>
              <td class="py-4 px-6 text-center font-bold text-gray-600 text-lg">
                {{ $data->expected }}
              </td>
              <td class="py-4 px-6 text-center font-bold text-indigo-600 text-lg">
                {{ $data->actual }}
              </td>
              <td class="py-4 px-6">
                @php
                    $color = 'bg-emerald-500';
                    $textColor = 'text-emerald-700';
                    if($data->compliance < 50) { $color = 'bg-rose-500'; $textColor = 'text-rose-700'; }
                    elseif($data->compliance < 80) { $color = 'bg-amber-500'; $textColor = 'text-amber-700'; }
                @endphp
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold {{ $textColor }}">{{ $data->compliance }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="{{ $color }} h-2 rounded-full transition-all duration-1000" style="width: {{ $data->compliance }}%"></div>
                </div>
              </td>
              <td class="py-4 px-6 text-center">
                @if($data->compliance < 50 && $data->expected > 0)
                  <a href="mailto:{{ $data->user->email }}?subject=Peringatan Pengisian Jurnal Mengajar&body=Yth. Bapak/Ibu {{ $data->user->name }},%0D%0A%0D%0AMenindaklanjuti data kepatuhan pengisian jurnal bulan ini, persentase Anda berada di angka {{ $data->compliance }}%25. Mohon segera melengkapi jurnal mengajar Anda yang tertinggal.%0D%0A%0D%0ATerima kasih." 
                    class="bg-rose-100 text-rose-700 hover:bg-rose-600 hover:text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2" title="Kirim Peringatan via Email">
                    <i class="fa-solid fa-envelope"></i> Tegur
                  </a>
                @else
                  <span class="text-gray-300"><i class="fa-solid fa-check"></i> Aman</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
