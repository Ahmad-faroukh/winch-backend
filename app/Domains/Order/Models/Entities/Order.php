<?php

namespace App\Domains\Order\Models\Entities;

use App\Domains\Driver\Models\Entities\Driver;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'driver_id',
        'client_id',
        'pickupLatitude',
        'pickupLongitude',
        'pickupLocation',
        'dropoffLatitude',
        'dropoffLongitude',
        'dropoffLocation',
        'orderStatus',
        'ip',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
