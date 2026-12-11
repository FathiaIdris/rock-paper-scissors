<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Rock · Paper · Scissors</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
        @php
            $lastRound = $state['lastRound'];
            $outcome = $lastRound['outcome'] ?? null;
            $shortcuts = ['rock' => 'R', 'paper' => 'P', 'scissors' => 'S'];

            $playerCardClasses = match ($outcome) {
                'win' => 'border-emerald-400/50 bg-emerald-500/10 text-emerald-200 shadow-lg shadow-emerald-950/40',
                'loss' => 'border-slate-700/80 bg-slate-900/60 text-slate-400',
                'draw' => 'border-amber-400/40 bg-amber-500/10 text-amber-200',
                default => 'border-slate-800 bg-slate-900/60 text-slate-400',
            };

            $computerCardClasses = match ($outcome) {
                'win' => 'border-slate-700/80 bg-slate-900/60 text-slate-400',
                'loss' => 'border-rose-400/50 bg-rose-500/10 text-rose-200 shadow-lg shadow-rose-950/40',
                'draw' => 'border-amber-400/40 bg-amber-500/10 text-amber-200',
                default => 'border-slate-800 bg-slate-900/60 text-slate-400',
            };

            $headlineClasses = match ($outcome) {
                'win' => 'text-emerald-300',
                'loss' => 'text-rose-300',
                'draw' => 'text-amber-300',
                default => 'text-slate-100',
            };
        @endphp

        <div class="relative isolate min-h-screen overflow-hidden">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-96 bg-radial from-indigo-500/20 via-slate-950/0 to-transparent blur-3xl"></div>

            <main id="rps-app" class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-12">
                <header class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-widest text-indigo-400 uppercase">Laravel Arcade</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">Rock · Paper · Scissors</h1>
                    </div>

                    <form method="POST" action="{{ route('game.reset') }}" data-reset-form>
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-700/80 bg-slate-900/80 px-3.5 py-2 text-sm font-medium text-slate-300 transition hover:border-slate-600 hover:bg-slate-800 hover:text-white active:scale-[0.98]"
                        >
                            <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true">
                                <path d="M4 10a6 6 0 1 1 1.76 4.24M4 14v-4h4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Reset Score
                        </button>
                    </form>
                </header>

                <section aria-label="Scoreboard" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl border border-emerald-500/20 bg-slate-900/75 p-4">
                        <p class="text-xs font-medium tracking-wide text-slate-400 uppercase">Wins</p>
                        <p id="stat-wins" class="mt-1 text-2xl font-bold tabular-nums text-emerald-300">{{ $state['score']['wins'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-amber-500/20 bg-slate-900/75 p-4">
                        <p class="text-xs font-medium tracking-wide text-slate-400 uppercase">Draws</p>
                        <p id="stat-draws" class="mt-1 text-2xl font-bold tabular-nums text-amber-300">{{ $state['score']['draws'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-rose-500/20 bg-slate-900/75 p-4">
                        <p class="text-xs font-medium tracking-wide text-slate-400 uppercase">Losses</p>
                        <p id="stat-losses" class="mt-1 text-2xl font-bold tabular-nums text-rose-300">{{ $state['score']['losses'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-indigo-500/20 bg-slate-900/75 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-medium tracking-wide text-slate-400 uppercase">Streak</p>
                            <span id="stat-best-streak" class="text-[11px] font-medium text-indigo-300/80">Best {{ $state['bestStreak'] }}</span>
                        </div>
                        <p id="stat-streak" class="mt-1 text-2xl font-bold tabular-nums text-indigo-300">{{ $state['streak'] }}</p>
                    </div>
                </section>

                <section id="arena-panel" aria-live="polite" class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6 shadow-2xl shadow-slate-950/60 backdrop-blur-sm">
                    <div class="grid grid-cols-1 items-center gap-4 sm:grid-cols-[1fr_auto_1fr]">
                        <div id="arena-player-card" class="flex flex-col items-center justify-center rounded-2xl border p-5 transition-all duration-200 {{ $playerCardClasses }}">
                            <span class="text-xs font-semibold tracking-wider text-slate-400 uppercase">You</span>
                            <div id="arena-player-icon" class="my-3 h-16 w-16">
                                @include('partials.move-icon', ['move' => $lastRound['playerMove'] ?? 'empty'])
                            </div>
                            <span id="arena-player-label" class="text-base font-semibold text-white">
                                {{ $lastRound['playerLabel'] ?? 'Waiting' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-center py-1">
                            <span class="rounded-full border border-slate-700/80 bg-slate-950/80 px-3 py-1 text-xs font-bold tracking-widest text-slate-400 uppercase">VS</span>
                        </div>

                        <div id="arena-computer-card" class="flex flex-col items-center justify-center rounded-2xl border p-5 transition-all duration-200 {{ $computerCardClasses }}">
                            <span class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Computer</span>
                            <div id="arena-computer-icon" class="my-3 h-16 w-16">
                                @include('partials.move-icon', ['move' => $lastRound['computerMove'] ?? 'empty'])
                            </div>
                            <span id="arena-computer-label" class="text-base font-semibold text-white">
                                {{ $lastRound['computerLabel'] ?? 'Waiting' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-800/80 pt-5 text-center">
                        <h2 id="arena-outcome-headline" class="text-2xl font-bold tracking-tight sm:text-3xl {{ $headlineClasses }}">
                            {{ $lastRound['outcomeLabel'] ?? 'Ready to Play' }}
                        </h2>
                        <p id="arena-outcome-summary" class="mt-1.5 text-sm text-slate-400">
                            {{ $lastRound['summary'] ?? 'Pick Rock, Paper, or Scissors below (or press R, P, S).' }}
                        </p>
                    </div>
                </section>

                <section aria-label="Choose your move" class="grid grid-cols-3 gap-3 sm:gap-4">
                    @foreach ($moves as $move)
                        <form method="POST" action="{{ route('game.play') }}" data-play-form data-move="{{ $move->value }}">
                            @csrf
                            <input type="hidden" name="move" value="{{ $move->value }}">
                            <button
                                type="submit"
                                class="group flex w-full cursor-pointer flex-col items-center justify-center rounded-2xl border border-slate-800 bg-slate-900/90 px-3 py-5 text-slate-200 transition-all duration-150 hover:-translate-y-0.5 hover:border-indigo-400/60 hover:bg-slate-800/90 hover:text-white hover:shadow-lg hover:shadow-indigo-950/40 active:translate-y-0 active:scale-[0.98] disabled:cursor-wait disabled:opacity-60 sm:py-6"
                            >
                                <div class="h-12 w-12 text-indigo-300 transition-transform duration-150 group-hover:scale-110 group-hover:text-indigo-200 sm:h-14 sm:w-14">
                                    @include('partials.move-icon', ['move' => $move->value])
                                </div>
                                <span class="mt-3 text-base font-semibold tracking-tight">{{ $move->label() }}</span>
                                <span class="mt-1 hidden rounded border border-slate-700/80 bg-slate-950/70 px-1.5 py-0.5 text-[10px] font-medium text-slate-400 sm:inline-block">
                                    Key {{ $shortcuts[$move->value] }}
                                </span>
                            </button>
                        </form>
                    @endforeach
                </section>

                <section aria-label="Recent rounds" class="rounded-2xl border border-slate-800/90 bg-slate-900/40 p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold tracking-wide text-slate-300 uppercase">Recent Rounds</h3>
                        <span class="text-xs text-slate-500">Last 10</span>
                    </div>

                    <p id="history-empty" @class(['mt-3 text-sm text-slate-500', 'hidden' => count($state['history']) > 0])>
                        No rounds played yet. Make your first move!
                    </p>

                    <ul id="history-list" class="mt-3 flex flex-col gap-2">
                        @foreach ($state['history'] as $round)
                            @php
                                $badgeClass = match ($round['outcome']) {
                                    'win' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
                                    'loss' => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                                    default => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                                };
                            @endphp
                            <li class="flex items-center justify-between gap-3 rounded-xl border border-slate-800/80 bg-slate-900/50 px-3.5 py-2.5 text-sm">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                        {{ $round['outcomeLabel'] }}
                                    </span>
                                    <span class="truncate text-slate-300">
                                        <strong class="font-semibold text-white">{{ $round['playerLabel'] }}</strong>
                                        <span class="text-slate-500">vs</span>
                                        <strong class="font-semibold text-white">{{ $round['computerLabel'] }}</strong>
                                    </span>
                                </div>
                                <span class="hidden shrink-0 text-xs text-slate-400 sm:inline">{{ $round['summary'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            </main>
        </div>
    </body>
</html>
