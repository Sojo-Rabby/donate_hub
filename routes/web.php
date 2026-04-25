<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\AdvanceBalanceDonorListController;
use App\Http\Controllers\DueDonorListController;
use App\Http\Controllers\DuePaymentController;
use App\Http\Controllers\DonorBasicInfoController;
use App\Http\Controllers\DonorListController;
use App\Http\Controllers\EmailSetupController;
use App\Http\Controllers\AppInfoController;
use App\Http\Controllers\ExpensePaymentController;
use App\Http\Controllers\IncomeReceiptListController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemorendumController;
use App\Http\Controllers\NecessaryFileController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleMenuPermissionController;
use App\Http\Controllers\SpecialTransactionHeadController;
use App\Http\Controllers\SpecialTransactionController;
use App\Http\Controllers\ZakatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/' . ltrim(config('tyro-dashboard.routes.prefix', 'dashboard'), '/'));

Route::middleware(['auth'])
    ->prefix(config('tyro-dashboard.routes.prefix', 'dashboard'))
    ->group(function () {
        Route::get('/basic-information', [DonorBasicInfoController::class, 'edit'])->name('donor-basic-info.edit');
        Route::put('/basic-information', [DonorBasicInfoController::class, 'update'])->name('donor-basic-info.update');

        Route::get('/memorendum', [MemorendumController::class, 'show'])->name('memorendum.show');
        Route::get('/due-payments', [DuePaymentController::class, 'index'])->name('due-payments.index');
        Route::post('/due-payments', [DuePaymentController::class, 'store'])->name('due-payments.store');
        Route::get('/necessary-files', [NecessaryFileController::class, 'index'])->name('necessary-files.index');
        Route::get('/necessary-files/{necessaryFile}/stream', [NecessaryFileController::class, 'stream'])->name('necessary-files.stream');
        Route::get('/necessary-files/{necessaryFile}', [NecessaryFileController::class, 'show'])->name('necessary-files.show');
        Route::get('/necessary-files/{necessaryFile}/download', [NecessaryFileController::class, 'download'])->name('necessary-files.download');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
        Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
        Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');

        Route::get('/special-transactions', [SpecialTransactionController::class, 'index'])->name('special-transactions.index');
        Route::get('/special-transactions/create', [SpecialTransactionController::class, 'create'])->name('special-transactions.create');
        Route::post('/special-transactions', [SpecialTransactionController::class, 'store'])->name('special-transactions.store');
        Route::delete('/special-transactions/{donation}', [SpecialTransactionController::class, 'destroy'])->name('special-transactions.destroy');

        Route::get('/donor-lists', [DonorListController::class, 'index'])->name('donor-lists.index');
        Route::get('/donor-lists/{user}', [DonorListController::class, 'show'])->name('donor-lists.show');
        Route::get('/due-donor-lists', [DueDonorListController::class, 'index'])->name('due-donor-lists.index');
        Route::get('/due-donor-lists/{user}', [DueDonorListController::class, 'show'])->name('due-donor-lists.show');
        Route::get('/expense-payment', [ExpensePaymentController::class, 'index'])->name('expense-payment.index');
        Route::get('/expense-payment/create', [ExpensePaymentController::class, 'create'])->name('expense-payment.create');
        Route::post('/expense-payment', [ExpensePaymentController::class, 'store'])->name('expense-payment.store');
        Route::get('/expense-payment/export', [ExpensePaymentController::class, 'export'])->name('expense-payment.export');
        Route::get('/expense-payment/heads', [ExpensePaymentController::class, 'headsIndex'])->name('expense-payment.heads.index');
        Route::get('/expense-payment/heads/create', [ExpensePaymentController::class, 'headsCreate'])->name('expense-payment.heads.create');
        Route::post('/expense-payment/heads', [ExpensePaymentController::class, 'headsStore'])->name('expense-payment.heads.store');
        Route::patch('/expense-payment/heads/{expensePaymentHead}/toggle-status', [ExpensePaymentController::class, 'headsToggleStatus'])->name('expense-payment.heads.toggle-status');
        Route::get('/income-receipt-list', [IncomeReceiptListController::class, 'index'])->name('income-receipt-list.index');
        Route::get('/income-receipt-list/create', [IncomeReceiptListController::class, 'create'])->name('income-receipt-list.create');
        Route::post('/income-receipt-list', [IncomeReceiptListController::class, 'store'])->name('income-receipt-list.store');
        Route::get('/income-receipt-list/export', [IncomeReceiptListController::class, 'export'])->name('income-receipt-list.export');
        Route::get('/income-receipt-list/heads', [IncomeReceiptListController::class, 'headsIndex'])->name('income-receipt-list.heads.index');
        Route::get('/income-receipt-list/heads/create', [IncomeReceiptListController::class, 'headsCreate'])->name('income-receipt-list.heads.create');
        Route::post('/income-receipt-list/heads', [IncomeReceiptListController::class, 'headsStore'])->name('income-receipt-list.heads.store');
        Route::patch('/income-receipt-list/heads/{incomeReceiptHead}/toggle-status', [IncomeReceiptListController::class, 'headsToggleStatus'])->name('income-receipt-list.heads.toggle-status');
        Route::get('/loan-payments', [LoanController::class, 'payments'])->name('loan-payments.index');
        Route::post('/loan-payments', [LoanController::class, 'storePayment'])->name('loan-payments.store');
        Route::get('/loan-history', [LoanController::class, 'history'])->name('loan-history.index');
        Route::get('/loans/dashboard', [LoanController::class, 'dashboard'])->name('loans.dashboard');
        Route::get('/loan-details/{loan}', [LoanController::class, 'show'])->name('loans.show');
        Route::get('/zakat/give', [ZakatController::class, 'create'])->name('zakat.create');
        Route::post('/zakat', [ZakatController::class, 'store'])->name('zakat.store');
        Route::get('/zakat/history', [ZakatController::class, 'history'])->name('zakat.history');
        Route::get('/zakat/dashboard', [ZakatController::class, 'dashboard'])->name('zakat.dashboard');

        Route::middleware('tyro-dashboard.admin')->group(function () {
            Route::get('/role-menus', [RoleMenuPermissionController::class, 'index'])->name('role-menus.index');
            Route::get('/role-menus/{role}/edit', [RoleMenuPermissionController::class, 'edit'])->name('role-menus.edit');
            Route::put('/role-menus/{role}', [RoleMenuPermissionController::class, 'update'])->name('role-menus.update');
            Route::get('/advance-balance-donor-lists', [AdvanceBalanceDonorListController::class, 'index'])->name('advance-balance-donor-lists.index');

            Route::get('/app-info', [AppInfoController::class, 'edit'])->name('app-info.edit');
            Route::put('/app-info', [AppInfoController::class, 'update'])->name('app-info.update');
            Route::patch('/app-info/menu-order', [AppInfoController::class, 'updateMenuOrder'])->name('app-info.menu-order.update');
            Route::get('/email-setup', [EmailSetupController::class, 'edit'])->name('email-setup.edit');
            Route::put('/email-setup', [EmailSetupController::class, 'update'])->name('email-setup.update');
            Route::patch('/donations/{donation}/approve', [DonationController::class, 'approve'])->name('donations.approve');
            Route::patch('/donations/{donation}/reject', [DonationController::class, 'reject'])->name('donations.reject');
            Route::patch('/special-transactions/{donation}/approve', [SpecialTransactionController::class, 'approve'])->name('special-transactions.approve');
            Route::patch('/special-transactions/{donation}/reject', [SpecialTransactionController::class, 'reject'])->name('special-transactions.reject');
            Route::put('/memorendum', [MemorendumController::class, 'update'])->name('memorendum.update');
            Route::get('/memorendum/manage', [MemorendumController::class, 'edit'])->name('memorendum.edit');

            Route::get('/necessary-files/create', [NecessaryFileController::class, 'create'])->name('necessary-files.create');
            Route::post('/necessary-files', [NecessaryFileController::class, 'store'])->name('necessary-files.store');
            Route::get('/necessary-files/{necessaryFile}/edit', [NecessaryFileController::class, 'edit'])->name('necessary-files.edit');
            Route::put('/necessary-files/{necessaryFile}', [NecessaryFileController::class, 'update'])->name('necessary-files.update');
            Route::delete('/necessary-files/{necessaryFile}', [NecessaryFileController::class, 'destroy'])->name('necessary-files.destroy');

            Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
            Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('payment-methods.create');
            Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
            Route::get('/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('payment-methods.edit');
            Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('payment-methods.update');
            Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');

            Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
            Route::get('/loans/due', [LoanController::class, 'due'])->name('loans.due');
            Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
            Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
            Route::patch('/loan-payments/{loanPayment}/approve', [LoanController::class, 'approvePayment'])->name('loan-payments.approve');
            Route::patch('/loan-payments/{loanPayment}/reject', [LoanController::class, 'rejectPayment'])->name('loan-payments.reject');

            Route::get('/zakat-heads', [ZakatController::class, 'headsIndex'])->name('zakat-heads.index');
            Route::post('/zakat-heads', [ZakatController::class, 'headsStore'])->name('zakat-heads.store');
            Route::put('/zakat-heads/{zakatHead}', [ZakatController::class, 'headsUpdate'])->name('zakat-heads.update');
            Route::patch('/zakat-heads/{zakatHead}/toggle-status', [ZakatController::class, 'headsToggle'])->name('zakat-heads.toggle-status');
            Route::get('/zakat/approval', [ZakatController::class, 'approval'])->name('zakat.approval');
            Route::patch('/zakat/{zakatTransaction}/approve', [ZakatController::class, 'approve'])->name('zakat.approve');
            Route::patch('/zakat/{zakatTransaction}/reject', [ZakatController::class, 'reject'])->name('zakat.reject');
            Route::get('/zakat/report', [ZakatController::class, 'report'])->name('zakat.report');

            Route::get('/special-transaction-heads', [SpecialTransactionHeadController::class, 'index'])->name('special-transaction-heads.index');
            Route::get('/special-transaction-heads/create', [SpecialTransactionHeadController::class, 'create'])->name('special-transaction-heads.create');
            Route::post('/special-transaction-heads', [SpecialTransactionHeadController::class, 'store'])->name('special-transaction-heads.store');
            Route::get('/special-transaction-heads/{specialTransactionHead}/edit', [SpecialTransactionHeadController::class, 'edit'])->name('special-transaction-heads.edit');
            Route::put('/special-transaction-heads/{specialTransactionHead}', [SpecialTransactionHeadController::class, 'update'])->name('special-transaction-heads.update');
            Route::patch('/special-transaction-heads/{specialTransactionHead}/toggle-status', [SpecialTransactionHeadController::class, 'toggleStatus'])->name('special-transaction-heads.toggle-status');
            Route::patch('/special-transaction-heads/{specialTransactionHead}/move-up', [SpecialTransactionHeadController::class, 'moveUp'])->name('special-transaction-heads.move-up');
            Route::patch('/special-transaction-heads/{specialTransactionHead}/move-down', [SpecialTransactionHeadController::class, 'moveDown'])->name('special-transaction-heads.move-down');
            Route::delete('/special-transaction-heads/{specialTransactionHead}', [SpecialTransactionHeadController::class, 'destroy'])->name('special-transaction-heads.destroy');
        });
    });
