<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\LoanInstallmentController;
use App\Http\Controllers\Admin\MeetingController;
use App\Http\Controllers\Admin\MeetingDecisionController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SavingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])->name('admin.login.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Anggota
    Route::resource('members', MemberController::class);

    // Simpanan
    Route::resource('savings', SavingController::class);

    // Pinjaman
    Route::get('/loans/simulator', [LoanController::class, 'simulator'])->name('loans.simulator');
    Route::resource('loans', LoanController::class);
    Route::post('/loans/{loan}/installments/{installment}/pay', [LoanInstallmentController::class, 'pay'])
        ->name('loans.installments.pay');

    // Produk UMKM
    Route::resource('product-categories', ProductCategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);

    // Transaksi
    Route::resource('transactions', TransactionController::class);

    // Rapat
    Route::resource('meetings', MeetingController::class);
    Route::post('/meetings/{meeting}/decisions', [MeetingDecisionController::class, 'store'])
        ->name('meetings.decisions.store');
    Route::put('/meetings/{meeting}/decisions/{decision}', [MeetingDecisionController::class, 'update'])
        ->name('meetings.decisions.update');
    Route::delete('/meetings/{meeting}/decisions/{decision}', [MeetingDecisionController::class, 'destroy'])
        ->name('meetings.decisions.destroy');

    // Laporan
    Route::prefix('reports')->name('reports.')->group(function (): void {
        Route::get('/members', [ReportController::class, 'members'])->name('members');
        Route::get('/members/pdf', [ReportController::class, 'exportMembersPdf'])->name('members.pdf');
        Route::get('/members/excel', [ReportController::class, 'exportMembersExcel'])->name('members.excel');
        Route::get('/savings', [ReportController::class, 'savings'])->name('savings');
        Route::get('/savings/pdf', [ReportController::class, 'exportSavingsPdf'])->name('savings.pdf');
        Route::get('/savings/excel', [ReportController::class, 'exportSavingsExcel'])->name('savings.excel');
        Route::get('/loans', [ReportController::class, 'loans'])->name('loans');
        Route::get('/loans/pdf', [ReportController::class, 'exportLoansPdf'])->name('loans.pdf');
        Route::get('/loans/excel', [ReportController::class, 'exportLoansExcel'])->name('loans.excel');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
        Route::get('/transactions/pdf', [ReportController::class, 'exportTransactionsPdf'])->name('transactions.pdf');
        Route::get('/transactions/excel', [ReportController::class, 'exportTransactionsExcel'])->name('transactions.excel');
        Route::get('/shu', [ReportController::class, 'shu'])->name('shu');
        Route::post('/shu/distribute', [ReportController::class, 'distributeShu'])->name('shu.distribute');
        Route::get('/shu/pdf', [ReportController::class, 'exportShuPdf'])->name('shu.pdf');
        Route::get('/shu/excel', [ReportController::class, 'exportShuExcel'])->name('shu.excel');
    });

    // Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
