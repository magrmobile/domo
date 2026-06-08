<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Process extends Model
{
    protected $fillable = [
        'description'
    ];

    protected $hidden = [
        'created_at','updated_at'
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function machines(): HasMany
    {
        return $this->hasMany(Machine::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
