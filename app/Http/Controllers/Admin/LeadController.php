<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(): View
    {
        return view('admin.leads.index', ['leads' => Lead::query()->latest()->paginate(20)]);
    }

    public function show(Lead $lead): View
    {
        $lead->read_at ??= now();
        $lead->save();

        return view('admin.leads.show', compact('lead'));
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('status', 'Contato removido.');
    }
}
