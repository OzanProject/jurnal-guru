<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function index(Request $request)
    {
        $per_page = $request->get('per_page', 10);
        $search = $request->get('search');

        $levels = Level::when($search, function($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate($per_page)
            ->withQueryString();

        return view('superadmin.levels.index', compact('levels', 'per_page', 'search'));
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

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:levels,id'
        ]);

        Level::whereIn('id', $request->ids)->delete();

        return back()->with('success', count($request->ids) . ' tingkatan berhasil dihapus secara massal.');
    }
}