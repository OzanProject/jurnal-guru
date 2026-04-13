@extends('layouts.guru')

@section('title', 'Rekap Absensi Saya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Rekap Absensi Saya</h1>
            <p class="text-sm text-slate-500 font-medium">Monitoring kehadiran siswa pada jam pelajaran Anda.</p>
        </div>
        <div>
            <form action="{{ route('guru.attendance.export') }}" method="GET">
                <input type="hidden" name="classroom_id" value="{{ $classroom_id }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <button type="submit" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl transition flex items-center justify-center shadow-xl shadow-emerald-100 font-bold transform active:scale-95">
                    <i class="fa-solid fa-file-excel mr-2"></i> Ekspor Laporan (.xlsx)
                </button>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-indigo-600 rounded-3xl p-6 mb-8 text-white relative overflow-hidden shadow-2xl shadow-indigo-200">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center">
                <div class="h-14 w-14 bg-white/20 rounded-2xl flex items-center justify-center mr-5 backdrop-blur-sm">
                    <i class="fa-solid fa-calendar-check text-2xl"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase tracking-widest text-indigo-100">Periode Aktif</h4>
                    <p class="text-xl font-bold">{{ Carbon\Carbon::create()->month($month)->translatedFormat('F') }} {{ $year }}</p>
                </div>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-xs font-medium text-indigo-100 italic">*Hanya mencakup jam pelajaran Anda sendiri</p>
            </div>
        </div>
        <!-- Decorative SVG -->
        <svg class="absolute right-0 top-0 h-full opacity-10 pointer-events-none" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 0 L100 0 L100 100 Z" fill="white"></path>
        </svg>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8">
        <form action="{{ route('guru.attendance.recap') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[2px] mb-2 ml-1">Pilih Kelas</label>
                <select name="classroom_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition font-semibold text-slate-700">
                    <option value="">Semua Kelas Saya</option>
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}" {{ $classroom_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[2px] mb-2 ml-1">Bulan</label>
                <select name="month" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition font-semibold text-slate-700">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[2px] mb-2 ml-1">Tahun</label>
                <select name="year" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition font-semibold text-slate-700">
                    @for($y=now()->year; $y>=now()->year-2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-6 rounded-xl transition shadow-lg shadow-slate-200 flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-2"></i> Filter Data
                </button>
            </div>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">Siswa</th>
                        <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center whitespace-nowrap">Kelas</th>
                        <th class="px-4 py-4 text-[10px] font-black text-amber-500 uppercase tracking-widest text-center whitespace-nowrap">Sakit</th>
                        <th class="px-4 py-4 text-[10px] font-black text-blue-500 uppercase tracking-widest text-center whitespace-nowrap">Izin</th>
                        <th class="px-4 py-4 text-[10px] font-black text-rose-500 uppercase tracking-widest text-center whitespace-nowrap">Alpha</th>
                        <th class="px-4 py-4 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center whitespace-nowrap">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <p class="font-bold text-slate-800">{{ $student->name }}</p>
                                <p class="text-[10px] text-slate-400 font-medium tracking-tight">{{ $student->nisn ?? $student->nis ?? 'NIS belum ada' }}</p>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="text-[10px] font-black bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg border border-slate-200 uppercase whitespace-nowrap inline-block">
                                    {{ $student->classroom->name }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="font-bold py-1 px-3 rounded-full {{ $student->sick_count > 0 ? 'bg-amber-100 text-amber-600' : 'text-slate-300' }}">
                                    {{ $student->sick_count }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="font-bold py-1 px-3 rounded-full {{ $student->permit_count > 0 ? 'bg-blue-100 text-blue-600' : 'text-slate-300' }}">
                                    {{ $student->permit_count }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="font-bold py-1 px-3 rounded-full {{ $student->alpha_count > 0 ? 'bg-rose-100 text-rose-600' : 'text-slate-300' }}">
                                    {{ $student->alpha_count }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-indigo-50 text-indigo-600 font-black text-xs">
                                    {{ $student->sick_count + $student->permit_count + $student->alpha_count }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fa-solid fa-folder-open text-slate-200 text-5xl mb-4"></i>
                                    <p class="text-slate-400 font-medium italic">Tidak ditemukan riwayat ketidakhadiran siswa pada periode ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($students->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
