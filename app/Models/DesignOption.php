<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignOption extends Model
{
    protected $fillable = ['name','type','is_active','image'];

    protected $casts = [
    'name' => 'array',
];


    public function designs()
    {
        return $this->belongsToMany(Design::class, 'design__option__selections', 'design_options_id', 'design_id')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function orderItems()
    {
        return $this->belongsToMany(OrderItem::class ,'design_option_items')->withTimestamps();
    }
}
