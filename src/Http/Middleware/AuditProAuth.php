<?php

namespace Codersandip\AuditPro\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AuditProAuth Middleware
 *
 * Protects the AuditPro admin panel routes.
 * Extend with role/permission checks as needed.
 */
class AuditProAuth
{
    public function handle(Request $request, Closure $next, string $permission = null): Response
    {
        if (! auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login');
        }

        if ($permission && ! $this->userHasPermission($permission)) {
            abort(403, 'You do not have permission to view audit logs.');
        }

        return $next($request);
    }

    protected function userHasPermission(string $permission): bool
    {
        $user = auth()->user();

        if (method_exists($user, 'can')) {
            return $user->can($permission);
        }

        return (bool) ($user->is_admin ?? false);
    }
}
