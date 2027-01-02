<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->isApproved()) {
            return $next($request);
        }

        return $request->expectsJson()
            ? abort(403, 'Account awaiting approval.')
            : redirect()->route('approval.notice');
    }
}
