<?php

use Illuminate\Support\Facades\Route;
use PetroObsidra\Modules\Api\Controllers\IntegrationApiController;
use PetroObsidra\Modules\Api\Controllers\PaymentWebhookController;
use PetroObsidra\Modules\Api\Middleware\VerifyIntegrationSignature;

Route::prefix('/api/integration/v1')
    ->middleware(['throttle:api.application', VerifyIntegrationSignature::class])
    ->group(function () {
        Route::get('/health', [IntegrationApiController::class, 'health']);

        Route::get('/providers', [IntegrationApiController::class, 'listProviders']);
        Route::post('/providers', [IntegrationApiController::class, 'registerProvider']);
        Route::post('/providers/{providerUuid}/sync-nodes', [IntegrationApiController::class, 'syncNodes']);
        Route::post('/providers/{providerUuid}/sync-resources', [IntegrationApiController::class, 'syncResources']);

        Route::post('/identity/link', [IntegrationApiController::class, 'linkIdentity']);
        Route::post('/identity/revoke', [IntegrationApiController::class, 'revokeIdentity']);

        Route::post('/webhooks/ingest', [IntegrationApiController::class, 'ingestWebhook']);
        Route::get('/audit-logs', [IntegrationApiController::class, 'auditLogs']);
    });

Route::prefix('/api/webhooks')->middleware('throttle:api.application')->group(function () {
    Route::post('/razorpay', [PaymentWebhookController::class, 'razorpay']);
    Route::post('/cashfree', [PaymentWebhookController::class, 'cashfree']);
});
