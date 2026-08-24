<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Journal;
use Carbon\Carbon;

class PerformanceController extends Controller
{
    public function index(Request $request)
    {
        // Default ke bulan dan tahun saat ini
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        // Ambil semua guru
        $gurus = User::where('role', \App\Enums\UserRole::GURU)->orderBy('name', 'asc')->get();

        $performanceData = [];

        // Hitung hari kerja (Senin-Jumat/Sabtu) dalam rentang bulan tersebut
        // Untuk akurasi, kita asumsikan semua jadwal mingguan terjadi 4 kali sebulan
        // Namun, cara paling akurat adalah:
        // Hitung berapa kali hari (Senin, Selasa, dll) muncul di bulan itu.
        
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $dayCounts = [
            'Senin' => 0, 'Selasa' => 0, 'Rabu' => 0, 'Kamis' => 0, 'Jumat' => 0, 'Sabtu' => 0, 'Minggu' => 0
        ];

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::create($year, $month, $i);
            // Ignore future dates in the current month to not penalize teachers for days that haven't happened yet
            if ($year == Carbon::now()->year && $month == Carbon::now()->month && $date->isAfter(Carbon::today())) {
                continue;
            }
            $dayName = $date->translatedFormat('l');
            if (isset($dayCounts[$dayName])) {
                $dayCounts[$dayName]++;
            }
        }

        foreach ($gurus as $guru) {
            // Ambil jadwal guru ini
            $schedules = Schedule::where('user_id', $guru->id)->get();
            
            $expectedJournals = 0;
            foreach ($schedules as $schedule) {
                if (isset($dayCounts[$schedule->day])) {
                    $expectedJournals += $dayCounts[$schedule->day];
                }
            }

            // Ambil jurnal yang dikerjakan guru ini di bulan/tahun tersebut
            $actualJournals = Journal::whereHas('schedule', function($q) use ($guru) {
                    $q->where('user_id', $guru->id);
                })
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->count();

            $complianceRate = $expectedJournals > 0 ? round(($actualJournals / $expectedJournals) * 100) : 0;
            
            // Cap at 100% just in case of extra journals
            if ($complianceRate > 100) $complianceRate = 100;

            $performanceData[] = (object) [
                'user' => $guru,
                'expected' => $expectedJournals,
                'actual' => $actualJournals,
                'compliance' => $complianceRate
            ];
        }

        // Urutkan berdasarkan kepatuhan terendah ke tertinggi
        usort($performanceData, function($a, $b) {
            return $a->compliance <=> $b->compliance;
        });

        return view('kepsek.performance.index', compact('performanceData', 'month', 'year'));
    }
}
