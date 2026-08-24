<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Journal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Format tanggal hari ini (Contoh: Senin, 15 Juli 2024)
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->translatedFormat('l, d F Y');

        // 1. Ambil Statistik Cepat
        $totalGuru = User::where('role', \App\Enums\UserRole::GURU)->count();
        $todayName = Carbon::now()->translatedFormat('l');
        $totalSchedulesToday = \App\Models\Schedule::where('day', $todayName)->count();
        $jurnalHariIni = Journal::where('date', Carbon::today()->toDateString())->count();

        // Hitung Tingkat Kepatuhan (Compliance Rate)
        $complianceRate = $totalSchedulesToday > 0 
            ? round(($jurnalHariIni / $totalSchedulesToday) * 100) 
            : 0;

        // 2. Ambil 5 aktivitas pengisian jurnal terbaru dari semua guru
        $jurnalTerbaru = Journal::with(['schedule.user', 'schedule.subject', 'schedule.classroom'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 3. Data Grafik: Status Jurnal
        $journalStatus = [
            'draft' => Journal::where('status', 'Draft')->count(),
            'submitted' => Journal::where('status', 'Submitted')->count(),
            'reviewed' => Journal::where('status', 'Reviewed')->count(),
        ];

        // 4. Data Grafik: Tren Kehadiran Siswa (14 Hari Terakhir)
        $attendanceTrend = [];
        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $days[] = Carbon::parse($date)->translatedFormat('d M');
            
            $stats = \App\Models\Attendance::whereHas('journal', function($q) use ($date) {
                $q->where('date', $date);
            })->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            $attendanceTrend['S'][] = $stats['S'] ?? 0;
            $attendanceTrend['I'][] = $stats['I'] ?? 0;
            $attendanceTrend['A'][] = $stats['A'] ?? 0;
        }

        // 5. Data Grafik: Guru Teraktif Bulan Ini
        $topTeachers = Journal::with('schedule.user')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get()
            ->groupBy('schedule.user_id')
            ->map(function ($group) {
                return [
                    'name' => $group->first()->schedule->user->name ?? 'Guru',
                    'count' => $group->count()
                ];
            })
            ->sortByDesc('count')
            ->take(5);

        // Pengumuman Aktif
        $announcements = \App\Models\Announcement::where('is_active', true)
            ->whereIn('target_role', ['all', 'kepsek'])
            ->latest()
            ->get();

        return view('kepsek.dashboard', compact(
            'hariIni', 
            'totalGuru', 
            'jurnalHariIni', 
            'complianceRate',
            'jurnalTerbaru',
            'journalStatus',
            'days',
            'attendanceTrend',
            'topTeachers',
            'announcements'
        ));
    }
}