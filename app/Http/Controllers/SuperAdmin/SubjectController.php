<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $per_page = $request->get('per_page', 10);
        $search = $request->get('search');

        $subjects = Subject::with('level')
            ->when($search, function($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate($per_page)
            ->withQueryString();

        return view('superadmin.subjects.index', compact('subjects', 'per_page', 'search'));
    }

    public function create()
    {
        $levels = \App\Models\Level::all(); // Ambil data level dari DB
        return view('superadmin.subjects.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|in:SD,SMP,SMA/SMK,PKBM,Umum',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $levels = \App\Models\Level::all();
        return view('superadmin.subjects.edit', compact('subject', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'level_id' => 'required|exists:levels,id', // Sesuai dengan name di select form
        ]);

        $subject->update([
            'name' => $request->name,
            'level_id' => $request->level_id,
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:subjects,id'
        ]);

        Subject::whereIn('id', $request->ids)->delete();

        return back()->with('success', count($request->ids) . ' mata pelajaran berhasil dihapus secara massal.');
    }
}