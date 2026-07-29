<?php

use App\Http\Controllers\Api\AsistenciaApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de API
|--------------------------------------------------------------------------
|
| Interfaz para dispositivos externos de registro de asistencia (lectores de
| tarjeta / ESP32). El contrato está documentado en docs/openapi.yaml.
|
| Nota académica: este endpoint no incluye autenticación. Antes de exponerlo
| fuera de la red local haría falta un token de dispositivo.
|
*/

Route::post('/v1/asistencias', [AsistenciaApiController::class, 'store'])
    ->name('api.asistencias.store');