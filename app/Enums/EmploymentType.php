<?php

namespace App\Enums;

enum EmploymentType: string
{
    case FullTime = 'full_time';
    case PartTime = 'part_time';
    case Contract = 'contract';
    case Internship = 'internship';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::FullTime => 'Permanent (Full Time)',
            self::PartTime => 'Part Time',
            self::Contract => 'Contract',
            self::Internship => 'Internship',
            self::Other => 'Other',
        };
    }
}
