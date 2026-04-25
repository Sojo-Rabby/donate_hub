<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictSubAdminUserManagement
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! User::authenticatedUserIsRestrictedSubAdmin()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (! in_array($routeName, ['tyro-dashboard.users.store', 'tyro-dashboard.users.update'], true)) {
            return $next($request);
        }

        $roleIds = array_map('intval', (array) $request->input('roles', []));

        if ($roleIds === []) {
            return $next($request);
        }

        $hasProtectedRole = Role::query()
            ->whereIn('id', $roleIds)
            ->whereIn('slug', User::protectedAdminRoleSlugs())
            ->exists();

        if ($hasProtectedRole) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['roles' => 'Sub Admin users cannot assign Admin roles.']);
        }

        return $next($request);
    }
}
