<?php

namespace App\Enums;

enum DeviceType: string
{
    case Desktop = 'desktop';
    case Mobile = 'mobile';
    case Tablet = 'tablet';
    case Unknown = 'unknown';

    /**
     * Detect device type from User-Agent string.
     */
    public static function fromUserAgent(?string $userAgent): self
    {
        if (empty($userAgent)) {
            return self::Unknown;
        }

        $ua = strtolower($userAgent);

        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return self::Tablet;
        }

        if (preg_match('/mobile|iphone|android.*mobile|ipod|blackberry|opera mini|iemobile/i', $ua)) {
            return self::Mobile;
        }

        if (preg_match('/windows|macintosh|linux|ubuntu/i', $ua)) {
            return self::Desktop;
        }

        return self::Unknown;
    }

    public function label(): string
    {
        return match ($this) {
            self::Desktop => 'حاسوب',
            self::Mobile => 'جوال',
            self::Tablet => 'لوحي',
            self::Unknown => 'غير معروف',
        };
    }
}
