<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\DonorDueService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DueDonorListController extends Controller
{
    public function __construct(private readonly DonorDueService $donorDueService)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $requestedStatus = trim((string) $request->string('status'));
        $status = in_array($requestedStatus, ['all', 'active', 'suspended', ''], true)
            ? $requestedStatus
            : '';

        $donors = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->when($status === 'active', fn ($query) => $query->whereNull('suspended_at'))
            ->when($status === 'suspended', fn ($query) => $query->whereNotNull('suspended_at'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone_number', 'like', '%'.$search.'%')
                        ->orWhere('father_name', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->get();

        $dueDonors = $donors
            ->map(function (User $donor) {
                $summary = $this->donorDueService->calculateUserDueSummary($donor);

                return (object) array_merge(
                    $donor->toArray(),
                    [
                        'id' => $donor->id,
                        'name' => $donor->name,
                        'email' => $donor->email,
                        'phone_number' => $donor->phone_number,
                        'father_name' => $donor->father_name,
                        'profile_photo_url' => $donor->profile_photo_url,
                        'monthly_subscription_amount' => $donor->monthly_subscription_amount,
                        'suspended_at' => $donor->suspended_at,
                        'due_month_count' => $summary['due_month_count'],
                        'due_total' => $summary['due_total'],
                        'due_months' => $summary['due_months'],
                        'last_payment_month' => $summary['last_payment_month'],
                        'basic_information_completed' => $donor->hasCompletedBasicInformation(),
                        'is_active' => $donor->isActive(),
                        'user_model' => $donor,
                    ]
                );
            })
            ->filter(fn (object $donor) => (float) $donor->due_total > 0)
            ->sortByDesc(fn (object $donor) => [(float) $donor->due_total, $donor->id])
            ->values();

        $paginatedDonors = $this->paginateCollection($dueDonors, 20, $request);

        return view('due-donor-lists.index', [
            'donors' => $paginatedDonors,
            'summary' => [
                'donor_count' => $dueDonors->count(),
                'total_due_amount' => (float) $dueDonors->sum('due_total'),
                'total_due_months' => (int) $dueDonors->sum('due_month_count'),
            ],
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->isDonor(), 404);

        $summary = $this->donorDueService->calculateUserDueSummary($user);
        abort_if((float) ($summary['due_total'] ?? 0) <= 0, 404);

        return view('donor-lists.show', [
            'donor' => $user,
        ]);
    }

    private function paginateCollection(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $items->forPage($currentPage, $perPage)->values();

        return new LengthAwarePaginator(
            $currentItems,
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }
}
