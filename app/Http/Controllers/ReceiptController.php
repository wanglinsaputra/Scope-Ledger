<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ReceiptController extends Controller
{
    public function show(string $token)
    {
        $project = Project::with('logItems', 'user')->where('token', $token)->firstOrFail();

        $watermark = ! $project->user->isPro() || $project->watermark_enabled;

        $rate = (float) $project->rate;

        $extra = $project->logItems->where('scope', 'extra');
        $extraHours = $extra->sum('hours');
        $extraAmount = $extra->sum(function ($item) use ($rate) {
            return $item->amount ?? ($item->hours * $rate);
        });

        return view('receipt', [
            'project' => $project,
            'currency' => $project->currency,
            'rate' => $rate,
            'items' => $project->logItems,
            'watermark' => $watermark,
            'totals' => [
                'extraHours' => $extraHours,
                'extraAmount' => $extraAmount,
            ],
        ]);
    }
}