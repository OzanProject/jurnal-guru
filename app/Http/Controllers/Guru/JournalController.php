<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Setting;
use App\Models\Classroom;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class JournalController extends Controller
{
    /**
     * Ekspor Jurnal Bulanan ke PDF
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer',
            'classroom_id' => 'required|exists:classrooms,id'
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;
        $classroom_id = $request->classroom_id;
        $user_id = auth()->id();

        // Ambil data jurnal terfilter
        $journals = Journal::with(['schedule.subject', 'attendances.student'])
            ->whereHas('schedule', function($q) use ($user_id, $classroom_id) {
                $q->where('user_id', $user_id)->where('classroom_id', $classroom_id);
            })
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'asc')
            ->get();

        // Data pendukung laporan
        $kepsek = User::where('role', \App\Enums\UserRole::KEPSEK)->first();
        $classroom = Classroom::find($classroom_id);
        $settings = Setting::pluck('value', 'key');
        
        $data = [
            'journals'  => $journals,
            'monthName' => Carbon::create()->month($month)->translatedFormat('F'),
            'year'      => $year,
            'classroom' => $classroom,
            'guru'      => auth()->user(),
            'kepsek'    => $kepsek,
            'settings'  => $settings,
            'dateNow'   => Carbon::now()->translatedFormat('d F Y')
        ];

        $pdf = Pdf::loadView('guru.journal.export_pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download("Jurnal_Mengajar_{$classroom->name}_{$data['monthName']}_{$year}.pdf");
    }

    // Fungsi untuk menampilkan riwayat jurnal guru
    public function index()
    {
        // Mengambil data jurnal milik guru yang login
        // Gunakan pagination (10 data per halaman) agar web tidak lambat jika data sudah ribuan
        $user_id = auth()->id();
        $jurnals = Journal::with(['schedule.subject', 'schedule.classroom'])
            ->whereHas('schedule', function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            })
            ->orderBy('date', 'desc')
            ->paginate(10);

        // Ambil kelas yang diajar untuk modal cetak PDF
        $classroomIds = Schedule::where('user_id', $user_id)->pluck('classroom_id')->unique();
        $classrooms = Classroom::whereIn('id', $classroomIds)->orderBy('name', 'asc')->get();

        return view('guru.journal.index', compact('jurnals', 'classrooms'));
    }

    /**
     * Mengambil data jurnal terakhir berdasarkan Mata Pelajaran (untuk fitur Auto-Fill/Salin Jurnal)
     */
    public function getLastJournalBySubject($subject_id)
    {
        $user_id = auth()->id();

        $lastJournal = Journal::whereHas('schedule', function($q) use ($user_id, $subject_id) {
                $q->where('user_id', $user_id)
                  ->where('subject_id', $subject_id);
            })
            ->where('status', '!=', 'Draft') // Sebaiknya ambil yang sudah tersubmit
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastJournal) {
            return response()->json([
                'success' => true,
                'data' => [
                    'theme' => $lastJournal->theme,
                    'sub_theme' => $lastJournal->sub_theme,
                    'meeting_number' => $lastJournal->meeting_number,
                    'main_material' => $lastJournal->main_material,
                    'learning_objectives' => $lastJournal->learning_objectives,
                    'teaching_methods' => $lastJournal->teaching_methods,
                    'teaching_models' => $lastJournal->teaching_models,
                    'deep_learning_approach' => $lastJournal->deep_learning_approach,
                    'learning_reflection' => $lastJournal->learning_reflection,
                    'learning_activity' => $lastJournal->learning_activity,
                    'learning_assessment' => $lastJournal->learning_assessment,
                    'notes' => $lastJournal->notes,
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Belum ada data jurnal sebelumnya.']);
    }

    // 1. Fungsi untuk menampilkan form isi jurnal
    public function create($schedule_id)
    {
        $jadwal = Schedule::with(['subject', 'classroom.students'])->findOrFail($schedule_id);

        // --- VALIDASI CUT-OFF TIME ---
        $now = Carbon::now();
        $days = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $todayName = $days[$now->format('l')];

        // 1. Cek Hari
        if ($todayName !== $jadwal->day) {
            return redirect()->route('guru.dashboard')->with('error', "Mohon maaf, Anda hanya bisa mengisi jurnal pada hari {$jadwal->day}.");
        }

        // 2. Cek Waktu Mulai (Belum Waktunya)
        $startTime = Carbon::createFromFormat('H:i:s', $jadwal->start_time);
        if ($now->lessThan($startTime)) {
            return redirect()->route('guru.dashboard')->with('error', "Mohon maaf, waktu pengisian untuk jadwal ini belum dimulai (Jam {$jadwal->start_time}).");
        }

        // 3. Cek Waktu Selesai + Toleransi 120 Menit (Waktu Habis)
        $endTimeWithGrace = Carbon::createFromFormat('H:i:s', $jadwal->end_time)->addMinutes(120);
        if ($now->greaterThan($endTimeWithGrace)) {
            return redirect()->route('guru.dashboard')->with('error', "Mohon maaf, waktu pengisian jurnal untuk jadwal ini telah berakhir. Silakan hubungi admin.");
        }

        $students = $jadwal->classroom->students()->orderBy('name', 'asc')->get();
        return view('guru.journal.create', compact('jadwal', 'students'));
    }

    // 2. Fungsi untuk menyimpan jurnal ke database
    public function store(Request $request, $schedule_id)
    {
        $jadwal = Schedule::findOrFail($schedule_id);

        // --- VALIDASI ULANG CUT-OFF (Cegah Bypass Tab Terbuka) ---
        $now = Carbon::now();
        $days = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $todayName = $days[$now->format('l')];
        $endTimeWithGrace = Carbon::createFromFormat('H:i:s', $jadwal->end_time)->addMinutes(120);

        if ($todayName !== $jadwal->day || $now->greaterThan($endTimeWithGrace)) {
             return redirect()->route('guru.dashboard')->with('error', "Gagal menyimpan. Waktu pengisian jurnal untuk jadwal ini telah berakhir.");
        }

        // Validasi data
        $request->validate([
            'theme'               => 'nullable|string|max:255',
            'sub_theme'           => 'nullable|string|max:255',
            'meeting_number'      => 'nullable|integer|min:1',
            'main_material'          => 'required|string',
            'learning_objectives'    => 'nullable|string',
            'teaching_methods'       => 'nullable|string',
            'teaching_models'        => 'nullable|string',
            'deep_learning_approach' => 'nullable|string',
            'learning_reflection'    => 'nullable|string',
            'learning_activity'      => 'nullable|string',
            'learning_assessment'    => 'nullable|string',
            'notes'               => 'nullable|string',
            'photo'               => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'location'            => 'nullable|string',
            'attendances'         => 'required|array'
        ]);

        // Hitung rincian absensi dari input array
        $sickCount = 0;
        $permitCount = 0;
        $alphaCount = 0;
        $absentees = [];

        foreach ($request->attendances as $studentId => $status) {
            if ($status === 'S') {
                $sickCount++;
                $absentees[] = ['student_id' => $studentId, 'status' => 'S'];
            } elseif ($status === 'I') {
                $permitCount++;
                $absentees[] = ['student_id' => $studentId, 'status' => 'I'];
            } elseif ($status === 'A') {
                $alphaCount++;
                $absentees[] = ['student_id' => $studentId, 'status' => 'A'];
            }
        }

        // Proses Upload Foto
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/activities'), $filename);
            $photoPath = 'storage/activities/' . $filename;
        }

        // 1. Simpan Jurnal Utama
        $journal = Journal::create([
            'schedule_id'         => $schedule_id,
            'date'                => now()->toDateString(),
            'theme'               => $request->theme,
            'sub_theme'           => $request->sub_theme,
            'meeting_number'      => $request->meeting_number,
            'main_material'       => $request->main_material,
            'learning_objectives'    => $request->learning_objectives,
            'teaching_methods'       => $request->teaching_methods,
            'teaching_models'        => $request->teaching_models,
            'deep_learning_approach' => $request->deep_learning_approach,
            'learning_reflection'    => $request->learning_reflection,
            'learning_activity'   => $request->learning_activity,
            'learning_assessment' => $request->learning_assessment,
            'student_sick'        => $sickCount,
            'student_permit'      => $permitCount,
            'student_alpha'       => $alphaCount,
            'topic'               => $request->main_material,
            'notes'               => $request->notes,
            'photo'               => $photoPath,
            'location'            => $request->location,
            'status'              => 'Submitted'
        ]);

        // 2. Simpan Rincian Absensi ke Database
        foreach ($absentees as $absentee) {
            \App\Models\Attendance::create([
                'journal_id' => $journal->id,
                'student_id' => $absentee['student_id'],
                'status'     => $absentee['status']
            ]);

            // Trigger Notifikasi (Alert Alpha >= 3)
            if ($absentee['status'] === 'A') {
                $student = \App\Models\Student::find($absentee['student_id']);
                $currentMonth = now()->month;
                $currentYear = now()->year;
                
                $totalAlpha = \App\Models\Attendance::where('student_id', $student->id)
                    ->where('status', 'A')
                    ->whereMonth('created_at', $currentMonth)
                    ->whereYear('created_at', $currentYear)
                    ->count();

                if ($totalAlpha >= 3) {
                    $admins = \App\Models\User::where('role', \App\Enums\UserRole::SUPER_ADMIN)->get();
                    \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\StudentAlphaAlert($student, $totalAlpha, $jadwal->classroom));
                }
            }
        }

        return redirect()->route('guru.dashboard')->with('success', 'Jurnal & Absensi Individu berhasil disimpan!');
    }

    // 3. Fungsi untuk menampilkan form edit jurnal
    public function edit($id)
    {
        $jurnal = Journal::with(['schedule.subject', 'schedule.classroom.students', 'attendances'])->findOrFail($id);

        // Pastikan jurnal ini milik guru yang sedang login
        if ($jurnal->schedule->user_id !== auth()->id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        // Cek apakah jurnal masih boleh diedit (Cutoff atau Approved Request)
        if (!$jurnal->isEditable()) {
            return redirect()->route('guru.journal.index')->with('error', 'Masa pengeditan jurnal ini telah berakhir.');
        }

        $jadwal = $jurnal->schedule;
        $students = $jadwal->classroom->students()->orderBy('name', 'asc')->get();
        $attendances = $jurnal->attendances->pluck('status', 'student_id')->toArray();

        return view('guru.journal.edit', compact('jurnal', 'jadwal', 'students', 'attendances'));
    }

    // 4. Fungsi untuk memproses update jurnal
    public function update(Request $request, $id)
    {
        $jurnal = Journal::findOrFail($id);

        if ($jurnal->schedule->user_id !== auth()->id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if (!$jurnal->isEditable()) {
            return redirect()->route('guru.journal.index')->with('error', 'Gagal memperbarui. Masa pengeditan telah berakhir.');
        }

        $request->validate([
            'theme'               => 'nullable|string|max:255',
            'sub_theme'           => 'nullable|string|max:255',
            'meeting_number'      => 'nullable|integer|min:1',
            'main_material'          => 'required|string',
            'learning_objectives'    => 'nullable|string',
            'teaching_methods'       => 'nullable|string',
            'teaching_models'        => 'nullable|string',
            'deep_learning_approach' => 'nullable|string',
            'learning_reflection'    => 'nullable|string',
            'learning_activity'      => 'nullable|string',
            'learning_assessment'    => 'nullable|string',
            'notes'               => 'nullable|string',
            'photo'               => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'attendances'         => 'required|array'
        ]);

        // Proses Photo (Opsional saat update)
        $photoPath = $jurnal->photo;
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($jurnal->photo && file_exists(public_path($jurnal->photo))) {
                @unlink(public_path($jurnal->photo));
            }

            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/activities'), $filename);
            $photoPath = 'storage/activities/' . $filename;
        }

        // Hitung rincian absensi baru
        $sickCount = 0; $permitCount = 0; $alphaCount = 0;
        $absentees = [];

        foreach ($request->attendances as $studentId => $status) {
            if ($status === 'S') { $sickCount++; $absentees[] = ['student_id' => $studentId, 'status' => 'S']; }
            elseif ($status === 'I') { $permitCount++; $absentees[] = ['student_id' => $studentId, 'status' => 'I']; }
            elseif ($status === 'A') { $alphaCount++; $absentees[] = ['student_id' => $studentId, 'status' => 'A']; }
        }

        // Update Jurnal
        $jurnal->update([
            'theme'               => $request->theme,
            'sub_theme'           => $request->sub_theme,
            'meeting_number'      => $request->meeting_number,
            'main_material'       => $request->main_material,
            'learning_objectives'    => $request->learning_objectives,
            'teaching_methods'       => $request->teaching_methods,
            'teaching_models'        => $request->teaching_models,
            'deep_learning_approach' => $request->deep_learning_approach,
            'learning_reflection'    => $request->learning_reflection,
            'learning_activity'   => $request->learning_activity,
            'learning_assessment' => $request->learning_assessment,
            'student_sick'        => $sickCount,
            'student_permit'      => $permitCount,
            'student_alpha'       => $alphaCount,
            'topic'               => $request->main_material,
            'notes'               => $request->notes,
            'photo'               => $photoPath,
            'status'              => 'Submitted' // Reset status ke Submitted jika sebelumnya Rejected/Draft
        ]);

        // Update Absensi (Hapus yang lama then re-insert)
        $jurnal->attendances()->delete();
        foreach ($absentees as $absentee) {
            \App\Models\Attendance::create([
                'journal_id' => $jurnal->id,
                'student_id' => $absentee['student_id'],
                'status'     => $absentee['status']
            ]);
        }

        return redirect()->route('guru.journal.index')->with('success', 'Jurnal berhasil diperbarui!');
    }
}