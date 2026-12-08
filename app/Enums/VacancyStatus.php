<?php

namespace App\Enums;

enum VacancyStatus: string
{
    case Open = 'open';
    case SelectionInProgress = 'selection_in_progress';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::SelectionInProgress => 'Selection In Progress',
            self::Closed => 'Closed',
            self::Cancelled => 'Cancelled',
        };
    }
}
