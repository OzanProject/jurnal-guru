<?php

namespace App\Exports;

use App\Models\Journal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class JournalExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $query = Journal::with(['schedule.user', 'schedule.subject', 'schedule.classroom'])
            ->where('status', 'Reviewed') // Hanya yang sudah diverifikasi
            ->orderBy('date', 'desc');

        if ($this->month) {
            $query->whereMonth('date', $this->month);
        }

        if ($this->year) {
            $query->whereYear('date', $this->year);
        }

        return $query->get();
    }

    // Mengatur Baris Judul Paling Atas di Excel
    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Guru',
            'Mata Pelajaran',
            'Kelas',
            'Materi / Topik',
            'Hadir',
            'Absen (S/I/A)'
        ];
    }

    // Mengatur Isi Data per Baris (Mapping)
    public function map($journal): array
    {
        return [
            Carbon::parse($journal->date)->translatedFormat('d F Y'),
            $journal->schedule->user->name,
            $journal->schedule->subject->name,
            $journal->schedule->classroom->name,
            $journal->topic,
            $journal->student_present,
            $journal->student_absent,
        ];
    }
}