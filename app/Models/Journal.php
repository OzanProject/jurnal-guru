<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'date',
        'theme',
        'sub_theme',
        'meeting_number',
        'main_material',
        'learning_objectives',
        'teaching_methods',
        'teaching_models',
        'deep_learning_approach',
        'learning_reflection',
        'learning_activity',
        'learning_assessment',
        'student_sick',
        'student_permit',
        'student_alpha',
        'topic',
        'notes',
        'feedback',
        'student_present',
        'student_absent',
        'attachment',
        'photo',
        'location',
        'status',
        'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'date' => 'date'
    ];

    // Relasi: Jurnal ini milik satu Jadwal tertentu
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    // Relasi: Jurnal ini memiliki banyak rincian absensi individu
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relasi ke pengajuan edit
    public function editRequests()
    {
        return $this->hasMany(JournalEditRequest::class);
    }

    /**
     * Cek apakah masih dalam batas waktu pengisian normal
     */
    public function matchesCutoff($now = null)
    {
        $now = $now ?? \Carbon\Carbon::now();
        $schedule = $this->schedule;
        
        $days = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $todayName = $days[$now->format('l')];

        if ($todayName !== $schedule->day) return false;

        $endTimeWithGrace = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time)->addMinutes(120);
        if ($now->greaterThan($endTimeWithGrace)) return false;

        return true;
    }

    /**
     * Menentukan apakah jurnal bisa diedit
     */
    public function isEditable()
    {
        // 1. Jika masih waktu normal, silakan edit
        if ($this->matchesCutoff()) return true;

        // 2. Jika ada persetujuan edit yang belum expired (24 jam)
        return $this->editRequests()
            ->where('status', 'approved')
            ->where('expires_at', '>', now())
            ->exists();
    }
}