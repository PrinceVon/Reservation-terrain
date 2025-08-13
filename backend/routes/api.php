<?php

use App\Http\Controllers\AuthController;
// use App\Http\Controllers\GoogleAuthController; // plus utilisé ici
use Illuminate\Http\Request;
use App\Http\Controllers\TerrainController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AppReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionNegotiationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route as FacadesRoute;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

// Routes d'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware(['auth:sanctum'])->post('/logout', [AuthController::class, 'logout']);


// Routes de vérification d'email
Route::middleware(['auth:sanctum'])->get('/email/verify', [AuthController::class, 'checkEmailVerification']);
Route::middleware(['auth:sanctum'])->post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail']);
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('http://localhost:5173/?email_verified=1');
})->name('verification.verify');

Route::middleware(['auth:sanctum', 'active'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/terrains', [TerrainController::class, 'index']);
Route::get('/terrains/{id}', [TerrainController::class, 'show']);
Route::get('/locations', [\App\Http\Controllers\LocationController::class, 'index']);
Route::middleware(['auth:sanctum', 'active'])->apiResource('terrains', TerrainController::class)->except(['index', 'show']);
Route::middleware(['auth:sanctum', 'active'])->post('/terrains/{id}/availability', [TerrainController::class, 'toggleAvailability']);
Route::middleware(['auth:sanctum', 'active'])->apiResource('reservations', ReservationController::class);
Route::middleware(['auth:sanctum', 'active'])->apiResource('messages', MessageController::class)->only(['index', 'store']);
Route::middleware(['auth:sanctum', 'active'])->post('/paiements/{reservation}', [PaymentController::class, 'simulate']);
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/reviews/{id}', [ReviewController::class, 'show']);
Route::middleware(['auth:sanctum', 'active'])->apiResource('reviews', ReviewController::class)->only(['store', 'update', 'destroy']);

// Routes pour les avis généraux sur l'application
Route::get('/app-reviews', [AppReviewController::class, 'index']);
Route::get('/app-reviews/stats', [AppReviewController::class, 'stats']);
Route::middleware(['auth:sanctum', 'active'])->apiResource('app-reviews', AppReviewController::class)->only(['store', 'update', 'destroy', 'show']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/client', [DashboardController::class, 'client']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/admin', [DashboardController::class, 'admin']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/superadmin', [DashboardController::class, 'superadmin']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/admin/stats', [DashboardController::class, 'adminStats']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/superadmin/stats', [\App\Http\Controllers\DashboardController::class, 'superadminStats']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/superadmin/calendar', [\App\Http\Controllers\DashboardController::class, 'superadminCalendar']);
Route::middleware(['auth:sanctum', 'active'])->get('/dashboard/admin/calendar', [\App\Http\Controllers\DashboardController::class, 'adminCalendar']);
Route::middleware(['auth:sanctum', 'active'])->get('/price-histories', [App\Http\Controllers\PriceHistoryController::class, 'index']);

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::middleware('superadmin')->group(function () {
        Route::apiResource('admins', \App\Http\Controllers\AdminManagementController::class)->except(['show']);
        Route::apiResource('locations', \App\Http\Controllers\LocationController::class)->only(['store', 'update', 'destroy']);
        Route::get('/rapports', [\App\Http\Controllers\ReportController::class, 'index']);
        // Gestion globale des utilisateurs
        Route::get('/users', [\App\Http\Controllers\SuperadminUserController::class, 'index']);
        Route::get('/users/cancelled-reservations', [\App\Http\Controllers\SuperadminUserController::class, 'usersWithCancelledReservations']);
        Route::get('/users/{id}/stats', [\App\Http\Controllers\SuperadminUserController::class, 'userStats']);
        Route::patch('/users/{id}/deactivate', [\App\Http\Controllers\SuperadminUserController::class, 'deactivate']);
        Route::patch('/users/{id}/activate', [\App\Http\Controllers\SuperadminUserController::class, 'activate']);
        Route::delete('/users/{id}', [\App\Http\Controllers\SuperadminUserController::class, 'destroy']);
        Route::patch('/users/{id}/restore', [\App\Http\Controllers\SuperadminUserController::class, 'restore']);
    });
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::patch('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);
});

// Route pour l'approbation d'une réservation par un admin
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/{id}/approve', [App\Http\Controllers\ReservationController::class, 'approve']);
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/{id}/reject', [App\Http\Controllers\ReservationController::class, 'reject']);

// Routes pour la gestion des abonnements par les admins
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/admin/subscriptions', [App\Http\Controllers\AdminSubscriptionController::class, 'index']);
    Route::get('/admin/subscriptions/{id}', [App\Http\Controllers\AdminSubscriptionController::class, 'show']);
    Route::post('/admin/subscriptions/{id}/approve', [App\Http\Controllers\AdminSubscriptionController::class, 'approve']);
    Route::post('/admin/subscriptions/{id}/reject', [App\Http\Controllers\AdminSubscriptionController::class, 'reject']);
    
    Route::post('/admin/subscriptions/{id}/terminate', [App\Http\Controllers\AdminSubscriptionController::class, 'terminate']);
    Route::get('/admin/subscriptions/{id}/reservations', [App\Http\Controllers\AdminSubscriptionController::class, 'getReservations']);
});
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/{id}/pay-tmoney', [App\Http\Controllers\PaymentController::class, 'payTmoney']);
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/{id}/pay-fedapay', [App\Http\Controllers\ReservationController::class, 'payFedaPay']);
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/negociate', [App\Http\Controllers\ReservationController::class, 'startNegotiation']);
Route::middleware(['auth:sanctum', 'active'])->post('/negotiations/message', [App\Http\Controllers\MessageController::class, 'negotiate']);
Route::middleware(['auth:sanctum', 'active'])->patch('/reservations/{id}/accept-negotiation', [App\Http\Controllers\ReservationController::class, 'acceptNegotiation']);
Route::middleware(['auth:sanctum', 'active'])->patch('/reservations/{id}/refuse-negotiation', [App\Http\Controllers\ReservationController::class, 'refuseNegotiation']);
Route::patch('/reservations/{id}/mark-completed', [\App\Http\Controllers\ReservationController::class, 'markCompleted']);
Route::post('/reservations/{id}/mark-completed', [\App\Http\Controllers\ReservationController::class, 'markCompleted']);

