<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ClassProfile;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $dayMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        $todayName = $dayMap[now()->format('l')] ?? 'Senin';

        $todaySchedules = Schedule::where('day', $todayName)
            ->orderBy('start_time')
            ->get();

        $announcements = Announcement::published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $galleries = Gallery::latest('event_date')
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'members' => Member::count(),
            'schedules' => Schedule::count(),
            'announcements' => Announcement::published()->count(),
            'galleries' => Gallery::count(),
        ];

        return view('public.home', compact('todayName', 'todaySchedules', 'announcements', 'galleries', 'stats'));
    }

    public function profile(): View
    {
        $profile = ClassProfile::first();
        $officers = Member::where('is_officer', true)
            ->orderBy('officer_order')
            ->orderBy('name')
            ->get();

        return view('public.profile', compact('profile', 'officers'));
    }

    public function members(Request $request): View
    {
        $query = Member::query();

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('student_id', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->string('filter')->toString() === 'pengurus') {
            $query->where('is_officer', true);
        }

        $members = $query->orderByDesc('is_officer')
            ->orderBy('officer_order')
            ->orderBy('name')
            ->get();

        return view('public.members', compact('members'));
    }

    public function schedules(): View
    {
        $groupedSchedules = Schedule::orderBy('start_time')
            ->get()
            ->groupBy('day');

        $days = Schedule::DAYS;

        return view('public.schedules', compact('groupedSchedules', 'days'));
    }

    public function announcements(Request $request): View
    {
        $query = Announcement::published()->with('user');

        if ($category = $request->string('category')->trim()->toString()) {
            $query->where('category', $category);
        }

        $announcements = $query->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Announcement::CATEGORIES;

        return view('public.announcements', compact('announcements', 'categories'));
    }

    public function announcementShow(string $slug): View
    {
        $announcement = Announcement::published()
            ->with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.announcement-show', compact('announcement'));
    }

    public function gallery(Request $request): View
    {
        $query = Gallery::query();

        if ($album = $request->string('album')->trim()->toString()) {
            $query->where('album', $album);
        }

        $galleries = $query->latest('event_date')->latest()->get();
        $albums = Gallery::select('album')->distinct()->orderBy('album')->pluck('album');

        return view('public.gallery', compact('galleries', 'albums'));
    }
}
