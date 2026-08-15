<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StatusMiddleware
{
    public function handle(Request $request, Closure $next, string $status = 'active'): Response
    {
        if (! $request->user() || $request->user()->status !== $status) {
            abort(403, 'บัญชีของคุณยังไม่ได้รับการอนุมัติ');
        }

        return $next($request);
    }
}
