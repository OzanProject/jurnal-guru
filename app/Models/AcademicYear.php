<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'semester', 'is_active'];

    // Relasi: Satu Tahun Ajaran memiliki banyak Jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}