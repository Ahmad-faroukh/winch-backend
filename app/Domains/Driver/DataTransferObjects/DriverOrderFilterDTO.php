<?php

namespace App\Domains\Driver\DataTransferObjects;

class DriverOrderFilterDTO
{
    public function __construct(
        public readonly int     $driverId,
        public readonly ?string $orderStatus = null,
        public readonly ?string $sortBy = 'created_at',
        public readonly string  $sortOrder = 'desc',
        public readonly int     $perPage = 20,
        public readonly int     $page = 1,
    )
    {
    }

    public static function fromRequest(int $driverId, array $query): self
    {
        return new self(
            driverId: $driverId,
            orderStatus: $query['orderStatus'] ?? null,
            sortBy: $query['sortBy'] ?? 'created_at',
            sortOrder: $query['sortOrder'] ?? 'desc',
            perPage: (int)($query['perPage'] ?? 20),
            page: (int)($query['page'] ?? 1),
        );
    }
}