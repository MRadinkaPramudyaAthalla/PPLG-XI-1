<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClassProfileController extends Controller
{
    public function edit(): View
    {
        $profile = ClassProfile::first() ?? new ClassProfile();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_name'       => ['required', 'string', 'max:255'],
            'academic_year'    => ['required', 'string', 'max:20'],
            'homeroom_teacher' => ['nullable', 'string', 'max:255'],
            'motto'            => ['nullable', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'logo'             => ['nullable', 'image', 'max:2048'],
            'banner'           => ['nullable', 'image', 'max:5120'],
        ]);

        $profile = ClassProfile::first() ?? new ClassProfile();

        if ($request->hasFile('logo')) {
            if ($profile->logo_path) Storage::disk('public')->delete($profile->logo_path);
            $data['logo_path'] = $request->file('logo')->store('profiles', 'public');
        }
        if ($request->hasFile('banner')) {
            if ($profile->banner_path) Storage::disk('public')->delete($profile->banner_path);
            $data['banner_path'] = $request->file('banner')->store('profiles', 'public');
        }

        unset($data['logo'], $data['banner']);
        $profile->fill($data)->save();

        return back()->with('success', 'Profil kelas berhasil diperbarui!');
    }
}
