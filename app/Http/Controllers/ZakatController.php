<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\ZakatHead;
use App\Models\ZakatTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ZakatController extends Controller
{
    public function dashboard(Request $request): View
    {
        $isAdmin = $this->isAdmin($request->user());

        if (! $isAdmin) {
            $userApproved = ZakatTransaction::query()
                ->where('user_id', $request->user()?->id)
                ->where('status', ZakatTransaction::STATUS_APPROVED);

            return view('zakat.dashboard', [
                'summary' => [
                    'total_collected' => (float) (clone $userApproved)->sum('amount'),
                    'donor_count' => 1,
                    'pending_count' => (int) ZakatTransaction::query()
                        ->where('user_id', $request->user()?->id)
                        ->where('status', ZakatTransaction::STATUS_PENDING)
                        ->count(),
                ],
                'headSummaries' => ZakatHead::query()
                    ->withSum(['transactions as approved_amount' => fn ($query) => $query
                        ->where('user_id', $request->user()?->id)
                        ->where('status', ZakatTransaction::STATUS_APPROVED)], 'amount')
                    ->orderBy('head_name')
                    ->get(),
                'pendingTransactions' => ZakatTransaction::query()
                    ->with(['user:id,name,email', 'zakatHead:id,head_name'])
                    ->where('user_id', $request->user()?->id)
                    ->where('status', ZakatTransaction::STATUS_PENDING)
                    ->latest()
                    ->take(8)
                    ->get(),
                'isAdmin' => false,
            ]);
        }

        $approved = ZakatTransaction::query()->where('status', ZakatTransaction::STATUS_APPROVED);

        return view('zakat.dashboard', [
            'summary' => [
                'total_collected' => (float) (clone $approved)->sum('amount'),
                'donor_count' => (int) (clone $approved)->distinct('user_id')->count('user_id'),
                'pending_count' => (int) ZakatTransaction::query()->where('status', ZakatTransaction::STATUS_PENDING)->count(),
            ],
            'headSummaries' => ZakatHead::query()
                ->withSum(['transactions as approved_amount' => fn ($query) => $query->where('status', ZakatTransaction::STATUS_APPROVED)], 'amount')
                ->orderBy('head_name')
                ->get(),
            'pendingTransactions' => ZakatTransaction::query()
                ->with(['user:id,name,email', 'zakatHead:id,head_name'])
                ->where('status', ZakatTransaction::STATUS_PENDING)
                ->latest()
                ->take(8)
                ->get(),
            'isAdmin' => true,
        ]);
    }

    public function headsIndex(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('zakat.heads-index', [
            'heads' => ZakatHead::query()->with('creator:id,name')->latest()->paginate(15),
        ]);
    }

    public function headsStore(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'head_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        ZakatHead::query()->create([
            'head_name' => $validated['head_name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'created_by' => $request->user()?->id,
        ]);

        return redirect()->route('zakat-heads.index')->with('success', 'Zakat head created successfully.');
    }

    public function headsUpdate(Request $request, ZakatHead $zakatHead): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'head_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $zakatHead->update($validated);

        return redirect()->route('zakat-heads.index')->with('success', 'Zakat head updated successfully.');
    }

    public function headsToggle(Request $request, ZakatHead $zakatHead): RedirectResponse
    {
        $this->ensureAdmin($request);

        $zakatHead->update([
            'status' => $zakatHead->status === ZakatHead::STATUS_ACTIVE ? ZakatHead::STATUS_INACTIVE : ZakatHead::STATUS_ACTIVE,
        ]);

        return redirect()->route('zakat-heads.index')->with('success', 'Zakat head status updated successfully.');
    }

    public function create(): View
    {
        return view('zakat.create', [
            'heads' => ZakatHead::query()->where('status', ZakatHead::STATUS_ACTIVE)->orderBy('head_name')->get(),
            'paymentMethods' => PaymentMethod::query()->orderBy('order_number')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'zakat_head_id' => ['required', 'integer', 'exists:zakat_heads,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
        ]);

        $head = ZakatHead::query()
            ->where('status', ZakatHead::STATUS_ACTIVE)
            ->findOrFail($validated['zakat_head_id']);
        $paymentMethod = PaymentMethod::query()->findOrFail($validated['payment_method_id']);

        if ($paymentMethod->requiresTransactionId() && blank($validated['transaction_id'] ?? null)) {
            throw ValidationException::withMessages([
                'transaction_id' => 'Transaction ID is required for this payment method.',
            ]);
        }

        ZakatTransaction::query()->create([
            'user_id' => $request->user()?->id,
            'zakat_head_id' => $head->id,
            'payment_method_id' => $paymentMethod->id,
            'amount' => (float) $validated['amount'],
            'payment_method' => $paymentMethod->name,
            'recipient_account_no' => $paymentMethod->number,
            'transaction_id' => $paymentMethod->requiresTransactionId() ? ($validated['transaction_id'] ?? null) : null,
            'status' => ZakatTransaction::STATUS_PENDING,
        ]);

        return redirect()->route('zakat.history')->with('success', 'Zakat submitted successfully and is waiting for admin approval.');
    }

    public function approval(Request $request): View
    {
        $this->ensureAdmin($request);

        $filters = $request->validate([
            'status' => ['nullable', 'in:all,pending,approved,rejected'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'zakat_head_id' => ['nullable', 'integer', 'exists:zakat_heads,id'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $filters = [
            'status' => $filters['status'] ?? 'pending',
            'from_date' => $filters['from_date'] ?? '',
            'to_date' => $filters['to_date'] ?? '',
            'zakat_head_id' => (int) ($filters['zakat_head_id'] ?? 0),
            'search' => $filters['search'] ?? '',
        ];

        $query = ZakatTransaction::query()
            ->with(['user:id,name,email', 'zakatHead:id,head_name', 'approver:id,name'])
            ->when($filters['status'] !== 'all', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['from_date'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filters['from_date']))
            ->when($filters['to_date'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filters['to_date']))
            ->when($filters['zakat_head_id'] > 0, fn ($query) => $query->where('zakat_head_id', $filters['zakat_head_id']))
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($searchQuery) use ($filters) {
                    $searchQuery
                        ->where('payment_method', 'like', '%'.$filters['search'].'%')
                        ->orWhere('recipient_account_no', 'like', '%'.$filters['search'].'%')
                        ->orWhere('transaction_id', 'like', '%'.$filters['search'].'%')
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$filters['search'].'%')->orWhere('email', 'like', '%'.$filters['search'].'%'))
                        ->orWhereHas('zakatHead', fn ($headQuery) => $headQuery->where('head_name', 'like', '%'.$filters['search'].'%'));
                });
            });

        $tableTotalsQuery = clone $query;

        return view('zakat.approval', [
            'transactions' => $query->latest()->paginate(20)->withQueryString(),
            'filters' => $filters,
            'heads' => ZakatHead::query()->orderBy('head_name')->get(),
            'summary' => [
                'approved_amount' => (float) ZakatTransaction::query()->where('status', ZakatTransaction::STATUS_APPROVED)->sum('amount'),
                'pending_count' => (int) ZakatTransaction::query()->where('status', ZakatTransaction::STATUS_PENDING)->count(),
                'rejected_count' => (int) ZakatTransaction::query()->where('status', ZakatTransaction::STATUS_REJECTED)->count(),
                'total_count' => (int) ZakatTransaction::query()->count(),
            ],
            'tableTotals' => [
                'count' => (int) (clone $tableTotalsQuery)->count(),
                'amount' => (float) (clone $tableTotalsQuery)->sum('amount'),
            ],
        ]);
    }

    public function approve(Request $request, ZakatTransaction $zakatTransaction): RedirectResponse
    {
        $this->ensureAdmin($request);

        $zakatTransaction->update([
            'status' => ZakatTransaction::STATUS_APPROVED,
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
        ]);

        return redirect()->route('zakat.approval')->with('success', 'Zakat transaction approved successfully.');
    }

    public function reject(Request $request, ZakatTransaction $zakatTransaction): RedirectResponse
    {
        $this->ensureAdmin($request);

        $zakatTransaction->update([
            'status' => ZakatTransaction::STATUS_REJECTED,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->route('zakat.approval')->with('success', 'Zakat transaction rejected successfully.');
    }

    public function history(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:all,pending,approved,rejected'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'zakat_head_id' => ['nullable', 'integer', 'exists:zakat_heads,id'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $filters = [
            'status' => $filters['status'] ?? 'all',
            'from_date' => $filters['from_date'] ?? '',
            'to_date' => $filters['to_date'] ?? '',
            'zakat_head_id' => (int) ($filters['zakat_head_id'] ?? 0),
            'search' => $filters['search'] ?? '',
        ];

        $baseQuery = ZakatTransaction::query()
            ->with('zakatHead:id,head_name')
            ->where('user_id', $request->user()?->id)
            ->when($filters['status'] !== 'all', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['from_date'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filters['from_date']))
            ->when($filters['to_date'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filters['to_date']))
            ->when($filters['zakat_head_id'] > 0, fn ($query) => $query->where('zakat_head_id', $filters['zakat_head_id']))
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($searchQuery) use ($filters) {
                    $searchQuery
                        ->where('payment_method', 'like', '%'.$filters['search'].'%')
                        ->orWhere('recipient_account_no', 'like', '%'.$filters['search'].'%')
                        ->orWhere('transaction_id', 'like', '%'.$filters['search'].'%')
                        ->orWhereHas('zakatHead', fn ($headQuery) => $headQuery->where('head_name', 'like', '%'.$filters['search'].'%'));
                });
            });

        $tableTotalsQuery = clone $baseQuery;

        return view('zakat.history', [
            'transactions' => $baseQuery->latest()->paginate(20)->withQueryString(),
            'filters' => $filters,
            'heads' => ZakatHead::query()->orderBy('head_name')->get(),
            'summary' => [
                'approved_amount' => (float) ZakatTransaction::query()->where('user_id', $request->user()?->id)->where('status', ZakatTransaction::STATUS_APPROVED)->sum('amount'),
                'pending_count' => (int) ZakatTransaction::query()->where('user_id', $request->user()?->id)->where('status', ZakatTransaction::STATUS_PENDING)->count(),
                'rejected_count' => (int) ZakatTransaction::query()->where('user_id', $request->user()?->id)->where('status', ZakatTransaction::STATUS_REJECTED)->count(),
                'total_count' => (int) ZakatTransaction::query()->where('user_id', $request->user()?->id)->count(),
            ],
            'tableTotals' => [
                'count' => (int) (clone $tableTotalsQuery)->count(),
                'amount' => (float) (clone $tableTotalsQuery)->sum('amount'),
            ],
        ]);
    }

    public function report(Request $request): View|Response
    {
        $this->ensureAdmin($request);
        $filters = $this->reportFilters($request);
        $query = $this->reportQuery($filters);
        $tableTotalsQuery = clone $query;

        if ($request->string('export')->toString() === 'csv') {
            return $this->exportReport($query->get());
        }

        return view('zakat.report', [
            'transactions' => $query->paginate(20)->withQueryString(),
            'filters' => $filters,
            'heads' => ZakatHead::query()->orderBy('head_name')->get(),
            'donors' => User::query()->whereHas('roles', fn ($query) => $query->where('slug', 'donor'))->orderBy('name')->get(['id', 'name', 'email']),
            'tableTotals' => [
                'count' => (int) (clone $tableTotalsQuery)->count(),
                'amount' => (float) (clone $tableTotalsQuery)->sum('amount'),
            ],
        ]);
    }

    private function reportFilters(Request $request): array
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
            'zakat_head_id' => ['nullable', 'integer', 'exists:zakat_heads,id'],
            'donor_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', 'in:all,pending,approved,rejected'],
        ]);

        return [
            'from_date' => $validated['from_date'] ?? '',
            'to_date' => $validated['to_date'] ?? '',
            'zakat_head_id' => (int) ($validated['zakat_head_id'] ?? 0),
            'donor_id' => (int) ($validated['donor_id'] ?? 0),
            'status' => $validated['status'] ?? 'approved',
        ];
    }

    private function reportQuery(array $filters)
    {
        return ZakatTransaction::query()
            ->with(['user:id,name,email', 'zakatHead:id,head_name', 'approver:id,name'])
            ->when($filters['from_date'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filters['from_date']))
            ->when($filters['to_date'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filters['to_date']))
            ->when($filters['zakat_head_id'] > 0, fn ($query) => $query->where('zakat_head_id', $filters['zakat_head_id']))
            ->when($filters['donor_id'] > 0, fn ($query) => $query->where('user_id', $filters['donor_id']))
            ->when($filters['status'] !== 'all', fn ($query) => $query->where('status', $filters['status']))
            ->latest();
    }

    private function exportReport($transactions): Response
    {
        $filename = 'zakat-report-'.now()->format('Y-m-d-His').'.csv';

        return response()->stream(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['SL', 'Date', 'Donor', 'Head', 'Payment Method', 'Transaction ID', 'Status', 'Amount']);

            foreach ($transactions as $index => $transaction) {
                fputcsv($handle, [
                    $index + 1,
                    optional($transaction->created_at)->format('d/m/Y'),
                    $transaction->user?->name ?? '-',
                    $transaction->zakatHead?->head_name ?? '-',
                    $transaction->payment_method,
                    $transaction->transaction_id ?: '-',
                    ucfirst($transaction->status),
                    number_format((float) $transaction->amount, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function ensureAdmin(Request $request): void
    {
        if (! $this->isAdmin($request->user())) {
            abort(403);
        }
    }

    private function isAdmin(?User $user): bool
    {
        if (! $user || ! method_exists($user, 'tyroRoleSlugs')) {
            return false;
        }

        $slugs = (array) $user->tyroRoleSlugs();

        return in_array('admin', $slugs, true)
            || in_array('sub-admin', $slugs, true)
            || in_array('super-admin', $slugs, true);
    }
}
