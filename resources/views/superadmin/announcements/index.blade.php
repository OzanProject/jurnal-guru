@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Manajemen Pengumuman</h1>
      <p class="text-slate-500 mt-1">Kelola broadcast informasi untuk Guru dan Kepala Sekolah.</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center">
      <i class="fa-solid fa-plus mr-2"></i> Buat Pengumuman Baru
    </a>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 mb-6 rounded-xl shadow-sm flex items-center">
      <i class="fa-solid fa-circle-check text-emerald-500 text-xl mr-3"></i>
      <span class="font-medium">{{ session('success') }}</span>
    </div>
  @endif

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-max">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
            <th class="py-4 px-6 font-semibold">Judul Pengumuman</th>
            <th class="py-4 px-6 font-semibold text-center">Target</th>
            <th class="py-4 px-6 font-semibold text-center">Status</th>
            <th class="py-4 px-6 font-semibold text-center">Tgl Dibuat</th>
            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($announcements as $item)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6">
                <div class="font-bold text-slate-800 mb-1">{{ $item->title }}</div>
                <div class="text-xs text-slate-500 line-clamp-2 max-w-md">{{ $item->content }}</div>
              </td>
              <td class="py-4 px-6 text-center">
                @if($item->target_role == 'all')
                  <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Semua User</span>
                @elseif($item->target_role == 'guru')
                  <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Khusus Guru</span>
                @else
                  <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Khusus Kepsek</span>
                @endif
              </td>
              <td class="py-4 px-6 text-center">
                @if($item->is_active)
                  <span class="text-emerald-500 font-bold"><i class="fa-solid fa-broadcast-tower mr-1"></i> Aktif</span>
                @else
                  <span class="text-slate-400 font-bold"><i class="fa-solid fa-power-off mr-1"></i> Nonaktif</span>
                @endif
              </td>
              <td class="py-4 px-6 text-center whitespace-nowrap text-xs">
                {{ $item->created_at->format('d M Y') }}<br>
                <span class="text-slate-400">{{ $item->author->name ?? 'Admin' }}</span>
              </td>
              <td class="py-4 px-6 text-center">
                <div class="flex justify-center items-center gap-2">
                  <a href="{{ route('admin.announcements.edit', $item->id) }}" class="text-indigo-600 hover:bg-indigo-50 p-2 rounded-lg transition" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:bg-rose-50 p-2 rounded-lg transition" title="Hapus">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center text-slate-500">
                <i class="fa-solid fa-bullhorn text-4xl text-slate-200 mb-3 block"></i>
                Belum ada pengumuman yang dibuat.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($announcements->hasPages())
    <div class="p-4 border-t border-slate-100">
      {{ $announcements->links() }}
    </div>
    @endif
  </div>
@endsection
