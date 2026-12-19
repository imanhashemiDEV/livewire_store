<?php

namespace App\Enums;

enum CommentStatus : string
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'پیش نویس',
            self::Approved => 'تایید شده',
            self::Rejected => 'رد شده'
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Draft => 'yellow',
            self::Approved => 'green',
            self::Rejected => 'red'
        };
    }
}
