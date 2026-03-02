<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Completed = 'completed';
    case Expired = 'expired';
    case PendingApproval = 'pending_approval';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'نشط',
            self::Suspended => 'معلق',
            self::Completed => 'مكتمل',
            self::Expired => 'منتهي',
            self::PendingApproval => 'بانتظار الموافقة',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Suspended => 'Suspended',
            self::Completed => 'Completed',
            self::Expired => 'Expired',
            self::PendingApproval => 'Pending Approval',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Suspended => 'warning',
            self::Completed => 'info',
            self::Expired => 'gray',
            self::PendingApproval => 'warning',
        };
    }
}
