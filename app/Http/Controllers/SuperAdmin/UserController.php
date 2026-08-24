<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. Menampilkan Daftar Guru (Read)
    public function index(Request $request)
    {
        $per_page = $request->get('per_page', 10);
        $search = $request->get('search');

        $gurus = User::where('role', \App\Enums\UserRole::GURU)
            ->when($search, function($query) use ($search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->paginate($per_page)
            ->withQueryString();

        return view('superadmin.users.index', compact('gurus', 'per_page', 'search'));
    }

    // 2. Menampilkan Form Tambah Guru Baru (Create)
    public function create()
    {
        return view('superadmin.users.create');
    }

    // 3. Memproses Penyimpanan Data ke Database (Store)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ], [
            // Pesan error custom (Opsional agar lebih user-friendly)
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'password.min' => 'Password minimal harus 8 karakter.'
        ]);

        // Simpan ke database
        User::forceCreate([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => \App\Enums\UserRole::GURU, // Otomatis diset sebagai guru
        ]);

        // Kembalikan ke halaman daftar guru dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit (Edit)
    public function edit($id)
    {
        // Cari data guru berdasarkan ID. Jika tidak ada, tampilkan error 404.
        $guru = User::findOrFail($id);

        return view('superadmin.users.edit', compact('guru'));
    }

    // 5. Memproses Perubahan Data (Update)
    public function update(Request $request, $id)
    {
        $guru = User::findOrFail($id);

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            // PENTING: Email harus unik, TAPI abaikan jika itu email miliknya sendiri
            'email' => 'required|string|email|max:255|unique:users,email,' . $guru->id,
            'password' => 'nullable|string|min:8', // Password opsional (nullable) saat diedit
        ]);

        // Update data nama dan email
        $guru->name = $request->name;
        $guru->email = $request->email;

        // Cek apakah kolom password diisi? Jika ya, ganti password lama.
        if ($request->filled('password')) {
            $guru->password = Hash::make($request->password);
        }

        // Simpan perubahan ke database
        $guru->save();

        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil diperbarui!');
    }

    // 6. Menghapus Data (Delete)
    public function destroy($id)
    {
        $guru = User::findOrFail($id);

        // Hapus dari database
        $guru->delete();

        return redirect()->route('admin.users.index')->with('success', 'Data Guru berhasil dihapus dari sistem!');
    }
    // 7. Mengaktifkan/Menonaktifkan Akun (Toggle Status)
    public function toggleStatus($id)
    {
        $guru = User::findOrFail($id);
        
        // Balikkan status is_active
        $guru->is_active = !$guru->is_active;
        $guru->save();

        $statusLabel = $guru->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.users.index')->with('success', "Akun guru {$guru->name} berhasil {$statusLabel}!");
    }

    // 8. Hapus Massal (Bulk Delete)
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id'
        ]);

        User::whereIn('id', $request->ids)->delete();

        return back()->with('success', count($request->ids) . ' data guru berhasil dihapus secara massal.');
    }
}