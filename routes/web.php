<?php

use App\Http\Controllers\ExcelDownloadController;

Route::get('/download-excel', [ExcelDownloadController::class, 'downloadExcel']);

//Route::get('/download-excel', [ExcelDownloadController::class, 'downloadExcel']);

Route::get('/', [ExcelDownloadController::class, 'index']); 
Route::get('/', [ExcelDownloadController::class, 'store']);
//Route::post('/show-g', [ExcelDownloadController::class, 'store']);
//Route::post('/', [HomeController::class, 'store']);
Route::get('/welcome', [ExcelDownloadController::class, 'index']);



//LT-journey 

use App\Http\Controllers\LoanFlowController;

Route::get('/loan/basic-details', [LoanFlowController::class, 'showBasicDetails'])->name('loan.basic.details');
Route::post('/loan/basic-details', [LoanFlowController::class, 'postBasicDetails'])->name('loan.basic.details.post');


use Illuminate\Support\Facades\Route;

Route::get('/loan/signup', [LoanFlowController::class, 'showSignup'])->name('loan.signup');
Route::post('/loan/signup', [LoanFlowController::class, 'postSignup'])->name('loan.signup.post');

Route::get('/loan/basic-details', [LoanFlowController::class, 'showBasicDetails'])->name('loan.basic.details');
Route::post('/loan/basic-details', [LoanFlowController::class, 'postBasicDetails'])->name('loan.basic.details.post');

Route::get('/loan/inflow', [LoanFlowController::class, 'showInflow'])->name('loan.inflow');
Route::post('/loan/inflow', [LoanFlowController::class, 'postInflow'])->name('loan.inflow.post');

Route::get('/loan/offers', [LoanFlowController::class, 'showOffers'])->name('loan.offers');
Route::post('/loan/offers', [LoanFlowController::class, 'postOffers'])->name('loan.offers.post');



Route::get('/loan/offer-detail', [LoanFlowController::class, 'showOfferDetail'])->name('loan.offer.detail');
Route::post('/loan/offer-detail', [LoanFlowController::class, 'postOfferDetail'])->name('loan.offer.detail.post');
           
Route::get('/loan/identification', [LoanFlowController::class, 'showIdentification'])->name('loan.identification');
Route::post('/loan/identification', [LoanFlowController::class, 'postIdentification'])->name('loan.identification.post');




// Later: define /loan/kyc, post route, etc.
