<?php

use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\SongController;
use App\Http\Middleware\VerifyCsrfToken; 
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// --- AUTH ROUTES ---

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest')
    // CRITICAL: Ensure both are removed
    ->withoutMiddleware([StartSession::class, VerifyCsrfToken::class]) 
    ->name('register');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest')
    // CRITICAL: Ensure both are removed
    ->withoutMiddleware([StartSession::class, VerifyCsrfToken::class])
    ->name('login');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.store');

Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:sanctum') // <--- CRUCIAL CHANGE
    ->name('logout');

Route::middleware(['auth:sanctum'])->group(function () {
    // Existing route to fetch the authenticated user details
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // 1. ARTIST ENDPOINTS
    // GET /api/artists?genre=... (Index/List, includes Filtering & Pagination)
    Route::get('artists', [ArtistController::class, 'index']);
    // POST /api/artists (Store/Create)
    Route::post('artists', [ArtistController::class, 'store']);
    // GET /api/artists/{artist} (Show/Detail)
    Route::get('artists/{artist}', [ArtistController::class, 'show']);
    // PUT /api/artists/{artist} (Update)
    Route::put('artists/{artist}', [ArtistController::class, 'update']);
    // DELETE /api/artists/{artist} (Delete)
    Route::delete('artists/{artist}', [ArtistController::class, 'destroy']);

    // 2. ALBUM ENDPOINTS
    // GET /api/albums (Index/List, includes Pagination)
    Route::get('albums', [AlbumController::class, 'index']);
    // POST /api/albums (Store/Create)
    Route::post('albums', [AlbumController::class, 'store']);
    // GET /api/albums/{album} (Show/Detail)
    Route::get('albums/{album}', [AlbumController::class, 'show']);
    // PUT /api/albums/{album} (Update)
    Route::put('albums/{album}', [AlbumController::class, 'update']);
    // DELETE /api/albums/{album} (Delete)
    Route::delete('albums/{album}', [AlbumController::class, 'destroy']);

    // 3. SONG ENDPOINTS
    // GET /api/songs?search=... (Index/List, includes Searching & Pagination)
    Route::get('songs', [SongController::class, 'index']);
    // POST /api/songs (Store/Create)
    Route::post('songs', [SongController::class, 'store']);
    // GET /api/songs/{song} (Show/Detail)
    Route::get('songs/{song}', [SongController::class, 'show']);
    // PUT /api/songs/{song} (Update)
    Route::put('songs/{song}', [SongController::class, 'update']);
    // DELETE /api/songs/{song} (Delete)
    Route::delete('songs/{song}', [SongController::class, 'destroy']);

});
