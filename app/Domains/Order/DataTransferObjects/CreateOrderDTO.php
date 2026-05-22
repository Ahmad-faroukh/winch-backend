<?php

namespace App\Domains\Order\DataTransferObjects;

class CreateOrderDTO
{
    public function __construct(
        public readonly int     $clientId,
        public readonly float   $pickupLatitude,
        public readonly float   $pickupLongitude,
        public readonly string  $pickupLocation,
        public readonly ?float  $dropoffLatitude = null,
        public readonly ?float  $dropoffLongitude = null,
        public readonly ?string $dropoffLocation = null,
        public readonly ?string $ip,
    )
    {
    }

    /**
     * Convert to array for saving to database
     */
    public function toArray(): array
    {
        return [
            'client_id'        => $this->clientId,
            'pickupLatitude'   => $this->pickupLatitude,
            'pickupLongitude'  => $this->pickupLongitude,
            'pickupLocation'   => $this->pickupLocation,
            'dropoffLatitude'  => $this->dropoffLatitude,
            'dropoffLongitude' => $this->dropoffLongitude,
            'dropoffLocation'  => $this->dropoffLocation,
            'ip'               => $this->ip,
            'orderStatus'      => 'pending',
        ];
    }
}