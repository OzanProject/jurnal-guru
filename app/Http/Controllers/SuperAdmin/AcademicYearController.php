<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index(Request $request)
    {
        $per_page = $request->get('per_page', 10);
        $search = $request->get('search');

        $years = AcademicYear::when($search, function($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('semester', 'like', "%{$search}%");
            })
            ->orderBy('name', 'desc')
            ->paginate($per_page)
            ->withQueryString();

        return view('superadmin.academic_years.index', compact('years', 'per_page', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'semester' => 'required|in:Ganjil,Genap'
        ]);

        AcademicYear::create($request->all());
        return back()->with('success', 'Tahun Ajaran berhasil ditambah!');
    }

    public function activate($id)
    {
        // 1. Matikan semua yang aktif
        AcademicYear::where('is_active', true)->update(['is_active' => false]);

        // 2. Aktifkan yang dipilih
        $year = AcademicYear::findOrFail($id);
        $year->update(['is_active' => true]);

        return back()->with('success', "Tahun Ajaran $year->name ($year->semester) sekarang Aktif!");
    }

    public function destroy($id)
    {
        AcademicYear::findOrFail($id)->delete();
        return back()->with('success', 'Tahun Ajaran dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:academic_years,id'
        ]);

        AcademicYear::whereIn('id', $request->ids)->delete();

        return back()->with('success', count($request->ids) . ' tahun ajaran berhasil dihapus secara massal.');
    }
}