<?php

use Illuminate\Support\Facades\Route;

// 1. استيراد جميع الـ Controllers للتخلص من أخطاء الـ (Not Found)
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\LeadNoteController; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AIAssistantController;

// ─────────────────────────────────────────────
// Public Routes
// ─────────────────────────────────────────────
Route::get('/test', function () {
    return response()->json(['status' => 'ok', 'message' => 'NexaCRM API is running!']);
});

Route::post('auth/login', [AuthController::class, 'login']);

// ─────────────────────────────────────────────
// Protected Routes (JWT Auth)
// ─────────────────────────────────────────────
Route::middleware('auth:api')->group(function () {

    // Auth Actions
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/refresh', [AuthController::class, 'refresh']);
    Route::get('auth/me', [AuthController::class, 'me']);

    // Leads & Notes
    Route::get('leads/statuses', [LeadController::class, 'statuses']);
    Route::post('leads/{id}/convert', [LeadController::class, 'convert']);
    Route::get('leads/{id}/notes', [LeadNoteController::class, 'index']);
    Route::post('leads/{id}/notes', [LeadNoteController::class, 'store']);
    Route::delete('leads/{id}/notes/{noteId}', [LeadNoteController::class, 'destroy']);
    Route::post('leads/bulk-delete', [LeadController::class, 'bulkDelete']);
    Route::post('leads/bulk-status', [LeadController::class, 'bulkStatus']);
    Route::apiResource('leads', LeadController::class);

    // Resources
    Route::get('users', [UserController::class, 'index']);
    Route::apiResource('clients', ClientController::class);
    Route::post('/clients/import', [ClientController::class, 'import']);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('tickets', TicketController::class);
    
    // Invoices & QR Codes
    Route::get('/invoices/{id}/qr-code', [InvoiceController::class, 'getQrCode']);
    Route::get('/invoices/{id}/pdf', [InvoiceController::class, 'downloadPdf']);
    Route::apiResource('invoices', InvoiceController::class);
    
    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('estimates', EstimateController::class);
    Route::apiResource('contracts', ContractController::class);
    Route::apiResource('proposals', ProposalController::class);
    Route::apiResource('expenses', ExpenseController::class);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);

    // Dashboard & AI
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::post('/admin/ai/chat', [AIAssistantController::class, 'chat']);

    // ─────────────────────────────────────────────
    // Client Portal (Nested inside Auth)
    // ─────────────────────────────────────────────
    Route::prefix('client')->group(function () {
        Route::get('/projects', [ProjectController::class, 'clientIndex']);
        Route::get('/tasks', [TaskController::class, 'clientIndex']);
        Route::get('/tickets', [TicketController::class, 'myTickets']);
        Route::get('/invoices', [InvoiceController::class, 'clientIndex']);
        Route::get('/dashboard', [DashboardController::class, 'clientStats']);
        Route::get('/contracts', [ContractController::class, 'clientIndex']);
        Route::get('/estimates', [EstimateController::class, 'clientIndex']);
        Route::get('/payments', [PaymentController::class, 'clientIndex']);
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
    });
});

Route::get('/alerts', function () {
    $response = \Illuminate\Support\Facades\Http::get('http://127.0.0.1:8001/alerts');
    return $response->json();
})->middleware('auth:api');