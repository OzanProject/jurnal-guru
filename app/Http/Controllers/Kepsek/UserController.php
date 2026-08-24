<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Menampilkan daftar guru untuk pemantauan oleh Kepala Sekolah
        $gurus = User::where('role', \App\Enums\UserRole::GURU)
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('kepsek.users.index', compact('gurus'));
    }
}
