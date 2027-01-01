<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('seller_id','order_id','price','discount','discount_price','status',
    'count','product_id','color_id','guaranty_id','product_variant_id')]
class OrderDetail extends Model
{
    use SoftDeletes;

    //---Relations ----//

    public function seller():BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product():BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function product_variant():BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function color():BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function guaranty():BelongsTo
    {
        return $this->belongsTo(Guaranty::class);
    }


    public static function PaymentCalculation($order,$order_detail,$type)
    {
       $commission = ((Commission::query()->first()?->amount ?? 0) * ($order_detail->discount_price))/100 ;
       $seller_wallet = Wallet::query()->where('seller_id',$order_detail->seller_id)->first();
       if($seller_wallet){
           $seller_transaction = WalletTransaction::query()
               ->where('wallet_id',$seller_wallet->id)
               ->where('order_detail_id',$order_detail->id)
               ->where('order_id',$order->id)
               ->where('product_variant_id',$order_detail->product_variant_id)
               ->first();
           if($seller_transaction){
               if( $type==\App\Enums\WalletTransactionType::Withdrawal->value && $seller_transaction->where('type',$type)->count()==0){
                   WalletTransaction::query()->create([
                       'wallet_id'=>$seller_wallet->id,
                       'product_variant_id'=>$order_detail->product_variant_id,
                       'amount'=>$order_detail->discount_price - $commission,
                       'type'=>$type,
                       'description'=>'واریز فروش محصول',
                       'order_id'=>$order->id,
                       'order_detail_id'=>$order_detail->id
                   ]);

                   $seller_wallet->increment('balance',$order_detail->discount_price - $commission);
               }
               if($type==\App\Enums\WalletTransactionType::Deposit->value && $seller_transaction->where('type',$type)->count()==0){
                   WalletTransaction::query()->create([
                       'wallet_id'=>$seller_wallet->id,
                       'product_variant_id'=>$order_detail->product_variant_id,
                       'amount'=>$order_detail->discount_price - $commission,
                       'type'=>$type,
                       'description'=>'برداشت مرجوعی محصول',
                       'order_id'=>$order->id,
                       'order_detail_id'=>$order_detail->id
                   ]);

                   $seller_wallet->increment('balance',$order_detail->discount_price - $commission);
               }
           }else{
               if($type==\App\Enums\WalletTransactionType::Withdrawal->value){
                   WalletTransaction::query()->create([
                       'wallet_id'=>$seller_wallet->id,
                       'product_variant_id'=>$order_detail->product_variant_id,
                       'amount'=>$order_detail->discount_price - $commission,
                       'type'=>$type,
                       'description'=>'واریز فروش محصول',
                       'order_id'=>$order->id,
                       'order_detail_id'=>$order_detail->id
                   ]);

                   $seller_wallet->decrement('balance',$order_detail->discount_price - $commission);
               }
               if($type==\App\Enums\WalletTransactionType::Deposit->value){
                   WalletTransaction::query()->create([
                       'wallet_id'=>$seller_wallet->id,
                       'product_variant_id'=>$order_detail->product_variant_id,
                       'amount'=>$order_detail->discount_price - $commission,
                       'type'=>$type,
                       'description'=>'برداشت مرجوعی محصول',
                       'order_id'=>$order->id,
                       'order_detail_id'=>$order_detail->id
                   ]);

                   $seller_wallet->decrement('balance',$order_detail->discount_price - $commission);
               }
           }

       }
       else{
          dd('error');
       }



    }
}
