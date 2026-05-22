<?php

namespace App\Domains\Driver\Contracts;

interface DriverContract
{
    public function findById(int $id): ?object;

    public function findByIdOrFail(int $id): object;

    public function findNearestAvailableDriver(float $latitude, float $longitude): ?array;

    public function getAvailableDrivers(): array;

    public function update(int $id, array $data): bool;
}