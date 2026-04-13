<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Models\JournalEditRequest;

class EditRequestController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        $journal = Journal::findOrFail($id);

        // Pastikan tidak ada pengajuan pending untuk jurnal ini
        $existingRequest = JournalEditRequest::where('journal_id', $id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Anda sudah memiliki permintaan edit yang sedang diproses.');
        }

        JournalEditRequest::create([
            'journal_id' => $id,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Permintaan edit berhasil dikirim. Menunggu persetujuan Kepala Sekolah.');
    }
}
