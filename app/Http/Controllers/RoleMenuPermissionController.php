<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\MenuPermissionService;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RoleMenuPermissionController extends Controller
{
    public function __construct(private readonly MenuPermissionService $menuPermissionService)
    {
    }

    public function index(): View
    {
        $this->ensureComponentAndWidgetMenus();

        $roles = Role::query()->orderBy('name')->get();

        $menuCounts = DB::table('menu_role')
            ->selectRaw('role_id, COUNT(*) as total')
            ->groupBy('role_id')
            ->pluck('total', 'role_id');

        return view('role-menus.index', [
            'roles' => $roles,
            'menuCounts' => $menuCounts,
        ]);
    }

    public function edit(Role $role): View
    {
        $this->ensureComponentAndWidgetMenus();

        $menus = Menu::query()->where('is_active', true)->orderBy('section')->orderBy('sort_order')->get();

        $assignedMenuIds = DB::table('menu_role')
            ->where('role_id', $role->id)
            ->pluck('menu_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return view('role-menus.edit', [
            'role' => $role,
            'menus' => $menus,
            'assignedMenuIds' => $assignedMenuIds,
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->ensureComponentAndWidgetMenus();

        $validated = $request->validate([
            'menu_ids' => ['nullable', 'array'],
            'menu_ids.*' => ['integer', 'exists:menus,id'],
        ]);

        $menuIds = collect($validated['menu_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values();

        DB::table('menu_role')->where('role_id', $role->id)->delete();

        if ($menuIds->isNotEmpty()) {
            $rows = $menuIds->map(fn (int $menuId) => [
                'menu_id' => $menuId,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ])->all();

            DB::table('menu_role')->insert($rows);
        }

        $this->menuPermissionService->clearCache();

        return redirect()
            ->route('role-menus.index')
            ->with('success', "Menu permissions updated for role: {$role->name}");
    }

    private function ensureComponentAndWidgetMenus(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $menus = [
            [
                'name' => 'Dashboard Components',
                'key' => 'dashboard_components',
                'route_name' => 'tyro-dashboard.*components*',
                'section' => 'main',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Widgets',
                'key' => 'widgets',
                'route_name' => 'tyro-dashboard.*widgets*',
                'section' => 'main',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Expense / Payment',
                'key' => 'expense_payment',
                'route_name' => 'expense-payment.*',
                'section' => 'administration',
                'sort_order' => 24,
                'is_active' => true,
            ],
            [
                'name' => 'Income / Receipt List',
                'key' => 'income_receipt_list',
                'route_name' => 'income-receipt-list.*',
                'section' => 'administration',
                'sort_order' => 23,
                'is_active' => true,
            ],
            [
                'name' => 'Loan Dashboard',
                'key' => 'loan_dashboard',
                'route_name' => 'loans.dashboard',
                'section' => 'loan_info',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Give Loan',
                'key' => 'give_loan',
                'route_name' => 'loans.create',
                'section' => 'loan_info',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Loan List',
                'key' => 'loan_list',
                'route_name' => 'loans.index',
                'section' => 'loan_info',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Due Loan List',
                'key' => 'due_loan_list',
                'route_name' => 'loans.due',
                'section' => 'loan_info',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Loan Payments',
                'key' => 'loan_payments',
                'route_name' => 'loan-payments.*',
                'section' => 'loan_info',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'User Loan History',
                'key' => 'user_loan_history',
                'route_name' => 'loan-history.*',
                'section' => 'loan_info',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Zakat Dashboard',
                'key' => 'zakat_dashboard',
                'route_name' => 'zakat.dashboard',
                'section' => 'zakat',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Zakat Head Management',
                'key' => 'zakat_heads',
                'route_name' => 'zakat-heads.*',
                'section' => 'zakat',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Give Zakat',
                'key' => 'give_zakat',
                'route_name' => 'zakat.create',
                'section' => 'zakat',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Zakat Approval',
                'key' => 'zakat_approval',
                'route_name' => 'zakat.approval',
                'section' => 'zakat',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Zakat History',
                'key' => 'zakat_history',
                'route_name' => 'zakat.history',
                'section' => 'zakat',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Zakat Report',
                'key' => 'zakat_report',
                'route_name' => 'zakat.report',
                'section' => 'zakat',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::query()->updateOrCreate(
                ['key' => $menu['key']],
                $menu
            );
        }

        $this->menuPermissionService->clearCache();
    }
}
