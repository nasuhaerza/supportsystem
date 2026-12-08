<?php

namespace App\Enums;

enum RequirementType: string
{
    case Education = 'education';
    case Experience = 'experience';
    case Competency = 'competency';
    case Certification = 'certification';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Education => 'Pendidikan',
            self::Experience => 'Pengalaman',
            self::Competency => 'Kompetensi',
            self::Certification => 'Sertifikasi',
            self::Other => 'Lainnya',
        };
    }

    /** @return array<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
