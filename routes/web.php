<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\FlightController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\BoardingPassController;
use App\Http\Controllers\Customer\SeatSelectionController;
use App\Http\Controllers\Customer\AddonController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\ProfileController;
/*
|--------------------------------------------------------------------------
| Landing Pages (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
 return view('landingpage.home');
})->name('home');
Route::get('/flights', function () {
 return view('landingpage.flights');
})->name('flights.public');
Route::get('/seats', function () {
 return view('landingpage.seats');
})->name('seats.public');
Route::get('/addons', function () {
 return view('landingpage.addons');
})->name('addons.public');
Route::get('/terms', function () {
 return view('landingpage.terms');
})->name('terms');
Route::get('/contact', function () {
 return view('landingpage.contact');
})->name('contact');
/*
|--------------------------------------------------------------------------
| Auth Routes (Customer)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendReset'])->name('password.send');
/*
|--------------------------------------------------------------------------
| Auth Routes (Admin)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);
/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
 return redirect('/customer/dashboard');
});
/*
|--------------------------------------------------------------------------
| Customer Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware('customer')->prefix('customer')->name('customer.')->group(function () {
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
 Route::get('/flights', [FlightController::class, 'index'])->name('flights');
 Route::get('/flights/search', [FlightController::class, 'search'])->name('flights.search');
 Route::get('/airports', [FlightController::class, 'airports'])->name('airports');
 Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
 Route::get('/bookings/data', [BookingController::class, 'data'])->name('bookings.data');
 Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
 Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');
 Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
 Route::get('/boarding-passes', [BoardingPassController::class, 'index'])->name('boarding-passes');
 Route::get('/boarding-passes/data', [BoardingPassController::class, 'data'])->name('boarding-passes.data');
 Route::get('/boarding-passes/{id}', [BoardingPassController::class, 'show'])->name('boarding-passes.show');
 Route::get('/seat-selection', [SeatSelectionController::class, 'index'])->name('seat-selection');
 Route::get('/seat-selection/bookings', [SeatSelectionController::class, 'bookings'])->name('seat-selection.bookings');
 Route::get('/seat-selection/map', [SeatSelectionController::class, 'map'])->name('seat-selection.map');
 Route::post('/seat-selection/store', [SeatSelectionController::class, 'store'])->name('seat-selection.store');
 Route::get('/addons', [AddonController::class, 'index'])->name('addons');
 Route::get('/addons/bookings', [AddonController::class, 'bookings'])->name('addons.bookings');
 Route::get('/addons/list', [AddonController::class, 'list'])->name('addons.list');
 Route::get('/addons/my', [AddonController::class, 'myAddons'])->name('addons.my');
 Route::post('/addons/store', [AddonController::class, 'store'])->name('addons.store');
 Route::post('/addons/{id}/remove', [AddonController::class, 'remove'])->name('addons.remove');
 Route::get('/payments', [PaymentController::class, 'index'])->name('payments');
 Route::get('/payments/data', [PaymentController::class, 'data'])->name('payments.data');
 Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');
 Route::post('/payments/{id}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
 Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
 Route::get('/profile/data', [ProfileController::class, 'data'])->name('profile.data');
 Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
 Route::post('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
 Route::post('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
 Route::get('/settings', function () { return view('customer.settings'); })->name('settings');
 Route::get('/support', function () { return view('customer.support'); })->name('support');
 Route::get('/notifications', [\App\Http\Controllers\Customer\NotificationController::class, 'index'])->name('notifications');
 Route::post('/notifications/clear', [\App\Http\Controllers\Customer\NotificationController::class, 'clear'])->name('notifications.clear');
});
/*
|--------------------------------------------------------------------------
| Admin Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
 Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
 Route::get('/dashboard/stats', [\App\Http\Controllers\Admin\DashboardController::class, 'stats'])->name('dashboard.stats');
 // Airplanes
 Route::get('/airplanes', [\App\Http\Controllers\Admin\AirplaneController::class, 'index'])->name('airplanes');
 Route::get('/airplanes/data', [\App\Http\Controllers\Admin\AirplaneController::class, 'data'])->name('airplanes.data');
 Route::post('/airplanes/store', [\App\Http\Controllers\Admin\AirplaneController::class, 'store'])->name('airplanes.store');
 Route::post('/airplanes/{id}/update', [\App\Http\Controllers\Admin\AirplaneController::class, 'update'])->name('airplanes.update');
 Route::post('/airplanes/{id}/delete', [\App\Http\Controllers\Admin\AirplaneController::class, 'delete'])->name('airplanes.delete');
 // Airports
 Route::get('/airports', [\App\Http\Controllers\Admin\AirportController::class, 'index'])->name('airports');
 Route::get('/airports/data', [\App\Http\Controllers\Admin\AirportController::class, 'data'])->name('airports.data');
 Route::post('/airports/store', [\App\Http\Controllers\Admin\AirportController::class, 'store'])->name('airports.store');
 Route::post('/airports/{id}/update', [\App\Http\Controllers\Admin\AirportController::class, 'update'])->name('airports.update');
 Route::post('/airports/{id}/delete', [\App\Http\Controllers\Admin\AirportController::class, 'delete'])->name('airports.delete');
 // Flights
 Route::get('/flights', [\App\Http\Controllers\Admin\FlightController::class, 'index'])->name('flights');
 Route::get('/flights/data', [\App\Http\Controllers\Admin\FlightController::class, 'data'])->name('flights.data');
 Route::post('/flights/store', [\App\Http\Controllers\Admin\FlightController::class, 'store'])->name('flights.store');
 Route::post('/flights/{id}/update', [\App\Http\Controllers\Admin\FlightController::class, 'update'])->name('flights.update');
 Route::post('/flights/{id}/delete', [\App\Http\Controllers\Admin\FlightController::class, 'delete'])->name('flights.delete');
 // Seats
 Route::get('/seats', [\App\Http\Controllers\Admin\SeatController::class, 'index'])->name('seats');
 Route::get('/seats/data', [\App\Http\Controllers\Admin\SeatController::class, 'data'])->name('seats.data');
 Route::post('/seats/store', [\App\Http\Controllers\Admin\SeatController::class, 'store'])->name('seats.store');
 Route::post('/seats/{id}/update', [\App\Http\Controllers\Admin\SeatController::class, 'update'])->name('seats.update');
 Route::post('/seats/{id}/delete', [\App\Http\Controllers\Admin\SeatController::class, 'delete'])->name('seats.delete');
 // Bookings
 Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings');
 Route::get('/bookings/data', [\App\Http\Controllers\Admin\BookingController::class, 'data'])->name('bookings.data');
 Route::post('/bookings/{id}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
 Route::post('/bookings/{id}/delete', [\App\Http\Controllers\Admin\BookingController::class, 'delete'])->name('bookings.delete');
 // Boarding Passes
 Route::get('/boarding-passes', [\App\Http\Controllers\Admin\BoardingPassController::class, 'index'])->name('boarding-passes');
 Route::get('/boarding-passes/data', [\App\Http\Controllers\Admin\BoardingPassController::class, 'data'])->name('boarding-passes.data');
 Route::get('/boarding-passes/bookings', [\App\Http\Controllers\Admin\BoardingPassController::class, 'bookings'])->name('boarding-passes.bookings');
 Route::post('/boarding-passes/store', [\App\Http\Controllers\Admin\BoardingPassController::class, 'store'])->name('boarding-passes.store');
 Route::post('/boarding-passes/{id}/update', [\App\Http\Controllers\Admin\BoardingPassController::class, 'update'])->name('boarding-passes.update');
 Route::post('/boarding-passes/{id}/delete', [\App\Http\Controllers\Admin\BoardingPassController::class, 'delete'])->name('boarding-passes.delete');
 // Addons
 Route::get('/addons', [\App\Http\Controllers\Admin\AddonController::class, 'index'])->name('addons');
 Route::get('/addons/data', [\App\Http\Controllers\Admin\AddonController::class, 'data'])->name('addons.data');
 Route::post('/addons/store', [\App\Http\Controllers\Admin\AddonController::class, 'store'])->name('addons.store');
 Route::post('/addons/{id}/update', [\App\Http\Controllers\Admin\AddonController::class, 'update'])->name('addons.update');
 Route::post('/addons/{id}/delete', [\App\Http\Controllers\Admin\AddonController::class, 'delete'])->name('addons.delete');
 // Payments + Add-on Requests (addon routes FIRST before {id} wildcard)
 Route::get('/payments/addon-requests', [\App\Http\Controllers\Admin\PaymentController::class, 'addonRequests'])->name('payments.addon-requests');
 Route::post('/payments/addons/{id}/confirm', [\App\Http\Controllers\Admin\PaymentController::class, 'confirmAddon'])->name('payments.addon-confirm');
 Route::post('/payments/addons/{id}/reject', [\App\Http\Controllers\Admin\PaymentController::class, 'rejectAddon'])->name('payments.addon-reject');
 Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments');
 Route::get('/payments/data', [\App\Http\Controllers\Admin\PaymentController::class, 'data'])->name('payments.data');
 Route::post('/payments/{id}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateStatus'])->name('payments.status');
 // Users
 Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users');
 Route::get('/users/data', [\App\Http\Controllers\Admin\UserController::class, 'data'])->name('users.data');
 Route::post('/users/store', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
 Route::post('/users/{id}/update', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
 Route::post('/users/{id}/delete', [\App\Http\Controllers\Admin\UserController::class, 'delete'])->name('users.delete');
 // Activity Logs
 Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs');
 Route::get('/activity-logs/data', [\App\Http\Controllers\Admin\ActivityLogController::class, 'data'])->name('activity-logs.data');
 Route::post('/activity-logs/clear', [\App\Http\Controllers\Admin\ActivityLogController::class, 'clear'])->name('activity-logs.clear');
 // Profile
 Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
 Route::get('/profile/data', [\App\Http\Controllers\Admin\ProfileController::class, 'data'])->name('profile.data');
 Route::post('/profile/update', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
 Route::post('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'password'])->name('profile.password');
});