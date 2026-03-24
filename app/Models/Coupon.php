<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
       use SoftDeletes;

    protected $fillable = ['code','type','amount','usage_limit','usage_count','starts_at','ends_at','is_active'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime'
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }
}
