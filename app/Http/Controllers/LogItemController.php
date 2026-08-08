<?php

namespace App\Http\Controllers;

use App\Models\LogItem;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class LogItemController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'scope' => 'required|in:extra,in-scope',
            'hours' => 'nullable|numeric|min:0|max:9999',
            'amount' => 'nullable|numeric|min:0|max:9999999999',
            'date' => 'required|date',
        ]);

        $project->logItems()->create($data);

        return Redirect::back();
    }

    public function update(Request $request, Project $project, LogItem $logItem): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($logItem->project_id === $project->id, 404);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'scope' => 'required|in:extra,in-scope',
            'hours' => 'nullable|numeric|min:0|max:9999',
            'amount' => 'nullable|numeric|min:0|max:9999999999',
            'date' => 'required|date',
        ]);

        $logItem->update($data);

        return Redirect::back();
    }

    public function destroy(Request $request, Project $project, LogItem $logItem): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($logItem->project_id === $project->id, 404);

        $logItem->delete();

        return Redirect::back();
    }
}