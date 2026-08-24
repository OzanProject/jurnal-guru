@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Profil Administrator</h1>
            <p class="text-slate-500 mt-1">Kelola informasi identitas dan otentikasi akun utama Anda.</p>
        </div>
        <div class="h-12 w-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-200">
            <i class="fa-solid fa-user-shield text-xl"></i>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-2xl shadow-sm animate-pulse">
        <div class="flex items-center">
            <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
            <p class="text-emerald-800 font-bold text-sm">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-12">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="p-10">
                <div class="flex flex-col lg:flex-row gap-12">
                    <!-- Photo Section -->
                    <div class="w-full lg:w-1/3 flex flex-col items-center">
                        <div class="relative group">
                            <div class="w-48 h-48 rounded-3xl overflow-hidden border-8 border-slate-50 shadow-inner bg-slate-100 flex items-center justify-center relative">
                                @if($user->photo)
                                    <img src="{{ asset($user->photo) }}" class="w-full h-full object-cover" id="previewImg">
                                @else
                                    <div class="flex flex-col items-center text-slate-300" id="placeholder">
                                        <i class="fa-solid fa-camera-retro text-6xl mb-3 opacity-20"></i>
                                        <span class="text-[10px] uppercase font-black tracking-[3px] text-slate-400">Upload Photo</span>
                                    </div>
                                    <img src="" class="w-full h-full object-cover hidden" id="previewImg">
                                @endif
                                
                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center backdrop-blur-[2px]">
                                    <i class="fa-solid fa-cloud-arrow-up text-white text-3xl"></i>
                                </div>
                            </div>
                            <label for="photoInput" class="absolute -bottom-4 -right-4 bg-emerald-500 text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-xl cursor-pointer hover:bg-emerald-600 transition-all transform hover:rotate-12 active:scale-90">
                                <i class="fa-solid fa-plus text-xl"></i>
                            </label>
                        </div>
                        <input type="file" name="photo" id="photoInput" class="hidden" accept="image/*">
                        <div class="mt-10 p-4 rounded-2xl bg-slate-50 border border-slate-100 w-full">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 text-center">Spesifikasi Gambar</h4>
                            <ul class="space-y-2">
                                <li class="flex items-center text-[10px] text-slate-500 font-medium">
                                    <i class="fa-solid fa-check text-emerald-500 mr-2"></i> Rasio 1:1 dianjurkan
                                </li>
                                <li class="flex items-center text-[10px] text-slate-500 font-medium">
                                    <i class="fa-solid fa-check text-emerald-500 mr-2"></i> Format: JPG, PNG, JPEG
                                </li>
                            </ul>
                        </div>
                        
                        @error('photo')
                            <p class="text-red-500 text-xs mt-3 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Details Section -->
                    <div class="flex-1 space-y-8">
                        <div class="grid grid-cols-1 gap-8">
                            <div class="group">
                                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[2px] mb-3 group-focus-within:text-emerald-500 transition">Nama Lengkap Administrator</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition">
                                        <i class="fa-solid fa-signature"></i>
                                    </div>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full pl-14 pr-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-emerald-500 focus:bg-white outline-none transition font-bold text-slate-700" required placeholder="Masukkan nama lengkap...">
                                </div>
                                @error('name') <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 tracking-wide">{{ $message }}</p> @enderror
                            </div>

                            <div class="group">
                                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[2px] mb-3 group-focus-within:text-emerald-500 transition">Alamat Email Sistem</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition">
                                        <i class="fa-solid fa-at"></i>
                                    </div>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full pl-14 pr-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-emerald-500 focus:bg-white outline-none transition font-bold text-slate-700" required placeholder="nama@sekolah.com">
                                </div>
                                @error('email') <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 tracking-wide">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-8 border-t-2 border-dashed border-slate-100">
                            <div class="flex items-center mb-6">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mr-3">
                                    <i class="fa-solid fa-key text-xs"></i>
                                </div>
                                <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest">Update Autentikasi</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="group">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-emerald-500 transition">Sandi Baru</label>
                                    <input type="password" name="password" class="w-full px-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-emerald-500 focus:bg-white outline-none transition font-bold" placeholder="••••••••">
                                </div>
                                <div class="group">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 group-focus-within:text-emerald-500 transition">Ulangi Sandi</label>
                                    <input type="password" name="password_confirmation" class="w-full px-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-emerald-500 focus:bg-white outline-none transition font-bold" placeholder="••••••••">
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-4 leading-relaxed font-medium"><i class="fa-solid fa-circle-info mr-1 opacity-50"></i> Biarkan kosong jika Anda tidak berencana mengubah kata sandi akses sistem saat ini.</p>
                            @error('password') <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 tracking-wide">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50/50 px-10 py-6 flex justify-between items-center border-t-2 border-slate-100">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[2px]">Role: Administrator</span>
                <div class="flex gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 rounded-2xl border-2 border-slate-200 bg-white text-slate-600 font-black text-[11px] uppercase tracking-widest hover:bg-slate-50 transition active:scale-95">Batal</a>
                    <button type="submit" class="px-10 py-3 rounded-2xl bg-emerald-600 text-white font-black text-[11px] uppercase tracking-widest shadow-xl shadow-emerald-200 hover:bg-emerald-700 transition transform hover:-translate-y-1 active:scale-95">Commit Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const previewImg = document.getElementById('previewImg');
                const placeholder = document.getElementById('placeholder');
                
                previewImg.src = event.target.result;
                previewImg.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
