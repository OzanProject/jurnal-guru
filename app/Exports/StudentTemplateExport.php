<?php

namespace App\Exports;

use App\Models\Classroom;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentTemplateExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $classroom_id;

    public function __construct($classroom_id = null)
    {
        $this->classroom_id = $classroom_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $classroomName = "SEMUA KELAS";
        if ($this->classroom_id) {
            $classroom = Classroom::find($this->classroom_id);
            if ($classroom) {
                $classroomName = $classroom->name;
            }
        }

        return collect([
            ['KELAS:', $classroomName, '', ''], // Row 1: Informasi Kelas
            ['', '', '', ''], // Row 2: Spacer
            ['nama', 'nis', 'nisn', 'jk'], // Row 3: Headings (Akan diatur oleh headingRow())
            [
                'nama' => 'CONTOH NAMA SISWA 1',
                'nis'  => '12345',
                'nisn' => '0098765432',
                'jk'   => 'L',
            ],
            [
                'nama' => 'CONTOH NAMA SISWA 2',
                'nis'  => '12346',
                'nisn' => '0098765433',
                'jk'   => 'P',
            ],
        ]);
    }

    public function headings(): array
    {
        // Kita tidak menggunakan headings standar agar bisa menaruh baris info di atas
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            3 => ['font' => ['bold' => true]], // Baris 3 adalah header tabel
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,
            'B' => 15,
            'C' => 20,
            'D' => 10,
        ];
    }
}
