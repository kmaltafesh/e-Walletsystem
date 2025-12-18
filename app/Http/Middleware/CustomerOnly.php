<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
{
    if ($request->user() && $request->user()->type === 'customer') {
        return $next($request);
    }

    abort(403, 'غير مصرح لك بالدخول');
}

}
