<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Models\User;
use App\Models\Subject;
use App\Models\Classroom;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\JournalExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                return $this->exportPdf($request);
            }
            if ($request->export === 'excel') {
                return $this->exportExcel($request);
            }
        }

        $gurus = User::where('role', \App\Enums\UserRole::GURU)->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $classrooms = Classroom::orderBy('name')->get();

        $query = $this->buildQuery($request);
        $journals = $query->paginate(20)->withQueryString();

        return view('superadmin.reports.index', compact('journals', 'gurus', 'subjects', 'classrooms'));
    }

    public function exportPdf(Request $request)
    {
        $query = $this->buildQuery($request);
        $journals = $query->get();

        $pdf = Pdf::loadView('superadmin.reports.pdf', compact('journals', 'request'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('Rekap_Jurnal_Mengajar_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new JournalExport($this->buildQuery($request)), 'Rekap_Jurnal_Mengajar_' . date('Ymd_His') . '.xlsx');
    }

    private function buildQuery(Request $request)
    {
        $query = Journal::with(['schedule.user', 'schedule.subject', 'schedule.classroom'])->orderBy('date', 'desc');

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        if ($request->filled('user_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            });
        }

        if ($request->filled('classroom_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('classroom_id', $request->classroom_id);
            });
        }

        return $query;
    }
}
