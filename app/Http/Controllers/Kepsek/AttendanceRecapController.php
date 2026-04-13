<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Attendance;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class AttendanceRecapController extends Controller
{
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('name', 'asc')->get();
        $classroom_id = $request->get('classroom_id');
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        // Ambil data murid dengan hitungan absensi
        $students = Student::with(['classroom'])
            ->withCount(['attendances as sick_count' => function($query) use ($month, $year) {
                $query->where('status', 'S')->whereMonth('created_at', $month)->whereYear('created_at', $year);
            }])
            ->withCount(['attendances as permit_count' => function($query) use ($month, $year) {
                $query->where('status', 'I')->whereMonth('created_at', $month)->whereYear('created_at', $year);
            }])
            ->withCount(['attendances as alpha_count' => function($query) use ($month, $year) {
                $query->where('status', 'A')->whereMonth('created_at', $month)->whereYear('created_at', $year);
            }])
            ->when($classroom_id, function($query) use ($classroom_id) {
                return $query->where('classroom_id', $classroom_id);
            })
            ->orderBy('alpha_count', 'desc') // Urutkan dari yang paling banyak bolos
            ->paginate(20);

        return view('kepsek.attendance.recap', compact('students', 'classrooms', 'classroom_id', 'month', 'year'));
    }

    public function export(Request $request)
    {
        $classroom_id = $request->get('classroom_id');
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $fileName = 'Rekap_Absensi_Siswa_' . Carbon::create()->month($month)->format('M') . '_' . $year . '.xlsx';

        return Excel::download(new AttendanceExport($classroom_id, $month, $year), $fileName);
    }
}
