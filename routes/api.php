<?php

use App\Http\Controllers\Api\BillController;
use App\Http\Controllers\Api\InformationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('login', [AuthController::class, 'loginWithPhone']);
Route::post('login_phone_password', [AuthController::class, 'loginWithPhonePassword']);

// Route::post('login', [AuthController::class, 'login']);
// Route::post('login_with_email', [AuthController::class, 'loginWithEmail']);
// Route::post('send_otp_sms', [AuthController::class, 'sendOtpSms']);

Route::group(['middleware' => ['auth:api-folk']], function () {
    //logout
    Route::post('logout', [AuthController::class, 'logout']);

    // home
    Route::get('home', [HomeController::class, 'index']);
    Route::get('financial_detail', [HomeController::class, 'financialDetail']);
    Route::get('information_list', [InformationController::class, 'index']);
    Route::get('information_detail/{id}', [HomeController::class, 'informationDetail']);
    Route::get('bill_detail', [HomeController::class, 'billDetail']);
    Route::get('folk_list', [HomeController::class, 'folkList']);
    Route::get('folk_detail/{id}', [HomeController::class, 'folkDetail']);
    Route::get('folk_search', [HomeController::class, 'folkSearch']);
    Route::get('cash_history', [HomeController::class, 'cashHistory']);

    // bill
    Route::get('bill_list', [BillController::class, 'billList']);
    Route::get('bill_detail/{id}', [BillController::class, 'billDetail']);
    Route::get('bill/bill_detail/{id}', [BillController::class, 'billDetail']);

    // profile
    Route::get('profile', [ProfileController::class, 'index']);
    Route::post('update_profile', [ProfileController::class, 'updateProfile']);
    Route::get('family_list', [ProfileController::class, 'familyList']);
    Route::get('family_detail/{id}', [ProfileController::class, 'familyDetail']);
    Route::post('update_family/{id}', [ProfileController::class, 'updateFamily']);
    Route::post('change_avatar/{id}', [ProfileController::class, 'changeAvatar']);
    Route::post('change_password/{id}', [ProfileController::class, 'changePassword']);

    // report
    Route::get('report_category', [ReportController::class, 'index']);
    Route::post('report', [ReportController::class, 'store']);
});
