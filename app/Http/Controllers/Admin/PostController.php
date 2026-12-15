<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.posts.index', ['posts' => Post::query()->withCount('allComments')->orderBy('type')->orderBy('sort')->get()]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['type' => 'post', 'published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeImage($request, 'image', 'posts');
        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', 'Post criado.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post->load('allComments')]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeImage($request, 'image', 'posts', $post->image_path);
        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', 'Post atualizado.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('status', 'Post removido.');
    }

    public function destroyComment(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('status', 'Comentário removido.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'in:post,reel'],
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:2000'],
            'likes' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        unset($data['image']);
        $data['published'] = $request->boolean('published');
        $data['likes'] ??= 0;
        $data['sort'] ??= 0;

        return $data;
    }
}
