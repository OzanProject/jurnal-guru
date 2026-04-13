<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $classroom_id;

    public function headingRow(): int
    {
        return 3;
    }

    public function __construct($classroom_id)
    {
        $this->classroom_id = $classroom_id;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Student([
            'classroom_id' => $this->classroom_id,
            'name'         => $row['nama'], // Harus ada kolom 'nama' di Excel
            'nis'          => $row['nis'] ?? null,
            'nisn'         => $row['nisn'] ?? null,
            'gender'       => strtoupper($row['jk']) == 'L' ? 'L' : 'P', // Kolom 'jk' berisi L/P
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'nis'  => 'nullable',
            'nisn' => 'nullable',
            'jk'   => 'required|in:L,l,P,p',
        ];
    }
}
