<?php

namespace App\Enums;

enum ParentRelationship: string
{
    case Father = 'father';
    case Mother = 'mother';
    case Guardian = 'guardian';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Father => 'أب',
            self::Mother => 'أم',
            self::Guardian => 'ولي أمر',
            self::Other => 'أخرى',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
