<?php

namespace App\Domains\Order\Services;

use App\Domains\Order\Contracts\OrderContract;
use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Models\Entities\Order;

class OrderService implements OrderContract
{
    public function findById(int $id): ?object
    {
        return Order::find($id);
    }

    public function save(array $data): bool
    {
        $order = new Order($data);

        return $order->save();
    }

    public function create(
        CreateOrderDTO $data
    ): Order
    {
        return Order::query()->create([
            'client_id'        => $data->clientId,
            'pickupLatitude'   => $data->pickupLatitude,
            'pickupLongitude'  => $data->pickupLongitude,
            'pickupLocation'   => $data->pickupLocation ?? null,
            'dropoffLatitude'  => $data->dropoffLatitude ?? null,
            'dropoffLongitude' => $data->dropoffLongitude ?? null,
            'dropoffLocation'  => $data->dropoffLocation ?? null,
            'ip'               => $data->ip,
            'orderStatus'      => 'pending',
        ]);
    }

    public function update(int $id, CreateOrderDTO $data): bool
    {
        $order = $this->findById($id);

        if (!$order) {
            return false;
        }

        $order->driver_id        = $data->driver_id ?? $order->driver_id;
        $order->client_id        = $data->clientId ?? $order->client_id;
        $order->pickupLatitude   = $data->pickupLatitude ?? $order->pickupLatitude;
        $order->pickupLongitude  = $data->pickupLongitude ?? $order->pickupLongitude;
        $order->pickupLocation   = $data->pickupLocation ?? $order->pickupLocation;
        $order->dropoffLatitude  = $data->dropoffLatitude ?? $order->dropoffLatitude;
        $order->dropoffLongitude = $data->dropoffLongitude ?? $order->dropoffLongitude;
        $order->dropoffLocation  = $data->dropoffLocation ?? $order->dropoffLocation;

        if (property_exists($data, 'orderStatus') && ($data->orderStatus !== null)) {
            $order->orderStatus = $data->orderStatus;
        }

        return $order->save();
    }

    public function assignOrder(int $orderId, int $driverId): bool
    {
        $order = $this->findById($orderId);

        if (!$order) {
            return false;
        }

        $order->driver_id = $driverId;
        return $order->save();
    }

    public function getUnassignedOrders(int $limit = 10): array
    {
        return Order::where('orderStatus', 'pending')
            ->limit($limit)
            ->get()
            ->toArray();
    }
}