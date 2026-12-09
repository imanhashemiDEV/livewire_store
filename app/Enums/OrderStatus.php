<?php

namespace App\Enums;

enum OrderStatus :string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'معلق',
            self::PROCESSING => 'در حال بررسی',
            self::COMPLETED => 'کامل شده',
            self::FAILED => 'خطا در پرداخت',
            self::REJECTED => 'مرجعی',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'gray',
            self::PROCESSING => 'yellow',
            self::COMPLETED => 'green',
            self::FAILED => 'red',
            self::REJECTED => 'brown',
        };
    }

}
