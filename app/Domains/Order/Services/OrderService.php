<?php

namespace App\Domains\Order\Services;

use App\Domains\Driver\Models\Entities\Driver;
use App\Domains\Order\Contracts\OrderContract;
use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use App\Domains\Order\Models\Entities\Order;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

class OrderService implements OrderContract
{
    public function findById(int $id): ?object
    {
        return Order::find($id);
    }

    public function listOrders(
        ?string $status = null,
        ?string $driverId = null,
        ?string $orderStatus = null,
        int     $perPage = 20
    ): CursorPaginator
    {

        return Order::query()
            ->select([
                'orders.id',
                'orders.driver_id',
                'orders.orderStatus',
                'orders.pickupLocation',
                'orders.dropoffLocation',
                'drivers.name as driver_name',
            ])
            ->leftJoin('drivers', 'drivers.id', '=', 'orders.driver_id')
            ->when($status, function ($query) use ($status) {
                $query->where('orders.orderStatus', $status);
            })
            ->when($driverId, function ($query) use ($driverId) {
                $query->where('orders.driver_id', $driverId);
            })
            ->when($orderStatus, function ($query) use ($orderStatus) {
                $query->where('orders.orderStatus', $orderStatus);
            })
            ->orderBy('orders.id', 'desc')
            ->cursorPaginate($perPage);
    }

    public function save(array $data): bool
    {
        $order = new Order($data);

        return $order->save();
    }

    public function create(
        CreateOrderDTO $data
    ): Order
    {
        return Order::query()->create([
            'client_id'        => $data->clientId,
            'pickupLatitude'   => $data->pickupLatitude,
            'pickupLongitude'  => $data->pickupLongitude,
            'pickupLocation'   => $data->pickupLocation ?? null,
            'dropoffLatitude'  => $data->dropoffLatitude ?? null,
            'dropoffLongitude' => $data->dropoffLongitude ?? null,
            'dropoffLocation'  => $data->dropoffLocation ?? null,
            'ip'               => $data->ip,
            'orderStatus'      => 'pending',
        ]);
    }

    public function update(int $id, CreateOrderDTO $data): bool
    {
        $order = $this->findById($id);

        if (!$order) {
            return false;
        }

        $order->driver_id        = $data->driver_id ?? $order->driver_id;
        $order->client_id        = $data->clientId ?? $order->client_id;
        $order->pickupLatitude   = $data->pickupLatitude ?? $order->pickupLatitude;
        $order->pickupLongitude  = $data->pickupLongitude ?? $order->pickupLongitude;
        $order->pickupLocation   = $data->pickupLocation ?? $order->pickupLocation;
        $order->dropoffLatitude  = $data->dropoffLatitude ?? $order->dropoffLatitude;
        $order->dropoffLongitude = $data->dropoffLongitude ?? $order->dropoffLongitude;
        $order->dropoffLocation  = $data->dropoffLocation ?? $order->dropoffLocation;

        if (property_exists($data, 'orderStatus') && ($data->orderStatus !== null)) {
            $order->orderStatus = $data->orderStatus;
        }

        return $order->save();
    }

    /**
     * @throws \Throwable
     */
    public function assignOrder(int $orderId): bool
    {
        return DB::transaction(function () use ($orderId) {

            //to prevent two orders selecting the same driver at the same time
            $order = Order::query()
                ->lockForUpdate()
                ->find($orderId);

            if (!$order) {
                return false;
            }

            // already assigned
            if ($order->driver_id) {
                return false;
            }

            // nearest AVAILABLE driver only
            $driver = Driver::query()
                ->where('active', true)
                ->where('is_available', true)
                ->whereNotNull('currentLatitude')
                ->whereNotNull('currentLongitude')
                ->selectRaw("
                drivers.*,
                (
                    6371 * acos(
                        cos(radians(?))
                        * cos(radians(currentLatitude))
                        * cos(radians(currentLongitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(currentLatitude))
                    )
                ) AS distance
            ", [
                    $order->pickupLatitude,
                    $order->pickupLongitude,
                    $order->pickupLatitude,
                ])
                ->orderBy('distance')
                ->lockForUpdate()
                ->first();

            if (!$driver) {
                return false;
            }

            // assign order
            $order->driver_id   = $driver->id;
            $order->orderStatus = 'assigned';

            $order->save();

            // mark driver unavailable
            $driver->is_available = false;
            $driver->save();

            return true;
        });
    }

}