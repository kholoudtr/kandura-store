<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use phpDocumentor\Reflection\Types\This;
use Spatie\Translatable\HasTranslations;


class City extends Model
{
       // use SoftDeletes;

    use HasTranslations;
    protected $fillable = ['name'];
    protected $casts = [
    'name' => 'array',
];
    public array $translatable = ['name'];

    public function addresses(){
        return $this->HasMany(Address::class);
    }
}
