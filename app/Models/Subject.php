<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level_id'];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    // Relasi: Satu Mata Pelajaran bisa ada di banyak Jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}