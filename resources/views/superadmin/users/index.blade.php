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

  <!-- Filter Form -->
  <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="w-full md:w-48">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Tampilkan</label>
            <select name="per_page" onchange="this.form.submit()" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E')">
                <option value="10" {{ (isset($per_page) && $per_page == 10) ? 'selected' : '' }}>10 Baris</option>
                <option value="20" {{ (isset($per_page) && $per_page == 20) ? 'selected' : '' }}>20 Baris</option>
                <option value="50" {{ (isset($per_page) && $per_page == 50) ? 'selected' : '' }}>50 Baris</option>
                <option value="100" {{ (isset($per_page) && $per_page == 100) ? 'selected' : '' }}>100 Baris</option>
            </select>
        </div>
        <div class="w-full md:flex-1">
            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Pencarian</label>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Nama atau Email..." class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
        </div>
        <div class="w-full md:w-auto flex gap-2">
            <button type="submit" class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold py-2.5 px-6 rounded-lg transition">
                Cari
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-slate-50 text-slate-600 hover:bg-slate-100 font-bold py-2.5 px-4 rounded-lg transition border border-slate-200">
                Reset
            </a>
        </div>
    </form>
  </div>

  <div x-data="tableData()">
    <!-- Alert Bulk Delete -->
    <div x-cloak x-show="selectedIds.length > 0" x-transition class="bg-rose-50 border border-rose-200 rounded-xl p-4 mb-4 flex flex-col sm:flex-row items-center justify-between shadow-sm gap-4">
        <div class="flex items-center text-rose-700">
            <div class="h-10 w-10 rounded-full bg-rose-200 flex items-center justify-center mr-4 flex-shrink-0">
                <i class="fa-solid fa-trash-can text-lg text-rose-600"></i>
            </div>
            <div>
                <p class="font-black text-sm"><span x-text="selectedIds.length"></span> Guru Terpilih</p>
                <p class="text-xs font-medium opacity-80">Menghapus guru akan menghapus semua jadwal dan jurnal mereka.</p>
            </div>
        </div>
        <form action="{{ route('admin.users.bulkDestroy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' data guru secara permanen?');">
            @csrf
            @method('DELETE')
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
            <button type="submit" class="w-full sm:w-auto bg-rose-600 hover:bg-rose-700 text-white px-5 py-2 rounded-lg font-bold transition flex items-center justify-center">
                Hapus Massal
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-max">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-sm border-b border-slate-200">
            <th class="py-4 px-6 w-12 text-center">
                <input type="checkbox" x-model="selectAll" @change="toggleAll" class="w-4 h-4 text-indigo-600 bg-white border-slate-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
            </th>
            <th class="py-4 px-6 font-semibold">Nama Lengkap</th>
            <th class="py-4 px-6 font-semibold">Email (Username)</th>
            <th class="py-4 px-6 font-semibold">Tgl Terdaftar</th>
            <th class="py-4 px-6 font-semibold text-center">Status Akun</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($gurus as $guru)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition" :class="{'bg-indigo-50/30': selectedIds.includes('{{ $guru->id }}')}">
              <td class="py-4 px-6 text-center">
                  <input type="checkbox" value="{{ $guru->id }}" x-model="selectedIds" @change="checkIfAllSelected" class="w-4 h-4 text-indigo-600 bg-white border-slate-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
              </td>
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
              <td colspan="6" class="py-8 text-center text-slate-500 font-medium italic">Belum ada data guru yang terdaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4 border-t border-slate-100">
      {{ $gurus->links() }}
    </div>
  </div>
  </div>

  <!-- AlpineJS Logic -->
  <script>
      document.addEventListener('alpine:init', () => {
          Alpine.data('tableData', () => ({
              selectedIds: [],
              selectAll: false,
              allIds: [{{ implode(',', $gurus->pluck('id')->toArray()) }}],
              toggleAll() {
                  if (this.selectAll) {
                      this.selectedIds = this.allIds.map(String);
                  } else {
                      this.selectedIds = [];
                  }
              },
              checkIfAllSelected() {
                  this.selectAll = this.selectedIds.length === this.allIds.length && this.allIds.length > 0;
              }
          }));
      });
  </script>
@endsection