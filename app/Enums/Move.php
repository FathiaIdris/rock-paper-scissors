<?php

namespace App\Enums;

enum Move: string
{
    case Rock = 'rock';
    case Paper = 'paper';
    case Scissors = 'scissors';

    public function label(): string
    {
        return match ($this) {
            self::Rock => 'Rock',
            self::Paper => 'Paper',
            self::Scissors => 'Scissors',
        };
    }

    public function beats(): self
    {
        return match ($this) {
            self::Rock => self::Scissors,
            self::Paper => self::Rock,
            self::Scissors => self::Paper,
        };
    }

    public function verb(): string
    {
        return match ($this) {
            self::Rock => 'crushes',
            self::Paper => 'covers',
            self::Scissors => 'cuts',
        };
    }

    public function against(self $opponent): Outcome
    {
        if ($this === $opponent) {
            return Outcome::Draw;
        }

        if ($this->beats() === $opponent) {
            return Outcome::Win;
        }

        return Outcome::Loss;
    }

    public static function random(): self
    {
        $cases = self::cases();

        return $cases[random_int(0, count($cases) - 1)];
    }
}
