<?php

namespace App\Domains\Driver\Services;

use App\Domains\Driver\Contracts\DriverContract;
use App\Domains\Driver\Models\Entities\Driver;

class DriverService implements DriverContract
{
    public function findById(int $id): ?object
    {
        return Driver::find($id);
    }

    public function findByIdOrFail(int $id): object
    {
        return Driver::findOrFail($id);
    }

    public function listDriversForSelect(): array
    {
        return Driver::query()->select('id', 'name')->get()->toArray();
    }


}