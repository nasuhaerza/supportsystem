<?php

namespace App\Enums;

enum CriteriaType: string
{
    case Benefit = 'benefit';
    case Cost = 'cost';

    public function label(): string
    {
        return match ($this) {
            self::Benefit => 'Benefit (higher is better)',
            self::Cost => 'Cost (lower is better)',
        };
    }
}
