@extends('layouts.admin')

@section('title', 'Rekap Data Jurnal')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Rekap Data Jurnal</h1>
      <p class="text-slate-500 mt-1">Laporan lengkap jurnal mengajar guru.</p>
    </div>
    
    <div class="flex gap-2">
        <button onclick="document.getElementById('export_type').value='pdf'; document.getElementById('filter_form').submit();"
          class="bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition flex items-center">
          <i class="fa-solid fa-file-pdf mr-2"></i> Cetak PDF
        </button>
        <button onclick="document.getElementById('export_type').value='excel'; document.getElementById('filter_form').submit();"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition flex items-center">
          <i class="fa-solid fa-file-excel mr-2"></i> Cetak Excel
        </button>
    </div>
  </div>

  <!-- Filter Form -->
  <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">
    <form id="filter_form" action="" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
        
        <!-- Input Tersembunyi untuk Export -->
        <input type="hidden" name="export" id="export_type" value="">

        <div class="lg:col-span-2">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Mulai Tgl</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
        </div>
        
        <div class="lg:col-span-2">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Sampai Tgl</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Guru</label>
            <select name="user_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white text-sm">
                <option value="">Semua Guru</option>
                @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}" {{ request('user_id') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Mata Pelajaran</label>
            <select name="subject_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white text-sm">
                <option value="">Semua Mapel</option>
                @foreach($subjects as $mapel)
                    <option value="{{ $mapel->id }}" {{ request('subject_id') == $mapel->id ? 'selected' : '' }}>{{ $mapel->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Kelas</label>
            <select name="classroom_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white text-sm">
                <option value="">Semua Kelas</option>
                @foreach($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ request('classroom_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2 flex gap-2">
            <button type="button" onclick="document.getElementById('export_type').value=''; document.getElementById('filter_form').submit();" class="flex-1 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold py-2.5 px-3 rounded-lg transition text-sm text-center">
                Terapkan
            </button>
            <a href="{{ route('admin.reports.index') }}" class="bg-slate-50 text-slate-600 hover:bg-slate-100 font-bold py-2.5 px-4 rounded-lg transition border border-slate-200 flex items-center justify-center text-sm">
                Reset
            </a>
        </div>
    </form>
  </div>

  <!-- Preview Table -->
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-max">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
            <th class="py-4 px-6 font-semibold">Tanggal</th>
            <th class="py-4 px-6 font-semibold">Guru</th>
            <th class="py-4 px-6 font-semibold">Mapel & Kelas</th>
            <th class="py-4 px-6 font-semibold">Materi Pokok</th>
            <th class="py-4 px-6 font-semibold text-center">Kehadiran</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($journals as $journal)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6 whitespace-nowrap">
                <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($journal->date)->format('d M Y') }}</div>
                <div class="text-xs text-slate-400 mt-1"><i class="fa-regular fa-clock"></i> {{ $journal->schedule->start_time ?? '-' }}</div>
              </td>
              <td class="py-4 px-6 font-bold text-slate-800">
                {{ $journal->schedule->user->name ?? '-' }}
              </td>
              <td class="py-4 px-6">
                <div class="font-bold text-indigo-600">{{ $journal->schedule->subject->name ?? '-' }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-1 uppercase tracking-wider">{{ $journal->schedule->classroom->name ?? '-' }}</div>
              </td>
              <td class="py-4 px-6">
                <p class="line-clamp-2 max-w-xs text-slate-600">{{ $journal->main_material }}</p>
              </td>
              <td class="py-4 px-6">
                <div class="flex items-center justify-center gap-2 text-xs font-bold">
                    <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded" title="Hadir">H: {{ $journal->student_present ?? 0 }}</span>
                    <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded" title="Sakit">S: {{ $journal->student_sick ?? 0 }}</span>
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded" title="Izin">I: {{ $journal->student_permit ?? 0 }}</span>
                    <span class="bg-rose-100 text-rose-700 px-2 py-1 rounded" title="Alpha">A: {{ $journal->student_alpha ?? 0 }}</span>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center">
                  <div class="flex flex-col items-center">
                      <i class="fa-solid fa-folder-open text-slate-200 text-5xl mb-3"></i>
                      <p class="text-slate-500 font-medium">Tidak ada data jurnal yang sesuai dengan kriteria filter.</p>
                  </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($journals->hasPages())
    <div class="p-4 border-t border-slate-100 bg-slate-50">
      {{ $journals->links() }}
    </div>
    @endif
  </div>
@endsection
