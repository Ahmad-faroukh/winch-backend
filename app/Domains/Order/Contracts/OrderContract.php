<?php

namespace App\Domains\Order\Contracts;

use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Models\Entities\Order;

interface OrderContract
{
    public function findById(int $id): ?object;

    public function create(
        CreateOrderDTO $data
    ): Order;

    public function update(int $id, CreateOrderDTO $data): bool;

    public function assignOrder(int $orderId, int $driverId): bool;

    public function getUnassignedOrders(int $limit = 10): array;
}