<?php

namespace Tests\Feature;

use App\Enums\Move;
use App\Services\RockPaperScissorsService;
use Tests\TestCase;

class GameTest extends TestCase
{
    public function test_game_page_renders_successfully(): void
    {
        $response = $this->get(route('game.index'));

        $response->assertOk()
            ->assertSee('Rock')
            ->assertSee('Paper')
            ->assertSee('Scissors')
            ->assertSee('Ready to Play');
    }

    public function test_player_can_submit_a_valid_move_via_form(): void
    {
        $response = $this->post(route('game.play'), [
            'move' => Move::Rock->value,
        ]);

        $response->assertRedirect(route('game.index'));

        $state = session('rps_game');
        $this->assertIsArray($state);
        $this->assertSame('rock', $state['lastRound']['playerMove']);
        $this->assertCount(1, $state['history']);
        $this->assertSame(1, $state['score']['wins'] + $state['score']['losses'] + $state['score']['draws']);
    }

    public function test_player_can_submit_a_valid_move_via_json(): void
    {
        $response = $this->postJson(route('game.play'), [
            'move' => Move::Paper->value,
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'score' => ['wins', 'losses', 'draws'],
                'streak',
                'bestStreak',
                'lastRound' => [
                    'playerMove',
                    'playerLabel',
                    'computerMove',
                    'computerLabel',
                    'outcome',
                    'outcomeLabel',
                    'summary',
                ],
                'history',
            ])
            ->assertJsonPath('lastRound.playerMove', 'paper');
    }

    public function test_invalid_move_is_rejected(): void
    {
        $response = $this->postJson(route('game.play'), [
            'move' => 'lizard',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['move']);
    }

    public function test_score_and_streak_update_accurately_and_history_is_capped_at_ten(): void
    {
        $service = app(RockPaperScissorsService::class);
        $session = $this->app['session.store'];

        $service->play($session, Move::Rock, Move::Scissors);
        $service->play($session, Move::Paper, Move::Rock);
        $service->play($session, Move::Rock, Move::Rock);
        $state = $service->play($session, Move::Scissors, Move::Rock);

        $this->assertSame(['wins' => 2, 'losses' => 1, 'draws' => 1], $state['score']);
        $this->assertSame(0, $state['streak']);
        $this->assertSame(2, $state['bestStreak']);

        for ($i = 0; $i < 10; $i++) {
            $state = $service->play($session, Move::Rock, Move::Scissors);
        }

        $this->assertCount(10, $state['history']);
    }

    public function test_reset_clears_score_and_history(): void
    {
        $this->postJson(route('game.play'), ['move' => Move::Scissors->value])
            ->assertOk();

        $resetResponse = $this->postJson(route('game.reset'));

        $resetResponse->assertOk()
            ->assertExactJson([
                'score' => ['wins' => 0, 'losses' => 0, 'draws' => 0],
                'streak' => 0,
                'bestStreak' => 0,
                'lastRound' => null,
                'history' => [],
            ]);
    }
}
