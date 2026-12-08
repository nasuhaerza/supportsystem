<?php

namespace App\Enums;

enum CandidateStatus: string
{
    case Active = 'active';
    case Withdrawn = 'withdrawn';
    case Disqualified = 'disqualified';
    case Accepted = 'accepted';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Withdrawn => 'Withdrawn',
            self::Disqualified => 'Disqualified',
            self::Accepted => 'Accepted',
            self::Rejected => 'Rejected',
        };
    }
}
