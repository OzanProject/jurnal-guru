@extends('layouts.admin')

@section('title', 'Edit Jadwal Mengajar')

@section('content')
    <div class="mb-6 flex items-center">
        <a href="{{ route('admin.schedules.index') }}" class="text-slate-500 hover:text-emerald-600 transition mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Jadwal Mengajar</h1>
            <p class="text-slate-500 mt-1">Ubah guru, kelas, atau jam mengajar pada jadwal ini.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
        <form action="{{ route('admin.schedules.update', $jadwal->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Guru Pengajar</label>
                    <select name="user_id" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ $jadwal->user_id == $guru->id ? 'selected' : '' }}>
                                {{ $guru->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Mata Pelajaran</label>
                    <select name="subject_id" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ $jadwal->subject_id == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Ruang Kelas</label>
                    <select name="classroom_id" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                        @foreach($kelas as $kls)
                            <option value="{{ $kls->id }}" {{ $jadwal->classroom_id == $kls->id ? 'selected' : '' }}>
                                {{ $kls->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Hari Mengajar</label>
                    <select name="day" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option value="{{ $hari }}" {{ $jadwal->day == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }}" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jam Selesai</label>
                    <input type="time" name="end_time" value="{{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}" required class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
                    @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <a href="{{ route('admin.schedules.index') }}" class="text-slate-600 bg-slate-100 hover:bg-slate-200 font-medium py-2.5 px-5 rounded-lg transition mr-3">Batal</a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
  .flatpickr-input[readonly] {
      background-color: white !important;
  }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("input[type=time]", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
</script>
@endpush