<?php

namespace App\Models;

use App\Models\DesignOption;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\DesignOptionController;
use Illuminate\Database\Eloquent\SoftDeletes;

class Design extends Model
{
       // use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'description', 'price'];
    protected $casts = [
        'name' => 'array',
        'description' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function design_options()
    {
        return $this->belongsToMany(DesignOption::class, 'design__option__selections', 'design_id', 'design_options_id')
            ->withTimestamps();
    }

    public function measurementsDesign()
    {
        return $this->belongsToMany(Measurement::class, 'design_measurement', 'design_id', 'measurement_id')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function optionItems()
    {
        return $this->hasMany(DesignOptionItem::class);
    }
}
