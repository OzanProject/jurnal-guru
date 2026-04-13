<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'classroom_id',
        'academic_year_id',
        'day',
        'start_time',
        'end_time'
    ];

    // Relasi ke tabel Induk (Milik Siapa?)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // Relasi ke tabel Anak: Satu Jadwal (misal Matematika tiap Senin) 
    // akan menghasilkan banyak Jurnal (tiap minggu ada jurnalnya)
    public function journals()
    {
        return $this->hasMany(Journal::class);
    }
}