@extends('layouts.kepsek')

@section('title', 'Rekap Absensi Murid')

@section('content')
<div class="container-fluid">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Rekap Absensi Murid</h1>
            <p class="text-sm text-gray-500">Monitor akumulasi ketidakhadiran siswa per bulan.</p>
        </div>
        <div>
            <form action="{{ route('kepsek.attendance.export') }}" method="GET">
                <input type="hidden" name="classroom_id" value="{{ $classroom_id }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl transition flex items-center shadow-xl shadow-emerald-100 font-bold">
                    <i class="fa-solid fa-file-excel mr-2"></i> Ekspor ke Excel
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
        <form action="{{ route('kepsek.attendance.recap') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kelas</label>
                <select name="classroom_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    <option value="">Semua Kelas</option>
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}" {{ $classroom_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Bulan</label>
                <select name="month" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tahun</label>
                <select name="year" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    @for($y=now()->year; $y>=now()->year-2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-100">
                    <i class="fa-solid fa-magnifying-glass mr-2"></i> Tampilkan Rekap
                </button>
            </div>
        </form>
    </div>

    <!-- Info Box: Highlight Murid Sering Alpha -->
    <div class="bg-rose-50 border-l-4 border-rose-500 p-6 rounded-r-3xl mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center">
            <div class="bg-rose-100 p-4 rounded-2xl mr-5">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-2xl"></i>
            </div>
            <div>
                <h4 class="font-black text-rose-900 uppercase text-xs tracking-widest mb-1">Perhatian Khusus</h4>
                <p class="text-sm text-rose-700 font-medium leading-tight">Daftar di bawah mengurutkan murid berdasarkan jumlah **Alpha** terbanyak bulan ini.</p>
            </div>
        </div>
        <div class="bg-white/50 px-4 py-2 rounded-xl border border-rose-100">
            <span class="text-[10px] font-black text-rose-800 uppercase italic">Periode: {{ Carbon\Carbon::create()->month($month)->translatedFormat('F') }} {{ $year }}</span>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest whitespace-nowrap">Nama Murid</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center whitespace-nowrap">Kelas</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center bg-amber-50/30 whitespace-nowrap">Sakit (S)</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center bg-blue-50/30 whitespace-nowrap">Izin (I)</th>
                        <th class="px-4 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center bg-rose-50/30 whitespace-nowrap">Alpha (A)</th>
                        <th class="px-4 py-4 text-xs font-bold text-white bg-indigo-600 uppercase tracking-widest text-center whitespace-nowrap">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm font-bold">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50 transition cursor-default">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-gray-800">{{ $student->name }}</span>
                                <div class="text-[9px] text-gray-400 uppercase tracking-tighter">{{ $student->nisn ?? $student->nis ?? 'No NIS' }}</div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg text-[10px] uppercase font-black whitespace-nowrap inline-block border border-slate-200">{{ $student->classroom->name }}</span>
                            </td>
                            <td class="px-4 py-4 text-center text-amber-600 bg-amber-50/30">
                                {{ $student->sick_count }}
                            </td>
                            <td class="px-4 py-4 text-center text-blue-600 bg-blue-50/30">
                                {{ $student->permit_count }}
                            </td>
                            <td class="px-4 py-4 text-center text-rose-600 bg-rose-50/30">
                                <span class="{{ $student->alpha_count >= 3 ? 'bg-rose-500 text-white' : '' }} px-2 py-1 rounded-md">
                                    {{ $student->alpha_count }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center text-indigo-700 bg-indigo-50/30">
                                {{ $student->sick_count + $student->permit_count + $student->alpha_count }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                Tidak ada data absensi untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-gray-100">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
