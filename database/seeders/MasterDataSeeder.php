<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Level; // <-- Jangan lupa panggil model Level

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        AcademicYear::create(['name' => '2025/2026', 'semester' => 'Ganjil', 'is_active' => true]);

        // 1. Buat Data Tingkatan (Level) Dulu
        $lvlSmp = Level::create(['name' => 'SMP / Sederajat']);
        $lvlSma = Level::create(['name' => 'SMA / SMK / Sederajat']);

        // 2. Buat Mapel dengan menyisipkan ID dari level di atas
        Subject::create(['name' => 'Matematika', 'level_id' => $lvlSmp->id]);
        Subject::create(['name' => 'Bahasa Indonesia', 'level_id' => $lvlSmp->id]);
        Subject::create(['name' => 'IPA Terpadu', 'level_id' => $lvlSmp->id]);

        Classroom::create(['name' => 'VII A']);
        Classroom::create(['name' => 'VII B']);
        Classroom::create(['name' => 'VIII A']);
    }
}