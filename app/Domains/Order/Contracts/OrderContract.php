<?php

namespace App\Domains\Order\Contracts;

use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Models\Entities\Order;
use Illuminate\Contracts\Pagination\CursorPaginator;

interface OrderContract
{
    public function findById(int $id): ?object;

    public function listOrders(
        ?string $status = null,
        ?string $driverId = null,
        ?string $orderStatus = null,
        int     $perPage = 20
    ): CursorPaginator;

    public function create(
        CreateOrderDTO $data
    ): Order;

    public function update(int $id, CreateOrderDTO $data): bool;

    public function assignOrder(int $orderId): bool;

}