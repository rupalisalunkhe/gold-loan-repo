<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\GoldRateController;
use App\Http\Controllers\GoldLoanSchemeController;
use App\Http\Controllers\ExternalLoanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\GoldRate;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // routes/web.php → inside admin group
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Reports
        Route::prefix('reports')->name('reports.')->group(function() {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('kyc', [ReportController::class, 'kycReports'])->name('kyc');
            Route::get('loans', [ReportController::class, 'loans'])->name('loans');
            Route::get('interest', [ReportController::class, 'interestReports'])->name('interest');
            Route::get('closing', [ReportController::class, 'closingReports'])->name('closing');
            Route::get('external-loans', [ReportController::class, 'externalLoans'])->name('external_loans');
            Route::get('daily-transactions', [ReportController::class, 'dailyTransactions'])->name('daily_transactions');
            Route::get('daily-transactions/print', [ReportController::class, 'dailyTransactionsPrint'])->name('daily_transactions_print');
            Route::get('daily-report', [ReportController::class, 'dailyReport'])->name('daily_report');
            Route::post('daily-report/update-settings', [ReportController::class, 'updateDailyReportSettings'])->name('daily_report.update_settings');
            Route::get('office-expenses', [ReportController::class, 'officeExpenses'])->name('office_expenses');
            Route::get('upcoming-dues', [ReportController::class, 'upcomingDues'])->name('upcoming_dues');
        });


        Route::get('/gold-rates', [GoldRateController::class, 'index'])->name('gold_rates.index');
        Route::get('/gold-rates/fetch', [GoldRateController::class, 'fetch'])->name('gold_rates.fetch');
        Route::post('/gold-rates/store', [GoldRateController::class, 'store'])->name('gold_rates.store');
        Route::get('/gold-rates/edit/{id}', [GoldRateController::class, 'edit'])->name('gold_rates.edit');
        Route::put('/gold-rates/update/{id}', [GoldRateController::class, 'update'])->name('gold_rates.update');
        Route::delete('/gold-rates/delete/{id}', [GoldRateController::class, 'destroy'])->name('gold_rates.destroy');
        Route::post('/gold-rates/{id}/activate', [GoldRateController::class, 'activate'])->name('gold_rates.activate');


        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::get('customers/{customer}/show', [CustomerController::class, 'show'])->name('customers.show');
        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::post('customers/{customer}/delete', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::get('customers/datatable', [CustomerController::class, 'datatable'])->name('customers.datatable');
        Route::get('customers/{customer}/print-kyc', [CustomerController::class, 'printKyc'])->name('customers.print-kyc');
        Route::delete('customers/{customer}/documents/{documentType}', [CustomerController::class, 'deleteDocument'])->name('customers.document.delete');

        // Employees
        Route::resource('employees', \App\Http\Controllers\EmployeeController::class);

        Route::get('schemes', [GoldLoanSchemeController::class, 'index'])->name('schemes.index');
        Route::get('schemes/datatable', [GoldLoanSchemeController::class, 'datatable'])->name('schemes.datatable');

        Route::get('schemes/create', [GoldLoanSchemeController::class, 'create'])->name('schemes.create');
        Route::post('schemes/store', [GoldLoanSchemeController::class, 'store'])->name('schemes.store');

        Route::get('schemes/{id}/edit', [GoldLoanSchemeController::class, 'edit'])->name('schemes.edit');
        Route::post('schemes/{id}/update', [GoldLoanSchemeController::class, 'update'])->name('schemes.update');

        Route::delete('schemes/{id}', [GoldLoanSchemeController::class, 'destroy'])->name('schemes.destroy');

        Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
            Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
            Route::get('/loans/datatable', [LoanController::class, 'datatable'])->name('loans.datatable');

            Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
            Route::get('/loans/check-application-no', [LoanController::class, 'checkApplicationNo'])->name('loans.check_application_no');
            Route::get('/loans/check-loan-no', [LoanController::class, 'checkLoanNo'])->name('loans.check_loan_no');
            Route::post('/loans/store', [LoanController::class, 'store'])->name('loans.store');
            Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
            Route::get('/loans/{loan}/edit', [LoanController::class, 'edit'])->name('loans.edit');
            Route::put('/loans/{loan}', [LoanController::class, 'update'])->name('loans.update');

            // Action routes
            Route::post('/loans/{loan}/submit', [LoanController::class, 'submit'])->name('loans.submit');
            Route::post('/loans/{loan}/complete-step2', [LoanController::class, 'completeStep2'])->name('loans.complete_step2');
            Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
            Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');
            Route::post('/loans/{loan}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse');
            Route::get('/loans/{loan}/print-receipt', [LoanController::class, 'printReceipt'])->name('loans.print_receipt');

            // Interest Payment routes
            Route::get('/interest-payments', [\App\Http\Controllers\InterestPaymentController::class, 'index'])->name('loans.interest_payment.index');
            Route::get('/interest-payments/new', [\App\Http\Controllers\InterestPaymentController::class, 'selectLoan'])->name('loans.interest_payment.select');
            Route::get('/loans/{loan}/interest-payment', [\App\Http\Controllers\InterestPaymentController::class, 'create'])->name('loans.interest_payment.create');
            Route::post('/loans/{loan}/interest-payment', [\App\Http\Controllers\InterestPaymentController::class, 'store'])->name('loans.interest_payment.store');
            Route::get('/interest-payments/{payment}/print', [\App\Http\Controllers\InterestPaymentController::class, 'printReceipt'])->name('interest_payments.print');

            // Loan Closing Routes
            Route::get('loan-closing', [App\Http\Controllers\LoanClosingController::class, 'index'])->name('loan-closing.index');
            Route::get('loan-closing/new', [App\Http\Controllers\LoanClosingController::class, 'selectLoan'])->name('loan-closing.select');
            Route::get('loan-closing/datatable', [App\Http\Controllers\LoanClosingController::class, 'datatable'])->name('loan-closing.datatable');
            Route::get('loan-closing/{loan}/create', [App\Http\Controllers\LoanClosingController::class, 'create'])->name('loan-closing.create');
            Route::post('loan-closing/{loan}', [App\Http\Controllers\LoanClosingController::class, 'store'])->name('loan-closing.store');
            Route::get('loan-closing/receipt/{payment}', [App\Http\Controllers\LoanClosingController::class, 'printReceipt'])->name('loan-closing.print-receipt');

            // External Loan routes
            Route::resource('external-loans', ExternalLoanController::class);
            Route::get('external-loans/{external_loan}/interest-payment', [ExternalLoanController::class, 'createInterestPayment'])->name('external_loans.interest_payment.create');
            Route::post('external-loans/{external_loan}/interest-payment', [ExternalLoanController::class, 'storeInterestPayment'])->name('external_loans.interest_payment.store');
        
            // Branch Settings
            Route::get('branch/settings', [\App\Http\Controllers\BranchController::class, 'settings'])->name('branch.settings');
            Route::post('branch/update', [\App\Http\Controllers\BranchController::class, 'update'])->name('branch.update');
        });
    });


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Auth::routes();
