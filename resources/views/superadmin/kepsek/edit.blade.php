@extends('layouts.admin')

@section('title', 'Edit Kepsek')

@section('content')
  <div class="mb-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Edit Kepala Sekolah</h1>
      <p class="text-slate-500 mt-1">Perbarui data profil pimpinan sekolah.</p>
    </div>
    <a href="{{ route('admin.kepsek-manage.index') }}" class="text-slate-500 hover:text-slate-700 transition flex items-center font-medium">
        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
    </a>
  </div>

  <div class="max-w-3xl bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <form action="{{ route('admin.kepsek-manage.update', $kepsek->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
      @csrf
      @method('PUT')
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-6">
          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 font-mono uppercase tracking-tighter">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $kepsek->name) }}" required
              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 font-mono uppercase tracking-tighter">Email (Username)</label>
            <input type="email" name="email" value="{{ old('email', $kepsek->email) }}" required
              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 font-mono uppercase tracking-tighter">Kata Sandi Baru</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti"
              class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        <div>
          <label class="block text-sm font-bold text-slate-700 mb-3 font-mono uppercase tracking-tighter">Foto Profil</label>
          <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center bg-slate-50">
            @if($kepsek->photo)
                <img id="photoPreview" src="{{ asset($kepsek->photo) }}" class="w-24 h-24 rounded-xl mx-auto mb-4 object-cover shadow-sm border border-white">
            @else
                <div id="photoPlaceholder" class="w-24 h-24 bg-slate-200 rounded-xl mx-auto mb-4 flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-user-tie text-4xl"></i>
                </div>
                <img id="photoPreview" class="w-24 h-24 rounded-xl mx-auto mb-4 object-cover hidden shadow-sm border border-white">
            @endif
            
            <input type="file" name="photo" id="photoInput" class="text-[10px] w-full file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
            @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>
        </div>
      </div>

      <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-100 active:scale-95">
            Perbarui Akun Kepsek
        </button>
      </div>
    </form>
  </div>

  <script>
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const placeholder = document.getElementById('photoPlaceholder');
                const preview = document.getElementById('photoPreview');
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
  </script>
@endsection
