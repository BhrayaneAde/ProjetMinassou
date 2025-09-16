<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\AssuranceController;
use App\Http\Controllers\EpargneController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\CommissionController;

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

Route::post('/login',[UserController::class, 'login']);
//client
Route::post('/loginclient',[ClientController::class, 'login']);

//Image Profils
Route::post('/uploadimg', [UserController::class, 'uploadImg']);
Route::post('/deleteimg', [UserController::class, 'deleteImage']);

//SendResetCode
Route::post('/sendcode', [UserController::class, 'sendResetCode']);
//VerifyCode
Route::post('/verifycode', [UserController::class, 'verifyResetCode']);

//FedaPay Webhook (public route with CSRF protection bypass)
Route::post('/fedapay/webhook', [PaiementController::class, 'fedaPayWebhook'])->withoutMiddleware(['web']);
Route::get('/fedapay/webhook', [PaiementController::class, 'fedaPayRedirect'])->withoutMiddleware(['web']);

//ClientController
Route::post('/addclient',[ClientController::class, 'createClient']);

//AssuranceController
Route::post('/addassurance',[AssuranceController::class, 'createAssurance']);

Route::post('/getmontant',[TarifController::class, 'getMontantByAssurance']);

Route::middleware(['auth:sanctum','throttle:import'])->group(function(){
    //CurrentUser
    Route::get('/user', [UserController::class, 'getUser']);
    //logout
    Route::post('/logout',[UserController::class, 'logout']);

    //currentClient
    Route::get('/client', [ClientController::class, 'getClient']);
    //logoutClient
    Route::post('/logout',[ClientController::class, 'logout']);



    //UserController
    Route::get('/alluser',[UserController::class, 'index']);
    Route::get('/showuser/{id}',[UserController::class, 'showUser']);
    Route::post('/createuser',[UserController::class, 'createUser']);
    Route::put('/updateuser/{id}',[UserController::class, 'updateUser']);
    Route::put('/updateuserpassword/{id}',[UserController::class, 'changePassword']);
    Route::delete('/deleteuser/{id}',[UserController::class, 'deleteUser']);
    Route::put('/resetpasswords/{id}',[UserController::class, 'resetPassword']);

    //ClientController
    Route::get('/allclient',[ClientController::class, 'index']);
    Route::get('/showclient/{id}',[ClientController::class, 'showClient']);
    Route::post('/createclient',[ClientController::class, 'createClient']);
    Route::put('/updateclient/{id}',[ClientController::class, 'updateClient']);
    Route::delete('/deleteclient/{id}',[ClientController::class, 'deleteClient']);

    //CategorieController
    Route::get('/allcategorie',[CategorieController::class, 'index']);
    Route::get('/showcategorie/{id}',[CategorieController::class, 'showCategorie']);
    Route::post('/createcategori',[CategorieController::class, 'createCategorie']);
    Route::put('/updatecategorie/{id}',[CategorieController::class, 'updateCategorie']);
    Route::delete('/deletecategorie/{id}',[CategorieController::class, 'deleteCategorie']);

    //TarifController
    Route::get('/alltarif',[TarifController::class, 'index']);
    Route::get('/showtarif/{id}',[TarifController::class, 'showTarif']);
    Route::post('/createtarif',[TarifController::class, 'createTarif']);
    Route::put('/updatetarif/{id}',[TarifController::class, 'updateTarif']);
    Route::delete('/deletetarif/{id}',[TarifController::class, 'deleteTarif']);





    //AssuranceController
    Route::get('/allassurance',[AssuranceController::class, 'index']);
    Route::get('/showassurance/{id}',[AssuranceController::class, 'showAssurance']);
    Route::get('/getclientassurance/{client_id}',[AssuranceController::class, 'getAssuranceClient']); // Liste des assurance d'un client
    Route::post('/createassurance',[AssuranceController::class, 'createAssurance']);
    Route::put('/updateassurance/{id}',[AssuranceController::class, 'updateAssurance']);
    Route::delete('/deleteassurance/{id}',[AssuranceController::class, 'deleteAssurance']);

    //EpargneController
    Route::get('/allepargne',[EpargneController::class, 'index']);
    Route::get('/showepargne/{id}',[EpargneController::class, 'showEpargne']);
    Route::post('/createepargne',[EpargneController::class, 'createEpargne']);
    Route::put('/updateepargne/{id}',[EpargneController::class, 'updateEpargne']);
    Route::delete('/deleteepargne/{id}',[EpargneController::class, 'deleteEpargne']);

    //PaiementController
    Route::get('/allpaiement',[PaiementController::class, 'index']);
    Route::get('/showpaiement/{id}',[PaiementController::class, 'showPaiement']);
    Route::post('/createpaiement',[PaiementController::class, 'createPaiement']);
    Route::post('/fedapay/initiate',[PaiementController::class, 'initiateFedaPayPayment']);
    Route::get('/fedapay/status/{transactionId}',[PaiementController::class, 'checkFedaPayStatus']);
    Route::patch('/paiement',[PaiementController::class, 'updatePaiementStatus']);
    Route::delete('/deletepaiement/{id}',[PaiementController::class, 'deletePaiement']);
    Route::get('/clientfilter/{client_id}',[PaiementController::class,'clientPaiement']);
    
    //Cash Payment Validation
    Route::get('/cash-payments/pending', [\App\Http\Controllers\CashPaymentController::class, 'getPendingCashPayments']);
    Route::post('/cash-payments/{paiementId}/validate', [\App\Http\Controllers\CashPaymentController::class, 'validateCashPayment']);

    // //CommissionController
    // Route::get('/allcommission',[CommissionController::class, 'index']);
    // Route::get('/showcommission/{id}',[CommissionController::class, 'showCommission']);
    // Route::post('/createcommission',[CommissionController::class, 'createCommission']);
    // Route::put('/updatecommission/{id}',[CommissionController::class, 'updateCommission']);
    // Route::delete('/deletecommission/{id}',[CommissionController::class, 'deleteCommission']);

    //DashboardController
    Route::get('/dashboard/stats',[DashboardController::class, 'getStats']);
    Route::get('/dashboard/client/{clientId}',[DashboardController::class, 'getClientStats']);
    Route::get('/dashboard/paiement/{paiementId}',[DashboardController::class, 'getPaiementDetails']);
    Route::get('/dashboard/search-paiements',[DashboardController::class, 'searchPaiementsByMontant']);

<<<<<<< HEAD
});
=======
});
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
