<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->role !== $role) {
            // Redirect based on actual role to avoid infinite redirect
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('error', 'Unauthorized access.');
            } elseif ($user->role === 'educator') {
                return redirect()->route('educator.dashboard')->with('error', 'Unauthorized access.');
            } elseif ($user->role === 'student') {
                return redirect()->route('student.dashboard')->with('error', 'Unauthorized access.');
            }
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }
}
