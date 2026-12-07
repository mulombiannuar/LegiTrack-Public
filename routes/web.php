<?php

use App\Http\Controllers\APIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TrackerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PagesController::class, 'homePage'])->name('home');
Route::get('privacy-policy', [PagesController::class, 'privacyPolicyPage'])->name('privacy-policy');
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Auth routes
Route::middleware('redirect.if.authenticated')->group(function () {

    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');

    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');

    Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
});

// Pages routes
Route::get('language/{locale}', [TrackerController::class, 'setLanguage'])->name('language')->where('locale', '[a-z]{2}');

// The tracker: stage dates, short links, comparing versions, calendar, statistics, committees, Members and alerts.
Route::controller(TrackerController::class)
    ->middleware('api.available')
    ->group(function () {
        Route::get('bills/tracker', 'stageDates')->name('tracker');
        Route::get('bills/tracker.csv', 'stageDatesCsv')->name('tracker.export')->middleware('throttle:10,1');
        Route::get('bills/{year}/{code}-{number}', 'billByNumber')->name('bill-by-number')
            ->where(['year' => '[0-9]{4}', 'code' => '[A-Za-z]{1,10}', 'number' => '[0-9]{1,5}']);
        Route::get('bills/{slug}/compare', 'compare')->name('bill-compare')->where('slug', '[A-Za-z0-9-]+');
        Route::get('calendar', 'calendar')->name('calendar');
        Route::get('calendar.ics', 'calendarFeed')->name('calendar.feed')->middleware('throttle:30,1');
        Route::get('statistics', 'statistics')->name('statistics');
        Route::get('committees', 'committees')->name('committees');
        Route::get('committees/{id}', 'committee')->name('committee')->whereNumber('id');
        Route::get('members/{id}', 'member')->name('member')->whereNumber('id');
        Route::get('alerts/stop/{token}', 'stopAlert')->name('alerts.stop')->middleware('throttle:20,1');
        Route::middleware('auth')->group(function () {
            Route::get('alerts', 'alerts')->name('alerts');
            Route::post('alerts', 'saveAlert')->name('alerts.save')->middleware('throttle:20,1');
            Route::delete('alerts/{id}', 'deleteAlert')->name('alerts.delete')->whereNumber('id');
        });
    });

Route::controller(PagesController::class)
    ->middleware('api.available')
    ->group(function () {

        Route::get('bills', 'searchResults')->name('search');
        Route::get('bills/export.csv', 'exportBills')->name('bills.export')->middleware('throttle:10,1');
        Route::get('sponsor-bills', 'sponsorBills')->name('sponsor-bills');
        Route::get('contact-us', 'contactPage')->name('contact-us');
        Route::get('media', 'mediaPage')->name('media');
        Route::get('downloads', 'downloadsPage')->name('downloads');
        Route::get('about-us', 'aboutPage')->name('about-us');
        Route::get('downloads/{slug}', 'getDownloadBySlug')->name('get-download');
        Route::get('media/{slug}', 'getMediaBySlug')->name('get-media');
        Route::get('media/{slug}/image', 'mediaImage')->name('media-image')->middleware('throttle:120,1');
        Route::get('unfollow/{token}', 'unfollowFromEmail')->name('unfollow')->middleware('throttle:20,1');
        // e.g. /finance-bill-2026/versions/2.0: the Bill's slug and the version number, never a database id.
        Route::get('{slug}/versions/{number}', 'getBillVersion')->where('number', '[0-9]+(\\.[0-9]+)?')->name('bill-version');
        Route::get('/{slug}', 'getBillDetails')->name('get-bill-details');
    });

// API routes
Route::controller(APIController::class)
    ->middleware('api.available')
    ->group(function () {

        Route::post('get-wards', 'getWards')->name('get-wards');
        Route::post('submit-contact', 'submitContact')->name('submit-contact');
        Route::post('get-sub-counties', 'getSubCounties')->name('get-sub-counties');
        Route::post('get-parliamentary-house-terms', 'getParliamentaryHouseTerms')->name('get-parliamentary-house-terms');
        Route::post('get-parliamentary-term-sessions', 'getParliamentaryTermSessions')->name('get-parliamentary-term-sessions');

        // logged in routes
        Route::middleware('auth')->group(function () {
            Route::post('submit-bill-feedback', 'submitBillFeedback')->name('submit-bill-feedback');
            Route::post('{slug}/follow', 'followBill')->name('bill.follow')->middleware('throttle:30,1');
            Route::delete('{slug}/follow', 'unfollowBill')->name('bill.unfollow')->middleware('throttle:30,1');
            Route::put('update-bill-feedback/{id}', 'updateBillFeedback')->name('update-bill-feedback');
            Route::delete('delete-bill-feedback/{id}', 'deleteBillFeedback')->name('delete-bill-feedback');
        });
    });
