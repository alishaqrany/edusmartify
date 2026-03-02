<?php

namespace App\Enums;

enum TeacherRole: string
{
    case Lead = 'lead';
    case Assistant = 'assistant';

    public function label(): string
    {
        return match ($this) {
            self::Lead => 'معلم رئيسي',
            self::Assistant => 'معلم مساعد',
        };
    }
}
