<?php

namespace App\Http\Middleware;

use App\Services\MenuPermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuAccess
{
    public function __construct(private readonly MenuPermissionService $menuPermissionService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (! $this->menuPermissionService->userCanAccessRoute($request->user(), $routeName)) {
            abort(403, 'You are not authorized to access this menu.');
        }

        return $next($request);
    }
}
