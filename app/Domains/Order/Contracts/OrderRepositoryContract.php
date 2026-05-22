<?php

namespace App\Domains\Order\Contracts;

interface OrderRepositoryContract
{
    public function findById(int $id): ?object;

    public function save(array $data): bool;

    public function update(int $id, array $data): bool;

    public function assignOrder(int $orderId, int $driverId): bool;

    public function getUnassignedOrders(int $limit = 10): array;
}