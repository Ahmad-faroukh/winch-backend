<?php

namespace App\Presentations\API\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}