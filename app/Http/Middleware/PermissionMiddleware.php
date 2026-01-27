<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'يرجى تسجيل الدخول أولاً');
        }
        
        /** @var User|null $user */
        $user = Auth::user();
        
        if (!$user || !$user->hasPermission($permission)) {
            $dashboardRoute = $user ? $user->getDashboardRoute() : 'login';
            return redirect()->route($dashboardRoute)
                ->with('error', 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
        }
        
        return $next($request);
    }
}
