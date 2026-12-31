<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('wallet_id','product_variant_id', 'amount', 'type', 'description','order_id','order_detail_id')]
class WalletTransaction extends Model
{
    //----------- Relations ------ ///
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
