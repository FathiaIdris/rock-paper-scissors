<?php

namespace App\Services;

use App\Enums\Move;
use App\Enums\Outcome;
use Illuminate\Contracts\Session\Session;

class RockPaperScissorsService
{
    private const SESSION_KEY = 'rps_game';

    private const MAX_HISTORY = 10;

    /**
     * Play a single round against a random computer move and persist the updated state.
     *
     * @return array{
     *     score: array{wins: int, losses: int, draws: int},
     *     streak: int,
     *     bestStreak: int,
     *     lastRound: array{
     *         playerMove: string,
     *         playerLabel: string,
     *         computerMove: string,
     *         computerLabel: string,
     *         outcome: string,
     *         outcomeLabel: string,
     *         summary: string
     *     },
     *     history: list<array{
     *         playerMove: string,
     *         playerLabel: string,
     *         computerMove: string,
     *         computerLabel: string,
     *         outcome: string,
     *         outcomeLabel: string,
     *         summary: string
     *     }>
     * }
     */
    public function play(Session $session, Move $playerMove, ?Move $computerMove = null): array
    {
        $state = $this->getState($session);
        $computerMove ??= Move::random();
        $outcome = $playerMove->against($computerMove);

        if ($outcome === Outcome::Win) {
            $state['score']['wins']++;
            $state['streak']++;
            if ($state['streak'] > $state['bestStreak']) {
                $state['bestStreak'] = $state['streak'];
            }
        } elseif ($outcome === Outcome::Loss) {
            $state['score']['losses']++;
            $state['streak'] = 0;
        } else {
            $state['score']['draws']++;
        }

        $round = [
            'playerMove' => $playerMove->value,
            'playerLabel' => $playerMove->label(),
            'computerMove' => $computerMove->value,
            'computerLabel' => $computerMove->label(),
            'outcome' => $outcome->value,
            'outcomeLabel' => $outcome->label(),
            'summary' => $this->formatSummary($playerMove, $computerMove, $outcome),
        ];

        $state['lastRound'] = $round;
        array_unshift($state['history'], $round);
        $state['history'] = array_slice($state['history'], 0, self::MAX_HISTORY);

        $session->put(self::SESSION_KEY, $state);

        return $state;
    }

    /**
     * Retrieve the current game state from the session, or initialize defaults.
     *
     * @return array{
     *     score: array{wins: int, losses: int, draws: int},
     *     streak: int,
     *     bestStreak: int,
     *     lastRound: ?array{
     *         playerMove: string,
     *         playerLabel: string,
     *         computerMove: string,
     *         computerLabel: string,
     *         outcome: string,
     *         outcomeLabel: string,
     *         summary: string
     *     },
     *     history: list<array{
     *         playerMove: string,
     *         playerLabel: string,
     *         computerMove: string,
     *         computerLabel: string,
     *         outcome: string,
     *         outcomeLabel: string,
     *         summary: string
     *     }>
     * }
     */
    public function getState(Session $session): array
    {
        /** @var array{score?: array{wins?: int, losses?: int, draws?: int}, streak?: int, bestStreak?: int, lastRound?: mixed, history?: mixed}|null $stored */
        $stored = $session->get(self::SESSION_KEY);

        if (! is_array($stored)) {
            return $this->defaultState();
        }

        return [
            'score' => [
                'wins' => (int) ($stored['score']['wins'] ?? 0),
                'losses' => (int) ($stored['score']['losses'] ?? 0),
                'draws' => (int) ($stored['score']['draws'] ?? 0),
            ],
            'streak' => (int) ($stored['streak'] ?? 0),
            'bestStreak' => (int) ($stored['bestStreak'] ?? 0),
            'lastRound' => is_array($stored['lastRound'] ?? null) ? $stored['lastRound'] : null,
            'history' => is_array($stored['history'] ?? null) ? $stored['history'] : [],
        ];
    }

    /**
     * Reset scoreboard and round history in the session.
     *
     * @return array{
     *     score: array{wins: int, losses: int, draws: int},
     *     streak: int,
     *     bestStreak: int,
     *     lastRound: null,
     *     history: list<never>
     * }
     */
    public function reset(Session $session): array
    {
        $state = $this->defaultState();
        $session->put(self::SESSION_KEY, $state);

        return $state;
    }

    /**
     * @return array{
     *     score: array{wins: int, losses: int, draws: int},
     *     streak: int,
     *     bestStreak: int,
     *     lastRound: null,
     *     history: list<never>
     * }
     */
    private function defaultState(): array
    {
        return [
            'score' => [
                'wins' => 0,
                'losses' => 0,
                'draws' => 0,
            ],
            'streak' => 0,
            'bestStreak' => 0,
            'lastRound' => null,
            'history' => [],
        ];
    }

    private function formatSummary(Move $playerMove, Move $computerMove, Outcome $outcome): string
    {
        return match ($outcome) {
            Outcome::Win => sprintf('%s %s %s.', $playerMove->label(), $playerMove->verb(), $computerMove->label()),
            Outcome::Loss => sprintf('%s %s %s.', $computerMove->label(), $computerMove->verb(), $playerMove->label()),
            Outcome::Draw => sprintf('Both players chose %s.', $playerMove->label()),
        };
    }
}
