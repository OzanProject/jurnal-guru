<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::orderBy('name', 'asc')->paginate(10);
        return view('superadmin.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('superadmin.classrooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:classrooms,name',
        ], [
            'name.unique' => 'Nama kelas ini sudah ada di sistem.',
        ]);

        Classroom::create($request->all());

        return redirect()->route('admin.classrooms.index')->with('success', 'Ruang kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $classroom = Classroom::findOrFail($id);
        return view('superadmin.classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);

        $request->validate([
            // Abaikan aturan unique untuk kelas ini sendiri saat di-edit
            'name' => 'required|string|max:255|unique:classrooms,name,' . $classroom->id,
        ]);

        $classroom->update($request->all());

        return redirect()->route('admin.classrooms.index')->with('success', 'Ruang kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')->with('success', 'Ruang kelas berhasil dihapus!');
    }
}