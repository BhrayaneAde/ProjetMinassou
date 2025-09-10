<?php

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

// FedaPay return/cancel routes -> redirect to SPA payment page with status
Route::get('/payment/cancel', function () {
    return redirect('/paiement?payment_status=cancelled');
});

Route::get('/payment/success', function () {
    return redirect('/paiement?payment_status=success');
});

// route to serve front and that exclude api ((?!api/?).*) and admin ((?!admin/?).
Route::get('/{any}', function () {
    return view('welcome');
})->where('any','^(?!api/?)(?!admin/?).*$');
