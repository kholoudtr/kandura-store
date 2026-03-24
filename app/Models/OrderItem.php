<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','design_id','quantity','price'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function designOptions()
    {
        return $this->belongsToMany(DesignOption::class,'design_option_items')->withPivot('value')->withTimestamps();
    }

    public function designOptionItems()
    {
        return $this->hasMany(DesignOptionItem::class);
    }

    public function measurements()
    {
        return $this->belongsToMany(Measurement::class,'measurement_order_item')->withTimestamps();
    }

     public function design()
    {
        return $this->belongsTo(Design::class);
    }

}
