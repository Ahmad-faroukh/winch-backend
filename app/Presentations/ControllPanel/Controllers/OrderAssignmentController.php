<?php

namespace App\Presentations\ControllPanel\Controllers;

use App\Domains\Order\Actions\AssignOrderToNearestDriverAction;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Presentations\API\Requests\AssignOrderRequest;
use App\Presentations\API\Resources\OrderResource;
use Illuminate\Http\JsonResponse;

class OrderAssignmentController extends Controller
{
    public function assign(
        AssignOrderRequest               $request,
        int                              $id,
        AssignOrderToNearestDriverAction $action
    ): JsonResponse
    {
        try {
            $order = $action->execute($id);

            return ApiResponse::success(
                'Order assigned successfully',
                new OrderResource($order),
                201
            );
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred', 500);
        }
    }
}