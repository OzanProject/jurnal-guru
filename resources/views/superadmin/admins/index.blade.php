@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('content')
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Manajemen Administrator</h1>
    <p class="text-slate-500 mt-1">Kelola pengguna yang memiliki hak akses penuh ke sistem.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Admin Baru</h2>
        <form action="{{ route('admin.admins.store') }}" method="POST">
          @csrf
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
              <input type="text" name="name" required
                class="w-full px-4 py-2 rounded-lg border border-slate-300 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
              <input type="email" name="email" required
                class="w-full px-4 py-2 rounded-lg border border-slate-300 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
              <input type="password" name="password" required
                class="w-full px-4 py-2 rounded-lg border border-slate-300 outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <button type="submit"
              class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 rounded-lg transition shadow-lg">
              Daftarkan Admin
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="lg:col-span-2">
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 text-slate-600 text-sm border-b">
              <th class="py-4 px-6 font-semibold">Nama / Email</th>
              <th class="py-4 px-6 font-semibold text-center">Status</th>
              <th class="py-4 px-6 font-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="text-sm">
            @foreach($admins as $admin)
              <tr class="border-b hover:bg-slate-50 transition">
                <td class="py-4 px-6">
                  <p class="font-bold text-slate-800">{{ $admin->name }}</p>
                  <p class="text-xs text-slate-500">{{ $admin->email }}</p>
                </td>
                <td class="py-4 px-6 text-center">
                  @if($admin->id === auth()->id())
                    <span
                      class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Anda</span>
                  @else
                    <span
                      class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Admin</span>
                  @endif
                </td>
                <td class="py-4 px-6 text-center">
                  @if($admin->id !== auth()->id())
                    <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST"
                      onsubmit="return confirm('Hapus akses admin ini?')">
                      @csrf @method('DELETE')
                      <button class="text-red-500 hover:bg-red-50 p-2 rounded-md transition">
                        <i class="fa-solid fa-trash-can"></i>
                      </button>
                    </form>
                  @else
                    <span class="text-slate-300"><i class="fa-solid fa-lock"></i></span>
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