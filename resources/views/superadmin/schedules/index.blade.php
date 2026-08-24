@extends('layouts.admin')

@section('title', 'Jadwal Mengajar')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Jadwal Mengajar</h1>
      <p class="text-slate-500 mt-1">Kelola jadwal pelajaran untuk seluruh guru dan kelas.</p>
    </div>

    <a href="{{ route('admin.schedules.create') }}"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition flex items-center">
      <i class="fa-solid fa-plus mr-2"></i> Buat Jadwal Baru
    </a>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-sm">
      <p class="font-medium"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
    </div>
  @endif

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-sm border-b border-slate-200">
            <th class="py-4 px-6 font-semibold">Hari & Waktu</th>
            <th class="py-4 px-6 font-semibold">Mata Pelajaran</th>
            <th class="py-4 px-6 font-semibold">Kelas</th>
            <th class="py-4 px-6 font-semibold">Guru Pengajar</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($schedules as $jadwal)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6 whitespace-nowrap">
                <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-1 rounded">{{ $jadwal->day }}</span><br>
                <span class="text-xs text-slate-500 mt-1 inline-block"><i class="fa-regular fa-clock"></i>
                  {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }} -
                  {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}</span>
              </td>
              <td class="py-4 px-6 font-medium text-slate-800">{{ $jadwal->subject->name }}</td>
              <td class="py-4 px-6">{{ $jadwal->classroom->name }}</td>
              <td class="py-4 px-6">{{ $jadwal->user->name }}</td>
              <td class="py-4 px-6 text-center whitespace-nowrap">
                <a href="{{ route('admin.schedules.edit', $jadwal->id) }}"
                  class="inline-block text-blue-600 hover:bg-blue-50 p-2 rounded-md transition mr-1" title="Edit">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>

                <form action="{{ route('admin.schedules.destroy', $jadwal->id) }}" method="POST" class="inline-block"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini? Jurnal guru yang berkaitan dengan jadwal ini juga akan terhapus.');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded-md transition" title="Hapus">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-slate-500">Belum ada jadwal mengajar yang dibuat.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $schedules->links() }}</div>
  </div>
@endsection