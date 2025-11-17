<?php

namespace App\Http\Middleware;

use Closure;
use Jenssegers\Agent\Agent;

class DetectDevice
{
    public function handle($request, Closure $next)
    {
        $agent = new Agent();

        if ($agent->isMobile()) {
            view()->share('isMobile', true);
        } else {
            view()->share('isMobile', false);
        }

        return $next($request);
    }
}
