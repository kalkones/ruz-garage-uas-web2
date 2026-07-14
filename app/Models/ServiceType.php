<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    protected $fillable = [
        'name', 'interval_km', 'interval_months', 'description',
    ];

    public function serviceLogs()
    {
        return $this->hasMany(ServiceLog::class);
    }
}
