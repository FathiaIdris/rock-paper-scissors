<?php

namespace Tests\Unit;

use App\Enums\Move;
use App\Enums\Outcome;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MoveTest extends TestCase
{
    /**
     * @return array<string, array{0: Move, 1: Move, 2: Outcome}>
     */
    public static function matchupProvider(): array
    {
        return [
            'rock beats scissors' => [Move::Rock, Move::Scissors, Outcome::Win],
            'paper beats rock' => [Move::Paper, Move::Rock, Outcome::Win],
            'scissors beats paper' => [Move::Scissors, Move::Paper, Outcome::Win],
            'rock loses to paper' => [Move::Rock, Move::Paper, Outcome::Loss],
            'paper loses to scissors' => [Move::Paper, Move::Scissors, Outcome::Loss],
            'scissors loses to rock' => [Move::Scissors, Move::Rock, Outcome::Loss],
            'rock draws rock' => [Move::Rock, Move::Rock, Outcome::Draw],
            'paper draws paper' => [Move::Paper, Move::Paper, Outcome::Draw],
            'scissors draws scissors' => [Move::Scissors, Move::Scissors, Outcome::Draw],
        ];
    }

    #[DataProvider('matchupProvider')]
    public function test_matchup_outcomes(Move $player, Move $opponent, Outcome $expected): void
    {
        $this->assertSame($expected, $player->against($opponent));
    }

    public function test_random_returns_valid_move(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->assertContains(Move::random(), Move::cases());
        }
    }
}
