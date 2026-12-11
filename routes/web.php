<?php

use App\Http\Controllers\Admins\AdminsBillController;
use App\Http\Controllers\Admins\AdminsCashController;
use App\Http\Controllers\Admins\AdminsDashboardController;
use App\Http\Controllers\Admins\AdminsDepositFundsController;
use App\Http\Controllers\Admins\AdminsFolkBillController;
use App\Http\Controllers\Admins\AdminsRoleController;
use App\Http\Controllers\Admins\AdminsUserController;
use App\Http\Controllers\Admins\ActivityLogController;
use App\Http\Controllers\Admins\AdminsFolksController;
use App\Http\Controllers\Admins\AdminsReportController;
use App\Http\Controllers\Admins\AdminsProfileController;
use App\Http\Controllers\Admins\AdminsBillTypeController;
use App\Http\Controllers\Admins\AdminsPermissionController;
use App\Http\Controllers\Admins\AdminsAreaSettingController;
use App\Http\Controllers\Admins\AdminsInformationController;
use App\Http\Controllers\Admins\AdminsReportCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/otp', function () {
    return view('admins.js_numberOTP');
});

Route::get('/', function () {
    // return view('welcome');
    return redirect(route('login'));
});

Route::get('information_whatsapp/{id}', [AdminsInformationController::class, 'shareWhatsapp'])->name('information.share.whatsapp');
Route::get('information_telegram/{id}', [AdminsInformationController::class, 'shareTelegram'])->name('information.share.telegram');

Route::group(['middleware' => ['role:Super Admin|Ketua RT|Bendahara|Sekretaris', 'auth'], 'prefix' => 'admins', 'as' => 'admins.'], function () {
    Route::get('/dashboard', [AdminsDashboardController::class, 'index'])->name('dashboard');

    Route::get('user_search', [AdminsUserController::class, 'userSearch'])->name('user.search');

    // activity_log
    Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::get('activity-log/previous-data/{id}', [ActivityLogController::class, 'previous_data']);

    // profile
    Route::get('/profile', [AdminsProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminsProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AdminsProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resources([
        'roles' => AdminsRoleController::class,
        'permission' => AdminsPermissionController::class,
        'users' => AdminsUserController::class,
        'area-setting' => AdminsAreaSettingController::class,
        'folks' => AdminsFolksController::class,
        'information' => AdminsInformationController::class,
        'bill-type' => AdminsBillTypeController::class,
        'bill' => AdminsBillController::class
    ]);

    // report
    Route::resource('report-category', AdminsReportCategoryController::class)->only(['store', 'update', 'destroy']);
    Route::resource('report', AdminsReportController::class)->only(['index', 'show', 'destroy']);

    // bill type
    Route::post('bill-type/not-follow', [AdminsBillTypeController::class, 'notFollow'])->name('bill-type.not-follow.store');
    Route::post('bill-type/not-follow/delete', [AdminsBillTypeController::class, 'destroyNotFollow'])->name('bill-type.not-follow.destroy');

    // folk
    Route::get('folks/folks_by_kk/{no_kk}', [AdminsFolksController::class, 'showByKK'])->name('folks.folks_by_kk');
    Route::get('folk/set_password', [AdminsFolksController::class, 'setPassword'])->name('folks.set_password');

    Route::prefix('bill')->group(function () {
        // folk bill
        Route::resource('folk_bill', AdminsFolkBillController::class)->only(['show', 'update']);
        Route::get('share_whatsapp/{id_folk_bill}', [AdminsBillController::class, 'shareWhatsapp'])->name('bill.share_whatsapp');
        Route::get('share_telegram/{id_folk_bill}', [AdminsBillController::class, 'shareTelegram'])->name('bill.share_telegram');

        // update status pembayaran bill
        route::post('successed_payment/{id}', [AdminsBillController::class, 'successPayment'])->name('successed_payment');
        route::post('waiting_payment/{id}', [AdminsBillController::class, 'waitingPayment'])->name('waiting_payment');
        route::post('close_bill/{id}', [AdminsBillController::class, 'closeBill'])->name('bill.close_bill');
        route::post('cancel_close_bill/{id}', [AdminsBillController::class, 'cancelCloseBill'])->name('bill.cancel_close_bill');

        // membuat dana cicilan/tagihan
        Route::resource('deposit_funds', AdminsDepositFundsController::class)->only(['store', 'destroy']);
        Route::get('deposit_funds/folk_bill', [AdminsDepositFundsController::class, 'folkBill'])->name('deposit_funds.folk_bill');
    });

    Route::resource('cash', AdminsCashController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::prefix('cash')->group(function () {
        route::get('get_bill_type/{id}', [AdminsCashController::class, 'billType'])->name('cash.get_bill_type');
        route::post('close_book', [AdminsCashController::class, 'closeBook'])->name('cash.close_book');
    });
    route::get('close_book_list', [AdminsCashController::class, 'closeBookList'])->name('close_book_list');
});

require __DIR__ . '/auth.php';