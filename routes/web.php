<?php

use App\Http\Controllers\MyScoreController;
use App\Http\Controllers\ShareableLinksController;
use Common\Core\Controllers\HomeController;
use Common\Pages\CustomPageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BrowserLoginToken;

/*
|--------------------------------------------------------------------------
| Browser Login Route
|--------------------------------------------------------------------------
|
| This route allows a user to log in via a temporary token generated from
| the Flutter app. Token is single-use and expires after a short time.
|
*/
Route::get('/auth/browser-login', function (Request $request) {
    $tokenValue = $request->query('token');

    $token = BrowserLoginToken::where('token', $tokenValue)
        ->where('expires_at', '>', now())
        ->first();

    if (! $token) {
        return redirect('/login')->with('error', 'Invalid or expired login link.');
    }

    $user = $token->user;
    Auth::login($user);

    $token->delete();

    return redirect('/referral'); // Redirect to referral page or dashboard
});

/*
|--------------------------------------------------------------------------
| Landing Pages (Blade)
|--------------------------------------------------------------------------
*/
Route::view('/', 'landing.pages.home')->name('landing.home');
Route::view('/pricing', 'landing.pages.pricing')->name('pricing');
Route::view('/help', 'landing.pages.help-feedback')->name('help');

/*
|--------------------------------------------------------------------------
| Referral Program Public Page
|--------------------------------------------------------------------------
*/
Route::get('/referral', [MyScoreController::class, 'index'])->name('referral');

/*
|--------------------------------------------------------------------------
| Referral Program Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Join referral program
    Route::post('/referral/my-score/join', [MyScoreController::class, 'store'])->name('referral.join');

    // Join a specific plan
    Route::post('/referral/join-plan', [MyScoreController::class, 'joinPlan'])->name('referral.join-plan');

    // Referral dashboard
    Route::get('/referral/dashboard', [MyScoreController::class, 'dashboard'])->name('referral.dashboard');
    Route::get('/referral/share', [MyScoreController::class, 'share'])->name('referral.share');
    Route::get('/referral/plan', [MyScoreController::class, 'plan'])->name('referral.plan');
    Route::get('/referral/guide', [MyScoreController::class, 'guide'])->name('referral.guide');
    
    // Payout Routes
    Route::get('/referral/payout', [MyScoreController::class, 'payout'])->name('referral.payout');
    Route::post('/payout/info', [MyScoreController::class, 'storePayoutInfo'])->name('referral.payout.store-info');
    Route::post('/payout/request', [MyScoreController::class, 'requestPayout'])->name('referral.payout.request');
    Route::get('/payout/history', [MyScoreController::class, 'payoutHistory'])->name('referral.payout.history');
});

/*
|--------------------------------------------------------------------------
| Drive Shareable Links
|--------------------------------------------------------------------------
*/
Route::get('drive/s/{hash}', [ShareableLinksController::class, 'show'])->name('drive.shareable');

/*
|--------------------------------------------------------------------------
| SPA Routes (App)
|--------------------------------------------------------------------------
*/
Route::get('contact', [HomeController::class, 'render']);
Route::get('pages/{slugOrId}', [CustomPageController::class, 'show']);
Route::get('login', [HomeController::class, 'render'])->name('login');
Route::get('register', [HomeController::class, 'render'])->name('register');
Route::get('forgot-password', [HomeController::class, 'render']);

/*
|--------------------------------------------------------------------------
| Catch-All SPA Fallback
|--------------------------------------------------------------------------
*/
Route::fallback([HomeController::class, 'render']);
