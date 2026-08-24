@extends('layouts.admin')

@section('title', 'Edit Data Guru')

@section('content')
    <div class="mb-6 flex items-center">
        <a href="{{ route('admin.users.index') }}" class="text-slate-500 hover:text-emerald-600 transition mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Data Guru</h1>
            <p class="text-slate-500 mt-1">Lakukan perubahan data pada akun guru ini.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden max-w-2xl">
        <form action="{{ route('admin.users.update', $guru->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-user text-slate-400"></i>
                    </div>
                    <input type="text" id="name" name="name" value="{{ old('name', $guru->name) }}" required
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('name') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-envelope text-slate-400"></i>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email', $guru->email) }}" required
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('email') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition">
                </div>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-8">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password Baru (Opsional)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-lock text-slate-400"></i>
                    </div>
                    <input type="password" id="password" name="password"
                        class="w-full pl-10 pr-4 py-3 rounded-lg border @error('password') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 outline-none transition" 
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <a href="{{ route('admin.users.index') }}" class="text-slate-600 bg-slate-100 hover:bg-slate-200 font-medium py-2.5 px-5 rounded-lg transition mr-3">Batal</a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection