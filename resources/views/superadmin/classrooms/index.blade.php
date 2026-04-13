@extends('layouts.admin')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Ruang Kelas</h1>
      <p class="text-slate-500 mt-1">Kelola daftar rombongan belajar / ruang kelas.</p>
    </div>
    <a href="{{ route('admin.classrooms.create') }}"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition flex items-center">
      <i class="fa-solid fa-plus mr-2"></i> Tambah Kelas
    </a>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-sm">
      <p class="font-medium"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
    </div>
  @endif

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-4xl">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-sm border-b border-slate-200">
            <th class="py-4 px-6 font-semibold w-16 text-center">No</th>
            <th class="py-4 px-6 font-semibold">Nama Kelas / Rombel</th>
            <th class="py-4 px-6 font-semibold text-center w-32">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($classrooms as $index => $kelas)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6 text-center text-slate-500">{{ $classrooms->firstItem() + $index }}</td>
              <td class="py-4 px-6 font-bold text-slate-800">{{ $kelas->name }}</td>
              <td class="py-4 px-6 text-center whitespace-nowrap">
                <a href="{{ route('admin.classrooms.edit', $kelas->id) }}"
                  class="inline-block text-blue-600 hover:bg-blue-50 p-2 rounded-md transition mr-1" title="Edit">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <form action="{{ route('admin.classrooms.destroy', $kelas->id) }}" method="POST" class="inline-block"
                  onsubmit="return confirm('Yakin ingin menghapus kelas ini? Jadwal yang terkait dengan kelas ini juga akan terhapus.');">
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
              <td colspan="3" class="py-8 text-center text-slate-500">Belum ada data ruang kelas.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $classrooms->links() }}</div>
  </div>
@endsection