<?php

namespace Tests\Feature;

use App\Models\User;
use HasinHayder\Tyro\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubAdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_sub_admin_user_list_hides_admin_users(): void
    {
        [$adminRole, $subAdminRole, $donorRole] = $this->roles();

        $admin = User::factory()->create(['name' => 'Primary Admin', 'email' => 'root@example.com']);
        $admin->roles()->attach($adminRole);

        $subAdmin = User::factory()->create(['name' => 'Sub Admin User', 'email' => 'sub-admin@example.com']);
        $subAdmin->roles()->attach($subAdminRole);

        $donor = User::factory()->create(['name' => 'Visible Donor', 'email' => 'donor@example.com']);
        $donor->roles()->attach($donorRole);

        $this->actingAs($subAdmin)
            ->get(route('tyro-dashboard.users.index'))
            ->assertOk()
            ->assertDontSee('Primary Admin')
            ->assertDontSee('root@example.com')
            ->assertDontSee('value="'.$adminRole->slug.'"', false)
            ->assertSee('Visible Donor')
            ->assertSee('donor@example.com');
    }

    public function test_sub_admin_cannot_open_or_update_admin_users(): void
    {
        [$adminRole, $subAdminRole, $donorRole] = $this->roles();

        $admin = User::factory()->create(['name' => 'Primary Admin', 'email' => 'root@example.com']);
        $admin->roles()->attach($adminRole);

        $subAdmin = User::factory()->create(['email' => 'sub-admin@example.com']);
        $subAdmin->roles()->attach($subAdminRole);

        $this->actingAs($subAdmin)
            ->get(route('tyro-dashboard.users.edit', $admin->id))
            ->assertNotFound();

        $this->actingAs($subAdmin)
            ->put(route('tyro-dashboard.users.update', $admin->id), [
                'name' => 'Changed Admin',
                'email' => 'changed-admin@example.com',
                'roles' => [$donorRole->id],
                'can_view_income_chart' => '0',
                'can_view_expense_chart' => '0',
                'can_view_balance_summary' => '0',
                'can_view_payment_method_balance' => '0',
            ])
            ->assertNotFound();

        $this->assertSame(
            'Primary Admin',
            User::withoutGlobalScopes()->findOrFail($admin->id)->name
        );
    }

    public function test_sub_admin_cannot_assign_admin_roles_to_users(): void
    {
        [$adminRole, $subAdminRole, $donorRole] = $this->roles();

        $subAdmin = User::factory()->create(['email' => 'sub-admin@example.com']);
        $subAdmin->roles()->attach($subAdminRole);

        $donor = User::factory()->create(['name' => 'Visible Donor', 'email' => 'donor@example.com']);
        $donor->roles()->attach($donorRole);

        $this->actingAs($subAdmin)
            ->from(route('tyro-dashboard.users.edit', $donor->id))
            ->put(route('tyro-dashboard.users.update', $donor->id), [
                'name' => 'Visible Donor',
                'email' => 'donor@example.com',
                'roles' => [$adminRole->id],
                'can_view_income_chart' => '0',
                'can_view_expense_chart' => '0',
                'can_view_balance_summary' => '0',
                'can_view_payment_method_balance' => '0',
            ])
            ->assertRedirect(route('tyro-dashboard.users.edit', $donor->id))
            ->assertSessionHasErrors('roles');

        $this->assertFalse($donor->fresh()->roles()->where('slug', 'admin')->exists());
    }

    /**
     * @return array{Role, Role, Role}
     */
    private function roles(): array
    {
        return [
            Role::query()->create(['name' => 'Admin', 'slug' => 'admin']),
            Role::query()->create(['name' => 'Sub Admin', 'slug' => 'sub-admin']),
            Role::query()->create(['name' => 'Donor', 'slug' => 'donor']),
        ];
    }
}
