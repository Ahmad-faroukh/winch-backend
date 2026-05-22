<?php

namespace App\Presentations\ControllPanel\Middleware;

use App\Domains\Order\Models\Entities\Order;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSpamAttacksMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $ip = $_SERVER["HTTP_CF_CONNECTING_IP"] ?? ($request->getClientIps()[0] ?? $request->ip());

        $logs = Order::query()->where('ip', $ip)->where('created_at', '>', now()->subHours(24))->count();

        //change to how ever many attemps you allow per day
        if ($logs >= 20) {
            //uncomment for web requests
//            abort(Response::HTTP_FORBIDDEN, 'You are blocked due to suspicious activity.');

            //for api requests
            return response()->json([
                'status'  => 'failed',
                'message' => 'You are blocked due to suspicious activity.'
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
