<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        return view('superadmin.settings.index');
    }

    public function update(Request $request)
    {
        $appSettings = Setting::pluck('value', 'key')->all();
        $data = $request->except('_token');

        // Handle Upload Logo
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if (isset($appSettings['logo']) && $appSettings['logo']) {
                $oldLogo = str_replace('storage/', '', $appSettings['logo']);
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('logo')->store('brand', 'public');
            $data['logo'] = 'storage/' . $path;
        }

        // Handle Upload Tanda Tangan Kepala Sekolah
        if ($request->hasFile('headmaster_signature')) {
            // Hapus tanda tangan lama jika ada
            if (isset($appSettings['headmaster_signature']) && $appSettings['headmaster_signature']) {
                $oldSig = str_replace('storage/', '', $appSettings['headmaster_signature']);
                Storage::disk('public')->delete($oldSig);
            }
            $path = $request->file('headmaster_signature')->store('signatures', 'public');
            $data['headmaster_signature'] = 'storage/' . $path;
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}