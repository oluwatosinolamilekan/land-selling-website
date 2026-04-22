<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LandController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/land-listings', [FrontendController::class, 'listings'])->name('listings');
Route::get('/land-listings/{land}', [FrontendController::class, 'listingShow'])->name('listings.show');
Route::get('/shortlist', [FrontendController::class, 'shortlist'])->name('shortlist');
Route::post('/shortlist/{land}', [FrontendController::class, 'addToShortlist'])->name('shortlist.add');
Route::delete('/shortlist/{land}', [FrontendController::class, 'removeFromShortlist'])->name('shortlist.remove');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/inquiry', [ContactController::class, 'store'])->name('inquiry.store');

Route::get('/api/states/{stateId}/districts', [LocationController::class, 'districts'])->name('api.districts');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::resource('lands', LandController::class)->except('show');
        Route::delete('land-images/{image}', [LandController::class, 'removeImage'])->name('lands.images.destroy');

        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::post('states', [SiteSettingController::class, 'storeState'])->name('states.store');
        Route::post('districts', [SiteSettingController::class, 'storeDistrict'])->name('districts.store');

        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    });
});
