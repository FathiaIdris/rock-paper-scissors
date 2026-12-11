const MOVE_ICONS = {
    rock: `<svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
        <path d="M21 27V19.5C21 17.567 22.567 16 24.5 16C26.433 16 28 17.567 28 19.5V25M28 24V16.5C28 14.567 29.567 13 31.5 13C33.433 13 35 14.567 35 16.5V24M35 24V18.5C35 16.567 36.567 15 38.5 15C40.433 15 42 16.567 42 18.5V26M42 26V22.5C42 20.567 43.567 19 45.5 19C47.433 19 49 20.567 49 22.5V35.5C49 44.613 41.613 52 32.5 52H29.5C22.044 52 16 45.956 16 38.5V30.5C16 28.567 17.567 27 19.5 27H24.5C26.433 27 28 28.567 28 30.5V34" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`,
    paper: `<svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
        <path d="M18 33V20.5C18 18.843 19.343 17.5 21 17.5C22.657 17.5 24 18.843 24 20.5V31M24 31V14.5C24 12.843 25.343 11.5 27 11.5C28.657 11.5 30 12.843 30 14.5V30M30 30V13.5C30 11.843 31.343 10.5 33 10.5C34.657 10.5 36 11.843 36 13.5V30M36 30V17.5C36 15.843 37.343 14.5 39 14.5C40.657 14.5 42 15.843 42 17.5V34.5L45.2 31.3C46.5 30 48.6 30 49.9 31.3C51.1 32.5 51.2 34.5 50 35.8L41.6 46.5C39.2 49.9 35.3 52 31.1 52H29C22.925 52 18 47.075 18 41V33Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`,
    scissors: `<svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
        <circle cx="20" cy="45" r="7" stroke="currentColor" stroke-width="3"/>
        <circle cx="44" cy="45" r="7" stroke="currentColor" stroke-width="3"/>
        <path d="M24.8 39.8L43 14M39.2 39.8L21 14" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`,
    empty: `<svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
        <circle cx="32" cy="32" r="18" stroke="currentColor" stroke-width="2.5" stroke-dasharray="5 5"/>
        <path d="M27.5 26.5C27.5 24.015 29.515 22 32 22C34.485 22 36.5 24.015 36.5 26.5C36.5 28.5 35.2 29.7 33.4 30.7C32.4 31.3 32 32 32 33.5M32 40H32.02" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
    </svg>`,
};

const OUTCOME_STYLES = {
    win: {
        badge: 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
        banner: 'text-emerald-300',
        playerCard: 'border-emerald-400/50 bg-emerald-500/10 text-emerald-200 shadow-lg shadow-emerald-950/40',
        computerCard: 'border-slate-700/80 bg-slate-900/60 text-slate-400',
    },
    loss: {
        badge: 'bg-rose-500/15 text-rose-300 border-rose-400/30',
        banner: 'text-rose-300',
        playerCard: 'border-slate-700/80 bg-slate-900/60 text-slate-400',
        computerCard: 'border-rose-400/50 bg-rose-500/10 text-rose-200 shadow-lg shadow-rose-950/40',
    },
    draw: {
        badge: 'bg-amber-500/15 text-amber-300 border-amber-400/30',
        banner: 'text-amber-300',
        playerCard: 'border-amber-400/40 bg-amber-500/10 text-amber-200',
        computerCard: 'border-amber-400/40 bg-amber-500/10 text-amber-200',
    },
};

