@extends('layouts.admin')
@section('title', 'Mata Pelajaran')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Mata Pelajaran</h1>
            <p class="text-slate-500 mt-1">Daftar semua mata pelajaran yang tersedia di sistem.</p>
        </div>
        
        <a href="{{ route('admin.subjects.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm transition duration-200 flex items-center text-sm">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Mapel
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-sm flex justify-between items-center">
            <p class="font-medium text-sm"><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</p>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <th class="py-4 px-6 font-semibold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-semibold">Nama Mata Pelajaran</th>
                        <th class="py-4 px-6 font-semibold">Tingkatan / Level</th>
                        <th class="py-4 px-6 font-semibold">Tgl Dibuat</th>
                        <th class="py-4 px-6 font-semibold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 italic">
                    @forelse($subjects as $index => $mapel)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                        <td class="py-4 px-6 text-center text-slate-400 font-medium">
                            {{ $subjects->firstItem() + $index }}
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-800 not-italic uppercase">
                            {{ $mapel->name }}
                        </td>
                        <td class="py-4 px-6 not-italic">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                <i class="fa-solid fa-tag mr-1.5 text-[10px]"></i>
                                {{ $mapel->level->name ?? 'Tanpa Level' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-slate-500 not-italic">
                            {{ $mapel->created_at->format('d/m/Y') }}
                        </td>
                        <td class="py-4 px-6 text-center whitespace-nowrap not-italic">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.subjects.edit', $mapel->id) }}" 
                                   class="text-blue-600 hover:bg-blue-50 border border-transparent hover:border-blue-200 p-2 rounded-lg transition" 
                                   title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.subjects.destroy', $mapel->id) }}" method="POST" class="inline-block" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini? Jadwal yang menggunakan mapel ini akan ikut terpengaruh.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:bg-red-50 border border-transparent hover:border-red-200 p-2 rounded-lg transition" 
                                            title="Hapus Data">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-book-open text-slate-200 text-5xl mb-3"></i>
                                <p class="text-slate-500 font-medium">Belum ada data mata pelajaran.</p>
                                <a href="{{ route('admin.subjects.create') }}" class="text-emerald-600 text-sm hover:underline mt-1">Tambah sekarang?</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subjects->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50">
            {{ $subjects->links() }}
        </div>
        @endif
    </div>
@endsection