// QR Codes: génération de jeton chiffré et scan/validation
Route::middleware(['auth:sanctum', 'active'])->get('/reservations/{id}/qr-token', [\App\Http\Controllers\ReservationController::class, 'qrToken']);
Route::middleware(['auth:sanctum', 'active'])->post('/reservations/qr/scan', [\App\Http\Controllers\ReservationController::class, 'scanQr']);

// Réinitialisation de mot de passe (API)
FacadesRoute::post('/password/email', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? response()->json(['message' => __($status)])
        : response()->json(['message' => __($status)], 400);
});

FacadesRoute::post('/password/reset', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? response()->json(['message' => __($status)])
        : response()->json(['message' => __($status)], 400);
});

Route::middleware(['auth:sanctum', 'active'])->delete('/terrains/images/{id}', [App\Http\Controllers\TerrainController::class, 'destroyImage']);
Route::middleware(['auth:sanctum', 'active'])->delete('/terrains/{terrainId}/photos', [App\Http\Controllers\TerrainController::class, 'destroyImageByUrl']);

// Routes pour les abonnements
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/subscriptions', [App\Http\Controllers\SubscriptionController::class, 'index']);
    Route::post('/subscriptions/calculate-price', [App\Http\Controllers\SubscriptionController::class, 'calculatePrice']);
    Route::apiResource('subscriptions', App\Http\Controllers\SubscriptionController::class)->except(['index']);
    Route::patch('/subscriptions/{id}/status', [App\Http\Controllers\SubscriptionController::class, 'updateStatus']);
    // Paiement FedaPay d'un abonnement
    Route::post('/subscriptions/{id}/pay-fedapay', [App\Http\Controllers\SubscriptionController::class, 'payFedaPay']);
    // QR Codes pour abonnement
    Route::get('/subscriptions/{id}/qr-token', [App\Http\Controllers\SubscriptionController::class, 'qrToken']);
    Route::post('/subscriptions/qr/scan', [App\Http\Controllers\SubscriptionController::class, 'scanQr']);
    
    // Négociation des abonnements
    Route::post('/subscriptions/{id}/propose-price', [App\Http\Controllers\SubscriptionNegotiationController::class, 'proposePrice']);
    Route::post('/subscription-negotiations/message', [App\Http\Controllers\SubscriptionNegotiationController::class, 'sendMessage']);
    Route::patch('/subscriptions/{id}/accept-negotiation', [App\Http\Controllers\SubscriptionNegotiationController::class, 'acceptNegotiation']);
    Route::patch('/subscriptions/{id}/refuse-negotiation', [App\Http\Controllers\SubscriptionNegotiationController::class, 'refuseNegotiation']);
    Route::get('/subscriptions/{id}/messages', [App\Http\Controllers\SubscriptionNegotiationController::class, 'getMessages']);
}); 