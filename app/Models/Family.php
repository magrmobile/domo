<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    protected $fillable = [
        'family_name'
    ];

    protected $hidden = [
        'created_at','updated_at'
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}