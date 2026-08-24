<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use Carbon\Carbon;

class VerificationController extends Controller
{
    // 1. Menampilkan daftar jurnal yang butuh verifikasi
    public function index(Request $request)
    {
        $status = $request->get('status', 'Submitted'); // Default lihat yang baru masuk

        $jurnals = Journal::with(['schedule.user', 'schedule.subject', 'schedule.classroom'])
            ->when($status, function($query) use ($status) {
                return $query->where('status', $status);
            })
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('kepsek.verification.index', compact('jurnals', 'status'));
    }

    // 2. Fungsi Setujui (Verify)
    public function approve($id)
    {
        $jurnal = Journal::findOrFail($id);
        
        $jurnal->update([
            'status' => 'Reviewed', // Kami gunakan Reviewed sebagai 'Verified'
            'verified_at' => now(),
            'feedback' => null // Hapus feedback jika sebelumnya pernah ditolak
        ]);

        \App\Models\ActivityLog::record('VERIFY_JOURNAL', 'Menyetujui jurnal guru: ' . ($jurnal->schedule->user->name ?? 'Unknown'));

        return back()->with('success', 'Jurnal dari ' . $jurnal->schedule->user->name . ' berhasil diverifikasi.');
    }

    // 3. Fungsi Tolak (Reject)
    public function reject(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'required|string|max:500'
        ]);

        $jurnal = Journal::findOrFail($id);

        $jurnal->update([
            'status' => 'Draft', // Kembalikan ke Draft agar bisa diedit guru
            'feedback' => $request->feedback,
            'verified_at' => null
        ]);

        \App\Models\ActivityLog::record('REJECT_JOURNAL', 'Menolak jurnal guru: ' . ($jurnal->schedule->user->name ?? 'Unknown'));

        return back()->with('warning', 'Jurnal ditolak. Guru akan menerima feedback untuk memperbaikinya.');
    }
}
