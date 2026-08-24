@extends('layouts.admin')

@section('title', 'Tambah Jadwal Mengajar')

@section('content')
  <div class="mb-6 flex items-center">
    <a href="{{ route('admin.schedules.index') }}" class="text-slate-500 hover:text-emerald-600 transition mr-4">
      <i class="fa-solid fa-arrow-left text-xl"></i>
    </a>
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Buat Jadwal Baru</h1>
      <p class="text-slate-500 mt-1">Tahun Ajaran Aktif: <span
          class="font-bold text-emerald-600">{{ $tahunAjaranAktif->name ?? 'Belum Diatur' }}</span></p>
    </div>
  </div>

  @if(!$tahunAjaranAktif)
    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6">
      <i class="fa-solid fa-triangle-exclamation mr-2"></i> Peringatan: Tidak ada Tahun Ajaran yang aktif. Silakan aktifkan
      terlebih dahulu di menu pengaturan.
    </div>
  @else
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
      <form action="{{ route('admin.schedules.store') }}" method="POST" class="p-6 md:p-8">
        @csrf
        <input type="hidden" name="academic_year_id" value="{{ $tahunAjaranAktif->id }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Guru Pengajar <span
                class="text-red-500">*</span></label>
            <select name="user_id" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
              <option value="">-- Pilih Guru --</option>
              @foreach($gurus as $guru)
                <option value="{{ $guru->id }}">{{ $guru->name }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Mata Pelajaran <span
                class="text-red-500">*</span></label>
            <select name="subject_id" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
              <option value="">-- Pilih Mapel --</option>
              @foreach($mapels as $mapel)
                <option value="{{ $mapel->id }}">{{ $mapel->name }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Ruang Kelas <span
                class="text-red-500">*</span></label>
            <select name="classroom_id" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
              <option value="">-- Pilih Kelas --</option>
              @foreach($kelas as $kls)
                <option value="{{ $kls->id }}">{{ $kls->name }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Hari Mengajar <span
                class="text-red-500">*</span></label>
            <select name="day" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
              <option value="">-- Pilih Hari --</option>
              @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                <option value="{{ $hari }}">{{ $hari }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Jam Mulai <span
                class="text-red-500">*</span></label>
            <input type="time" name="start_time" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Jam Selesai <span
                class="text-red-500">*</span></label>
            <input type="time" name="end_time" required
              class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
            @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="border-t border-slate-100 pt-5 flex justify-end">
          <button type="submit"
            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition">
            Simpan Jadwal Baru
          </button>
        </div>
      </form>
    </div>
  @endif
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