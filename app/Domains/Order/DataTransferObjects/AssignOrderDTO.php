<?php

namespace App\Domains\Order\DataTransferObjects;

class AssignOrderDTO
{
    public function __construct(
        public readonly int    $orderId,
        public readonly float  $pickupLatitude,
        public readonly float  $pickupLongitude,
        public readonly string $pickupAddress = '',
    )
    {
    }

    public static function fromOrder(object $order): self
    {
        return new self(
            orderId: $order->id,
            pickupLatitude: $order->pickupLatitude,
            pickupLongitude: $order->pickupLongitude,
            pickupAddress: $order->pickupAddress,
        );
    }
}