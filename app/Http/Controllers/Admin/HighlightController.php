<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Highlight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HighlightController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.highlights.index', ['highlights' => Highlight::query()->withCount('slides')->orderBy('sort')->get()]);
    }

    public function create(): View
    {
        return view('admin.highlights.form', ['highlight' => new Highlight(['color' => '#ff8a2a', 'visible' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['icon_path'] = $this->storeImage($request, 'icon', 'highlights');
        $highlight = Highlight::create($data);
        $this->syncSlides($highlight, $request->input('slides'));

        return redirect()->route('admin.highlights.index')->with('status', 'Destaque criado.');
    }

    public function edit(Highlight $highlight): View
    {
        return view('admin.highlights.form', ['highlight' => $highlight->load('slides')]);
    }

    public function update(Request $request, Highlight $highlight): RedirectResponse
    {
        $data = $this->validated($request, $highlight);
        $data['icon_path'] = $this->storeImage($request, 'icon', 'highlights', $highlight->icon_path);
        $highlight->update($data);
        $this->syncSlides($highlight, $request->input('slides'));

        return redirect()->route('admin.highlights.index')->with('status', 'Destaque atualizado.');
    }

    public function destroy(Highlight $highlight): RedirectResponse
    {
        $highlight->delete();

        return back()->with('status', 'Destaque removido.');
    }

    private function validated(Request $request, ?Highlight $highlight = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:30'],
            'slug' => ['nullable', 'alpha_dash', 'max:40', Rule::unique('highlights', 'slug')->ignore($highlight)],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'icon' => ['nullable', 'image', 'max:2048'],
            'slides' => ['nullable', 'string', 'max:6000'],
        ]);
        unset($data['icon'], $data['slides']);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['visible'] = $request->boolean('visible');
        $data['sort'] ??= 0;

        return $data;
    }

    /** Uma linha por slide: "Título | texto". */
    private function syncSlides(Highlight $highlight, ?string $text): void
    {
        $highlight->slides()->delete();
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
        foreach ($lines as $i => $line) {
            [$title, $body] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            $highlight->slides()->create(['title' => $title, 'body' => $body, 'sort' => $i]);
        }
    }
}
