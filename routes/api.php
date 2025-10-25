<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ClienteCtr;
use App\Http\Controllers\UsuarioCtr;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClinicaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::apiResource('/usuario', UsuarioController::class);
Route::apiResource('/clinica', ClinicaController::class);
Route::apiResource('/documento', DocumentoController::class);
Route::apiResource('/encargado', EncargadoController::class);
Route::apiResource('/hospital', HospitalController::class);
Route::apiResource('/rol', RolController::class);


// Rutas para autenticación y actualización de contraseña
Route::post('login', [AuthController::class, 'login']);
Route::put('update-password/{ci}', [AuthController::class, 'updatePassword']);

Route::post('loginRemitente', [AuthController::class, 'loginRemitente']);
Route::put('update-remitente-password/{ci}', [AuthController::class, 'updateRemitentePassword']);
