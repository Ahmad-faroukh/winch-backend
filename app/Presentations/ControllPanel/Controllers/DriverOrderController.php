<?php

namespace App\Presentations\ControllPanel\Controllers;

use App\Domains\Driver\Actions\FetchDriverOrdersAction;
use App\Domains\Driver\DataTransferObjects\DriverOrderFilterDTO;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Presentations\API\Resources\DriverOrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverOrderController extends Controller
{
    public function getOrders(
        Request $request,
        int $id,
        FetchDriverOrdersAction $action
    ): JsonResponse {
        try {
            $filterDTO = DriverOrderFilterDTO::fromRequest($id, $request->validated());
            $orders = $action->execute($filterDTO);

            return ApiResponse::success(
                'Driver orders fetched successfully',
                [
                    'data' => DriverOrderResource::collection($orders['data']),
                    'pagination' => [
                        'total' => $orders['total'],
                        'per_page' => $orders['per_page'],
                        'current_page' => $orders['current_page'],
                        'last_page' => $orders['last_page'],
                    ],
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), 500);
        }
    }
}