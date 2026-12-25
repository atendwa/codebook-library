<?php

declare(strict_types=1);

namespace App\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The pages hold source code. Another website must not reach them through a name that points to this computer.
 */
class OnlyThisComputer
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(in_array($request->getHost(), ['localhost', '127.0.0.1'], true), 403);

        return $next($request);
    }
}