function initGame() {
    const app = document.getElementById('rps-app');
    if (!app) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const playForms = Array.from(document.querySelectorAll('[data-play-form]'));
    const resetForm = document.querySelector('[data-reset-form]');

    const winsEl = document.getElementById('stat-wins');
    const drawsEl = document.getElementById('stat-draws');
    const lossesEl = document.getElementById('stat-losses');
    const streakEl = document.getElementById('stat-streak');
    const bestStreakEl = document.getElementById('stat-best-streak');

    const arenaPanel = document.getElementById('arena-panel');
    const playerCard = document.getElementById('arena-player-card');
    const computerCard = document.getElementById('arena-computer-card');
    const playerIcon = document.getElementById('arena-player-icon');
    const computerIcon = document.getElementById('arena-computer-icon');
    const playerLabel = document.getElementById('arena-player-label');
    const computerLabel = document.getElementById('arena-computer-label');
    const outcomeHeadline = document.getElementById('arena-outcome-headline');
    const outcomeSummary = document.getElementById('arena-outcome-summary');

    const historyList = document.getElementById('history-list');
    const historyEmpty = document.getElementById('history-empty');

    let isPending = false;

    function setPending(pending) {
        isPending = pending;
        for (const form of playForms) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = pending;
            }
        }
    }

    function renderState(state) {
        winsEl.textContent = state.score.wins;
        drawsEl.textContent = state.score.draws;
        lossesEl.textContent = state.score.losses;
        streakEl.textContent = state.streak;
        bestStreakEl.textContent = `Best ${state.bestStreak}`;

        if (state.lastRound) {
            const round = state.lastRound;
            const styles = OUTCOME_STYLES[round.outcome] || OUTCOME_STYLES.draw;

            playerIcon.innerHTML = MOVE_ICONS[round.playerMove] || MOVE_ICONS.empty;
            computerIcon.innerHTML = MOVE_ICONS[round.computerMove] || MOVE_ICONS.empty;
            playerLabel.textContent = round.playerLabel;
            computerLabel.textContent = round.computerLabel;

            playerCard.className = `flex flex-col items-center justify-center rounded-2xl border p-5 transition-all duration-200 ${styles.playerCard}`;
            computerCard.className = `flex flex-col items-center justify-center rounded-2xl border p-5 transition-all duration-200 ${styles.computerCard}`;

            outcomeHeadline.className = `text-2xl font-bold tracking-tight sm:text-3xl ${styles.banner}`;
            outcomeHeadline.textContent = round.outcomeLabel;
            outcomeSummary.textContent = round.summary;

            arenaPanel.classList.remove('animate-arena-pop');
            void arenaPanel.offsetWidth;
            arenaPanel.classList.add('animate-arena-pop');
        } else {
            playerIcon.innerHTML = MOVE_ICONS.empty;
            computerIcon.innerHTML = MOVE_ICONS.empty;
            playerLabel.textContent = 'Waiting';
            computerLabel.textContent = 'Waiting';

            const neutralCard = 'flex flex-col items-center justify-center rounded-2xl border border-slate-800 bg-slate-900/60 p-5 text-slate-400 transition-all duration-200';
            playerCard.className = neutralCard;
            computerCard.className = neutralCard;

            outcomeHeadline.className = 'text-2xl font-bold tracking-tight text-slate-100 sm:text-3xl';
            outcomeHeadline.textContent = 'Ready to Play';
            outcomeSummary.textContent = 'Pick Rock, Paper, or Scissors below (or press R, P, S).';
        }

        renderHistory(state.history || []);
    }

    function renderHistory(history) {
        if (!history.length) {
            historyList.innerHTML = '';
            historyEmpty.classList.remove('hidden');
            return;
        }

        historyEmpty.classList.add('hidden');
        historyList.innerHTML = history
            .map((item) => {
                const badgeClass = (OUTCOME_STYLES[item.outcome] || OUTCOME_STYLES.draw).badge;
                return `
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-slate-800/80 bg-slate-900/50 px-3.5 py-2.5 text-sm">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold ${badgeClass}">
                                ${escapeHtml(item.outcomeLabel)}
                            </span>
                            <span class="truncate text-slate-300">
                                <strong class="font-semibold text-white">${escapeHtml(item.playerLabel)}</strong>
                                <span class="text-slate-500">vs</span>
                                <strong class="font-semibold text-white">${escapeHtml(item.computerLabel)}</strong>
                            </span>
                        </div>
                        <span class="hidden shrink-0 text-xs text-slate-400 sm:inline">${escapeHtml(item.summary)}</span>
                    </li>
                `;
            })
            .join('');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    async function submitMove(form) {
        if (isPending) {
            return;
        }

        setPending(true);
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(form),
            });

            if (!response.ok) {
                form.submit();
                return;
            }

            const state = await response.json();
            renderState(state);
        } catch {
            form.submit();
        } finally {
            setPending(false);
        }
    }

    for (const form of playForms) {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitMove(form);
        });
    }

    if (resetForm) {
        resetForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (isPending) {
                return;
            }

            setPending(true);
            try {
                const response = await fetch(resetForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: new FormData(resetForm),
                });

                if (!response.ok) {
                    resetForm.submit();
                    return;
                }

                const state = await response.json();
                renderState(state);
            } catch {
                resetForm.submit();
            } finally {
                setPending(false);
            }
        });
    }

    const shortcutMap = {
        r: 'rock',
        1: 'rock',
        p: 'paper',
        2: 'paper',
        s: 'scissors',
        3: 'scissors',
    };

    document.addEventListener('keydown', (event) => {
        if (event.metaKey || event.ctrlKey || event.altKey) {
            return;
        }

        const tagName = document.activeElement?.tagName;
        if (tagName === 'INPUT' || tagName === 'TEXTAREA') {
            return;
        }

        const move = shortcutMap[event.key.toLowerCase()];
        if (!move) {
            return;
        }

        const targetForm = playForms.find((form) => form.dataset.move === move);
        if (targetForm) {
            event.preventDefault();
            submitMove(targetForm);
        }
    });
}

document.addEventListener('DOMContentLoaded', initGame);
