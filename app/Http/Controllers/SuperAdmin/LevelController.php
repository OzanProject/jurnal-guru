<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::orderBy('name', 'asc')->get();
        return view('superadmin.levels.index', compact('levels'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:levels,name']);
        Level::create($request->all());
        return back()->with('success', 'Tingkatan berhasil ditambah!');
    }

    public function destroy($id)
    {
        Level::findOrFail($id)->delete();
        return back()->with('success', 'Tingkatan dihapus!');
    }
}