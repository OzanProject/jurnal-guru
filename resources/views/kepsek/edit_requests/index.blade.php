@extends('layouts.kepsek')

@section('title', 'Manajemen Izin Edit Jurnal')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Permintaan Perbaikan Jurnal</h1>
        <p class="text-gray-500 mt-1">Daftar guru yang mengajukan izin untuk mengedit data jurnal yang sudah terkunci.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-sm">
        <p class="font-medium"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
    </div>
@endif

@if(session('warning'))
    <div class="bg-amber-100 border-l-4 border-amber-500 text-amber-700 p-4 mb-6 rounded-md shadow-sm">
        <p class="font-medium"><i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('warning') }}</p>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100">
                    <th class="py-4 px-6">Guru & Tanggal Jurnal</th>
                    <th class="py-4 px-6">Mata Pelajaran / Kelas</th>
                    <th class="py-4 px-6">Alasan Pengajuan</th>
                    <th class="py-4 px-6 text-center">Status / Deadline</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @forelse($requests as $req)
                    <tr class="border-b border-gray-50 hover:bg-slate-50 transition">
                        <td class="py-5 px-6">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold mr-3 border border-indigo-100 uppercase">
                                    {{ substr($req->journal->schedule->user->name, 0, 2) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800">{{ $req->journal->schedule->user->name }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium tracking-tight">Jurnal: {{ \Carbon\Carbon::parse($req->journal->date)->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-700">{{ $req->journal->schedule->subject->name }}</span>
                                <span class="text-xs text-gray-500">Kelas {{ $req->journal->schedule->classroom->name }}</span>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <p class="text-xs text-gray-600 bg-slate-50 p-3 rounded-xl border border-slate-100 max-w-sm italic">
                                "{{ $req->reason }}"
                            </p>
                        </td>
                        <td class="py-5 px-6 text-center">
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full 
                                    {{ $req->status == 'pending' ? 'bg-amber-100 text-amber-700' : 
                                       ($req->status == 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $req->status }}
                                </span>
                                @if($req->status == 'approved' && $req->expires_at)
                                    <span class="text-[9px] font-bold text-indigo-500 mt-1">
                                        Exp: {{ $req->expires_at->translatedFormat('d M, H:i') }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            @if($req->status == 'pending')
                                <div class="flex items-center justify-center gap-2">
                                    <form action="{{ route('kepsek.edit-requests.approve', $req->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition shadow-lg shadow-emerald-100">
                                            Setujui (24j)
                                        </button>
                                    </form>
                                    <form action="{{ route('kepsek.edit-requests.reject', $req->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-white hover:bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest rounded-xl border border-rose-200 transition">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif($req->status == 'approved')
                                <div class="text-center">
                                    <span class="text-xs text-emerald-600 font-bold italic"><i class="fa-solid fa-circle-check mr-1"></i> Akses Terbuka</span>
                                </div>
                            @else
                                <div class="text-center">
                                    <span class="text-xs text-rose-400 font-medium italic"><i class="fa-solid fa-circle-xmark mr-1"></i> Ditolak</span>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <i class="fa-solid fa-mug-hot text-4xl text-gray-200 mb-4 block"></i>
                            <h3 class="text-gray-400 font-bold">Tidak ada antrean permintaan edit.</h3>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $requests->links() }}
</div>
@endsection
