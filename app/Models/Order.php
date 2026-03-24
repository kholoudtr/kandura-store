<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPStan\PhpDocParser\Ast\Type\ThisTypeNode;

class Order extends Model
{
        //use SoftDeletes;

    protected $fillable = ['user_id','address_id','status','payment_method','total_price'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }


    public function paymentTransaction()
    {
        return $this->hasOne(Transaction::class , 'order_id')
            ->where('type', 'order');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }


}
