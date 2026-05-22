<?php

namespace App\Domains\Order\Services;

use App\Domains\Order\Contracts\OrderRepositoryContract;
use App\Domains\Order\Models\Entities\Order;

class OrderService implements OrderRepositoryContract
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

    public function update(int $id, array $data): bool
    {
        $order = $this->findById($id);

        return $order->update($data);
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