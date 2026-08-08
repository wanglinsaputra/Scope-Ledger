<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LogItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UpgradeController;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Landing', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('home');

Route::get('/receipt/{token}', [ReceiptController::class, 'show'])->name('receipt.show');

Route::get('/terms', fn () => Inertia::render('Terms'))->name('terms');
Route::get('/privacy', fn () => Inertia::render('Privacy'))->name('privacy');

Route::post('/payments/webhook/nowpayments', [UpgradeController::class, 'webhook'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
    ->name('payments.webhook');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        ['loc' => url('/'), 'priority' => '1.0'],
        ['loc' => url('/terms'), 'priority' => '0.2'],
        ['loc' => url('/privacy'), 'priority' => '0.2'],
        ['loc' => url('/login'), 'priority' => '0.3'],
        ['loc' => url('/register'), 'priority' => '0.3'],
    ]);

    $future = Project::query()->select('token', 'updated_at')->get();
    foreach ($future as $p) {
        $urls->push([
            'loc' => url('/receipt/'.$p->token),
            'priority' => '0.5',
        ]);
    }

    return response(
        view('sitemap', ['urls' => $urls])->render(),
        200,
        ['Content-Type' => 'application/xml'],
    );
})->name('sitemap');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return Inertia::render('Dashboard', [
            'projects' => $request->user()->projects()
                ->withCount('logItems')
                ->orderBy('updated_at', 'desc')
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    Route::resource('projects', ProjectController::class)->except(['create', 'edit']);
    Route::post('/projects/{project}/log-items', [LogItemController::class, 'store'])
        ->name('log-items.store');
    Route::patch('/projects/{project}/log-items/{logItem}', [LogItemController::class, 'update'])
        ->name('log-items.update');
    Route::delete('/projects/{project}/log-items/{logItem}', [LogItemController::class, 'destroy'])
        ->name('log-items.destroy');
    Route::post('/projects/{project}/log-items/{logItem}/toggle', [ProjectController::class, 'toggleScope'])
        ->name('log-items.toggle');
    Route::post('/projects/{project}/watermark', [ProjectController::class, 'toggleWatermark'])
        ->name('projects.watermark');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/upgrade', [UpgradeController::class, 'index'])->name('upgrade.index');
    Route::post('/upgrade/checkout', [UpgradeController::class, 'checkout'])->name('upgrade.checkout');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';