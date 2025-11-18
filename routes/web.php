<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoutesController; 
use App\Http\Controllers\DataSetController;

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

Route::get('/Signup', function () {
    return view('partials.signuppage');
})->name(name: 'signuppage');

Route::post( '/SignupProcess', [AuthController::class, 'index'] );

Route::get('/Login', function () {
    return view('partials.loginpage');
})->name(name: 'loginpage');

Route::get('/Logout', [AuthController::class, 'logout'])->name('logout');

Route::post( '/loginProcess', [AuthController::class, 'loginProcess'] );

Route::get('/',  [DashboardController::class, 'index']);
Route::post('/PageContent',  [RoutesController::class, 'index']);


Route::get('/DataSet',  [DataSetController::class, 'index'])->name('DataSet');

Route::get('/History',  [HistoryController::class, 'index'])->name('History');

Route::get('/ImportTemplate',  [DashboardController::class, 'importTemplate'])->name('ImportTemplate');
Route::post('/RunApriori',  [DashboardController::class, 'runApriori'])->name('RunApriori');
Route::post('/History',  [HistoryController::class, 'index'])->name('History');

Route::middleware(['auth'])->group(function () {
    
    Route::post('/SaveResult',  [DashboardController::class, 'saveResult'])->name('SaveResult');
    Route::post('/getDataSetList',  [DataSetController::class, 'getDataSetList'])->name('getDataSetList');
    Route::post('/getHistoryList',  [HistoryController::class, 'getHistoryList'])->name('getHistoryList');
    Route::post('/getHistoryResult',  [HistoryController::class, 'getHistoryResult'])->name('getHistoryResult');
   
});


// Route::get('/user', [UserController::class, 'index']);
