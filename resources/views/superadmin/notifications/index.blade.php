@extends('layouts.admin')

@section('title', 'Semua Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Semua Notifikasi</h1>
            <p class="text-sm text-slate-500 font-medium">Histori lengkap peringatan dan pembaruan sistem.</p>
        </div>
        @if(Auth::user()->unreadNotifications->count() > 0)
            <form action="{{ route('admin.notifications.read-all') }}" method="POST">
                @csrf @method('PUT')
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl transition shadow-lg shadow-indigo-100 font-bold text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-check-double mr-2"></i> Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <!-- Notification List -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden divide-y divide-slate-50">
        @forelse($notifications as $notification)
            <div class="p-6 transition {{ $notification->read_at ? 'opacity-60 grayscale-[0.5]' : 'bg-indigo-50/10' }}">
                <div class="flex gap-6">
                    <div class="h-14 w-14 flex-shrink-0 rounded-2xl {{ $notification->read_at ? 'bg-slate-100' : 'bg-rose-50 shadow-sm' }} flex items-center justify-center">
                        <i class="fa-solid {{ $notification->data['icon'] ?? 'fa-bell' }} text-xl {{ $notification->read_at ? 'text-slate-400' : ($notification->data['color'] ?? 'text-rose-500') }}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4 mb-2">
                            <h3 class="text-sm font-black text-slate-800 leading-tight">
                                {{ $notification->data['message'] }}
                            </h3>
                            <span class="text-[10px] font-bold text-slate-400 whitespace-nowrap bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                                {{ $notification->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between mt-6">
                            <div class="flex items-center gap-3">
                                @if(isset($notification->data['type']) && $notification->data['type'] == 'alpha_alert')
                                    <span class="text-[10px] font-black text-rose-600 bg-rose-50 px-3 py-1 rounded-lg uppercase tracking-widest border border-rose-100">Kedisiplinan</span>
                                @else
                                    <span class="text-[10px] font-black text-slate-500 bg-slate-100 px-3 py-1 rounded-lg uppercase tracking-widest border border-slate-200">Sistem</span>
                                @endif
                                <span class="text-[10px] text-slate-400 font-medium italic">— {{ $notification->created_at->diffForHumans() }}</span>
                            </div>

                            @if(!$notification->read_at)
                                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-[10px] font-black text-indigo-600 hover:text-indigo-700 flex items-center group uppercase tracking-widest">
                                        TANDAI DIBACA <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest flex items-center">
                                    <i class="fa-solid fa-check mr-2"></i> SUDAH DIBACA
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-32 text-center">
                <div class="bg-slate-50 h-24 w-24 rounded-full flex items-center justify-center mx-auto mb-6 border border-slate-100">
                    <i class="fa-solid fa-bell-slash text-slate-200 text-4xl"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-400 mb-1">Hening Sekali...</h3>
                <p class="text-sm text-slate-400 italic">Belum ada notifikasi yang masuk ke sistem Anda.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
