<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('user_id', 'title', 'slug', 'phone',
    'address', 'logo', 'website', 'description', 'status')]
class Seller extends Model
{

    // ---- Relationships ----
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
}
