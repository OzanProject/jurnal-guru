@extends('layouts.admin')

@section('content')
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Tahun Ajaran & Semester</h1>
    <p class="text-slate-500 mt-1">Kelola periode aktif untuk sistem jurnal mengajar.</p>
  </div>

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
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 text-slate-600 text-sm border-b border-slate-200">
              <th class="py-4 px-6 font-semibold">Tahun / Semester</th>
              <th class="py-4 px-6 font-semibold text-center">Status</th>
              <th class="py-4 px-6 font-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm text-slate-700">
            @foreach($years as $y)
              <tr class="border-b border-slate-100 {{ $y->is_active ? 'bg-emerald-50/50' : '' }}">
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
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection