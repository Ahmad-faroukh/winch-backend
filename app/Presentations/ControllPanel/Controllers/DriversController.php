<?php

namespace App\Presentations\ControllPanel\Controllers;

use App\Domains\Driver\Services\DriverService;
use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Jobs\CreateOrderJob;
use App\Presentations\ControllPanel\Requests\CreateOrderRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriversController extends Controller
{
    public function __construct(
        protected DriverService $drivers
    )
    {
    }

    public function getDriversForSelect(): JsonResponse
    {

        $drivers = $this->drivers->listDriversForSelect();

        return response()->json($drivers);
    }
}