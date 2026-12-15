<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::query()->orderBy('sort')->get()]);
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeImage($request, 'image', 'projects');
        Project::create($data);

        return redirect()->route('admin.projects.index')->with('status', 'Projeto criado.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeImage($request, 'image', 'projects', $project->image_path);
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Projeto atualizado.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return back()->with('status', 'Projeto removido.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'tags' => ['nullable', 'string', 'max:300'],
            'url' => ['nullable', 'url', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        unset($data['image']);
        $data['tags'] = $this->tags($data['tags'] ?? null);
        $data['sort'] ??= 0;

        return $data;
    }
}
