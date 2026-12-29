<?php

namespace App\Enums;

enum DepositStatus : string
{
    case Pending = 'pending';
    case Completed = 'completed';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::Pending => 'درخواست داده شده',
            self::Completed => 'تکمیل شده',
            self::Rejected => 'رد شده',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending => 'yellow',
            self::Completed => 'green',
            self::Rejected => 'red'
        };
    }
}
