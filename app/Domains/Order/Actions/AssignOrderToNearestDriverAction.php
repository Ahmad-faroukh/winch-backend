<?php

namespace App\Domains\Order\Actions;

use App\Domains\Order\DataTransferObjects\AssignOrderDTO;
use App\Domains\Order\Services\OrderAssignmentService;

class AssignOrderToNearestDriverAction
{
    public function __construct(
        private readonly OrderAssignmentService $orderAssignmentService,
    )
    {
    }

    public function execute(int $orderId): object
    {
        $order = app('order.repository')->findByIdOrFail($orderId);

        $assignOrderDTO = AssignOrderDTO::fromOrder($order);

        return $this->orderAssignmentService->assignOrderToNearestDriver($assignOrderDTO);
    }
}