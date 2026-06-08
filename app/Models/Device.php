<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'serial_number', 'device_name', 'description'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function machines(): HasMany
    {
        return $this->hasMany(Machine::class);
    }
}
