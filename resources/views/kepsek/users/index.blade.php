@extends('layouts.kepsek')

@section('title', 'Database Guru')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Database Guru</h1>
        <p class="text-slate-500 mt-1">Daftar pengajar yang terdaftar dalam sistem E-Jurnal.</p>
    </div>

    <div class="flex items-center gap-3">
        <div class="bg-indigo-50 border border-indigo-100 rounded-lg px-4 py-2 flex items-center shadow-sm">
            <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest mr-3">Total Guru</span>
            <span class="text-lg font-bold text-indigo-700">{{ $gurus->total() }}</span>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-widest border-b border-slate-200">
                    <th class="py-4 px-8">Data Pengajar</th>
                    <th class="py-4 px-8">Informasi Kontak</th>
                    <th class="py-4 px-8">Tgl Terdaftar</th>
                    <th class="py-4 px-8 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600">
                @forelse($gurus as $guru)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition duration-200">
                        <td class="py-4 px-8">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold overflow-hidden border border-indigo-200 mr-4 shadow-sm">
                                    @if($guru->photo)
                                        <img src="{{ asset($guru->photo) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr($guru->name, 0, 1) }}
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 leading-tight">{{ $guru->name }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1 uppercase tracking-tighter">Tenaga Pengajar</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-8">
                            <div class="flex items-center text-slate-500">
                                <i class="fa-solid fa-envelope mr-2 text-xs opacity-50"></i>
                                <span>{{ $guru->email }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-8">
                            <div class="flex items-center text-slate-500">
                                <i class="fa-solid fa-calendar-day mr-2 text-xs opacity-50"></i>
                                <span>{{ $guru->created_at->format('d M Y') }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-8 text-center">
                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest border border-emerald-100 shadow-sm">
                                <i class="fa-solid fa-circle-check mr-1"></i> Aktif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-users-slash text-slate-300 text-3xl"></i>
                                </div>
                                <p class="text-slate-500 font-medium">Belum ada data guru yang terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($gurus->hasPages())
    <div class="p-6 border-t border-slate-100 bg-slate-50/50">
        {{ $gurus->links() }}
    </div>
    @endif
</div>
@endsection
