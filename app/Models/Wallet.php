<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('seller_id', 'balance', 'is_active')]
class Wallet extends Model
{
    //---- relations ------//
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
