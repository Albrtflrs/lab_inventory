<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect('/dashboard');
});

// ─── Payment Routes (No Payment Middleware) ────────────────────────
Route::get('/payment', function () {
    return Inertia::render('Payment/Index');
})->name('payment')->middleware('auth');

Route::post('/payment/complete', function () {
    auth()->user()->markAsPaid();
    return redirect()->route('dashboard')->with('success', 'Payment confirmed! Welcome!');
})->name('payment.complete')->middleware('auth');

// ─── Protected Routes (Requires Authentication + Payment) ─────────
Route::middleware(['auth', 'verified', 'check.payment'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory CRUD
    Route::resource('items', ItemController::class);

    // ─── Category management (AJAX endpoint for inline creation) ──
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Borrow & Return (Student)
    Route::get('/borrow', [TransactionController::class, 'createBorrow'])->name('borrow.create');
    Route::post('/borrow', [TransactionController::class, 'storeBorrow'])->name('borrow.store');
    Route::get('/return', [TransactionController::class, 'createReturn'])->name('return.create');
    Route::post('/return', [TransactionController::class, 'storeReturn'])->name('return.store');

    // Pending Approvals (Teacher only)
    Route::get('/pending/borrows', [TransactionController::class, 'pendingBorrows'])->name('pending.borrows');
    Route::post('/approve/borrow/{transaction}', [TransactionController::class, 'approveBorrow'])->name('approve.borrow');
    Route::post('/reject/borrow/{transaction}', [TransactionController::class, 'rejectBorrow'])->name('reject.borrow');
    
    Route::get('/pending/returns', [TransactionController::class, 'pendingReturns'])->name('pending.returns');
    Route::post('/approve/return/{transaction}', [TransactionController::class, 'approveReturn'])->name('approve.return');
    Route::post('/reject/return/{transaction}', [TransactionController::class, 'rejectReturn'])->name('reject.return');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/latest', [NotificationController::class, 'latest'])->name('notifications.latest');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // History
    Route::get('/history', [TransactionController::class, 'history'])->name('history');

    // ─── Admin User & Category Management ───
    Route::middleware(['role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class)->except(['show']);
    });
});

// ─── Debug route (remove after fixing) ──────────────────────────
Route::get('/debug', function () {
    $env = [
        'APP_ENV' => env('APP_ENV'),
        'APP_DEBUG' => env('APP_DEBUG'),
        'APP_URL' => env('APP_URL'),
        'DB_CONNECTION' => env('DB_CONNECTION'),
        'DB_HOST' => env('DB_HOST'),
        'DB_PORT' => env('DB_PORT'),
        'DB_DATABASE' => env('DB_DATABASE'),
        'DB_USERNAME' => env('DB_USERNAME'),
        'DB_PASSWORD' => env('DB_PASSWORD') ? '***SET***' : '***MISSING***',
        'SESSION_DRIVER' => env('SESSION_DRIVER'),
        'CACHE_DRIVER' => env('CACHE_DRIVER'),
    ];

    try {
        $pdo = DB::connection()->getPdo();
        $dbConnected = true;
        $dbInfo = $pdo->getAttribute(PDO::ATTR_SERVER_INFO);
    } catch (\Exception $e) {
        $dbConnected = false;
        $dbInfo = $e->getMessage();
    }

    // Check if users table exists
    $usersTableExists = false;
    if ($dbConnected) {
        try {
            $usersTableExists = \Schema::hasTable('users');
        } catch (\Exception $e) {
            $usersTableExists = false;
        }
    }

    return response()->json([
        'environment' => $env,
        'database' => [
            'connected' => $dbConnected,
            'info' => $dbInfo,
            'users_table_exists' => $usersTableExists,
        ],
        'php_version' => PHP_VERSION,
    ]);
});

require __DIR__.'/auth.php';