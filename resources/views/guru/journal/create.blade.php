@extends('layouts.guru')

@section('title', 'Isi Jurnal Profesional')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center mb-8 justify-between">
        <div class="flex items-center">
            <a href="{{ route('guru.dashboard') }}" class="text-gray-500 hover:text-indigo-600 transition mr-4">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Isi Jurnal Mengajar</h1>
        </div>
        <button type="button" onclick="salinJurnalTerakhir({{ $jadwal->subject_id }})" id="btn-salin" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white border border-indigo-200 px-4 py-2 rounded-xl text-xs font-bold transition flex items-center shadow-sm">
            <i class="fa-solid fa-clone mr-2"></i> Salin Jurnal Terakhir
        </button>
    </div>

    <!-- Header Informasi Jadwal -->
    <div class="bg-indigo-600 rounded-3xl p-8 shadow-xl shadow-indigo-100 mb-8 text-white relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center">
                <div class="bg-white/20 backdrop-blur-md h-16 w-16 rounded-2xl flex items-center justify-center text-3xl mr-6 border border-white/30">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <div>
                    <p class="text-indigo-100 text-xs font-black uppercase tracking-widest mb-1">Mata Pelajaran & Kelas</p>
                    <h2 class="text-2xl font-black">{{ $jadwal->subject->name }}</h2>
                    <p class="text-indigo-100 font-medium text-sm italic">{{ $jadwal->classroom->name }} | Semester {{ $jadwal->academicYear->semester }}</p>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="px-5 py-2.5 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 text-xs font-bold flex items-center">
                    <i class="fa-regular fa-calendar-check mr-2"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>
                <div class="px-5 py-2.5 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 text-xs font-bold flex items-center">
                    <i class="fa-regular fa-clock mr-2"></i> {{ \Carbon\Carbon::parse($jadwal->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->end_time)->format('H:i') }}
                </div>
            </div>
        </div>
        <!-- Decorative Shapes -->
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-10 -top-10 w-32 h-32 bg-indigo-400 rounded-full blur-2xl opacity-50"></div>
    </div>

    <form action="{{ route('guru.journal.store', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Field Tersembunyi untuk Koordinat GPS -->
        <input type="hidden" name="location" id="location_coords">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Kiri: Detail Materi -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-sm font-black text-indigo-600 uppercase tracking-widest mb-8 flex items-center">
                        <i class="fa-solid fa-book-open-reader mr-2"></i> Materi Pelaksanaan
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Materi Pokok / CP <span class="text-rose-500">*</span></label>
                            <textarea name="main_material" required rows="2" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition resize-none shadow-sm" placeholder="Contoh: Menjelaskan sistem persamaan linear dua variabel...">{{ old('main_material') }}</textarea>
                            @error('main_material') <p class="text-rose-500 text-[10px] mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Tujuan Pembelajaran</label>
                            <textarea name="learning_objectives" rows="2" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition resize-none shadow-sm" placeholder="Siswa dapat menyelesaikan SPLDV dengan metode substitusi...">{{ old('learning_objectives') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Metode Pembelajaran</label>
                            <input type="text" name="teaching_methods" value="{{ old('teaching_methods') }}" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition shadow-sm" placeholder="Contoh: Diskusi, Tanya Jawab, Ceramah">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Model Pembelajaran</label>
                            <input type="text" name="teaching_models" value="{{ old('teaching_models') }}" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition shadow-sm" placeholder="Contoh: Problem Based Learning (PBL)">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Pendekatan Deep Learning</label>
                            <input type="text" name="deep_learning_approach" value="{{ old('deep_learning_approach') }}" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition shadow-sm" placeholder="Contoh: Mindful, Meaningful, Joyful Learning">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Tema</label>
                            <input type="text" name="theme" value="{{ old('theme') }}" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition shadow-sm" placeholder="Opsional">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Pertemuan Ke-</label>
                            <input type="number" name="meeting_number" value="{{ old('meeting_number', 1) }}" min="1" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition shadow-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Kegiatan Pembelajaran</label>
                            <textarea name="learning_activity" rows="3" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition resize-none shadow-sm" placeholder="Ceritakan singkat proses KBM...">{{ old('learning_activity') }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Refleksi Pembelajaran</label>
                            <textarea name="learning_reflection" rows="2" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition resize-none shadow-sm" placeholder="Apa yang berjalan baik? Apa yang perlu diperbaiki?">{{ old('learning_reflection') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SEKSI: Dokumentasi Foto (Wajib) -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-sm font-black text-indigo-600 uppercase tracking-widest mb-8 flex items-center">
                        <i class="fa-solid fa-camera mr-2 text-rose-500"></i> Bukti Otentik <span class="text-[10px] ml-2 text-rose-500 normal-case">(Wajib Upload Foto)</span>
                    </h3>
                    
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        <div class="w-full md:w-1/2">
                            <label class="group relative flex flex-col items-center justify-center w-full h-56 border-2 border-dashed border-gray-200 rounded-3xl cursor-pointer bg-slate-50 hover:bg-indigo-50 hover:border-indigo-300 transition-all overflow-hidden" id="dropzone">
                                <div class="flex flex-col items-center justify-center p-6 text-center" id="upload-placeholder">
                                    <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-indigo-500"></i>
                                    </div>
                                    <p class="text-[11px] font-black text-gray-500 uppercase tracking-tight">Klik untuk ambil foto</p>
                                    <p class="text-[9px] text-gray-400 mt-2 italic px-4">Pastikan gambar jelas & memperlihatkan suasana kelas.</p>
                                </div>
                                <img id="photo-preview" class="absolute inset-0 w-full h-full object-cover hidden">
                                <input type="file" name="photo" id="photo-input" class="hidden" accept="image/*" required onchange="previewImage(this)">
                            </label>
                            @error('photo') <p class="text-rose-500 text-[10px] mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="w-full md:w-1/2 space-y-4">
                            <div class="bg-slate-50 border border-slate-100 p-5 rounded-2xl">
                                <h4 class="text-[10px] font-black text-gray-500 uppercase mb-2 tracking-widest">Status Lokasi (Geo-Tag)</h4>
                                <div id="location-badge" class="flex items-center text-xs font-bold text-amber-600">
                                    <i class="fa-solid fa-location-dot mr-2 animate-pulse"></i> <span>Sedang mengambil koordinat...</span>
                                </div>
                            </div>
                            <div class="p-4 bg-blue-50/50 rounded-2xl border border-blue-100/50">
                                <p class="text-[10px] text-blue-800 leading-relaxed font-medium">
                                    <i class="fa-solid fa-circle-info mr-1"></i> Sistem akan secara otomatis mendeteksi koordinat Anda sebagai bukti kehadiran fisik di sekolah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Presensi & Simpan -->
            <div class="space-y-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-sm font-black text-indigo-600 uppercase tracking-widest mb-6 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fa-solid fa-users-check mr-2"></i> Presensi Murid
                        </div>
                        <span class="text-[10px] bg-slate-100 px-2 py-1 rounded-lg text-gray-500">{{ $students->count() }} Siswa</span>
                    </h3>
                    
                    <div class="max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        <table class="w-full text-left">
                            <thead class="sticky top-0 bg-white z-10">
                                <tr class="border-b border-gray-100">
                                    <th class="pb-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                                    <th class="pb-3 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($students as $student)
                                    <tr class="group hover:bg-slate-50 transition">
                                        <td class="py-4">
                                            <div class="text-xs font-bold text-gray-700 leading-tight">{{ $student->name }}</div>
                                            <div class="text-[9px] text-gray-400">{{ $student->nisn ?? $student->nis ?? 'No NIS' }}</div>
                                        </td>
                                        <td class="py-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <!-- HADIR -->
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="attendances[{{ $student->id }}]" value="H" checked class="hidden peer">
                                                    <div class="w-7 h-7 flex items-center justify-center rounded-lg text-[10px] font-black border-2 border-transparent bg-slate-100 text-gray-400 peer-checked:bg-emerald-500 peer-checked:text-white transition-all" title="Hadir">H</div>
                                                </label>
                                                <!-- SAKIT -->
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="attendances[{{ $student->id }}]" value="S" class="hidden peer">
                                                    <div class="w-7 h-7 flex items-center justify-center rounded-lg text-[10px] font-black border-2 border-transparent bg-slate-100 text-gray-400 peer-checked:bg-amber-500 peer-checked:text-white transition-all" title="Sakit">S</div>
                                                </label>
                                                <!-- IZIN -->
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="attendances[{{ $student->id }}]" value="I" class="hidden peer">
                                                    <div class="w-7 h-7 flex items-center justify-center rounded-lg text-[10px] font-black border-2 border-transparent bg-slate-100 text-gray-400 peer-checked:bg-blue-500 peer-checked:text-white transition-all" title="Izin">I</div>
                                                </label>
                                                <!-- ALPHA -->
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="attendances[{{ $student->id }}]" value="A" class="hidden peer">
                                                    <div class="w-7 h-7 flex items-center justify-center rounded-lg text-[10px] font-black border-2 border-transparent bg-slate-100 text-gray-400 peer-checked:bg-rose-500 peer-checked:text-white transition-all" title="Alpha">A</div>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 pt-6 border-t border-dashed border-gray-100">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-6 rounded-3xl transition shadow-2xl shadow-indigo-100 flex items-center justify-center group transform hover:-translate-y-1 active:scale-95">
                            SIMPAN JURNAL <i class="fa-solid fa-paper-plane ml-3 group-hover:translate-x-1 group-hover:-translate-y-1 transition duration-300"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Catatan / Kendala</label>
                    <textarea name="notes" rows="3" class="w-full px-5 py-4 rounded-2xl border border-gray-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition text-xs" placeholder="Misal: Proyektor bermasalah...">{{ old('notes') }}</textarea>
                    
                    <p class="text-[9px] text-gray-400 mt-6 text-center italic font-medium leading-relaxed">
                        Data kehadiran individu akan terekam otomatis dalam database rekap kesiswaan.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>

