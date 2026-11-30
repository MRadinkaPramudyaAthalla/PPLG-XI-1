<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Schedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'members' => Member::count(),
            'schedules' => Schedule::count(),
            'announcements' => Announcement::count(),
            'published_announcements' => Announcement::where('is_published', true)->count(),
            'galleries' => Gallery::count(),
        ];

        $recentAnnouncements = Announcement::with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAnnouncements'));
    }
}
