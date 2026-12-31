<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonnorController;
use Illuminate\Support\Facades\DB;

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('alreadyLoggedIn');
Route::post('/user_login', [DonnorController::class, 'login'])->name('users.login')->middleware('throttle:10,1');

Route::middleware(['isLoggedIn'])->group(function () {
    Route::get('/', [DonnorController::class, 'welcome'])->name('welcome');
    Route::get('/donnors', [DonnorController::class, 'donnors'])->name('donors');
    Route::get('/admission', [DonnorController::class, 'admission'])->name('admission');
    Route::get('/add_admission', function () {
        return view('add_admission');
    });
    Route::get('/add_staff', function () {
        return view('add_staff');
    });
    Route::get('/staff_details/{id}', [DonnorController::class, 'show'])->name('staff.details');
    Route::get('/donnor/filter', [DonnorController::class, 'filter'])->name('filter');
    Route::get('/payments', [DonnorController::class, 'payments'])->name('payments');
    Route::get('/staff', [DonnorController::class, 'staff'])->name('staff');
    Route::post('/store_staff', [DonnorController::class, 'store_staff'])->name('staff.store');
    Route::get('/staff_edit/{id}', [DonnorController::class, 'staff_edit'])->name('staff.edit');
    Route::delete('/staff_delete/{id}', [DonnorController::class, 'staff_delete'])->name('staff.delete');
    Route::post('/staff_update', [DonnorController::class, 'staff_update'])->name('staff.update');
    Route::get('donnor/export', [DonnorController::class, 'exportDataInExcel']);
    Route::get('admission/export', [DonnorController::class, 'exportAdmissionDataInExcel']);
    Route::get('staff/export', [DonnorController::class, 'exportStaffDataInExcel']);
    Route::get('expense/export', [DonnorController::class, 'exportExpenseDataInExcel']);

    Route::get('/add_expense', function () {
        return view('add_expense');
    });
    Route::get('/add_expense', [DonnorController::class, 'add_expense'])->name('expense.add');
    Route::get('/expence', [DonnorController::class, 'expence'])->name('expence');
    Route::post('/store_expense', [DonnorController::class, 'store_expense'])->name('expense.store');
    Route::get('/expense_edit/{id}', [DonnorController::class, 'expense_edit'])->name('expense.edit');
    Route::delete('/expence_delete/{id}', [DonnorController::class, 'expense_delete'])->name('expense.delete');
    Route::post('/expense_update', [DonnorController::class, 'expense_update'])->name('expense.update');
    Route::get('/add_donnor', function () {
        $staffs = DB::table('staff')->get();
        return view('add_donnor', compact('staffs'));
    });
    Route::post('/payment/update', [DonnorController::class, 'payment_update'])->name('payment.update');

    Route::post('/store_admissions', [DonnorController::class, 'store_admissions'])->name('admissions.store');
    Route::get('expense/filter', [DonnorController::class, 'expense_filter'])->name('expense.filter');
    Route::get('staff/filter', [DonnorController::class, 'staff_filter'])->name('staff.filter');
    Route::post('/send_report/{id}', [DonnorController::class, 'send_report'])->name('report.send');
    Route::get('/admission_edit/{id}', [DonnorController::class, 'admission_edit'])->name('admissions.edit');
    Route::delete('/admission_delete/{id}', [DonnorController::class, 'admission_delete'])->name('admissions.delete');
    Route::post('/admission_update', [DonnorController::class, 'admission_update'])->name('admissions.update');
    Route::get('/stationary/{id}', [DonnorController::class, 'stationary'])->name('admissions.stationary');
    Route::post('/create_stationary', [DonnorController::class, 'create_stationary'])->name('stationary.create');
    Route::delete('/stationary_delete/{id}', [DonnorController::class, 'stationary_delete'])->name('stationary.delete');
    Route::post('/store_donors', [DonnorController::class, 'store'])->name('donors.store');
    Route::get('/payment/{id}', [DonnorController::class, 'payment'])->name('payments.show');
    Route::get('/edit/{id}', [DonnorController::class, 'edit'])->name('donnors.edit');
    Route::delete('/delete/{id}', [DonnorController::class, 'delete'])->name('donnors.delete');
    Route::post('/update', [DonnorController::class, 'update'])->name('donors.update');
    Route::post('/create_payment', [DonnorController::class, 'create_payment'])->name('payment.create');
    Route::delete('/payment_delete/{id}', [DonnorController::class, 'payment_delete'])->name('payment.delete');
    Route::post('/logout', [DonnorController::class, 'logout'])->name('logout');

});



