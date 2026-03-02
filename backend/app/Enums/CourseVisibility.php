<?php

namespace App\Enums;

enum CourseVisibility: string
{
    case Public = 'public';
    case Private = 'private';
    case Password = 'password';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'عام',
            self::Private => 'خاص',
            self::Password => 'محمي بكلمة مرور',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Public => 'Public',
            self::Private => 'Private',
            self::Password => 'Password Protected',
        };
    }
}
