@extends('layouts.kepsek')

@section('title', 'Profil Kepala Sekolah')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Profil</h1>
        <p class="text-slate-500 mt-1">Kelola identitas diri dan akses keamanan Anda sebagai Kepala Sekolah.</p>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-xl shadow-sm">
        <div class="flex items-center">
            <i class="fa-solid fa-circle-check text-indigo-500 mr-3 text-xl"></i>
            <p class="text-indigo-800 font-medium">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-8">
        <form action="{{ route('kepsek.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="p-8">
                <div class="flex flex-col md:flex-row gap-10">
                    <!-- Photo Upload Section -->
                    <div class="w-full md:w-1/3 flex flex-col items-center">
                        <div class="relative group">
                            <div class="w-40 h-40 rounded-2xl overflow-hidden border-4 border-slate-100 shadow-inner bg-slate-50 flex items-center justify-center">
                                @if($user->photo)
                                    <img src="{{ asset($user->photo) }}" class="w-full h-full object-cover" id="previewImg">
                                @else
                                    <div class="flex flex-col items-center text-slate-300" id="placeholder">
                                        <i class="fa-solid fa-user-tie text-6xl mb-2"></i>
                                        <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Belum Ada Foto</span>
                                    </div>
                                    <img src="" class="w-full h-full object-cover hidden" id="previewImg">
                                @endif
                            </div>
                            <label for="photoInput" class="absolute -bottom-3 -right-3 bg-indigo-600 text-white w-10 h-10 rounded-xl flex items-center justify-center shadow-lg cursor-pointer hover:bg-indigo-700 transition transform group-hover:scale-110">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                        </div>
                        <input type="file" name="photo" id="photoInput" class="hidden" accept="image/*">
                        <p class="text-[10px] text-slate-400 mt-6 uppercase font-bold tracking-widest text-center">Format: JPG, PNG<br>Maksimal 2 MB</p>
                        
                        @error('photo')
                            <p class="text-red-500 text-xs mt-2 text-center">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Personal Info Section -->
                    <div class="flex-1 space-y-6">
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <i class="fa-solid fa-user-pen absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition" required>
                                </div>
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email Kedinasan</label>
                                <div class="relative">
                                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition" required>
                                </div>
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-100 pb-2">
                            <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center">
                                <i class="fa-solid fa-shield-halved mr-2 text-indigo-500"></i> Keamanan Akun
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kata Sandi Baru</label>
                                    <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition" placeholder="Kosongkan jika tidak diganti">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Konfirmasi Sandi</label>
                                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition" placeholder="Ulangi sandi baru">
                                </div>
                            </div>
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 px-8 py-5 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('kepsek.dashboard') }}" class="px-6 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 font-bold text-sm hover:bg-slate-100 transition">Batal</a>
                <button type="submit" class="px-8 py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition transform active:scale-95">Perbarui Profil</button>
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
