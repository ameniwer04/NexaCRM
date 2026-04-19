<?php

use Illuminate\Support\Facades\Route;

// Import des Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;

// ─────────────────────────────────────────────
// Auth Routes
// ─────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
});

// ─────────────────────────────────────────────
// Protected Routes (API)
// ─────────────────────────────────────────────
Route::middleware('auth:api')->group(function () {

    // Leads Routes
    Route::get('leads/statuses', [LeadController::class, 'statuses']);
    Route::post('leads/{id}/convert', [LeadController::class, 'convert']);

    Route::get('leads/{id}/notes', [LeadNoteController::class, 'index']);
    Route::post('leads/{id}/notes', [LeadNoteController::class, 'store']);
    Route::delete('leads/{id}/notes/{noteId}', [LeadNoteController::class, 'destroy']);

    Route::post('leads/bulk-delete', [LeadController::class, 'bulkDelete']);
    Route::post('leads/bulk-status', [LeadController::class, 'bulkStatus']);
    Route::apiResource('leads', LeadController::class);

    // Users (pour staff)
    Route::get('users', [UserController::class, 'index']);

    // Autres ressources
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('tickets', App\Http\Controllers\TicketController::class);
    Route::apiResource('invoices', InvoiceController::class);
    Route::apiResource('payments', App\Http\Controllers\PaymentController::class);
    Route::apiResource('estimates', App\Http\Controllers\EstimateController::class);
    Route::apiResource('contracts', App\Http\Controllers\ContractController::class);
    Route::apiResource('proposals', App\Http\Controllers\ProposalController::class);
    Route::apiResource('expenses', App\Http\Controllers\ExpenseController::class);

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications', [NotificationController::class, 'store']);
    Route::put('notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::put('notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);

    // Import
    Route::post('/clients/import', [ClientController::class, 'import']);

    // Dashboard
    Route::get('/dashboard/stats', [App\Http\Controllers\DashboardController::class, 'stats']);
});

// ─────────────────────────────────────────────
// Client Portal Routes
// ─────────────────────────────────────────────
Route::middleware('auth:api')->prefix('client')->group(function () {
    Route::get('/projects', [ProjectController::class, 'clientIndex']);
    Route::get('/tasks',    [TaskController::class, 'clientIndex']);
    Route::get('/tickets',  [App\Http\Controllers\TicketController::class, 'myTickets']);
    Route::get('/invoices', [InvoiceController::class, 'clientIndex']);
    Route::get('/dashboard',[App\Http\Controllers\DashboardController::class, 'clientStats']);

    Route::get('/contracts', [App\Http\Controllers\ContractController::class, 'clientIndex']);
    Route::get('/estimates', [App\Http\Controllers\EstimateController::class, 'clientIndex']);
    Route::get('/payments',  [App\Http\Controllers\PaymentController::class, 'clientIndex']);
    Route::get('/profile',   [App\Http\Controllers\ProfileController::class, 'show']);
    Route::put('/profile',   [App\Http\Controllers\ProfileController::class, 'update']);
});

// Test Route
Route::get('/test', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'NexaCRM API is running!'
    ]);
});
