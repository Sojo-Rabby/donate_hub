<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use HasinHayder\Tyro\Concerns\HasTyroRoles;
use HasinHayder\TyroDashboard\Traits\HasProfilePhoto;
use HasinHayder\TyroLogin\Traits\HasTwoFactorAuth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasProfilePhoto, HasTwoFactorAuth, HasTyroRoles;

    private const PROTECTED_ADMIN_ROLE_SLUGS = ['admin', 'super-admin', '*'];

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'father_name',
        'ssc_batch_year',
        'occupation',
        'ssc_school_name',
        'hsc_college_name',
        'present_address',
        'permanent_address',
        'phone_number',
        'monthly_subscription_amount',
        'can_view_income_chart',
        'can_view_expense_chart',
        'can_view_balance_summary',
        'can_view_payment_method_balance',
        'basic_information_completed_at',
        'suspended_at',
        'suspension_reason',
        'use_gravatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'monthly_subscription_amount' => 'decimal:2',
            'can_view_income_chart' => 'boolean',
            'can_view_expense_chart' => 'boolean',
            'can_view_balance_summary' => 'boolean',
            'can_view_payment_method_balance' => 'boolean',
            'basic_information_completed_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('hide_admin_users_from_sub_admins', function (Builder $builder): void {
            if (! static::authenticatedUserIsRestrictedSubAdmin()) {
                return;
            }

            $builder->whereDoesntHave('roles', function (Builder $query): void {
                $query->whereIn('slug', static::protectedAdminRoleSlugs());
            });
        });
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function loanPayments(): HasMany
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function zakatTransactions(): HasMany
    {
        return $this->hasMany(ZakatTransaction::class);
    }

    public function isActive(): bool
    {
        return $this->suspended_at === null;
    }

    public function isDonor(): bool
    {
        return method_exists($this, 'tyroRoleSlugs')
            && in_array('donor', $this->tyroRoleSlugs(), true);
    }

    public static function protectedAdminRoleSlugs(): array
    {
        return self::PROTECTED_ADMIN_ROLE_SLUGS;
    }

    public static function authenticatedUserIsRestrictedSubAdmin(): bool
    {
        if (! Auth::hasUser()) {
            return false;
        }

        $user = Auth::user();

        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $roleSlugs = (array) $user->tyroRoleSlugs();

        return in_array('sub-admin', $roleSlugs, true)
            && empty(array_intersect(self::PROTECTED_ADMIN_ROLE_SLUGS, $roleSlugs));
    }

    public function hasCompletedBasicInformation(): bool
    {
        $requiredFields = [
            'name',
            'email',
            'father_name',
            'ssc_batch_year',
            'occupation',
            'ssc_school_name',
            'hsc_college_name',
            'present_address',
            'permanent_address',
            'phone_number',
            'monthly_subscription_amount',
        ];

        foreach ($requiredFields as $field) {
            if (blank($this->{$field})) {
                return false;
            }
        }

        return true;
    }
}
