<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceRecapExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $classroom_id;
    protected $month;
    protected $year;
    protected $user_id;

    public function __construct($classroom_id = null, $month = null, $year = null, $user_id = null)
    {
        $this->classroom_id = $classroom_id;
        $this->month = (int) ($month ?: now()->month);
        $this->year = (int) ($year ?: now()->year);
        $this->user_id = $user_id;
    }

    public function collection()
    {
        return Student::with(['classroom'])
            ->when($this->classroom_id, function($query) {
                return $query->where('classroom_id', $this->classroom_id);
            })
            ->addSelect([
                'sick_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'S')
                    ->whereIn('journal_id', function($q) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $this->month)
                            ->whereYear('date', $this->year)
                            ->when($this->user_id, function($sq) {
                                $sq->whereIn('schedule_id', function($ssq) {
                                    $ssq->select('id')->from('schedules')->where('user_id', $this->user_id);
                                });
                            });
                    }),
                'permit_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'I')
                    ->whereIn('journal_id', function($q) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $this->month)
                            ->whereYear('date', $this->year)
                            ->when($this->user_id, function($sq) {
                                $sq->whereIn('schedule_id', function($ssq) {
                                    $ssq->select('id')->from('schedules')->where('user_id', $this->user_id);
                                });
                            });
                    }),
                'alpha_count' => Attendance::selectRaw('count(*)')
                    ->whereColumn('student_id', 'students.id')
                    ->where('status', 'A')
                    ->whereIn('journal_id', function($q) {
                        $q->select('id')->from('journals')
                            ->whereMonth('date', $this->month)
                            ->whereYear('date', $this->year)
                            ->when($this->user_id, function($sq) {
                                $sq->whereIn('schedule_id', function($ssq) {
                                    $ssq->select('id')->from('schedules')->where('user_id', $this->user_id);
                                });
                            });
                    }),
            ])
            ->get();
    }

    public function headings(): array
    {
        return [
            'NIS/NISN',
            'Nama Murid',
            'Jenis Kelamin',
            'Kelas',
            'Sakit (S)',
            'Izin (I)',
            'Alpha (A)',
            'Total Tidak Hadir'
        ];
    }

    public function map($student): array
    {
        return [
            ($student->nis ?? '-') . ' / ' . ($student->nisn ?? '-'),
            $student->name,
            $student->gender,
            $student->classroom->name,
            $student->sick_count,
            $student->permit_count,
            $student->alpha_count,
            ($student->sick_count + $student->permit_count + $student->alpha_count)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
