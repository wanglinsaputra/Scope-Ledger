<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    @vite(['resources/css/app.css'])
</head>
<body class="bg-paper text-ink">
    <main class="flex min-h-screen flex-col items-center justify-center px-6 text-center">
        <p class="font-mono text-[11px] uppercase tracking-[0.3em] text-ink/50">{{ $label }}</p>
        <h1 class="mt-4 text-6xl font-semibold tracking-tight sm:text-7xl">{!! $code !!}</h1>
        <p class="mt-4 max-w-md text-pretty text-lg text-ink/60">{{ $message }}</p>
        <a href="/" class="mt-8 inline-flex items-center gap-2 rounded-full bg-ink px-7 py-3 text-[15px] font-medium text-paper shadow-sm transition hover:bg-ink/85">
            {{ __('errors.back_home') }}
        </a>
        <div class="mt-12 w-full max-w-[240px]" aria-hidden="true">
            <div class="perf"></div>
        </div>
    </main>
</body>
</html>