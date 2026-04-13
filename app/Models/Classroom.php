<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Relasi: Satu Kelas memiliki banyak Jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Relasi: Satu Kelas memiliki banyak Murid
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}