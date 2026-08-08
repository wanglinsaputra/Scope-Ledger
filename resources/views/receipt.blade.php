<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt — {{ $project->name }}</title>
    <meta name="description" content="Out-of-scope work record for {{ $project->name }}.">
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <link rel="canonical" href="{{ route('receipt.show', $project->token, true) }}">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Article",
        "headline": "Out-of-scope work record — {{ $project->name }}",
        "currency": "{{ $currency }}"
    }
    </script>
    @vite(['resources/css/app.css'])
    <style>
        html, body { background: #E9E6E0; }
        .perf { background-image: radial-gradient(circle at 10px 5px, transparent 0 6px, #F7F5F1 6px); background-size: 20px 12px; background-repeat: repeat-x; height: 12px; }
        @media print { body { background: white; } .no-print { display: none !important; } }
    </style>
</head>
<body class="text-ink">
    <main class="min-h-screen py-10 px-4 flex flex-col items-center justify-center print:py-0">
        <div class="w-full max-w-[420px]">
            <div class="perf no-print"></div>
            <div class="bg-paper shadow-receipt px-8 py-8 border-x border-ink/10 relative">
                @if ($watermark)
                    <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-sm select-none" aria-hidden="true">
                        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 -rotate-[-28deg] w-[140%] opacity-[0.06]">
                            <p class="text-center font-mono text-lg font-semibold tracking-[0.5em] text-ink whitespace-nowrap">SCOPE LEDGER</p>
                            <p class="mt-6 text-center font-mono text-lg font-semibold tracking-[0.5em] text-ink whitespace-nowrap">SCOPE LEDGER</p>
                        </div>
                    </div>
                @endif
                <header class="text-center border-b-2 border-dashed border-ink/30 pb-5 mb-6 relative">
                    <p class="font-mono text-xs tracking-[0.3em] text-ink/60 uppercase mb-1">Scope Ledger</p>
                    <h1 class="text-2xl font-semibold tracking-tight">{{ $project->name }}</h1>
                    @if ($project->client_name)
                        <p class="font-mono text-sm text-ink/70 mt-2">{{ __('receipt.client') }} {{ $project->client_name }}</p>
                    @endif
                </header>

                <section aria-label="Items" class="relative">
                    @foreach ($items as $item)
                        <div class="flex items-start justify-between gap-4 py-3 border-b border-dotted border-ink/20">
                            <div>
                                <p class="text-sm font-medium {{ $item->scope === 'in-scope' ? 'line-through text-ink/40' : '' }}">{{ $item->title }}</p>
                                @if ($item->description)
                                    <p class="text-xs text-ink/60 mt-0.5 {{ $item->scope === 'in-scope' ? 'line-through' : '' }}">{{ $item->description }}</p>
                                @endif
                                <p class="font-mono text-xs text-ink/50 mt-1">{{ $item->date->format('Y-m-d') }}
                                    @if ($item->hours) · {{ rtrim(rtrim(number_format($item->hours, 2), '0'), '.') }} h @endif
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                @if ($item->scope === 'extra')
                                    <p class="font-mono text-sm tracking-tighter">
                                        {{ \App\Support\Currency::format($item->amount ?? ($item->hours * $rate), $currency) }}
                                    </p>
                                @else
                                    <p class="font-mono text-sm text-ink/40 tracking-tighter line-through">{{ __('receipt.included') }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    @if ($items->isEmpty())
                        <p class="text-center text-sm text-ink/50 py-6 font-mono">{{ __('receipt.no_items') }}</p>
                    @endif
                </section>

                <section aria-label="Total" class="mt-6 pt-4 border-t-2 border-dashed border-ink/30 relative">
                    @if ($totals['extraHours'] > 0)
                        <div class="flex justify-between font-mono text-sm text-ink/70">
                            <span>{{ __('receipt.extra_hours') }}</span>
                            <span>{{ rtrim(rtrim(number_format($totals['extraHours'], 2), '0'), '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-baseline mt-2">
                        <span class="font-mono text-xs tracking-[0.3em] uppercase text-ink/60">{{ __('receipt.total_due') }}</span>
                        <span class="font-mono text-2xl font-semibold tracking-tighter text-leaf">
                            {{ \App\Support\Currency::format($totals['extraAmount'], $currency) }}
                        </span>
                    </div>
                    <div class="mt-6 pt-6 border-t border-dashed border-ink/20 text-center">
                        <span class="inline-block font-mono text-[10px] uppercase tracking-[0.25em] text-stamp border-2 border-stamp/60 rounded-sm px-3 py-1">{{ __('receipt.recorded') }}</span>
                        <p class="font-mono text-[10px] text-ink/40 mt-4 uppercase tracking-widest">{{ $project->token }}</p>
                    </div>
                </section>
            </div>
            <div class="perf no-print"></div>

            <div class="text-center mt-6 no-print">
                <button onclick="window.print()"
                    class="bg-ink text-paper font-mono text-xs uppercase tracking-[0.2em] px-6 py-3 rounded-sm hover:opacity-90 transition">
                    {{ __('receipt.print') }}
                </button>
            </div>
        </div>
    </main>
</body>
</html>