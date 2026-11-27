<?php

use Illuminate\Support\Facades\Route;
use App\Features\Pagos\PagoController;
use Illuminate\Http\Request;

Route::get('/pagos/csrf-token', function (Request $request) {
    abort_unless($request->session()->has('usuario'), 401, 'Inicia sesión para gestionar el pago.');

    return response()->json(['token' => $request->session()->token()])
        ->header('Cache-Control', 'no-store');
});
Route::post('/pagos/tramite/{id}/stripe', [PagoController::class, 'iniciarStripe']);
Route::post('/pagos/tramite/{id}/stripe/cancelar', [PagoController::class, 'cancelarStripe']);

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
