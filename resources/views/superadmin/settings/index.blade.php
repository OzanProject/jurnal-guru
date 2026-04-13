@extends('layouts.admin')
@section('title', 'Pengaturan')

@section('content')
  <div class="mb-6 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Sistem</h1>
        <p class="text-slate-500 mt-1">Kelola identitas aplikasi dan data kop surat sekolah.</p>
    </div>
  </div>

  @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl shadow-sm animate-fade-in-down">
        <div class="flex items-center">
            <i class="fa-solid fa-circle-check mr-3"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
  @endif

  <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      
      <!-- Kolom Kiri: Branding & Umum -->
      <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="font-bold text-slate-800 flex items-center">
                    <i class="fa-solid fa-palette mr-2 text-indigo-500"></i> Branding Utama
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Website</label>
                    <input type="text" name="site_name" value="{{ $appSettings['site_name'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all"
                        placeholder="Contoh: E-Jurnal Guru">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Logo Website</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-4 text-center bg-slate-50 hover:bg-slate-100 transition-colors group cursor-pointer relative">
                        @if(isset($appSettings['logo']) && $appSettings['logo'])
                            <img src="{{ asset($appSettings['logo']) }}" class="h-20 mx-auto object-contain mb-2 drop-shadow-sm">
                        @else
                            <div class="h-20 flex items-center justify-center">
                                <i class="fa-solid fa-image text-slate-300 text-4xl"></i>
                            </div>
                        @endif
                        <p class="text-[10px] text-slate-400 font-medium">Klik untuk ganti logo</p>
                        <input type="file" name="logo" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Teks Footer</label>
                    <input type="text" name="footer_text" value="{{ $appSettings['footer_text'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                </div>
            </div>
        </div>

        <!-- SMTP Configuration -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="font-bold text-slate-800 flex items-center">
                    <i class="fa-solid fa-envelope-open-text mr-2 text-rose-500"></i> Konfigurasi SMTP (Email)
                </h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Mail Host</label>
                        <input type="text" name="mail_host" value="{{ $appSettings['mail_host'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all"
                            placeholder="smtp.gmail.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Port</label>
                        <input type="text" name="mail_port" value="{{ $appSettings['mail_port'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all"
                            placeholder="587">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Encryption</label>
                        <select name="mail_encryption" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all">
                            <option value="tls" {{ ($appSettings['mail_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ ($appSettings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="none" {{ ($appSettings['mail_encryption'] ?? '') == 'none' ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Username</label>
                    <input type="text" name="mail_username" value="{{ $appSettings['mail_username'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Password</label>
                    <input type="password" name="mail_password" value="{{ $appSettings['mail_password'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all">
                </div>

                <div class="pt-4 border-t border-slate-50">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Default Sender (From)</label>
                    <input type="email" name="mail_from_address" value="{{ $appSettings['mail_from_address'] ?? '' }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all"
                        placeholder="noreply@sekolah.sch.id">
                    <input type="text" name="mail_from_name" value="{{ $appSettings['mail_from_name'] ?? '' }}"
                        class="w-full px-4 py-2.5 mt-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition-all"
                        placeholder="E-Jurnal Monitoring">
                </div>
            </div>
        </div>

        <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200 relative overflow-hidden group">
            <div class="relative z-10">
                <h3 class="font-bold mb-2 flex items-center">
                    <i class="fa-solid fa-lightbulb mr-2"></i> Info SMTP
                </h3>
                <p class="text-indigo-100 text-sm leading-relaxed">
                    Pengaturan di atas digunakan untuk mengirim kode OTP dan notifikasi registrasi. Jika menggunakan Gmail, pastikan "App Password" sudah aktif.
                </p>
            </div>
            <i class="fa-solid fa-envelope absolute -bottom-4 -right-4 text-7xl text-indigo-500/30 group-hover:scale-110 transition-transform duration-500"></i>
        </div>
      </div>

      <!-- Kolom Kanan: Identitas Sekolah (Kop Surat) -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="font-bold text-slate-800 flex items-center">
                    <i class="fa-solid fa-school mr-2 text-emerald-500"></i> Identitas Sekolah (Kop Surat)
                </h2>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Instansi Induk (Baris 1 Kop Surat)</label>
                        <input type="text" name="parent_institution" value="{{ $appSettings['parent_institution'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all"
                            placeholder="Contoh: PEMERINTAH PROVINSI JAWA BARAT / DINAS PENDIDIKAN">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Alamat Lengkap Sekolah</label>
                        <textarea name="school_address" rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all"
                            placeholder="Jl. Pendidikan No. 123, Kota... ">{{ $appSettings['school_address'] ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nomor Telepon</label>
                        <input type="text" name="school_phone" value="{{ $appSettings['school_phone'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all"
                            placeholder="(021) 1234xxx">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email Sekolah</label>
                        <input type="email" name="school_email" value="{{ $appSettings['school_email'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all"
                            placeholder="admin@sekolah.sch.id">
                    </div>

                    <div class="md:col-span-2 pt-4 border-t border-slate-100 mt-2">
                        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center">
                            <i class="fa-solid fa-user-tie mr-2 text-amber-500"></i> Pejabat Penandatangan (Kepala Sekolah)
                        </h3>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Kepala Sekolah</label>
                        <input type="text" name="headmaster_name" value="{{ $appSettings['headmaster_name'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">NIP / NIY</label>
                        <input type="text" name="headmaster_nip" value="{{ $appSettings['headmaster_nip'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition-all">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Scan Tanda Tangan (PNG Transparan)</label>
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                @if(isset($appSettings['headmaster_signature']) && $appSettings['headmaster_signature'])
                                    <img src="{{ asset($appSettings['headmaster_signature']) }}" class="h-20 w-32 object-contain rounded-lg border bg-slate-50 p-2 shadow-sm">
                                @else
                                    <div class="h-20 w-32 flex items-center justify-center rounded-lg border border-dashed border-slate-200 bg-slate-50">
                                        <i class="fa-solid fa-signature text-slate-300 text-3xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="headmaster_signature"
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition-all">
                                <p class="mt-2 text-xs text-slate-400">Gunakan format PNG tanpa background untuk hasil terbaik di PDF.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all flex items-center">
                        <i class="fa-solid fa-check-double mr-2"></i> Simpan Semua Pengaturan
                    </button>
                </div>
            </div>
        </div>
      </div>

    </div>
  </form>
@endsection