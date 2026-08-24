<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class JournalExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    use Exportable;

    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Guru',
            'Mata Pelajaran',
            'Kelas',
            'Jam',
            'Pertemuan Ke',
            'Materi Pokok',
            'Tujuan Pembelajaran',
            'Metode Pembelajaran',
            'Model Pembelajaran',
            'Pendekatan Deep Learning',
            'Refleksi Pembelajaran',
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Catatan/Kendala',
        ];
    }

    public function map($journal): array
    {
        return [
            Carbon::parse($journal->date)->translatedFormat('d F Y'),
            $journal->schedule->user->name ?? '-',
            $journal->schedule->subject->name ?? '-',
            $journal->schedule->classroom->name ?? '-',
            $journal->schedule->start_time . ' - ' . $journal->schedule->end_time,
            $journal->meeting_number,
            $journal->main_material,
            $journal->learning_objectives,
            $journal->teaching_methods,
            $journal->teaching_models,
            $journal->deep_learning_approach,
            $journal->learning_reflection,
            $journal->student_present ?? 0,
            $journal->student_sick ?? 0,
            $journal->student_permit ?? 0,
            $journal->student_alpha ?? 0,
            $journal->notes ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF10B981']]],
        ];
    }
}