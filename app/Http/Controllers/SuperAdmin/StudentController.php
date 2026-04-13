<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;
use App\Imports\StudentImport;
use App\Exports\StudentTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    // Method untuk mengunduh template Excel import murid (Dinamis per Kelas)
    public function downloadTemplate($classroom_id = null)
    {
        $className = "";
        if ($classroom_id) {
            $classroom = Classroom::find($classroom_id);
            if ($classroom) {
                $className = "_" . str_replace([' ', '/', '\\'], '_', $classroom->name);
            }
        }

        $fileName = 'Template_Import_Murid' . $className . '.xlsx';
        return Excel::download(new StudentTemplateExport($classroom_id), $fileName);
    }

    // 1. Tampilkan Daftar Murid
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('name', 'asc')->get();
        $classroom_id = $request->get('classroom_id');

        $students = Student::with('classroom')
            ->when($classroom_id, function($query) use ($classroom_id) {
                return $query->where('classroom_id', $classroom_id);
            })
            ->orderBy('name', 'asc')
            ->paginate(20);

        return view('superadmin.students.index', compact('students', 'classrooms', 'classroom_id'));
    }

    // 2. Simpan Murid Manual
    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'name'         => 'required|string|max:255',
            'gender'       => 'required|in:L,P',
            'nis'          => 'nullable|unique:students,nis',
            'nisn'         => 'nullable|unique:students,nisn',
        ]);

        Student::create($request->all());

        return back()->with('success', 'Data murid berhasil ditambahkan.');
    }

    // 3. Update Data Murid
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'name'         => 'required|string|max:255',
            'gender'       => 'required|in:L,P',
            'nis'          => 'nullable|unique:students,nis,' . $id,
            'nisn'         => 'nullable|unique:students,nisn,' . $id,
        ]);

        $student->update($request->all());

        return back()->with('success', 'Data murid berhasil diperbarui.');
    }

    // 4. Hapus Murid
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return back()->with('success', 'Data murid berhasil dihapus.');
    }

    // 5. Import dari Excel
    public function import(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new StudentImport($request->classroom_id), $request->file('file'));
            return back()->with('success', 'Data murid berhasil diimport dari Excel.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
