<?php

namespace App\Models;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'service_ids',
        'customer_name',
        'customer_phone',
        'customer_email',
        'appointment_date',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
        'service_ids' => 'array',
    ];

    public function getServicesAttribute()
    {
        $ids = $this->service_ids ?: ($this->service_id ? [$this->service_id] : []);
        return Service::whereIn('id', $ids)->get();
    }

    public function getServiceNamesAttribute()
    {
        return $this->services->pluck('name')->implode(', ');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
