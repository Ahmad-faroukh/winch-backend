<?php

namespace App\Presentations\API\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DriverOrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'              => $this->id,
            'driver_id'       => $this->driver_id,
            'client_id'       => $this->client_id,
            'pickupLocation'  => $this->pickupLocation,
            'dropoffLocation' => $this->dropoffLocation,
            'orderStatus'     => $this->orderStatus,
            'pickupLatitude'  => $this->pickupLatitude,
            'pickupLongitude' => $this->pickupLongitude,
            'created_at'      => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at'      => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}