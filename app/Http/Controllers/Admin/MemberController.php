<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::orderByDesc('is_officer')
            ->orderBy('officer_order')
            ->orderBy('name')
            ->get();

        return view('admin.members.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.members.form', ['member' => new Member()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['is_officer'] = $request->boolean('is_officer');

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('members', 'public');
        }

        Member::create($data);
        return redirect()->route('admin.members.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(Member $member): View
    {
        return view('admin.members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $this->validateMember($request, $member);
        $data['is_officer'] = $request->boolean('is_officer');

        if ($request->hasFile('photo')) {
            if ($member->photo_path) Storage::disk('public')->delete($member->photo_path);
            $data['photo_path'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($data);
        return redirect()->route('admin.members.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->photo_path) Storage::disk('public')->delete($member->photo_path);
        $member->delete();
        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    private function validateMember(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'student_id'    => ['nullable', 'string', 'max:50', 'unique:members,student_id,' . ($member?->id ?? 'NULL')],
            'position'      => ['required', 'string', 'max:100'],
            'officer_order' => ['required', 'integer', 'min:0', 'max:999'],
            'instagram'     => ['nullable', 'string', 'max:100'],
            'quote'         => ['nullable', 'string', 'max:255'],
            'photo'         => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
