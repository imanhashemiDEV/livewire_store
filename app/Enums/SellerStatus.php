<?php

namespace App\Enums;

enum SellerStatus : string
{
    case Waiting = 'waiting';
    case Active = 'active';
    case Rejected = 'rejected';
    case Banned = 'banned';

    public function label(): string
    {
        return match($this) {
            self::Waiting => 'درخواست داده شده',
            self::Active => 'فعال',
            self::Rejected => 'رد شده',
            self::Banned => 'بن شده',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Waiting => 'yellow',
            self::Active => 'green',
            self::Rejected => 'red',
            self::Banned => 'brown',
        };
    }
}
