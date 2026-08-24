<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Statistik Cepat
        $totalGuru = User::where('role', \App\Enums\UserRole::GURU)->count();
        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        // 2. Data Grafik: Distribusi User Berdasarkan Peran
        $userDistribution = [
            'admin' => User::where('role', \App\Enums\UserRole::SUPER_ADMIN)->count(),
            'kepsek' => User::where('role', \App\Enums\UserRole::KEPSEK)->count(),
            'guru' => User::where('role', \App\Enums\UserRole::GURU)->count(),
        ];

        // 3. Data Grafik: Tren Kehadiran Siswa (14 Hari Terakhir)
        $attendanceTrend = [];
        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subDays($i)->toDateString();
            $days[] = \Carbon\Carbon::parse($date)->translatedFormat('d M');
            
            $stats = \App\Models\Attendance::whereHas('journal', function($q) use ($date) {
                $q->where('date', $date);
            })->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            $attendanceTrend['S'][] = $stats['S'] ?? 0;
            $attendanceTrend['I'][] = $stats['I'] ?? 0;
            $attendanceTrend['A'][] = $stats['A'] ?? 0;
        }

        // 4. Data Grafik: Top 5 Guru Teraktif (Bulan Ini)
        $topTeachers = \App\Models\Journal::with('schedule.user')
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

        // 5. Data Grafik: Tren Jurnal (6 Bulan Terakhir)
        $months = [];
        $journalCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('F');
            $journalCounts[] = \App\Models\Journal::whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->count();
        }

        return view('superadmin.dashboard', compact(
            'totalGuru', 
            'totalKelas', 
            'totalMapel', 
            'userDistribution',
            'months',
            'journalCounts',
            'days',
            'attendanceTrend',
            'topTeachers'
        ));
    }
}