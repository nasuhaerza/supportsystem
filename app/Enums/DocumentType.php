<?php

namespace App\Enums;

enum DocumentType: string
{
    case CV = 'cv';
    case CoverLetter = 'cover_letter';
    case Transcript = 'transcript';
    case Diploma = 'diploma';
    case Certificate = 'certificate';
    case Portfolio = 'portfolio';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::CV => 'Curriculum Vitae',
            self::CoverLetter => 'Surat Lamaran',
            self::Transcript => 'Transkrip Nilai',
            self::Diploma => 'Ijazah / Diploma',
            self::Certificate => 'Sertifikat',
            self::Portfolio => 'Portofolio',
            self::Other => 'Lainnya',
        };
    }

    /** @return array<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
