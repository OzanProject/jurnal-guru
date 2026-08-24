@extends('layouts.admin')

@section('title', 'Log Aktivitas Sistem')

@section('content')
  <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
    <div>
      <h1 class="text-2xl font-bold text-slate-800">Log Aktivitas Sistem</h1>
      <p class="text-slate-500 mt-1">Pantau semua riwayat tindakan penting (Audit Trail) di aplikasi.</p>
    </div>
  </div>

  <!-- Filter Form -->
  <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">
    <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama user atau deskripsi..." 
                class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition text-sm">
        </div>
        <div class="md:w-64">
            <select name="action" class="w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-white text-sm">
                <option value="">Semua Jenis Aksi</option>
                <option value="LOGIN" {{ request('action') == 'LOGIN' ? 'selected' : '' }}>Login Sistem</option>
                <option value="CREATE" {{ request('action') == 'CREATE' ? 'selected' : '' }}>Penambahan Data (CREATE)</option>
                <option value="UPDATE" {{ request('action') == 'UPDATE' ? 'selected' : '' }}>Perubahan Data (UPDATE)</option>
                <option value="DELETE" {{ request('action') == 'DELETE' ? 'selected' : '' }}>Penghapusan Data (DELETE)</option>
                <option value="VERIFY" {{ request('action') == 'VERIFY' ? 'selected' : '' }}>Verifikasi (VERIFY)</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg transition text-sm">
                Filter
            </button>
            <a href="{{ route('admin.activity-logs.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 px-4 rounded-lg transition text-sm">
                Reset
            </a>
        </div>
    </form>
  </div>

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-max">
        <thead>
          <tr class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
            <th class="py-4 px-6 font-semibold w-48">Waktu & IP</th>
            <th class="py-4 px-6 font-semibold w-48">Aktor (User)</th>
            <th class="py-4 px-6 font-semibold">Modul / Aksi</th>
            <th class="py-4 px-6 font-semibold">Deskripsi Aktivitas</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-700">
          @forelse($logs as $log)
            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
              <td class="py-4 px-6 whitespace-nowrap">
                <div class="font-bold text-slate-800">{{ $log->created_at->format('d M Y') }}</div>
                <div class="text-xs text-slate-500 mt-1"><i class="fa-regular fa-clock mr-1"></i> {{ $log->created_at->format('H:i:s') }}</div>
                <div class="text-[10px] text-slate-400 mt-1 font-mono bg-slate-100 px-1.5 py-0.5 rounded inline-block">{{ $log->ip_address ?? 'Unknown IP' }}</div>
              </td>
              <td class="py-4 px-6">
                @if($log->user)
                  <div class="font-bold text-slate-800">{{ $log->user->name }}</div>
                  <div class="text-xs text-slate-500 uppercase tracking-wider mt-0.5">{{ $log->user->role->value }}</div>
                @else
                  <span class="text-slate-400 italic">Sistem / Guest</span>
                @endif
              </td>
              <td class="py-4 px-6">
                @php
                    $actionType = explode('_', $log->action)[0];
                    $badgeColor = 'bg-slate-100 text-slate-600';
                    if($actionType == 'CREATE' || $actionType == 'LOGIN') $badgeColor = 'bg-emerald-100 text-emerald-700';
                    if($actionType == 'UPDATE' || $actionType == 'VERIFY') $badgeColor = 'bg-blue-100 text-blue-700';
                    if($actionType == 'DELETE') $badgeColor = 'bg-rose-100 text-rose-700';
                @endphp
                <span class="{{ $badgeColor }} px-2 py-1 rounded text-[10px] font-black uppercase tracking-widest border border-black/5">
                    {{ $log->action }}
                </span>
              </td>
              <td class="py-4 px-6 text-slate-600">
                {{ $log->description }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="py-12 text-center text-slate-500">
                <i class="fa-solid fa-clock-rotate-left text-4xl text-slate-200 mb-3 block"></i>
                Belum ada log aktivitas yang tercatat.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($logs->hasPages())
    <div class="p-4 border-t border-slate-100">
      {{ $logs->links() }}
    </div>
    @endif
  </div>
@endsection
