<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $data['gallery'] = $this->gallery($request);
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
        $data['gallery'] = $this->gallery($request, $project->gallery ?? []);
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Projeto atualizado.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return back()->with('status', 'Projeto removido.');
    }

    /** Capturas de tela: novas imagens entram no fim; "limpar" remove todas. */
    private function gallery(Request $request, array $old = []): array
    {
        if ($request->boolean('clear_gallery')) {
            foreach ($old as $g) {
                if (! str_starts_with($g, 'images/') && ! str_starts_with($g, 'http')) {
                    Storage::disk('public')->delete($g);
                }
            }
            $old = [];
        }
        foreach ((array) $request->file('gallery', []) as $file) {
            $old[] = $file->store('projects', 'public');
        }

        return array_values($old);
    }

    private function lines(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $value))));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:140'],
            'category' => ['nullable', 'string', 'max:40'],
            'year' => ['nullable', 'digits:4'],
            'client' => ['nullable', 'string', 'max:80'],
            'role' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:1000'],
            'body' => ['nullable', 'string', 'max:6000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'stack' => ['nullable', 'string', 'max:300'],
            'accent' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'gallery.*' => ['nullable', 'image', 'max:4096'],
            'tags' => ['nullable', 'string', 'max:300'],
            'url' => ['nullable', 'url', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        unset($data['image'], $data['gallery']);
        $data['tags'] = $this->tags($data['tags'] ?? null);
        $data['stack'] = $this->tags($data['stack'] ?? null);
        $data['features'] = $this->lines($data['features'] ?? null);
        $data['sort'] ??= 0;

        return $data;
    }
}
