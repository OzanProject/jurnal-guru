<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\AcademicYear;

class ScheduleController extends Controller
{
    // 1. Menampilkan Daftar Jadwal (Read)
    public function index()
    {
        // Ambil jadwal beserta relasinya. Urutkan berdasarkan hari dan jam.
        $schedules = Schedule::with(['user', 'subject', 'classroom', 'academicYear'])
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time', 'asc')
            ->paginate(15);

        return view('superadmin.schedules.index', compact('schedules'));
    }

    // 2. Menampilkan Form Tambah Jadwal (Create)
    public function create()
    {
        // Ambil data untuk dropdown pilihan di form
        $gurus = User::where('role', \App\Enums\UserRole::GURU)->orderBy('name', 'asc')->get();
        $mapels = Subject::orderBy('name', 'asc')->get();
        $kelas = Classroom::orderBy('name', 'asc')->get();
        // Hanya ambil tahun ajaran yang sedang aktif
        $tahunAjaranAktif = AcademicYear::where('is_active', true)->first();

        return view('superadmin.schedules.create', compact('gurus', 'mapels', 'kelas', 'tahunAjaranAktif'));
    }

    // 3. Menyimpan Jadwal Baru (Store)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        Schedule::create($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal baru berhasil ditambahkan!');
    }
    // 4. Menampilkan Form Edit Jadwal
    public function edit($id)
    {
        $jadwal = Schedule::findOrFail($id);

        // Kita butuh data master ini lagi untuk mengisi pilihan di Dropdown (Select)
        $gurus = User::where('role', \App\Enums\UserRole::GURU)->orderBy('name', 'asc')->get();
        $mapels = Subject::orderBy('name', 'asc')->get();
        $kelas = Classroom::orderBy('name', 'asc')->get();
        $tahunAjaranAktif = AcademicYear::where('is_active', true)->first();

        return view('superadmin.schedules.edit', compact('jadwal', 'gurus', 'mapels', 'kelas', 'tahunAjaranAktif'));
    }

    // 5. Memproses Perubahan Data (Update)
    public function update(Request $request, $id)
    {
        $jadwal = Schedule::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            // Memastikan format jam sesuai inputan HTML (HH:MM)
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        // Karena nama input form sama persis dengan nama kolom tabel, kita bisa pakai update()
        $jadwal->update($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal mengajar berhasil diperbarui!');
    }

    // 6. Menghapus Data Jadwal (Delete)
    public function destroy($id)
    {
        $jadwal = Schedule::findOrFail($id);

        // Menghapus jadwal. Jurnal-jurnal yang terikat pada jadwal ini otomatis 
        // ikut terhapus karena di Migration kita pakai cascadeOnDelete()
        $jadwal->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal mengajar berhasil dihapus!');
    }
}
