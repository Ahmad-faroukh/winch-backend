<?php

namespace App\Domains\Driver\Contracts;

interface DriverContract
{
    public function findById(int $id): ?object;

    public function findByIdOrFail(int $id): object;

    public function listDriversForSelect(): array;
}