<?php

namespace Common\Auth\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyApiAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allow disabling strict API permission enforcement via config.
        // This helps API clients (e.g., Postman) access endpoints without
        // assigning the 'api.access' permission to roles.
        if (!requestIsFromFrontend()) {
            $enforce = (bool) config('common.site.require_api_access_permission', false);
            if (!$enforce) {
                return $next($request);
            }
        }

        $model = $request->user() ?: app('guestRole');

        if (!requestIsFromFrontend() && !$model->hasPermission('api.access')) {
            abort(401);
        }

        return $next($request);
    }
}
