<?php

namespace App\Http\Controllers;

use App\Models\Highlight;
use App\Models\Post;
use App\Models\Profile;
use App\Models\ProfileVisit;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View|Response
    {
        // Agentes que pedem "Accept: text/markdown" recebem a versão leve da página.
        if ($request->prefers(['text/html', 'text/markdown']) === 'text/markdown') {
            return app(AgentController::class)->markdownResponse();
        }

        if (! $request->session()->has('visited_at')) {
            ProfileVisit::record();
            $request->session()->put('visited_at', now()->toDateTimeString());
        }

        $profile = Profile::current();
        $liked = $request->session()->get('liked_posts', []);

        $posts = Post::published()->withCount('comments')->get();

        $highlights = Highlight::query()->orderBy('sort')->with('slides')->get()
            ->map(fn (Highlight $h) => [
                'slug' => $h->slug,
                'name' => $h->name,
                'icon' => $h->icon_url,
                'color' => $h->color,
                'visible' => $h->visible,
                'slides' => $h->slides->map(fn ($s) => ['title' => $s->title, 'body' => $s->body])->all(),
            ]);

        $views = array_sum(array_column(ProfileVisit::lastDays(30), 'count'));

        return view('home', [
            'profile' => $profile,
            'panel' => [
                'handle' => $profile->handle,
                'followers' => $profile->followers,
                'following' => $request->session()->get('following', false),
                'views' => $views,
                'keyword' => $profile->dm_keyword,
                'posts' => $posts->where('type', 'post')->values()->map->toCard($liked),
                'reels' => $posts->where('type', 'reel')->values()->map->toCard($liked),
                'highlights' => $highlights,
                'avatar' => $profile->avatar_url,
            ],
            'postCount' => $posts->count(),
            'devServices' => Service::query()->where('category', 'dev')->orderBy('sort')->get(),
            'designServices' => Service::query()->where('category', 'design')->orderBy('sort')->get(),
            'projects' => Project::query()->orderBy('sort')->get(),
        ]);
    }
}
