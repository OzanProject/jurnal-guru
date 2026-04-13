<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Dapatkan hari ini dalam bahasa Indonesia
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->translatedFormat('l, d F Y');

        // 2. Ambil jadwal mengajar guru yang login untuk HARI INI saja
        // Kita juga melakukan Eager Loading relasi journals khusus untuk HARI INI
        $jadwalHariIni = Schedule::with(['classroom', 'subject', 'journals' => function($query) {
                $query->whereDate('date', Carbon::today());
            }])
            ->where('user_id', Auth::id())
            ->where('day', Carbon::now()->translatedFormat('l'))
            ->get();

        // 3. Data Grafik: Aktivitas Pribadi (6 Bulan Terakhir)
        $months = [];
        $activityCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('F');
            $activityCounts[] = \App\Models\Journal::whereHas('schedule', function($q) {
                    $q->where('user_id', Auth::id());
                })
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->count();
        }

        // 3. Kirim data jadwal ke halaman view (tampilan)
        return view('guru.dashboard', compact(
            'jadwalHariIni', 
            'hariIni',
            'months',
            'activityCounts'
        ));
    }
}