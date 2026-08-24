@extends('layouts.admin')

@section('title', 'Tahun Ajaran')

@section('content')
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Tahun Ajaran & Semester</h1>
    <p class="text-slate-500 mt-1">Kelola periode aktif untuk sistem jurnal mengajar.</p>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-sm">
      <p class="font-medium"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
    </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Periode</h2>
        <form action="{{ route('admin.academic-years.store') }}" method="POST">
          @csrf
          <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Ajaran</label>
            <input type="text" name="name" required
              class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition"
              placeholder="Contoh: 2025/2026">
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-2">Semester</label>
            <select name="semester" required
              class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
              <option value="Ganjil">Ganjil</option>
              <option value="Genap">Genap</option>
            </select>
          </div>
          <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-lg transition">Simpan
            Periode</button>
        </form>
      </div>
    </div>

    <div class="lg:col-span-2">
      <!-- Filter Form -->
      <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">
          <form action="{{ route('admin.academic-years.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
              <div class="w-full md:w-32">
                  <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Tampil</label>
                  <select name="per_page" onchange="this.form.submit()" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E')">
                      <option value="10" {{ (isset($per_page) && $per_page == 10) ? 'selected' : '' }}>10</option>
                      <option value="20" {{ (isset($per_page) && $per_page == 20) ? 'selected' : '' }}>20</option>
                      <option value="50" {{ (isset($per_page) && $per_page == 50) ? 'selected' : '' }}>50</option>
                  </select>
              </div>
              <div class="w-full md:flex-1">
                  <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Pencarian</label>
                  <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Tahun/Semester..." class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
              </div>
              <div class="w-full md:w-auto flex gap-2">
                  <button type="submit" class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold py-2.5 px-4 rounded-lg transition">
                      Cari
                  </button>
                  <a href="{{ route('admin.academic-years.index') }}" class="bg-slate-50 text-slate-600 hover:bg-slate-100 font-bold py-2.5 px-4 rounded-lg transition border border-slate-200">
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
                    <p class="font-black text-sm"><span x-text="selectedIds.length"></span> Tahun Ajaran Terpilih</p>
                    <p class="text-xs font-medium opacity-80">Jadwal yang terkait mungkin ikut terpengaruh.</p>
                </div>
            </div>
            <form action="{{ route('admin.academic-years.bulkDestroy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' tahun ajaran secara permanen?');">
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
              <th class="py-4 px-6 font-semibold">Tahun / Semester</th>
              <th class="py-4 px-6 font-semibold text-center">Status</th>
              <th class="py-4 px-6 font-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm text-slate-700">
            @forelse($years as $y)
              <tr class="border-b border-slate-100 {{ $y->is_active ? 'bg-emerald-50/50' : 'hover:bg-slate-50' }} transition" :class="{'bg-indigo-50/30': selectedIds.includes('{{ $y->id }}')}">
                <td class="py-4 px-6 text-center">
                    <input type="checkbox" value="{{ $y->id }}" x-model="selectedIds" @change="checkIfAllSelected" class="w-4 h-4 text-indigo-600 bg-white border-slate-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
                </td>
                <td class="py-4 px-6 font-bold text-slate-800">
                  {{ $y->name }} <span class="text-slate-400 font-normal">({{ $y->semester }})</span>
                </td>
                <td class="py-4 px-6 text-center">
                  @if($y->is_active)
                    <span
                      class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Aktif</span>
                  @else
                    <span
                      class="bg-slate-100 text-slate-400 px-3 py-1 rounded-full text-xs font-bold uppercase">Non-Aktif</span>
                  @endif
                </td>
                <td class="py-4 px-6 text-center flex justify-center gap-2">
                  @if(!$y->is_active)
                    <form action="{{ route('admin.academic-years.activate', $y->id) }}" method="POST">
                      @csrf @method('PATCH')
                      <button
                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded text-xs font-bold transition">Aktifkan</button>
                    </form>
                    <form action="{{ route('admin.academic-years.destroy', $y->id) }}" method="POST"
                      onsubmit="return confirm('Hapus periode ini?')">
                      @csrf @method('DELETE')
                      <button class="text-red-500 p-1"><i class="fa-solid fa-trash-can"></i></button>
                    </form>
                  @else
                    <span class="text-emerald-500 text-xs italic">Periode Berjalan</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="py-8 text-center text-slate-500">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
        </div>
      </div>
      <div class="p-4 border-t border-slate-100">
          {{ $years->links() }}
      </div>
    </div>
  </div>
  </div>
  
  <!-- AlpineJS Logic -->
  <script>
      document.addEventListener('alpine:init', () => {
          Alpine.data('tableData', () => ({
              selectedIds: [],
              selectAll: false,
              allIds: [{{ implode(',', $years->pluck('id')->toArray()) }}],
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