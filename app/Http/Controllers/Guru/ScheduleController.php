<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    // 1. Menampilkan Daftar Jadwal Guru (Read)
    public function index()
    {
        $user_id = Auth::id();
        
        $schedules = Schedule::with(['subject', 'classroom', 'academicYear'])
            ->where('user_id', $user_id)
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('start_time', 'asc')
            ->paginate(15);

        return view('guru.schedules.index', compact('schedules'));
    }

    // 2. Menampilkan Form Tambah Jadwal (Create)
    public function create()
    {
        $mapels = Subject::orderBy('name', 'asc')->get();
        $kelas = Classroom::orderBy('name', 'asc')->get();
        $tahunAjaranAktif = AcademicYear::where('is_active', true)->first();

        return view('guru.schedules.create', compact('mapels', 'kelas', 'tahunAjaranAktif'));
    }

    // 3. Menyimpan Jadwal Baru (Store)
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $data = $request->all();
        // Otomatis assign user_id ke guru yang sedang login
        $data['user_id'] = Auth::id();

        Schedule::create($data);

        return redirect()->route('guru.schedules.index')->with('success', 'Jadwal Anda berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit Jadwal
    public function edit($id)
    {
        $jadwal = Schedule::findOrFail($id);

        // Pastikan hanya bisa mengedit jadwal sendiri
        if ($jadwal->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses jadwal ini.');
        }

        $mapels = Subject::orderBy('name', 'asc')->get();
        $kelas = Classroom::orderBy('name', 'asc')->get();
        $tahunAjaranAktif = AcademicYear::where('is_active', true)->first();

        return view('guru.schedules.edit', compact('jadwal', 'mapels', 'kelas', 'tahunAjaranAktif'));
    }

    // 5. Memproses Perubahan Data (Update)
    public function update(Request $request, $id)
    {
        $jadwal = Schedule::findOrFail($id);

        if ($jadwal->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah jadwal ini.');
        }

        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        // Mencegah perubahan user_id melalui request
        $data = $request->except('user_id');

        $jadwal->update($data);

        return redirect()->route('guru.schedules.index')->with('success', 'Jadwal Anda berhasil diperbarui!');
    }

    // 6. Menghapus Data Jadwal (Delete)
    public function destroy($id)
    {
        $jadwal = Schedule::findOrFail($id);

        if ($jadwal->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus jadwal ini.');
        }

        $jadwal->delete();

        return redirect()->route('guru.schedules.index')->with('success', 'Jadwal Anda berhasil dihapus!');
    }
}
