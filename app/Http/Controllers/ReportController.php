<?php

namespace App\Http\Controllers;

use App\Services\MenuPermissionService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

class ReportController extends Controller
{
    public function __construct(private readonly MenuPermissionService $menuPermissionService)
    {
    }

    public function index(): View
    {
        $user = request()->user();

        $reportLinks = collect([
            [
                'menu_key' => 'donations',
                'title' => 'Transaction Report',
                'description' => 'Review monthly donor transactions and approval status.',
                'route' => 'donations.index',
            ],
            [
                'menu_key' => 'special_transactions',
                'title' => 'Special Transaction Report',
                'description' => 'Track special donations and custom transaction heads.',
                'route' => 'special-transactions.index',
            ],
            [
                'menu_key' => 'due_payments',
                'title' => 'Due Payment Report',
                'description' => 'Check donor due payment summaries and outstanding months.',
                'route' => 'due-payments.index',
            ],
            [
                'menu_key' => 'due_donor_lists',
                'title' => 'Due Donor Report',
                'description' => 'View donor-wise due subscription details.',
                'route' => 'due-donor-lists.index',
            ],
            [
                'menu_key' => 'advance_balance_donor_lists',
                'title' => 'Advance Balance Report',
                'description' => 'Review donor advance balance information.',
                'route' => 'advance-balance-donor-lists.index',
            ],
            [
                'menu_key' => 'income_receipt_list',
                'title' => 'Income / Receipt Report',
                'description' => 'Filter, review, and export income records.',
                'route' => 'income-receipt-list.index',
            ],
            [
                'menu_key' => 'expense_payment',
                'title' => 'Expense / Payment Report',
                'description' => 'Filter, review, and export expense records.',
                'route' => 'expense-payment.index',
            ],
            [
                'menu_key' => 'loan_dashboard',
                'title' => 'Loan Report',
                'description' => 'Open the loan dashboard and loan summary metrics.',
                'route' => 'loans.dashboard',
            ],
            [
                'menu_key' => 'loan_payments',
                'title' => 'Loan Payment Report',
                'description' => 'Review submitted loan payments and payment status.',
                'route' => 'loan-payments.index',
            ],
            [
                'menu_key' => 'user_loan_history',
                'title' => 'User Loan History',
                'description' => 'Open user loan history and repayment records.',
                'route' => 'loan-history.index',
            ],
            [
                'menu_key' => 'zakat_dashboard',
                'title' => 'Zakat Dashboard',
                'description' => 'Review zakat summaries and collection metrics.',
                'route' => 'zakat.dashboard',
            ],
            [
                'menu_key' => 'zakat_history',
                'title' => 'Zakat History',
                'description' => 'View zakat transaction history.',
                'route' => 'zakat.history',
            ],
            [
                'menu_key' => 'zakat_report',
                'title' => 'Zakat Report',
                'description' => 'Filter and export zakat transaction reports.',
                'route' => 'zakat.report',
            ],
        ])->filter(function (array $report) use ($user): bool {
            return Route::has($report['route'])
                && $this->menuPermissionService->userCanAccessMenuKey($user, $report['menu_key']);
        })->map(function (array $report): array {
            $report['url'] = route($report['route']);

            return $report;
        })->values();

        return view('reports.index', [
            'reportLinks' => $reportLinks,
        ]);
    }
}
