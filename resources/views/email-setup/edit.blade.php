@extends('tyro-dashboard::layouts.admin')

@section('title', 'Email Setup')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<span>Email Setup</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Email Setup</h1>
            <p class="page-description">Configure the mail driver and SMTP credentials used for outgoing emails.</p>
        </div>
    </div>
</div>

<div class="card">
    @if(empty($hasAppSettingsTable))
        <div class="card-body" style="border-bottom:1px solid var(--border);">
            <div style="padding:.875rem 1rem; border:1px solid #f5c2c7; background:#fff3cd; color:#664d03; border-radius:.5rem;">
                <strong>Setup required:</strong> app settings migration is not run yet, so email credentials cannot be saved.
                <br>
                Run: <code>php artisan migrate --path=database/migrations/2026_04_17_223500_create_app_settings_table.php</code>
            </div>
        </div>
    @endif

    <form action="{{ route('email-setup.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-row">
                <div class="form-group">
                    <label for="mail_mailer" class="form-label">Mail Driver</label>
                    <select
                        id="mail_mailer"
                        name="mail_mailer"
                        class="form-select @error('mail_mailer') is-invalid @enderror"
                        required
                    >
                        @foreach(['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log', 'array' => 'Array'] as $value => $label)
                            <option value="{{ $value }}" {{ old('mail_mailer', $mailSettings['mail_mailer'] ?? 'log') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('mail_mailer')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mail_scheme" class="form-label">Encryption</label>
                    <select
                        id="mail_scheme"
                        name="mail_scheme"
                        class="form-select @error('mail_scheme') is-invalid @enderror"
                    >
                        <option value="">None</option>
                        <option value="tls" {{ old('mail_scheme', $mailSettings['mail_scheme'] ?? '') === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ old('mail_scheme', $mailSettings['mail_scheme'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                    </select>
                    @error('mail_scheme')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div id="smtp-fields">
                <div class="form-row">
                    <div class="form-group">
                        <label for="mail_host" class="form-label">SMTP Host</label>
                        <input
                            type="text"
                            id="mail_host"
                            name="mail_host"
                            class="form-input @error('mail_host') is-invalid @enderror"
                            value="{{ old('mail_host', $mailSettings['mail_host'] ?? '') }}"
                            placeholder="smtp.gmail.com"
                        >
                        @error('mail_host')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="mail_port" class="form-label">SMTP Port</label>
                        <input
                            type="number"
                            id="mail_port"
                            name="mail_port"
                            class="form-input @error('mail_port') is-invalid @enderror"
                            value="{{ old('mail_port', $mailSettings['mail_port'] ?? '') }}"
                            min="1"
                            max="65535"
                            placeholder="587"
                        >
                        @error('mail_port')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="mail_username" class="form-label">SMTP Username</label>
                        <input
                            type="text"
                            id="mail_username"
                            name="mail_username"
                            class="form-input @error('mail_username') is-invalid @enderror"
                            value="{{ old('mail_username', $mailSettings['mail_username'] ?? '') }}"
                            placeholder="user@example.com"
                        >
                        @error('mail_username')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="mail_password" class="form-label">SMTP Password</label>
                        <input
                            type="text"
                            id="mail_password"
                            name="mail_password"
                            class="form-input @error('mail_password') is-invalid @enderror"
                            value="{{ old('mail_password', $mailSettings['mail_password'] ?? '') }}"
                            placeholder="App password or SMTP password"
                        >
                        @error('mail_password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="mail_from_address" class="form-label">From Address</label>
                    <input
                        type="email"
                        id="mail_from_address"
                        name="mail_from_address"
                        class="form-input @error('mail_from_address') is-invalid @enderror"
                        value="{{ old('mail_from_address', $mailSettings['mail_from_address'] ?? '') }}"
                        placeholder="noreply@example.com"
                    >
                    @error('mail_from_address')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mail_from_name" class="form-label">From Name</label>
                    <input
                        type="text"
                        id="mail_from_name"
                        name="mail_from_name"
                        class="form-input @error('mail_from_name') is-invalid @enderror"
                        value="{{ old('mail_from_name', $mailSettings['mail_from_name'] ?? '') }}"
                        placeholder="Donate Hub"
                    >
                    @error('mail_from_name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="padding:.875rem 1rem; border:1px solid var(--border); background:var(--background); border-radius:.75rem;">
                <strong style="display:block; margin-bottom:.35rem;">How this works</strong>
                <div style="color:var(--muted-foreground);">
                    Saved values are stored in the app settings table and applied to Laravel mail configuration during each request.
                </div>
            </div>
        </div>

        <div class="card-footer" style="display:flex; gap:.75rem;">
            <button type="submit" class="btn btn-primary">Save Email Setup</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mailerField = document.getElementById('mail_mailer');
    const smtpFields = document.getElementById('smtp-fields');

    if (!mailerField || !smtpFields) {
        return;
    }

    const syncMailerFields = function () {
        const isSmtp = mailerField.value === 'smtp';

        smtpFields.style.display = isSmtp ? '' : 'none';
    };

    mailerField.addEventListener('change', syncMailerFields);
    syncMailerFields();
});
</script>
@endpush
