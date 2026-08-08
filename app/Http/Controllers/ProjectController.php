<?php

namespace App\Http\Controllers;

use App\Models\LogItem;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Projects/Index', [
            'projects' => $request->user()->projects()
                ->withCount('logItems')
                ->orderBy('updated_at', 'desc')
                ->get(),
            'currencies' => array_keys(config('currencies')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'client_name' => 'nullable|string|max:255',
            'currency' => ['required', Rule::in(array_keys(config('currencies')))],
            'rate' => 'required|numeric|min:0|max:9999999999',
        ]);

        $project = $request->user()->projects()->create($data);

        return Redirect::route('projects.show', $project->id);
    }

    public function show(Request $request, Project $project): Response
    {
        $this->authorize('view', $project);

        return Inertia::render('Projects/Show', [
            'project' => $project->load('logItems'),
            'currencies' => array_keys(config('currencies')),
            'isPro' => $request->user()->isPro(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'client_name' => 'nullable|string|max:255',
            'currency' => ['required', Rule::in(array_keys(config('currencies')))],
            'rate' => 'required|numeric|min:0|max:9999999999',
        ]);

        $project->update($data);

        return Redirect::back();
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return Redirect::route('projects.index');
    }

    public function toggleScope(Request $request, Project $project, LogItem $logItem): RedirectResponse
    {
        $this->authorize('update', $project);

        abort_unless($logItem->project_id === $project->id, 404);

        $logItem->update([
            'scope' => $logItem->scope === 'extra' ? 'in-scope' : 'extra',
        ]);

        return Redirect::back();
    }

    public function toggleWatermark(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        abort_unless($request->user()->isPro(), 403, 'Watermark removal requires the Pro plan.');

        $project->update([
            'watermark_enabled' => ! $project->watermark_enabled,
        ]);

        return Redirect::back();
    }
}