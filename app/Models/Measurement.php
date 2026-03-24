<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    protected $fillable = ['name' , 'design_id'];

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function designs()
    {
        return $this->belongsToMany(Design::class, 'design_measurement', 'measurement_id', 'design_id')
            ->withTimestamps();
    }


    public function orderItems()
    {
        return $this->belongsToMany(OrderItem::class,'measurement_order_item')->withTimestamps();
    }
}
