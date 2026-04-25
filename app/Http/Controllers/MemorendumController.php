<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMemorendumRequest;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MemorendumController extends Controller
{
    public function show(): View
    {
        $hasAppSettingsTable = Schema::hasTable('app_settings');

        return view('memorendum.show', [
            'hasAppSettingsTable' => $hasAppSettingsTable,
            'memorendum' => $hasAppSettingsTable
                ? AppSetting::getValue('memorendum')
                : null,
        ]);
    }

    public function edit(): View
    {
        $hasAppSettingsTable = Schema::hasTable('app_settings');

        return view('memorendum.edit', [
            'hasAppSettingsTable' => $hasAppSettingsTable,
            'memorendum' => $hasAppSettingsTable
                ? AppSetting::getValue('memorendum')
                : null,
        ]);
    }

    public function update(UpdateMemorendumRequest $request): RedirectResponse
    {
        if (! Schema::hasTable('app_settings')) {
            return redirect()
                ->route('memorendum.edit')
                ->with('error', 'App settings table is missing. Please run migration first.');
        }

        AppSetting::setValue('memorendum', $request->validated('memorendum'));

        return redirect()
            ->route('memorendum.edit')
            ->with('success', 'Memorendum updated successfully.');
    }
}
