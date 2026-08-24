@extends('layouts.admin')

@section('title', 'Tambah Data Guru')

@section('content')
    <div class="mb-6 flex items-center">
        <a href="{{ route('admin.users.index') }}" class="text-slate-500 hover:text-emerald-600 transition mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Guru Baru</h1>
            <p class="text-slate-500 mt-1">Masukkan data lengkap guru untuk pembuatan akun.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-2xl">
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 md:p-8">
            @csrf
            
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap (beserta gelar) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-user text-slate-400"></i>
                    </div>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('name') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition" 
                        placeholder="Contoh: Siti Aminah, S.Pd">
                </div>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Alamat Email (Digunakan untuk Login) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-envelope text-slate-400"></i>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('email') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition" 
                        placeholder="siti@sekolah.com">
                </div>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-8">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-lock text-slate-400"></i>
                    </div>
                    <input type="password" id="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('password') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition" 
                        placeholder="Minimal 8 karakter">
                </div>
                <p class="text-xs text-slate-400 mt-1">Pastikan guru mengingat password ini untuk masuk ke aplikasi.</p>
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <a href="{{ route('admin.users.index') }}" class="text-slate-600 bg-slate-100 hover:bg-slate-200 font-medium py-2.5 px-5 rounded-lg transition mr-3">Batal</a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition">
                    Simpan Data Guru
                </button>
            </div>
        </form>
    </div>
@endsection