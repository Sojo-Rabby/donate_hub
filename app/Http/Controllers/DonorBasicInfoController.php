<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateDonorBasicInfoRequest;
use HasinHayder\TyroDashboard\Support\DashboardRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorBasicInfoController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()?->isDonor(), 403);

        return view('donor-basic-info.edit', [
            'donor' => $request->user(),
        ]);
    }

    public function update(UpdateDonorBasicInfoRequest $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user?->isDonor(), 403);

        $payload = $request->validated();
        $user->fill($payload);
        $user->basic_information_completed_at = $user->hasCompletedBasicInformation()
            ? now()
            : null;
        $user->save();

        return redirect()
            ->route('donor-basic-info.edit')
            ->with('success', 'Basic information updated successfully.');
    }
}
