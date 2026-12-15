<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LoggingInfoMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->path() != 'up') {
            $info = [
                'fullUrl' => $request->fullUrl(),
                'ip' => $request->ip(),
                'ua' => $request->headers->get('user-agent'),
            ];
            logger()->info('Request Info : ', $info);
        }

        return $next($request);
    }
}
