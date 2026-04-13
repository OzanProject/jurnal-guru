<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\Classroom;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data yang sudah dibuat di seeder sebelumnya
        $guru = User::where('email', 'guru@sekolah.com')->first();
        $tahunAjaran = AcademicYear::where('is_active', true)->first();
        $mapelMatematika = Subject::where('name', 'Matematika')->first();
        $mapelIPA = Subject::where('name', 'IPA Terpadu')->first();
        $kelas7A = Classroom::where('name', 'VII A')->first();
        $kelas8A = Classroom::where('name', 'VIII A')->first();

        // Cari tahu hari ini hari apa dalam bahasa Indonesia
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->isoFormat('dddd');

        // Buat Jadwal 1 (Jam Pertama - Hari Ini)
        Schedule::create([
            'user_id' => $guru->id,
            'academic_year_id' => $tahunAjaran->id,
            'subject_id' => $mapelMatematika->id,
            'classroom_id' => $kelas7A->id,
            'day' => $hariIni, // Dinamis sesuai hari kamu menjalankan kode ini
            'start_time' => '07:15:00',
            'end_time' => '08:45:00',
        ]);

        // Buat Jadwal 2 (Jam Kedua - Hari Ini)
        Schedule::create([
            'user_id' => $guru->id,
            'academic_year_id' => $tahunAjaran->id,
            'subject_id' => $mapelIPA->id,
            'classroom_id' => $kelas8A->id,
            'day' => $hariIni,
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
        ]);
    }
}