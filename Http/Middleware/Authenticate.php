<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    public function handle($request, Closure $next, $guard = null)
    {
        $guard = $guard ?? 'web';

        // If user is authenticated, let them pass
        if (Auth::guard($guard)->check()) {
            return $next($request);
        }

        // If guest, redirect to correct login page based on guard
        if ($guard === 'student') {
            return redirect()->to(url('student/login'));
        }

        if ($guard === 'teacher') {
            return redirect()->to(url('teacher/login'));
        }

        if ($guard === 'admin') {
            return redirect()->to(url('admin/login'));
        }

        // Default fallback
        return redirect()->to(url('login'));
    }
}
