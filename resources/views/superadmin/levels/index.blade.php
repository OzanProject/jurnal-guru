@extends('layouts.admin')

@section('content')
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Manajemen Tingkatan (Level)</h1>
    <p class="text-slate-500 mt-1">Kelola kategori jenjang pendidikan (SD, SMP, SMA, dll).</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Tingkatan</h2>
        <form action="{{ route('admin.levels.store') }}" method="POST">
          @csrf
          <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Tingkatan</label>
            <input type="text" name="name" required
              class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition"
              placeholder="Contoh: SMA / SMK">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>
          <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-lg transition">
            Simpan Level
          </button>
        </form>
      </div>
    </div>

    <div class="lg:col-span-2">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 text-slate-600 text-sm border-b border-slate-200">
              <th class="py-4 px-6 font-semibold">Nama Tingkatan</th>
              <th class="py-4 px-6 font-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm text-slate-700">
            @forelse($levels as $lvl)
              <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                <td class="py-4 px-6 font-medium text-slate-800">{{ $lvl->name }}</td>
                <td class="py-4 px-6 text-center">
                  <form action="{{ route('admin.levels.destroy', $lvl->id) }}" method="POST"
                    onsubmit="return confirm('Hapus level ini? Semua Mapel di bawah level ini akan ikut terhapus!')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:bg-red-50 p-2 rounded-md transition">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="2" class="py-8 text-center text-slate-500">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection