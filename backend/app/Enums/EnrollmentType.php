<?php

namespace App\Enums;

enum EnrollmentType: string
{
    case Open = 'open';
    case Approval = 'approval';
    case Payment = 'payment';
    case Key = 'key';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'مفتوح',
            self::Approval => 'يحتاج موافقة',
            self::Payment => 'مدفوع',
            self::Key => 'بمفتاح تسجيل',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Approval => 'Requires Approval',
            self::Payment => 'Payment Required',
            self::Key => 'Enrollment Key',
        };
    }
}
