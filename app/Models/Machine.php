<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Machine extends Model
{
    protected $fillable = [
        'machine_name', 'process_id', 'warehouse', 'device_id', 'supervisor_id', 'location'
    ];

    protected $hidden = [
        'created_at','updated_at', 'device_id'
    ];

    protected $appends = [
        'device_name', 'process_name'
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function getDeviceNameAttribute()
    {
        $deviceName = null;
        if($this->device) {
            $deviceName = $this->device->device_name;
        }
        return $deviceName;
    }

    public function process(): BelongsTo
    {
        return $this->belongsTo(Process::class);
    }

    public function getProcessNameAttribute()
    {
        $processName = null;
        if($this->process) {
            $processName = $this->process->description;
        }
        return $processName;
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('speed'); // Incluye el parametro de velocidad
    }
}
