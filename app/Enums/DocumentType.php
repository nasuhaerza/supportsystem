<?php

namespace App\Enums;

enum DocumentType: string
{
    case CV = 'cv';
    case Transcript = 'transcript';
    case Diploma = 'diploma';
    case Certificate = 'certificate';
    case Portfolio = 'portfolio';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::CV => 'Curriculum Vitae',
            self::Transcript => 'Academic Transcript',
            self::Diploma => 'Diploma / Ijazah',
            self::Certificate => 'Certificate',
            self::Portfolio => 'Portfolio',
            self::Other => 'Other',
        };
    }
}
