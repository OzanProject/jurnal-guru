@extends('layouts.admin')
@section('title', 'Data Guru')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Manajemen Data Guru</h1>
      <p class="text-slate-500 mt-1">Daftar semua guru yang memiliki akses ke sistem E-Jurnal.</p>
    </div>

    <a href="{{ route('admin.users.create') }}"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition duration-200 flex items-center">
      <i class="fa-solid fa-plus mr-2"></i> Tambah Guru Baru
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
            <th class="py-4 px-6 font-semibold text-center">Status Akun</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($gurus as $guru)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6 font-medium text-slate-800">{{ $guru->name }}</td>
              <td class="py-4 px-6">{{ $guru->email }}</td>
              <td class="py-4 px-6">{{ $guru->created_at->format('d M Y') }}</td>
              <td class="py-4 px-6 text-center">
                @if($guru->is_active)
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-200">
                        <i class="fa-solid fa-check-circle mr-1"></i> Aktif
                    </span>
                @else
                    <span class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-rose-200">
                        <i class="fa-solid fa-clock mr-1"></i> Pending
                    </span>
                @endif
              </td>
              <td class="py-4 px-6 text-center whitespace-nowrap">
                <form action="{{ route('admin.users.toggle', $guru->id) }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="p-2 rounded-md transition mr-1 {{ $guru->is_active ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }}" 
                            title="{{ $guru->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                        <i class="fa-solid {{ $guru->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                    </button>
                </form>

                <a href="{{ route('admin.users.edit', $guru->id) }}"
                  class="inline-block text-blue-600 hover:bg-blue-50 p-2 rounded-md transition mr-1" title="Edit Data">
                  <i class="fa-solid fa-pen-to-square"></i>
                </a>

                <form action="{{ route('admin.users.destroy', $guru->id) }}" method="POST" class="inline-block"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus guru ini? Perhatian: Menghapus guru akan menghapus semua jadwal dan jurnal yang berkaitan dengan guru ini!');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-slate-400 hover:text-red-600 hover:bg-red-50 p-2 rounded-md transition" title="Hapus Permanen">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-slate-500 font-medium italic">Belum ada data guru yang terdaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-slate-100">
      {{ $gurus->links() }}
    </div>
  </div>
@endsection