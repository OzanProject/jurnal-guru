<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'journal_id',
        'student_id',
        'status'
    ];

    // Relasi: Absen ini milik satu Jurnal
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    // Relasi: Absen ini milik satu Murid
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
