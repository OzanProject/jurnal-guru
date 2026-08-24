@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Edit Pengumuman</h1>
      <p class="text-slate-500 mt-1">Perbarui informasi broadcast untuk pengguna.</p>
    </div>
    <a href="{{ route('admin.announcements.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2 px-4 rounded-lg transition border border-slate-200 flex items-center justify-center">
      <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
    </a>
  </div>

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8 max-w-3xl">
    <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-5">
        <label class="block text-sm font-bold text-slate-700 mb-2">Judul Pengumuman</label>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required 
          class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition @error('title') border-rose-500 @enderror">
        @error('title')
          <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-5">
        <label class="block text-sm font-bold text-slate-700 mb-2">Isi Pengumuman</label>
        <textarea name="content" rows="6" required 
          class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition @error('content') border-rose-500 @enderror">{{ old('content', $announcement->content) }}</textarea>
        @error('content')
          <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">Target Penerima</label>
          <select name="target_role" class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white">
            <option value="all" {{ old('target_role', $announcement->target_role) == 'all' ? 'selected' : '' }}>Semua Pengguna (Guru & Kepsek)</option>
            <option value="guru" {{ old('target_role', $announcement->target_role) == 'guru' ? 'selected' : '' }}>Khusus Guru Saja</option>
            <option value="kepsek" {{ old('target_role', $announcement->target_role) == 'kepsek' ? 'selected' : '' }}>Khusus Kepala Sekolah Saja</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-bold text-slate-700 mb-2">Status Penayangan</label>
          <div class="flex items-center mt-3">
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                <span class="ml-3 text-sm font-medium text-slate-700">Aktif (Ditayangkan)</span>
              </label>
          </div>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 flex justify-end">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-md shadow-indigo-200 transition">
          <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
@endsection
