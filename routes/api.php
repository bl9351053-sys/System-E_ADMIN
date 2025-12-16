<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\DisasterPredictionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\EvacueController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Api\EvacuationAreaApiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmergencyAlertController;
use App\Http\Controllers\LoginHistoryController;


Route::post('/login', [AuthController::class, 'apiLogin'])->withoutMiddleware('auth:sanctum');
Route::post('/register', [AuthController::class, 'apiRegister'])->withoutMiddleware('auth:sanctum');
Route::get('/evacuation-areas', [EvacuationAreaApiController::class, 'index'])->withoutMiddleware('auth:sanctum');
Route::get('/evacuation-areas/{id}', [EvacuationAreaApiController::class, 'show'])->withoutMiddleware('auth:sanctum');
Route::get('/evacuation-areas/recommend', [App\Http\Controllers\EvacuationAreaController::class, 'recommend'])->withoutMiddleware('auth:sanctum');
Route::get('/updates', [UpdateController::class, 'index'])->withoutMiddleware('auth:sanctum');
Route::get('/updates/{id}', [UpdateController::class, 'show'])->withoutMiddleware('auth:sanctum');
Route::get('/dashboard', [DashboardController::class, 'apiDashboard'])->withoutMiddleware('auth:sanctum');

Route::get('/emergency-alerts', [EmergencyAlertController::class, 'index'])->withoutMiddleware('auth:sanctum');
Route::get('/emergency-alerts/{emergencyAlert}', [EmergencyAlertController::class, 'show'])->withoutMiddleware('auth:sanctum');

Route::get('/disaster-predictions', [DisasterPredictionController::class, 'index'])->withoutMiddleware('auth:sanctum');
Route::get('/disaster-predictions/{disaster_prediction}', [DisasterPredictionController::class, 'show'])->withoutMiddleware('auth:sanctum');

Route::get('/families', [FamilyController::class, 'index'])->withoutMiddleware('auth:sanctum');
Route::get('/families/{family}', [FamilyController::class, 'show'])->withoutMiddleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/evacuation-areas', [EvacuationAreaApiController::class, 'store']);
    Route::put('/evacuation-areas/{id}', [EvacuationAreaApiController::class, 'update']);
    Route::delete('/evacuation-areas/{id}', [EvacuationAreaApiController::class, 'destroy']);
    Route::post('/evacuation-areas/transfer-families', [App\Http\Controllers\EvacuationAreaController::class, 'transferFamilies'])->withoutMiddleware('auth:sanctum');
    Route::post('/evacuation-areas/transfer-families-manual', [App\Http\Controllers\EvacuationAreaController::class, 'transferFamiliesManual'])->withoutMiddleware('auth:sanctum');
    Route::post('/evacuation-areas/{id}/go', [App\Http\Controllers\EvacuationAreaController::class, 'go'])->withoutMiddleware('auth:sanctum');
    Route::post('/updates', [UpdateController::class, 'store']);
    Route::put('/updates/{id}', [UpdateController::class, 'update']);
    Route::delete('/updates/{id}', [UpdateController::class, 'destroy']);

    Route::post('/disaster-predictions', [DisasterPredictionController::class, 'store']);
    Route::put('/disaster-predictions/{disaster_prediction}', [DisasterPredictionController::class, 'update']);
    Route::delete('/disaster-predictions/{disaster_prediction}', [DisasterPredictionController::class, 'destroy']);

    Route::get('/facilities', [FacilityController::class, 'index']);
    Route::get('/facilities/{facility}', [FacilityController::class, 'show']);
    Route::post('/facilities', [FacilityController::class, 'store']);
    Route::put('/facilities/{facility}', [FacilityController::class, 'update']);
    Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy']);

    Route::post('/families', [FamilyController::class, 'store']);
    Route::put('/families/{family}', [FamilyController::class, 'update']);
    Route::delete('/families/{family}', [FamilyController::class, 'destroy']);

    Route::apiResource('evacuees', EvacueController::class);

    Route::get('/reports/evacuation', [ReportController::class, 'evacuationReport']);
    Route::get('/reports/facility', [ReportController::class, 'facilityReport']);
    Route::get('/reports/prediction', [ReportController::class, 'predictionReport']);

    Route::post('/emergency-alerts', [EmergencyAlertController::class, 'store']);
    Route::put('/emergency-alerts/{emergencyAlert}', [EmergencyAlertController::class, 'update']);
    Route::delete('/emergency-alerts/{emergencyAlert}', [EmergencyAlertController::class, 'destroy']);

    Route::get('/login-history', [LoginHistoryController::class, 'index']);

});
