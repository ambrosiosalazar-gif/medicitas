<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->query('role') === 'patient') {
            abort(403, 'Unauthorized access. Only administrators can access CRUD maintenance.');
        }

        return $next($request);
    }
}