<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MenuPermissionService
{
    private const CACHE_KEY = 'menu_permissions.active_menus';

    public function getActiveMenus(): Collection
    {
        if (! Schema::hasTable('menus')) {
            return collect();
        }

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () {
            return Menu::query()
                ->where('is_active', true)
                ->with('roles:id,slug')
                ->orderBy('section')
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function getUserRoleSlugs(?User $user): array
    {
        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return [];
        }

        return $user->tyroRoleSlugs();
    }

    public function getAccessibleMenusForUser(?User $user): Collection
    {
        $roleSlugs = $this->getUserRoleSlugs($user);

        if (empty($roleSlugs)) {
            return collect();
        }

        return $this->getActiveMenus()->filter(function (Menu $menu) use ($roleSlugs) {
            $allowedRoles = $menu->roles->pluck('slug')->all();

            if (empty($allowedRoles)) {
                return false;
            }

            return ! empty(array_intersect($roleSlugs, $allowedRoles)) || in_array('*', $roleSlugs, true);
        })->values();
    }

    public function userCanAccessMenuKey(?User $user, string $menuKey): bool
    {
        $menu = $this->getActiveMenus()->firstWhere('key', $menuKey);

        if (! $menu) {
            return false;
        }

        return $this->userCanAccessMenu($user, $menu);
    }

    public function userCanAccessRoute(?User $user, ?string $routeName): bool
    {
        if (! $routeName) {
            return true;
        }

        $matchedMenu = $this->getActiveMenus()
            ->filter(fn (Menu $menu) => Str::is($menu->route_name, $routeName))
            ->sortByDesc(fn (Menu $menu) => strlen((string) $menu->route_name))
            ->first();

        // If the route is not linked to any menu, keep it accessible.
        if (! $matchedMenu) {
            return true;
        }

        return $this->userCanAccessMenu($user, $matchedMenu);
    }

    public function resolveRouteName(Menu $menu): ?string
    {
        $pattern = $menu->route_name;

        if (str_ends_with($pattern, '.*')) {
            return str_replace('.*', '.index', $pattern);
        }

        if (str_ends_with($pattern, '*')) {
            return rtrim($pattern, '*');
        }

        return $pattern;
    }

    public function menuUrl(Menu $menu): ?string
    {
        $routeName = $this->resolveRouteName($menu);

        if (! $routeName || ! Route::has($routeName)) {
            return null;
        }

        return route($routeName);
    }

    public function isMenuActive(Menu $menu): bool
    {
        return request()->routeIs($menu->route_name);
    }

    private function userCanAccessMenu(?User $user, Menu $menu): bool
    {
        $roleSlugs = $this->getUserRoleSlugs($user);

        if (empty($roleSlugs)) {
            return false;
        }

        $allowedRoles = $menu->roles->pluck('slug')->all();

        if (empty($allowedRoles)) {
            return false;
        }

        return ! empty(array_intersect($roleSlugs, $allowedRoles)) || in_array('*', $roleSlugs, true);
    }
}
