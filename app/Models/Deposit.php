<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['seller_id', 'amount', 'bank_account', 'status', 'processed_at', 'description'])]
class Deposit extends Model
{
    //-------- Relations --------//
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
