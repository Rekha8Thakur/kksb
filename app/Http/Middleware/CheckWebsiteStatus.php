<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class CheckWebsiteStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Get the current website status (default to live/actual site)
        $status = Setting::get('website_status', 'live');

        // If website is active/live, proceed normally
        if ($status === 'live') {
            return $next($request);
        }

        // 2. Define safe routes that should NEVER be blocked
        // This ensures super admin can log in and manage settings, and deployment links still work.
        $exemptPatterns = [
            'admin*',
            'login*',
            'logout*',
            'register*',
            'init-admin*',
            'force-reset-password*',
            'deploy*',
            'test-symlink*',
        ];

        foreach ($exemptPatterns as $pattern) {
            if ($request->is($pattern)) {
                return $next($request);
            }
        }

        // 3. Bypass if the user is an authenticated administrator
        // This allows admins to preview the actual site while it's in maintenance or coming soon mode.
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->hasRole('Super Admin') || $user->can('manage settings')) {
                return $next($request);
            }
        }

        // 4. Return the appropriate landing page based on the status
        if ($status === 'coming_soon') {
            return response()->view('coming-soon');
        }

        if ($status === 'maintenance') {
            return response()->view('under-service');
        }

        return $next($request);
    }
}
