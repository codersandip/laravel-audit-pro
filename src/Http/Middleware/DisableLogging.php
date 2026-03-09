<?php

namespace Codersandip\AuditPro\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * DisableLogging Middleware
 *
 * Attach this middleware to any route or route group to prevent
 * the observer from writing audit logs during that request.
 *
 * Usage in routes/web.php:
 *   Route::middleware('audit-pro.disable')->group(function () { … });
 */
class DisableLogging
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->instance('audit-pro.disabled', true);

        return $next($request);
    }
}
