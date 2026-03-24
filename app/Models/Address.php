<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    //

    protected $fillable = ['user_id','city_id','street','house_number'];

    public function user()
    {
        return $this->belongsTo(User::class ,'user_id');
    }

    public function city(){
        return $this->belongsTo(City::class,'city_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
