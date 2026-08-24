<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KepsekManageController extends Controller
{
    public function index()
    {
        $kepseks = User::where('role', \App\Enums\UserRole::KEPSEK)->orderBy('name', 'asc')->get();
        return view('superadmin.kepsek.index', compact('kepseks'));
    }

    public function create()
    {
        return view('superadmin.kepsek.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => \App\Enums\UserRole::KEPSEK,
        ];

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars', 'public');
            $data['photo'] = 'storage/' . $path;
        }

        User::forceCreate($data);

        return redirect()->route('admin.kepsek-manage.index')->with('success', 'Akun Kepala Sekolah berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kepsek = User::findOrFail($id);
        return view('superadmin.kepsek.edit', compact('kepsek'));
    }

    public function update(Request $request, $id)
    {
        $kepsek = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $kepsek->id,
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($kepsek->photo) {
                Storage::disk('public')->delete(str_replace('storage/', '', $kepsek->photo));
            }

            $path = $request->file('photo')->store('avatars', 'public');
            $data['photo'] = 'storage/' . $path;
        }

        $kepsek->update($data);

        return redirect()->route('admin.kepsek-manage.index')->with('success', 'Akun Kepala Sekolah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kepsek = User::findOrFail($id);

        if ($kepsek->photo) {
            Storage::disk('public')->delete(str_replace('storage/', '', $kepsek->photo));
        }

        $kepsek->delete();

        return redirect()->route('admin.kepsek-manage.index')->with('success', 'Akun Kepala Sekolah berhasil dihapus!');
    }
}
