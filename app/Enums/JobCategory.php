<?php

namespace App\Enums;

enum JobCategory: string
{
    case Dosen = 'dosen';
    case Staff = 'staff';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Dosen => 'Dosen',
            self::Staff => 'Staff',
            self::Other => 'Lainnya',
        };
    }
}
