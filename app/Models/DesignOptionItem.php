<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignOptionItem extends Model
{
    protected $fillable = ['ordre_item_id','design_option_id'];

    public function option()
    {
        return $this->belongsTo(DesignOption::class, 'design_option_id');
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
