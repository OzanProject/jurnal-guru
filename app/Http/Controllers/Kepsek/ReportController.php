<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Exports\JournalExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Fungsi Cetak Excel
    public function exportExcel(Request $request)
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->all();
        $siteName = str_replace(' ', '_', $settings['site_name'] ?? 'Jurnal_Guru');
        
        $month = $request->get('month');
        $year = $request->get('year');
        
        $filename = $siteName . '_Excel_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new JournalExport($month, $year), $filename);
    }

    // Fungsi Cetak PDF
    public function exportPdf(Request $request)
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->all();
        $siteName = str_replace(' ', '_', $settings['site_name'] ?? 'Jurnal_Guru');
        
        $month = $request->get('month');
        $year = $request->get('year');

        $query = Journal::with(['schedule.user', 'schedule.subject', 'schedule.classroom'])
            ->where('status', 'Reviewed') // Hanya yang sudah diverifikasi
            ->orderBy('date', 'desc');

        if ($month) {
            $query->whereMonth('date', $month);
        }
        if ($year) {
            $query->whereYear('date', $year);
        }

        $jurnals = $query->get();

        $filename = $siteName . '_PDF_' . date('Y-m-d_His') . '.pdf';

        // Kita mengirim jurnals dan settings (untuk kop surat)
        $pdf = Pdf::loadView('kepsek.report.pdf', [
            'jurnals' => $jurnals,
            'appSettings' => $settings
        ]);

        // Atur ukuran kertas (A4, Landscape)
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download($filename);
    }
}