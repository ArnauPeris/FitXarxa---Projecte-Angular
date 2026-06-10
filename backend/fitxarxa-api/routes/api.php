<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/* --- ROUTER --- */

/* --- GETS INICIALS --- */
Route::get('/entrenadors', [ApiController::class, 'getEntrenadors']);
Route::get('/entrenadors/{id}', [ApiController::class, 'getEntrenadorById']);

Route::get('/sessios', [ApiController::class, 'getSessios']);
Route::get('/sessios/{id}', [ApiController::class, 'getSessioById']);

Route::get('/centres', [ApiController::class, 'getCentres']);
Route::get('/centres/{id}', [ApiController::class, 'getCentreById']);

/* --- POSTS INICIALS --- */
Route::post('/entrenadors', [ApiController::class, 'createEntrenador']);
Route::post('/sessios', [ApiController::class, 'createSessio']);
Route::post('/centres', [ApiController::class, 'createCentre']);

/* --- PUTS INICIALS --- */
Route::put('/sessios/{id}', [ApiController::class, 'updateSessio']);

/* --- DELETES INICIALS --- */
Route::delete('/sessios/{id}', [ApiController::class, 'deleteSessio']);
Route::delete('/entrenadors/{id}', [ApiController::class, 'deleteEntrenador']);

/* --- TAULA PIVOT --- */
Route::get('/centre-sessio/add/{idCentre}/{idSessio}', [ApiController::class, 'addCentreSessio']);
Route::get('/centre-sessio/remove/{idCentre}/{idSessio}', [ApiController::class, 'removeCentreSessio']);
Route::get('/centres/cerca-per-sessio/{idSessio}', [ApiController::class, 'centresPerSessio']);

/* --- GESTIO IMATGES --- */
Route::get('/imatges/{nomFitxer}',[ApiController::class, 'getImatge']);
Route::post('/entrenadors/edit/{id}', [ApiController::class, 'editEntrenador']);

