<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\IDVerificationController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TestCalendarController;
use App\Http\Controllers\BookingDashboardController;

// Login Page Route
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Google OAuth Routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callbackGoogle']);

// Dashboard Route (Authenticated Users)
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware('auth')->name('dashboard');

// Logout Route
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

//test route for id verification page
Route::get('/id_verification', function () {
    return view('auth.id_verification');
})->middleware(['auth', 'not_verified'])->name('id_verification');

Route::post('/verify',[IDVerificationController::Class, 'ApiPrepAndCall'])->name('verifyID');

//  Help Center Routes
Route::get('/help-center', [FAQController::class, 'index'])->name('help.center');
Route::get('/help-center/create', [FAQController::class, 'create'])->name('help.center.create');
Route::post('/help-center', [FAQController::class, 'store'])->name('help.center.store');


/*//  Messaging routes
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
});
*/
use App\Http\Controllers\MessageController;

// List all conversations for the owner
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

// Show messages for a specific conversation
Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');

// Store a new message in a conversation
Route::post('/messages/{conversation}', [MessageController::class, 'store'])->name('messages.store');


Route::get('/test-messages', function () {
    // Simulate owner ID and fetch messages
    $ownerId = 1; // Replace with a valid owner ID
    $messages = App\Models\Message::with('client')->where('owner_id', $ownerId)->get();
    return view('messages.index', compact('messages'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/properties/create/info', [PropertyController::class, 'createInfo'])->name('properties.create.info');
    Route::post('/properties/create/info', [PropertyController::class, 'storeInfo'])->name('properties.store.info');

    Route::get('/properties/create/location', [PropertyController::class, 'createLocation'])->name('properties.create.location');
    Route::post('/properties/create/location', [PropertyController::class, 'storeLocation'])->name('properties.store.location');


    Route::get('/properties/create/pricing', [PropertyController::class, 'createPricing'])->name('properties.create.pricing');
    Route::post('/properties/create/pricing', [PropertyController::class, 'storePricing'])->name('properties.store.pricing');

    Route::delete('/properties/delete/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
});

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');


Route::middleware('auth')->group(function () {
    Route::get('/properties/{id}/calendar', [CalendarController::class, 'show'])->name('properties.calendar');
    Route::post('/properties/{id}/availability', [CalendarController::class, 'updateAvailability'])->name('properties.availability.update');
    Route::get('/properties/{id}/availability', [CalendarController::class, 'getAvailability'])->name('properties.availability');
});
Route::get('/properties/{id}/edit/info', [PropertyController::class, 'editInfo'])->name('properties.edit.info');
Route::post('/properties/{id}/edit/info', [PropertyController::class, 'updateInfo'])->name('properties.update.info');
Route::get('/properties/{id}/edit/location', [PropertyController::class, 'editLocation'])->name('properties.edit.location');
Route::post('/properties/{id}/edit/location', [PropertyController::class, 'updateLocation'])->name('properties.update.location');
Route::get('/properties/{id}/edit/images', [PropertyController::class, 'editImages'])->name('properties.edit.images');
Route::post('/properties/{id}/edit/images', [PropertyController::class, 'updateImages'])->name('properties.update.images');


// Protected by 'auth' middleware, as these actions should only be accessible to logged-in hosts
Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{id}/accept', [BookingController::class, 'accept'])->name('bookings.accept');
    Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::get('/bookings/dashboard', [BookingController::class, 'dashboard'])->name('bookings.dashboard');
    Route::post('/bookings/{id}/auto-approve', [BookingController::class, 'updateAutoApprove'])->name('bookings.update.auto_approve');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/properties/{property}/toggle-auto-approve', [BookingController::class, 'toggleAutoApprove'])->name('properties.toggleAutoApprove');
    
});

Route::middleware('auth')->group(function () {
    Route::get('/properties/{id}/edit/info', [PropertyController::class, 'editInfo'])->name('properties.edit.info');
    Route::post('/properties/{id}/edit/info', [PropertyController::class, 'updateInfo'])->name('properties.update.info');

    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
    Route::get('/properties/{id}/edit/location', [PropertyController::class, 'editLocation'])->name('properties.edit.location');
    Route::post('/properties/{id}/edit/location', [PropertyController::class, 'updateLocation'])->name('properties.update.location');
});


Route::get('/guide', function () {
    return view('guide');
});
