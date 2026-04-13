@extends('layouts.guru')

@section('title', 'Riwayat Jurnal')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ 
    showModal: false, 
    showRequestModal: false, 
    selectedJournalId: null, 
    reason: '' 
}">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Jurnal Profesional</h1>
            <p class="text-gray-500 mt-1 text-sm">Pantau status verifikasi dan masukan dari Kepala Sekolah.</p>
        </div>
        <button @click="showModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl transition flex items-center justify-center shadow-xl shadow-indigo-100 font-bold group">
            <i class="fa-solid fa-print mr-2 group-hover:rotate-12 transition"></i> Cetak Laporan Bulanan
        </button>
    </div>

    <!-- Alert for Feedback -->
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 rounded-r-2xl shadow-sm">
            <p class="text-emerald-700 text-sm font-bold"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-6 rounded-r-2xl shadow-sm">
            <p class="text-rose-700 text-sm font-bold"><i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}</p>
        </div>
    @endif

    @if($jurnals->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-[10px] uppercase font-black tracking-widest border-b border-gray-100">
                            <th class="py-4 px-6">Tanggal & Pertemuan</th>
                            <th class="py-4 px-6">Mata Pelajaran & Materi</th>
                            <th class="py-4 px-6 text-center">Absensi (S/I/A)</th>
                            <th class="py-4 px-6 text-center">Status</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-700">
                        @foreach($jurnals as $jurnal)
                            <tr class="border-b border-gray-50 hover:bg-slate-50 transition">
                                <td class="py-5 px-6 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($jurnal->date)->translatedFormat('d M Y') }}</span>
                                        <span class="text-[10px] font-bold text-indigo-500 uppercase">Pertemuan Ke-{{ $jurnal->meeting_number ?? '1' }}</span>
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800">{{ $jurnal->schedule->subject->name }}</span>
                                        <span class="text-xs text-gray-500 max-w-xs truncate" title="{{ $jurnal->main_material }}">{{ $jurnal->main_material }}</span>
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">{{ $jurnal->student_sick }}S</span>
                                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">{{ $jurnal->student_permit }}I</span>
                                        <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-lg border border-rose-100">{{ $jurnal->student_alpha }}A</span>
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full 
                                            {{ $jurnal->status == 'Submitted' ? 'bg-amber-100 text-amber-700' : 
                                               ($jurnal->status == 'Reviewed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700') }}">
                                            {{ $jurnal->status == 'Submitted' ? 'Terikirim' : 
                                               ($jurnal->status == 'Reviewed' ? 'Terverifikasi' : 'Ditolak') }}
                                        </span>
                                        @if($jurnal->status == 'Draft' && $jurnal->feedback)
                                            <p class="text-[10px] text-rose-500 font-medium italic mt-1 max-w-[150px]">"{{ $jurnal->feedback }}"</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    @if($jurnal->isEditable())
                                        <a href="{{ route('guru.journal.edit', $jurnal->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition shadow-lg shadow-blue-100">
                                            <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
                                        </a>
                                    @else
                                        @php
                                            $pendingRequest = $jurnal->editRequests()->where('status', 'pending')->first();
                                        @endphp

                                        @if($pendingRequest)
                                            <span class="inline-flex items-center justify-center px-4 py-2 bg-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200 cursor-not-allowed">
                                                <i class="fa-solid fa-hourglass-half mr-2"></i> Menunggu
                                            </span>
                                        @else
                                            <button @click="showRequestModal = true; selectedJournalId = {{ $jurnal->id }}" class="inline-flex items-center justify-center px-4 py-2 bg-white hover:bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-xl border border-indigo-200 transition shadow-sm">
                                                <i class="fa-solid fa-lock-open mr-2"></i> Minta Edit
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">
            {{ $jurnals->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-20 text-center">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-folder-open text-2xl text-gray-200"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Ada Riwayat</h3>
            <p class="text-gray-500 text-sm">Semua jurnal yang Anda isi akan muncul di sini.</p>
        </div>
    @endif

    <!-- Modal Pengajuan Edit -->
    <div x-show="showRequestModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div @click="showRequestModal = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
            <div class="bg-white rounded-3xl shadow-2xl relative z-10 w-full max-w-md p-8 border border-slate-100">
                <div class="mb-6">
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Ajukan Edit Jurnal</h3>
                    <p class="text-slate-400 text-xs font-medium">Berikan alasan mengapa Anda perlu merubah data jurnal ini.</p>
                </div>

                <form :action="'{{ url('guru/journal') }}/' + selectedJournalId + '/request-edit'" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alasan Perubahan</label>
                            <textarea name="reason" x-model="reason" required rows="4" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition font-medium text-slate-700 text-sm" placeholder="Contoh: Salah menginput materi atau ada murid yang belum terabsen..."></textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="button" @click="showRequestModal = false" class="flex-1 px-6 py-4 rounded-2x text-xs font-black uppercase text-slate-400 hover:text-slate-600 transition tracking-widest">Batal</button>
                        <button type="submit" class="flex-2 bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-8 rounded-2xl transition shadow-xl shadow-indigo-100 text-xs uppercase tracking-widest">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Filter Cetak PDF -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" @click="showModal = false" class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal" class="inline-block px-8 py-8 overflow-hidden text-left align-bottom transition-all transform bg-white shadow-2xl rounded-3xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-100">
                
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-black text-slate-800 tracking-tight">Cetak Jurnal Bulanan</h3>
                        <p class="text-slate-400 text-xs font-medium">Silakan pilih periode dan kelas yang ingin dicetak.</p>
                    </div>
                    <button @click="showModal = false" class="text-slate-400 hover:text-rose-500 transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <form action="{{ route('guru.journal.export-pdf') }}" method="GET" @submit="showModal = false">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Pilih Kelas</label>
                            <select name="classroom_id" required class="w-full px-5 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition font-bold text-slate-700">
                                @foreach($classrooms as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Bulan</label>
                                <select name="month" required class="w-full px-5 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition font-bold text-slate-700">
                                    @for($m=1; $m<=12; $m++)
                                        <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Tahun</label>
                                <select name="year" required class="w-full px-5 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition font-bold text-slate-700">
                                    @for($y=now()->year; $y>=now()->year-2; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-black py-4 rounded-2xl transition shadow-xl shadow-slate-200 flex items-center justify-center tracking-widest text-xs uppercase">
                            <i class="fa-solid fa-file-pdf mr-3 text-lg text-rose-400"></i> UNDUH LAPORAN PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection