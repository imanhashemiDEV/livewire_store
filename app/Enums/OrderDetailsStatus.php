<?php

namespace App\Enums;

enum OrderDetailsStatus : string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case REJECTED = 'rejected';
    case SEND_BY_SELLER = 'send by seller';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'در حال اقدام',
            self::SEND_BY_SELLER => 'ارسال توسط فروشنده',
            self::COMPLETED => 'کامل شده',
            self::FAILED => 'خطا در پرداخت',
            self::REJECTED => 'مرجعی',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'blue',
            self::SEND_BY_SELLER => 'yellow',
            self::COMPLETED => 'green',
            self::FAILED => 'red',
            self::REJECTED => 'brown',
        };
    }
}
