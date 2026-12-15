<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Profile;
use App\Models\ProfileVisit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $days = ProfileVisit::lastDays(30);

        return view('dashboard', [
            'profile' => Profile::current(),
            'days' => $days,
            'views' => array_sum(array_column($days, 'count')),
            'unread' => Lead::query()->whereNull('read_at')->count(),
            'leads' => Lead::query()->latest()->limit(5)->get(),
            'likes' => (int) Post::query()->sum('likes'),
            'comments' => Comment::query()->count(),
        ]);
    }
}
