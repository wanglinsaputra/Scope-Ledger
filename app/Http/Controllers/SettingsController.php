<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('Settings', [
            'currencies' => array_keys(config('currencies')),
            'locales' => [
                ['code' => 'en', 'name' => 'English'],
                ['code' => 'id', 'name' => 'Bahasa Indonesia'],
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'currency' => ['required', Rule::in(array_keys(config('currencies')))],
            'locale' => ['required', Rule::in(['en', 'id'])],
        ]);

        $request->user()->update([
            'currency' => $data['currency'],
            'locale' => strtolower(explode('-', explode('_', $data['locale'])[0])[0]),
        ]);

        return Redirect::back();
    }
}