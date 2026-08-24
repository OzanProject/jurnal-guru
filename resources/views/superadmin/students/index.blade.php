@extends('layouts.admin')

@section('title', 'Manajemen Murid')

@section('content')
<div class="container-fluid">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Murid</h1>
            <p class="text-sm text-gray-500">Administrator: Kelola data siswa per kelas dan import massal dari Excel.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button onclick="openModal('modalImport')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl transition flex items-center shadow-lg shadow-emerald-100 font-bold">
                <i class="fa-solid fa-file-excel mr-2"></i> Import Excel
            </button>
            <button onclick="openModal('modalAdd')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl transition flex items-center shadow-lg shadow-indigo-100 font-bold">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Murid
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-r-xl shadow-sm animate-pulse-once">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check mr-3"></i>
                <p class="font-bold text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-700 p-4 mb-6 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-xmark mr-3"></i>
                <p class="font-bold text-sm">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Filter & Statistik -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 h-full">
                <form action="{{ route('admin.students.index') }}" method="GET" class="space-y-4">
                    
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Tampilkan Data</label>
                    <select name="per_page" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%236b7280%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E')">
                        <option value="10" {{ $per_page == 10 ? 'selected' : '' }}>10 Baris</option>
                        <option value="20" {{ $per_page == 20 ? 'selected' : '' }}>20 Baris</option>
                        <option value="50" {{ $per_page == 50 ? 'selected' : '' }}>50 Baris</option>
                        <option value="100" {{ $per_page == 100 ? 'selected' : '' }}>100 Baris</option>
                    </select>

                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mt-4">Filter Kelas</label>
                    <select name="classroom_id" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%236b7280%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E')">
                        <option value="">Semua Kelas</option>
                        @foreach($classrooms as $class)
                            <option value="{{ $class->id }}" {{ $classroom_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>

                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mt-4">Pencarian</label>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Nama/NIS..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    
                    <button type="submit" class="w-full bg-indigo-50 text-indigo-600 font-bold py-3 rounded-xl mt-4 hover:bg-indigo-100 transition shadow-sm">
                        <i class="fa-solid fa-magnifying-glass mr-2"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('admin.students.index') }}" class="block text-center text-xs text-indigo-600 font-bold hover:underline mt-4">Reset Filter</a>
                </form>
            </div>
        </div>
        <div class="lg:col-span-3" x-data="studentTable()">
            <!-- Alert & Aksi Hapus Massal -->
            <div x-cloak x-show="selectedIds.length > 0" x-transition class="bg-rose-50 border border-rose-200 rounded-3xl p-5 mb-6 flex flex-col sm:flex-row items-center justify-between shadow-sm gap-4">
                <div class="flex items-center text-rose-700">
                    <div class="h-10 w-10 rounded-full bg-rose-200 flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fa-solid fa-trash-can text-lg text-rose-600"></i>
                    </div>
                    <div>
                        <p class="font-black text-sm"><span x-text="selectedIds.length"></span> Murid Terpilih</p>
                        <p class="text-xs font-medium opacity-80">Aksi ini tidak dapat dibatalkan. Hapus data dengan hati-hati.</p>
                    </div>
                </div>
                <form action="{{ route('admin.students.bulkDestroy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' data murid secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <template x-for="id in selectedIds" :key="id">
                        <input type="hidden" name="ids[]" :value="id">
                    </template>
                    <button type="submit" class="w-full sm:w-auto bg-rose-600 hover:bg-rose-700 text-white px-6 py-2.5 rounded-xl font-bold transition shadow-lg shadow-rose-200/50 flex items-center justify-center whitespace-nowrap">
                        <i class="fa-solid fa-triangle-exclamation mr-2"></i> Hapus Permanen
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 w-12 text-center">
                                    <input type="checkbox" x-model="selectAll" @change="toggleAll" class="w-4 h-4 text-indigo-600 bg-white border-gray-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
                                </th>
                                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Nama Murid</th>
                                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">NIS/NISN</th>
                                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">JK</th>
                                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Kelas</th>
                                <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($students as $student)
                                <tr class="hover:bg-slate-50/50 transition duration-150" :class="{'bg-indigo-50/30': selectedIds.includes('{{ $student->id }}')}">
                                    <td class="px-6 py-4 text-center">
                                        <input type="checkbox" value="{{ $student->id }}" x-model="selectedIds" @change="checkIfAllSelected" class="w-4 h-4 text-indigo-600 bg-white border-gray-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $student->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 font-medium">
                                        {{ $student->nis ?? '-' }} / {{ $student->nisn ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-black {{ $student->gender == 'L' ? 'bg-blue-50 text-blue-600' : 'bg-pink-50 text-pink-600' }}">
                                            {{ $student->gender }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-indigo-600">
                                        {{ $student->classroom->name }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button onclick="editStudent({{ json_encode($student) }})" class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Hapus data murid ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Hapus">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <img src="https://illustrations.popsy.co/blue/abstract-art-6.svg" class="h-40 mx-auto mb-4">
                                        <p class="text-gray-400 font-medium tracking-tight">Belum ada data murid terpilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($students->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-slate-50/30">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- MODAL ADD/EDIT -->
<div id="modalAdd" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 hidden backdrop-blur-sm animate-fade-in">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden animate-slide-up">
        <div class="px-8 py-6 bg-indigo-600 flex justify-between items-center text-white">
            <h3 class="font-black uppercase tracking-widest text-sm flex items-center">
                <i class="fa-solid fa-user-plus mr-3"></i> <span id="modalTitle">Tambah Murid Baru</span>
            </h3>
            <button onclick="closeModal('modalAdd')" class="text-white/70 hover:text-white transition cursor-pointer">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form id="studentForm" action="{{ route('admin.students.store') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div id="methodField"></div>
            
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">Kelas <span class="text-rose-500">*</span></label>
                <select name="classroom_id" id="classroom_id" required class="w-full px-5 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" required class="w-full px-5 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Contoh: Budi Santoso">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">NIS</label>
                    <input type="text" name="nis" id="nis" class="w-full px-5 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Opsional">
                </div>
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">NISN</label>
                    <input type="text" name="nisn" id="nisn" class="w-full px-5 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Opsional">
                </div>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex-1 flex items-center justify-center gap-3 p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-blue-500 transition group has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                        <input type="radio" name="gender" value="L" id="genderL" checked class="hidden">
                        <i class="fa-solid fa-mars text-blue-500 group-hover:scale-110 transition"></i>
                        <span class="text-xs font-black text-gray-600">Laki-Laki</span>
                    </label>
                    <label class="flex-1 flex items-center justify-center gap-3 p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-pink-500 transition group has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50">
                        <input type="radio" name="gender" value="P" id="genderP" class="hidden">
                        <i class="fa-solid fa-venus text-pink-500 group-hover:scale-110 transition"></i>
                        <span class="text-xs font-black text-gray-600">Perempuan</span>
                    </label>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition shadow-xl shadow-indigo-100 flex items-center justify-center transform active:scale-95">
                    SIMPAN DATA <i class="fa-solid fa-circle-check ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL IMPORT -->
<div id="modalImport" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 hidden backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-8 py-6 bg-emerald-600 flex justify-between items-center text-white">
            <h3 class="font-black uppercase tracking-widest text-sm flex items-center">
                <i class="fa-solid fa-file-arrow-up mr-3"></i> Upload Data Murid
            </h3>
            <button onclick="closeModal('modalImport')" class="text-white/70 hover:text-white transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">Pilih Kelas Tujuan <span class="text-rose-500">*</span></label>
                <select name="classroom_id" id="import_classroom_id" required class="w-full px-5 py-3 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-emerald-500 outline-none transition" onchange="updateTemplateLink(this.value)">
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-gray-400 uppercase mb-2 tracking-widest">File Excel (.xlsx, .xls) <span class="text-rose-500">*</span></label>
                <input type="file" name="file" required class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition">
                <p class="text-[10px] text-gray-400 mt-3 font-medium leading-relaxed italic border-l-2 border-emerald-500 pl-3">
                    Format Kolom: <b class="text-emerald-600 italic">nama, nis, nisn, jk</b> (L/P). Baris pertama harus nama kolom.
                </p>
                <div class="mt-4 bg-slate-50 p-4 rounded-xl border border-dashed border-slate-200">
                    <p class="text-[10px] text-slate-500 font-medium mb-2">Belum punya formatnya?</p>
                    <a href="{{ route('admin.students.template') }}" id="template_download_link" class="text-xs font-black text-indigo-600 hover:text-indigo-700 flex items-center group">
                        <i class="fa-solid fa-download mr-2 group-hover:translate-y-0.5 transition"></i> UNDUH TEMPLATE EXCEL
                    </a>
                </div>
            </div>
            <div class="pt-2">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-2xl transition shadow-xl shadow-emerald-100">
                    IMPORT SEKARANG <i class="fa-solid fa-flash ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateTemplateLink(classId) {
        let baseUrl = "{{ route('admin.students.template') }}";
        let link = document.getElementById('template_download_link');
        if (classId) {
            link.href = baseUrl + "/" + classId;
        } else {
            link.href = baseUrl;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi link template awal
        let select = document.getElementById('import_classroom_id');
        if (select) {
            updateTemplateLink(select.value);
        }
    });

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        if(id === 'modalAdd') {
            document.getElementById('studentForm').reset();
            document.getElementById('studentForm').action = "{{ route('admin.students.store') }}";
            document.getElementById('methodField').innerHTML = "";
            document.getElementById('modalTitle').innerText = "Tambah Murid Baru";
        }
    }
    function editStudent(student) {
        openModal('modalAdd');
        document.getElementById('modalTitle').innerText = "Edit Data Murid";
        document.getElementById('studentForm').action = "/admin/students/" + student.id;
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('classroom_id').value = student.classroom_id;
        document.getElementById('name').value = student.name;
        document.getElementById('nis').value = student.nis || '';
        document.getElementById('nisn').value = student.nisn || '';
        if(student.gender === 'L') {
            document.getElementById('genderL').checked = true;
        } else {
            document.getElementById('genderP').checked = true;
        }
    }
</script>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('studentTable', () => ({
            selectedIds: [],
            selectAll: false,
            allIds: [{{ implode(',', $students->pluck('id')->toArray()) }}],
            toggleAll() {
                if (this.selectAll) {
                    this.selectedIds = this.allIds.map(String);
                } else {
                    this.selectedIds = [];
                }
            },
            checkIfAllSelected() {
                this.selectAll = this.selectedIds.length === this.allIds.length && this.allIds.length > 0;
            }
        }));
    });
</script>

<style>
    @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slide-up { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .animate-fade-in { animation: fade-in 0.3s ease-out; }
    .animate-slide-up { animation: slide-up 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    .animate-pulse-once { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) 1; }
</style>
@endsection
