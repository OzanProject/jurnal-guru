@extends('layouts.admin')

@section('title', 'Manajemen Kepsek')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Manajemen Kepala Sekolah</h1>
      <p class="text-slate-500 mt-1">Kelola akun pimpinan sekolah untuk pemantauan jurnal.</p>
    </div>

    <a href="{{ route('admin.kepsek-manage.create') }}"
      class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-200 flex items-center">
      <i class="fa-solid fa-plus mr-2"></i> Tambah Kepala Sekolah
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
            <th class="py-4 px-6 font-semibold">Nama Lengkap</th>
            <th class="py-4 px-6 font-semibold">Email (Username)</th>
            <th class="py-4 px-6 font-semibold">Tgl Terdaftar</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($kepseks as $kepsek)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6">
                <div class="flex items-center">
                  <div class="w-8 h-8 rounded-full bg-slate-100 overflow-hidden mr-3">
                    @if($kepsek->photo)
                      <img src="{{ asset($kepsek->photo) }}" class="w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-600 font-bold">
                        {{ substr($kepsek->name, 0, 1) }}
                      </div>
                    @endif
                  </div>
                  <span class="font-medium text-slate-800">{{ $kepsek->name }}</span>
                </div>
              </td>
              <td class="py-4 px-6">{{ $kepsek->email }}</td>
              <td class="py-4 px-6">{{ $kepsek->created_at->format('d M Y') }}</td>
              <td class="py-4 px-6 text-center whitespace-nowrap">
                <a href="{{ route('admin.kepsek-manage.edit', $kepsek->id) }}"
                  class="inline-block text-blue-600 hover:bg-blue-50 p-2 rounded-md transition mr-1" title="Edit">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>

                <form action="{{ route('admin.kepsek-manage.destroy', $kepsek->id) }}" method="POST" class="inline-block"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun Kepala Sekolah ini?');">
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
              <td colspan="4" class="py-8 text-center text-slate-500">Belum ada akun Kepala Sekolah yang terdaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
