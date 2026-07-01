<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // Redirect based on actual role
        return match($user->role) {
            'admin'       => redirect()->route('admin.dashboard'),
            'tour_leader' => redirect()->route('tourleader.dashboard'),
            default       => redirect()->route('customer.dashboard'),
        };
    }
}
