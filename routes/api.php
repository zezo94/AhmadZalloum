<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController as ApiUserController;
use App\Http\Controllers\ActivityLogController; // لو هتعرِض اللوجز عبر API لنفس الكنترولر أو اعمل API controller منفصل

/*
|--------------------------------------------------------------------------
| Public API
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login',    [AuthController::class, 'login'])->name('api.login');

/*
|--------------------------------------------------------------------------
| Protected API (Sanctum token + Active profile)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active'])->group(function () {

    // Me / Logout
    Route::get('/me',     [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout',[AuthController::class, 'logout'])->name('api.logout');

    // Users CRUD (محمي بالـ Policies)
    Route::get(   '/users',        [ApiUserController::class, 'index'])->name('api.users.index');
    Route::post(  '/users',        [ApiUserController::class, 'store'])->name('api.users.store');
    Route::get(   '/users/{user}', [ApiUserController::class, 'show'])->name('api.users.show');
    Route::put(   '/users/{user}', [ApiUserController::class, 'update'])->name('api.users.update');
    Route::delete('/users/{user}', [ApiUserController::class, 'destroy'])->name('api.users.destroy');

    // Logs API (اختياري) — Super Admin فقط عبر Gate
    Route::middleware('can:viewAny,App\Models\ActivityLog')->group(function () {
        // إن أردت واجهة API للّوجز؛ إما تستخدم نفس الكنترولر وتُرجِع JSON،
        // أو تنشئ Api/ActivityLogController. هنا هنفترض أن index/show ترجع JSON إذا كان JSON مطلوب.
        Route::get('/logs',        [ActivityLogController::class, 'index'])->name('api.logs.index');
        Route::get('/logs/{log}',  [ActivityLogController::class, 'show'])->name('api.logs.show');
    });
});
