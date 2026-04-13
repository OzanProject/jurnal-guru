<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JournalEditRequest;
use Carbon\Carbon;

class EditRequestController extends Controller
{
    // Menampilkan daftar permintaan edit jurnal
    public function index()
    {
        $requests = JournalEditRequest::with(['journal.schedule.user', 'journal.schedule.subject', 'journal.schedule.classroom'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('kepsek.edit_requests.index', compact('requests'));
    }

    // Menyetujui permintaan (Berikan waktu 24 jam)
    public function approve($id)
    {
        $request = JournalEditRequest::findOrFail($id);
        
        $request->update([
            'status' => 'approved',
            'expires_at' => Carbon::now()->addHours(24)
        ]);

        return back()->with('success', 'Permintaan edit disetujui. Guru memiliki waktu 24 jam untuk melakukan perubahan.');
    }

    // Menolak permintaan
    public function reject($id)
    {
        $request = JournalEditRequest::findOrFail($id);
        
        $request->update([
            'status' => 'rejected',
            'expires_at' => null
        ]);

        return back()->with('warning', 'Permintaan edit ditolak.');
    }
}
