<?php

namespace App\Presentations\ControllPanel\Controllers;

use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Jobs\CreateOrderJob;
use App\Presentations\ControllPanel\Requests\CreateOrderRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class OrdersController extends Controller
{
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
            'message' => 'Order creation queued.',
            'data'    => $dto->toArray(),
        ], 202);
    }
}