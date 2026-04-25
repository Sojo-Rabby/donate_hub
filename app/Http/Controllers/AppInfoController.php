<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAppInfoRequest;
use App\Models\AppSetting;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AppInfoController extends Controller
{
    public function edit(): View
    {
        $hasAppSettingsTable = Schema::hasTable('app_settings');
        $hasMenusTable = Schema::hasTable('menus');

        return view('app-info.edit', [
            'hasAppSettingsTable' => $hasAppSettingsTable,
            'hasMenusTable' => $hasMenusTable,
            'appName' => $hasAppSettingsTable
                ? AppSetting::getValue('app_name', config('app.name', 'Laravel'))
                : config('app.name', 'Laravel'),
            'appFooter' => $hasAppSettingsTable
                ? AppSetting::getValue('app_footer')
                : null,
            'appLogo' => $hasAppSettingsTable
                ? AppSetting::getValue('app_logo', config('tyro-dashboard.branding.logo'))
                : config('tyro-dashboard.branding.logo'),
            'automationSettings' => [
                'auto_txn_mode' => $hasAppSettingsTable
                    ? AppSetting::getValue('auto_txn_mode', 'monthly')
                    : 'monthly',
                'auto_txn_day' => $hasAppSettingsTable
                    ? AppSetting::getValue('auto_txn_day', '1')
                    : '1',
                'auto_txn_time' => $hasAppSettingsTable
                    ? AppSetting::getValue('auto_txn_time', '00:05')
                    : '00:05',
                'auto_txn_last_run_at' => $hasAppSettingsTable
                    ? AppSetting::getValue('auto_txn_last_run_at')
                    : null,
            ],
            'menus' => $hasMenusTable
                ? Menu::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get()
                : collect(),
        ]);
    }

    public function update(UpdateAppInfoRequest $request): RedirectResponse
    {
        if (! Schema::hasTable('app_settings')) {
            return redirect()
                ->route('app-info.edit')
                ->with('error', 'App settings table is missing. Please run migration first.');
        }

        AppSetting::setValue('app_name', $request->validated('app_name'));
        AppSetting::setValue('app_footer', $request->validated('app_footer'));
        AppSetting::setValue('auto_txn_mode', $request->validated('auto_txn_mode'));
        AppSetting::setValue('auto_txn_day', (string) $request->validated('auto_txn_day'));
        AppSetting::setValue('auto_txn_time', $request->validated('auto_txn_time'));

        if ($request->hasFile('app_logo')) {
            $destinationDirectory = public_path('UploadFiles/Applogo');
            if (! File::exists($destinationDirectory)) {
                File::makeDirectory($destinationDirectory, 0755, true);
            }

            $file = $request->file('app_logo');
            $extension = strtolower((string) $file->getClientOriginalExtension());

            // Keep static path exactly as requested for PNG uploads.
            // For non-PNG uploads, preserve extension while keeping same base filename.
            $filename = $extension === 'png' ? 'applogo.png' : 'applogo.'.$extension;

            // Cleanup previous files for consistency
            foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
                $existing = $destinationDirectory.DIRECTORY_SEPARATOR.'applogo.'.$ext;
                if (File::exists($existing)) {
                    File::delete($existing);
                }
            }

            $file->move($destinationDirectory, $filename);

            AppSetting::setValue('app_logo', '/UploadFiles/Applogo/'.$filename);
        }

        return redirect()
            ->route('app-info.edit')
            ->with('success', 'App info updated successfully.');
    }

    public function updateMenuOrder(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('menus')) {
            return redirect()
                ->route('app-info.edit')
                ->with('error', 'Menus table is missing. Please run migration first.');
        }

        $validated = $request->validate([
            'menu_ids' => ['required', 'array', 'min:1'],
            'menu_ids.*' => ['integer', 'distinct', 'exists:menus,id'],
        ]);

        $submittedIds = collect($validated['menu_ids'])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $activeMenus = Menu::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id']);

        $activeMenuIds = $activeMenus->pluck('id');
        $remainingIds = $activeMenuIds->diff($submittedIds)->values();
        $finalIds = $submittedIds
            ->filter(fn (int $id) => $activeMenuIds->contains($id))
            ->concat($remainingIds)
            ->values();

        DB::transaction(function () use ($finalIds) {
            foreach ($finalIds as $index => $menuId) {
                Menu::query()
                    ->whereKey($menuId)
                    ->update(['sort_order' => $index + 1]);
            }
        });

        app(\App\Services\MenuPermissionService::class)->clearCache();

        return redirect()
            ->route('app-info.edit')
            ->with('success', 'Navbar menu order updated successfully.');
    }
}
