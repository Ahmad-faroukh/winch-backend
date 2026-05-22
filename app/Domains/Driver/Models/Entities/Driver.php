<?php

namespace App\Domains\Driver\Models\Entities;

use App\Domains\Order\Models\Entities\Order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'email',
        'active',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
