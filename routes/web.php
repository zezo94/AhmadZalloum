<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// Auth
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Core
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DeletionRequestController;

// Content
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Global route parameter constraints (prevent text hitting numeric ids)
|--------------------------------------------------------------------------
*/
Route::pattern('post', '[0-9]+');
Route::pattern('comment', '[0-9]+');
Route::pattern('user', '[0-9]+');
Route::pattern('deletion_request', '[0-9]+');
Route::pattern('log', '[0-9]+');

/*
|--------------------------------------------------------------------------
| Public (no auth)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'))->name('home');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Posts list is public (supports ?mine=1 for logged users; filtered in controller)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

/*
|--------------------------------------------------------------------------
| Guests only
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    // Register
    Route::get('/register',  [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Authenticated + Active
|--------------------------------------------------------------------------
| NOTE: alias 'active' => EnsureActiveProfile
*/
Route::middleware(['auth','active'])->group(function () {

    Route::middleware('can:viewAny,App\Models\DeletionRequest')->group(function () {
        Route::get('/posts/archived', [\App\Http\Controllers\PostController::class, 'archived'])
            ->name('posts.archived');
    });


    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard + widgets (JSON)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/widgets/weekly-stats', [DashboardController::class, 'weeklyStats'])
        ->name('dashboard.widgets.weekly'); // JSON

    // Profile (show + edit)
    Route::get('/profile/show',     [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile',          [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Posts (create/edit/update/delete-request) + widgets
    Route::get('/posts/create',      [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts',            [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');       // numeric
    Route::put('/posts/{post}',      [PostController::class, 'update'])->name('posts.update');   // numeric
    Route::delete('/posts/{post}',   [PostController::class, 'destroy'])->name('posts.destroy'); // numeric (creates DeletionRequest)

    // Posts widgets (JSON)
    Route::get('/posts/widgets/weekly-stats', [PostController::class, 'weeklyStats'])
        ->name('posts.widgets.weekly'); // JSON

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store'); // numeric
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');        // numeric
    Route::put('/comments/{comment}',      [CommentController::class, 'update'])->name('comments.update');    // numeric
    Route::delete('/comments/{comment}',   [CommentController::class, 'destroy'])->name('comments.destroy');  // numeric

    // Users CRUD + archive
    Route::resource('users', \App\Http\Controllers\UserController::class);

    Route::middleware('auth')->group(function () {
        Route::get('/users-archive', [\App\Http\Controllers\UserController::class, 'archive'])
            ->middleware('can:viewAny,App\Models\User')
            ->name('users.archive');

        // ✅ لا نستخدم implicit model binding هنا (نمرّر {id})
        Route::patch('/users/{id}/restore', [\App\Http\Controllers\UserController::class, 'restore'])
            ->name('users.restore');

        Route::delete('/users/{id}/force', [\App\Http\Controllers\UserController::class, 'forceDelete'])
            ->name('users.force');
});

    /*
    |--------------------------------------------------------------------------
    | Activity Logs (Super Admin only via policy)
    |--------------------------------------------------------------------------
    | IMPORTANT: put /logs/archived BEFORE /logs/{log} to avoid conflicts
    */
    // ===== Activity Logs (Super Admin only via policy) =====
    Route::middleware('can:viewAny,App\Models\ActivityLog')->group(function () {
        Route::get('/logs',                 [ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/logs/archived',        [ActivityLogController::class, 'archived'])->name('logs.archived');

        // ⚠️ IMPORTANT: keep archived BEFORE {log}
        Route::get('/logs/{log}',           [ActivityLogController::class, 'show'])->name('logs.show');
        Route::patch('/logs/{log}/archive', [ActivityLogController::class, 'archiveOne'])->name('logs.archive.one');

        // Instance authorization happens inside controller (no "can" middleware here)
        Route::patch('/logs/{id}/restore',  [ActivityLogController::class, 'restore'])->name('logs.restore');
        Route::delete('/logs/{id}/force',   [ActivityLogController::class, 'force'])->name('logs.force');

        Route::post('/logs/archive-older',  [ActivityLogController::class, 'archiveOlder'])->name('logs.archive.older');
        Route::post('/logs/bulk-archive',   [ActivityLogController::class, 'bulkArchive'])->name('logs.bulk.archive');
    });

    // Deletion Requests (request by any auth; manage by Admin/SuperAdmin)
    Route::post('/deletions', [DeletionRequestController::class, 'store'])->name('deletions.store');
    Route::middleware('can:viewAny,App\Models\DeletionRequest')->group(function () {
        Route::get('/deletions',                             [DeletionRequestController::class, 'index'])->name('deletions.index');
        Route::get('/deletions/{deletion_request}',          [DeletionRequestController::class, 'show'])->name('deletions.show');       // numeric
        Route::patch('/deletions/{deletion_request}/approve',[DeletionRequestController::class, 'approve'])->name('deletions.approve'); // numeric
        Route::patch('/deletions/{deletion_request}/reject', [DeletionRequestController::class, 'reject'])->name('deletions.reject');   // numeric
    });
});

/*
|--------------------------------------------------------------------------
| IMPORTANT: Public post show comes LAST to avoid clashing with "/posts/create"
|--------------------------------------------------------------------------
*/
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show'); // numeric via pattern

/*
|--------------------------------------------------------------------------
| Optional fallback
|--------------------------------------------------------------------------
*/
// Route::fallback(fn () => redirect()->route('home'));
