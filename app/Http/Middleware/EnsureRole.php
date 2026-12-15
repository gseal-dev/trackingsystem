<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Limit a route to one or more roles, e.g. ->middleware('role:Admin')
 * or ->middleware('role:Admin,Staff'). Use it after the "auth" middleware.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->user()?->role?->roleName;

        if (! $role) {
            abort(403, 'You do not have permission to do this.');
        }

        // "Staff" matches any staff variant (Staff Issuances, Incoming, Outgoing).
        foreach ($roles as $required) {
            if ($role === $required || ($required === 'Staff' && in_array($role, User::STAFF_ROLES, true))) {
                return $next($request);
            }
        }

        abort(403, 'You do not have permission to do this.');
    }
}
