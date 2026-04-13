<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderBy('name', 'desc')->get();
        return view('superadmin.academic_years.index', compact('years'));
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
}