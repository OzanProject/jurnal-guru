<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'classroom_id',
        'name',
        'nis',
        'nisn',
        'gender'
    ];

    // Relasi: Murid berada di satu Kelas
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Relasi: Murid punya banyak catatan ketidakhadiran
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
