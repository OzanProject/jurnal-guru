@extends('layouts.kepsek')

@section('title', 'Verifikasi Jurnal')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi Jurnal Guru</h1>
            <p class="text-gray-500 mt-1">Tinjau dan berikan persetujuan pada laporan jurnal mengajar.</p>
        </div>

        <!-- Status Filter Tabs -->
        <div class="flex bg-gray-100 p-1 rounded-xl border border-gray-200">
            <a href="{{ route('kepsek.verification.index', ['status' => 'Submitted']) }}" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status == 'Submitted' ? 'bg-white text-indigo-700 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                MENUNGGU
            </a>
            <a href="{{ route('kepsek.verification.index', ['status' => 'Reviewed']) }}" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status == 'Reviewed' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                TERVERIFIKASI
            </a>
            <a href="{{ route('kepsek.verification.index', ['status' => 'Draft']) }}" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition {{ $status == 'Draft' ? 'bg-white text-rose-700 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                DITOLAK/DRAFT
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-3"></i>
                <p class="text-emerald-800 font-medium text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 mb-6 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-exclamation text-amber-500 mr-3"></i>
                <p class="text-amber-800 font-medium text-sm">{{ session('warning') }}</p>
            </div>
        </div>
    @endif

    @if($jurnals->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($jurnals as $jurnal)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                            <div class="flex items-center">
                                <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl font-bold mr-4">
                                    {{ substr($jurnal->schedule->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $jurnal->schedule->user->name }}</h3>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($jurnal->date)->translatedFormat('l, d F Y') }}</p>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-xs font-black uppercase tracking-widest px-3 py-1 rounded-full 
                                    {{ $jurnal->status == 'Submitted' ? 'bg-amber-100 text-amber-700' : 
                                       ($jurnal->status == 'Reviewed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $jurnal->status == 'Submitted' ? 'Menunggu Review' : 
                                       ($jurnal->status == 'Reviewed' ? 'Sudah Diverifikasi' : 'Butuh Perbaikan') }}
                                </span>
                                @if($jurnal->verified_at)
                                    <p class="text-[10px] text-gray-400">Diverifikasi: {{ $jurnal->verified_at->translatedFormat('d M H:i') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl p-4 mb-6 border border-slate-100">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[10px] uppercase font-black text-gray-400 mb-1">Mata Pelajaran & Kelas</p>
                                    <p class="text-sm font-bold text-indigo-700">{{ $jurnal->schedule->subject->name }} ({{ $jurnal->schedule->classroom->name }})</p>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase font-black text-gray-400 mb-1">Pertemuan Ke-</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $jurnal->meeting_number ?? '-' }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-[10px] uppercase font-black text-gray-400 mb-1">Materi Pokok</p>
                                    <p class="text-sm text-gray-700">{{ $jurnal->main_material }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <p class="text-[10px] uppercase font-black text-gray-400 mb-1">Kegiatan Pembelajaran</p>
                                    <p class="text-xs text-gray-600 italic">"{{ $jurnal->learning_activity ?? 'Tidak ada deskripsi kegiatan' }}"</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center text-xs font-semibold text-gray-500">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 mr-1.5"></span> S: {{ $jurnal->student_sick }}
                                </div>
                                <div class="flex items-center text-xs font-semibold text-gray-500">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 mr-1.5"></span> I: {{ $jurnal->student_permit }}
                                </div>
                                <div class="flex items-center text-xs font-semibold text-gray-500">
                                    <span class="w-2 h-2 rounded-full bg-rose-400 mr-1.5"></span> A: {{ $jurnal->student_alpha }}
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($jurnal->status == 'Submitted')
                                    <button type="button" onclick="openRejectModal({{ $jurnal->id }}, '{{ $jurnal->schedule->user->name }}')"
                                        class="px-5 py-2.5 rounded-xl border border-rose-200 text-rose-600 font-bold text-xs hover:bg-rose-50 transition">
                                        REVISI
                                    </button>
                                    <form action="{{ route('kepsek.verification.approve', $jurnal->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-xs hover:bg-indigo-700 shadow-md shadow-indigo-100 transition flex items-center">
                                            <i class="fa-solid fa-check-double mr-2"></i> VERIFIKASI
                                        </button>
                                    </form>
                                @endif

                                @if($jurnal->status == 'Draft' && $jurnal->feedback)
                                    <div class="text-rose-500 text-[10px] font-bold bg-rose-50 px-3 py-2 rounded-lg border border-rose-100 italic">
                                        Feedback Terkirim: "{{ $jurnal->feedback }}"
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $jurnals->appends(['status' => $status])->links() }}
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-20 text-center">
            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-file-circle-check text-4xl text-slate-200"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak ada jurnal ditemukan</h3>
            <p class="text-gray-500">Saat ini tidak ada jurnal dalam status <span class="font-bold text-indigo-600">{{ $status }}</span>.</p>
        </div>
    @endif
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-3xl overflow-hidden shadow-2xl z-10 w-full max-w-md transform transition-all">
            <div class="px-6 py-5 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Minta Perbaikan Jurnal</h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="p-6">
                    <p class="text-sm text-gray-600 mb-4">Berikan alasan mengapa jurnal milik <span id="teacherName" class="font-bold text-indigo-600"></span> harus diperbaiki:</p>
                    <textarea name="feedback" required rows="4" 
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition resize-none text-sm" 
                        placeholder="Contoh: Materi belum lengkap, mohon rincikan kegiatan pembelajarannya..."></textarea>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
                    <button type="button" onclick="closeRejectModal()" class="px-5 py-2.5 text-xs font-bold text-gray-500 hover:text-gray-700">BATAL</button>
                    <button type="submit" class="px-6 py-2.5 bg-rose-600 text-white rounded-xl text-xs font-bold hover:bg-rose-700 shadow-lg shadow-rose-100 transition">KIRIM CATATAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openRejectModal(id, name) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        const teacherNameSpan = document.getElementById('teacherName');
        
        form.action = `/kepsek/verification/${id}/reject`;
        teacherNameSpan.innerText = name;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection
