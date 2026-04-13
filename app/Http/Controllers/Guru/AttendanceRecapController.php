<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceRecapExport; // Kita bisa gunakan export yang sama atau modifikasi

class AttendanceRecapController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id();

        // 1. Ambil list kelas yang diajar oleh guru ini
        $classroomIds = Schedule::where('user_id', $user_id)->pluck('classroom_id')->unique();
        $classrooms = Classroom::whereIn('id', $classroomIds)->orderBy('name', 'asc')->get();

        $classroom_id = $request->get('classroom_id');
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        // 2. Jika guru memilih kelas, pastikan itu kelas yang dia ajar
        if ($classroom_id && !$classroomIds->contains($classroom_id)) {
            return back()->with('error', 'Anda tidak memiliki jadwal di kelas tersebut.');
        }

        // 3. Query Siswa dengan hitungan absensi hanya dari jam pelajaran GURU ini
        // Kita memfilter Attendance berdasarkan journals yang memiliki schedule milik guru ini
        $students = Student::with(['classroom'])
            ->when($classroom_id, function($q) use ($classroom_id) {
                return $q->where('classroom_id', $classroom_id);
            }, function($q) use ($classroomIds) {
                return $q->whereIn('classroom_id', $classroomIds);
            })
            ->addSelect([
                'sick_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'S')
                    ->whereIn('journal_id', function($q) use ($user_id, $month, $year) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $month)
                            ->whereYear('date', $year)
                            ->whereIn('schedule_id', function($sq) use ($user_id) {
                                $sq->select('id')->from('schedules')->where('user_id', $user_id);
                            });
                    }),
                'permit_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'I')
                    ->whereIn('journal_id', function($q) use ($user_id, $month, $year) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $month)
                            ->whereYear('date', $year)
                            ->whereIn('schedule_id', function($sq) use ($user_id) {
                                $sq->select('id')->from('schedules')->where('user_id', $user_id);
                            });
                    }),
                'alpha_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'A')
                    ->whereIn('journal_id', function($q) use ($user_id, $month, $year) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $month)
                            ->whereYear('date', $year)
                            ->whereIn('schedule_id', function($sq) use ($user_id) {
                                $sq->select('id')->from('schedules')->where('user_id', $user_id);
                            });
                    }),
            ])
            ->orderBy('name', 'asc')
            ->paginate(20);

        return view('guru.attendance.recap', compact('students', 'classrooms', 'classroom_id', 'month', 'year'));
    }

    public function export(Request $request)
    {
        $user_id = Auth::id();
        $classroom_id = $request->get('classroom_id');
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $fileName = 'Rekap_Absensi_Saya_' . Carbon::create()->month($month)->format('M') . '_' . $year . '.xlsx';

        return Excel::download(new AttendanceRecapExport($classroom_id, $month, $year, $user_id), $fileName);
    }
}
