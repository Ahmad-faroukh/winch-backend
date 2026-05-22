<?php

namespace App\Domains\Driver\Actions;

use App\Domains\Driver\DataTransferObjects\DriverOrderFilterDTO;
use App\Domains\Driver\Services\DriverService;

class FetchDriverOrdersAction
{
    public function __construct(
        private readonly DriverService $driverService,
    ) {}

    public function execute(DriverOrderFilterDTO $filterDTO): array
    {
        return $this->driverService->getDriverOrders($filterDTO);
    }
}