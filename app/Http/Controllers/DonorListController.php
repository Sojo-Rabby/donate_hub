<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorListController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $requestedStatus = trim((string) $request->string('status'));
        $requestedBasicInfoStatus = trim((string) $request->string('basic_info_status'));
        $status = in_array($requestedStatus, ['all', 'active', 'suspended', ''], true)
            ? $requestedStatus
            : '';
        $basicInfoStatus = in_array($requestedBasicInfoStatus, ['all', 'completed', 'incomplete', ''], true)
            ? $requestedBasicInfoStatus
            : '';

        $donors = User::query()
            ->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))
            ->when($status === 'active', fn ($query) => $query->whereNull('suspended_at'))
            ->when($status === 'suspended', fn ($query) => $query->whereNotNull('suspended_at'))
            ->when($basicInfoStatus === 'completed', fn ($query) => $query->whereNotNull('basic_information_completed_at'))
            ->when($basicInfoStatus === 'incomplete', fn ($query) => $query->whereNull('basic_information_completed_at'))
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
            ->paginate(20)
            ->withQueryString();

        return view('donor-lists.index', [
            'donors' => $donors,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'basic_info_status' => $basicInfoStatus,
            ],
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->isDonor(), 404);

        return view('donor-lists.show', [
            'donor' => $user,
        ]);
    }
}
