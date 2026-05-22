<?php

namespace App\Domains\Order\Jobs;

use App\Domains\Order\Contracts\OrderContract;
use App\Domains\Order\DataTransferObjects\CreateOrderDTO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CreateOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly CreateOrderDTO $dto
    )
    {
        //
    }

    /**
     * Execute the job.
     * @throws \Throwable
     */
    public function handle(): void
    {
        try {
            $orders = app(OrderContract::class);

            // Create the order using the contract
            $orders->create($this->dto);
        } catch (\Throwable $e) {
            Log::error('CreateOrderJob failed: ' . $e->getMessage(), [
                'dto'       => $this->dto,
                'exception' => $e,
            ]);
            throw $e;
        }
    }
}