<?php

namespace App\Enums;

enum EnrollmentMethod: string
{
    case Manual = 'manual';
    case Self = 'self';
    case Payment = 'payment';
    case Key = 'key';
    case Auto = 'auto';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'يدوي',
            self::Self => 'تسجيل ذاتي',
            self::Payment => 'دفع',
            self::Key => 'مفتاح',
            self::Auto => 'تلقائي',
        };
    }
}