<script>
    // Preview Gambar Modern
    function previewImage(input) {
        const preview = document.getElementById('photo-preview');
        const placeholder = document.getElementById('upload-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                
                // Animasi masuk
                preview.style.opacity = 0;
                setTimeout(() => {
                    preview.style.transition = 'opacity 0.5s ease-in-out';
                    preview.style.opacity = 1;
                }, 50);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Geolocation API (Geo-Tagging)
    document.addEventListener('DOMContentLoaded', function() {
        const locationInput = document.getElementById('location_coords');
        const locationBadge = document.getElementById('location-badge');
        const locationText = locationBadge.querySelector('span');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const long = position.coords.longitude;
                    locationInput.value = `${lat},${long}`;
                    
                    locationBadge.classList.remove('text-amber-600');
                    locationBadge.classList.add('text-emerald-600');
                    locationText.innerText = `Lokasi Terkunci (${lat.toFixed(5)}, ${long.toFixed(5)})`;
                    locationBadge.querySelector('i').classList.remove('animate-pulse');
                    locationBadge.querySelector('i').classList.replace('fa-location-dot', 'fa-circle-check');
                },
                function(error) {
                    console.error('GPS Error:', error);
                    locationText.innerText = `GPS Tidak Tersedia (Izin Dibatalkan)`;
                    locationBadge.classList.replace('text-amber-600', 'text-rose-600');
                    locationBadge.querySelector('i').classList.replace('fa-location-dot', 'fa-circle-xmark');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        } else {
            locationText.innerText = `Browser tidak mendukung GPS`;
            locationBadge.classList.replace('text-amber-600', 'text-rose-600');
        }
    });

    // Auto-Fill Salin Jurnal Terakhir
    function salinJurnalTerakhir(subjectId) {
        const btn = document.getElementById('btn-salin');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Menyalin...';
        btn.disabled = true;

        fetch(`/guru/journal/last-data/${subjectId}`)
            .then(response => response.json())
            .then(res => {
                if(res.success) {
                    const data = res.data;
                    document.querySelector('textarea[name="main_material"]').value = data.main_material || '';
                    document.querySelector('textarea[name="learning_objectives"]').value = data.learning_objectives || '';
                    document.querySelector('input[name="teaching_methods"]').value = data.teaching_methods || '';
                    document.querySelector('input[name="teaching_models"]').value = data.teaching_models || '';
                    document.querySelector('input[name="deep_learning_approach"]').value = data.deep_learning_approach || '';
                    document.querySelector('input[name="theme"]').value = data.theme || '';
                    document.querySelector('input[name="meeting_number"]').value = (data.meeting_number ? parseInt(data.meeting_number) + 1 : 1);
                    document.querySelector('textarea[name="learning_activity"]').value = data.learning_activity || '';
                    document.querySelector('textarea[name="learning_reflection"]').value = data.learning_reflection || '';
                    document.querySelector('textarea[name="notes"]').value = data.notes || '';
                    
                    alert('Data jurnal sebelumnya berhasil disalin! Silakan sesuaikan yang diperlukan.');
                } else {
                    alert(res.message || 'Belum ada data jurnal sebelumnya untuk mata pelajaran ini.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan saat mengambil data.');
            })
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
    }
</script>
@endsection