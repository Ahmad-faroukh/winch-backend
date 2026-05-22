<?php

namespace App\Presentations\ControllPanel\Controllers;

use App\Domains\Order\Contracts\OrderContract;
use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Jobs\CreateOrderJob;
use App\Presentations\ControllPanel\Requests\CreateOrderRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function __construct(
        protected OrderContract $orders
    )
    {
    }

    public function index(Request $request): JsonResponse
    {
        $status   = $request->get('status');
        $driverId = $request->get('driverId');
        $orderStatus = $request->get('orderStatus');
        $perPage  = $request->get('perPage', 20);

        $orders = $this->orders->listOrders(
            $status,
            $driverId,
            $orderStatus,
            $perPage
        );

        return response()->json($orders);
    }

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $dto = new CreateOrderDTO(
            clientId: $request->client_id,
            pickupLatitude: $request->pickupLatitude,
            pickupLongitude: $request->pickupLongitude,
            pickupLocation: $request->pickupLocation,
            dropoffLatitude: $request->dropoffLatitude,
            dropoffLongitude: $request->dropoffLongitude,
            dropoffLocation: $request->dropoffLocation,
            ip: $_SERVER["HTTP_CF_CONNECTING_IP"] ?? ($request->getClientIps()[0] ?? $request->ip()),
        );

        CreateOrderJob::dispatch($dto);

        return response()->json([
            'status'  => 'success',
            'message' => 'Order placed successfully.',
            'data'    => $dto->toArray(),
        ], 202);
    }

    public function assignOrder(int $id): JsonResponse
    {
        $result = $this->orders->assignOrder($id);

        if (!$result) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to assign order.',
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Order assigned successfully.',
        ]);
    }
}