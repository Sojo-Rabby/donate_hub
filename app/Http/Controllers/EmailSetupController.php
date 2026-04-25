<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateEmailSetupRequest;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class EmailSetupController extends Controller
{
    public function edit(): View
    {
        $hasAppSettingsTable = Schema::hasTable('app_settings');

        return view('email-setup.edit', [
            'hasAppSettingsTable' => $hasAppSettingsTable,
            'mailSettings' => [
                'mail_mailer' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_mailer', config('mail.default', 'log'))
                    : config('mail.default', 'log'),
                'mail_host' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_host', config('mail.mailers.smtp.host'))
                    : config('mail.mailers.smtp.host'),
                'mail_port' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_port', (string) config('mail.mailers.smtp.port'))
                    : (string) config('mail.mailers.smtp.port'),
                'mail_username' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_username', config('mail.mailers.smtp.username'))
                    : config('mail.mailers.smtp.username'),
                'mail_password' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_password', config('mail.mailers.smtp.password'))
                    : config('mail.mailers.smtp.password'),
                'mail_scheme' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_scheme', config('mail.mailers.smtp.scheme'))
                    : config('mail.mailers.smtp.scheme'),
                'mail_from_address' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_from_address', config('mail.from.address'))
                    : config('mail.from.address'),
                'mail_from_name' => $hasAppSettingsTable
                    ? AppSetting::getValue('mail_from_name', config('mail.from.name'))
                    : config('mail.from.name'),
            ],
        ]);
    }

    public function update(UpdateEmailSetupRequest $request): RedirectResponse
    {
        if (! Schema::hasTable('app_settings')) {
            return redirect()
                ->route('email-setup.edit')
                ->with('error', 'App settings table is missing. Please run migration first.');
        }

        $validated = $request->validated();

        foreach ([
            'mail_mailer',
            'mail_host',
            'mail_port',
            'mail_username',
            'mail_password',
            'mail_scheme',
            'mail_from_address',
            'mail_from_name',
        ] as $key) {
            AppSetting::setValue($key, $validated[$key] ?? null);
        }

        return redirect()
            ->route('email-setup.edit')
            ->with('success', 'Email setup updated successfully.');
    }
}
