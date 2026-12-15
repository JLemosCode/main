<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::query()->orderBy('category')->orderBy('sort')->get()]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['category' => 'dev', 'icon' => 'code'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validated($request));

        return redirect()->route('admin.services.index')->with('status', 'Serviço criado.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request));

        return redirect()->route('admin.services.index')->with('status', 'Serviço atualizado.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('status', 'Serviço removido.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', 'in:dev,design'],
            'icon' => ['required', Rule::in(Service::ICONS)],
            'title' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string', 'max:300'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['tags'] = $this->tags($data['tags'] ?? null);
        $data['sort'] ??= 0;

        return $data;
    }
}
