<?php

namespace App\Enums;

enum Outcome: string
{
    case Win = 'win';
    case Loss = 'loss';
    case Draw = 'draw';

    public function label(): string
    {
        return match ($this) {
            self::Win => 'You Win!',
            self::Loss => 'Computer Wins',
            self::Draw => "It's a Draw",
        };
    }
}
