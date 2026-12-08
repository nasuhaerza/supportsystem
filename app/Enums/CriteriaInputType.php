<?php

namespace App\Enums;

enum CriteriaInputType: string
{
    case Numeric = 'numeric';
    case Scale1To5 = 'scale_1_to_5';
    case Scale1To10 = 'scale_1_to_10';
    case Boolean = 'boolean';
    case Categorical = 'categorical';

    public function label(): string
    {
        return match ($this) {
            self::Numeric => 'Numeric',
            self::Scale1To5 => 'Scale 1–5',
            self::Scale1To10 => 'Scale 1–10',
            self::Boolean => 'Boolean (Yes/No)',
            self::Categorical => 'Categorical',
        };
    }
}
