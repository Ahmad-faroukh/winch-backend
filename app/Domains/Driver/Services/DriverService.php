<?php

namespace App\Domains\Driver\Services;

use App\Domains\Driver\Contracts\DriverRepositoryContract;
use App\Domains\Driver\Models\Entities\Driver;

class DriverService implements DriverRepositoryContract
{
    public function findById(int $id): ?object
    {
        return Driver::find($id);
    }

    public function findByIdOrFail(int $id): object
    {
        return Driver::findOrFail($id);
    }

    public function findNearestAvailableDriver(float $latitude, float $longitude): ?array
    {
        // Simple distance calculation (Haversine formula can be used for accuracy)
        // This assumes drivers have location columns; adjust based on your schema
        $driver = Driver::where('active', true)
            ->where('intrip', false)
            ->orderBy('created_at') // Placeholder - replace with actual distance calculation
            ->first();

        if (!$driver) {
            return null;
        }

        return [
            'id' => $driver->id,
            'name' => $driver->name,
            'active' => $driver->active,
        ];
    }

    public function getAvailableDrivers(): array
    {
        return Driver::where('active', true)
            ->where('intrip', false)
            ->get(['id', 'name', 'active', 'intrip'])
            ->toArray();
    }

    public function update(int $id, array $data): bool
    {
        $driver = $this->findById($id);

        if (!$driver) {
            return false;
        }

        return $driver->update($data);
    }
}