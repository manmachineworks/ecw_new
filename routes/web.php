<?php

use App\Http\Controllers\Admin\Crm\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\Crm\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\Crm\FranchiseApplicationController as AdminFranchiseApplicationController;
use App\Http\Controllers\Admin\Crm\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\Crm\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController as AdminAuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SeoController as AdminSeoController;
use App\Models\Booking;
use App\Models\FranchiseApplication;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\FranchiseApplicationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index', [
        'homeBookingServices' => \App\Models\Service::query()->where('is_active', true)->orderBy('name')->get(),
        'homeBookingBranches' => \App\Models\Branch::query()->where('is_active', true)->orderBy('name')->get(),
    ]);
})->name('home');

Route::view('/about', 'about')->name('about');
Route::redirect('/about-us', '/about');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('contact.store');
Route::view('/faq', 'faq')->name('faq');
Route::view('/franchise', 'franchise')->name('franchise.page');

// Navigation Hierarchy & Sitemap Preview
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap.xml');
Route::view('/navigation', 'pages.navigation')->name('navigation.index');
Route::view('/sitemap', 'pages.navigation')->name('sitemap');

// Services - Car Wash & Cleaning
Route::view('/programs', 'pages.programs')->name('services.programs');
Route::view('/cleaning-process', 'pages.cleaning-process')->name('services.cleaning-process');
Route::view('/car-polishing', 'pages.car-polishing')->name('services.polishing');

// Services - Detailing & Ceramic Coating
Route::view('/car-detailing', 'pages.car-detailing')->name('services.detailing');
Route::view('/car-detailing-franchise', 'pages.car-detailing-franchise')->name('franchise.detailing');
Route::view('/ceramic-coating', 'pages.ceramic-coating')->name('services.ceramic');
Route::post('/ceramic-coating', [BookingController::class, 'store'])
    ->middleware('throttle:5,10')->name('services.ceramic.enquiry');
Route::view('/1-year-ceramic-coating', 'pages.ceramic-1-year')->name('services.ceramic.1yr');
Route::view('/2-year-ceramic-coating', 'pages.ceramic-2-year')->name('services.ceramic.2yr');
Route::view('/5-year-ceramic-coating', 'pages.ceramic-5-year')->name('services.ceramic.5yr');

// Services - Paint Protection Film (PPF)
Route::view('/paint-protection-film', 'pages.ppf')->name('services.ppf');
Route::view('/clear-ppf', 'pages.ppf-clear')->name('services.ppf.clear');
Route::view('/matteppf', 'pages.ppf-matte')->name('services.ppf.matte');
Route::view('/black-paint-protective-film', 'pages.ppf-black')->name('services.ppf.black');
Route::redirect('/colorppf', '/paint-protection-film')->name('services.ppf.color');
Route::view('/texture-ppf', 'pages.ppf-texture')->name('services.ppf.texture');
Route::view('/custom-fit-ppf', 'pages.ppf-custom-fit')->name('services.ppf.custom');
Route::view('/sunroofppf', 'pages.ppf-sunroof')->name('services.ppf.sunroof');

// Franchise Group
Route::view('/ecw-franchise-process', 'pages.franchise-process')->name('franchise.process');
Route::view('/propertyonrent', 'pages.property-on-rent')->name('property.rent');
Route::post('/propertyonrent', [\App\Http\Controllers\Frontend\PropertyEnquiryController::class, 'store'])
    ->middleware('throttle:5,10')->name('property.store');

// Outlets Locator
Route::redirect('/locateouroutlets', '/contact')->name('outlets.index');

// About Us Group
Route::view('/concept', 'pages.concept')->name('concept');
Route::view('/about-manmachine', 'pages.about-manmachine')->name('about-manmachine');
Route::view('/team', 'pages.team')->name('team');

// Blog Route
require __DIR__.'/blog.php';

// Legal Pages
Route::redirect('/terms-and-conditions', '/contact')->name('legal.terms');
Route::redirect('/privacy-policy', '/contact')->name('legal.privacy');
Route::redirect('/disclaimer', '/contact')->name('legal.disclaimer');

Route::get('/dashboard', function () {
    $user = auth()->user();

    return view('dashboard', [
        'bookings' => Booking::query()
            ->with(['service', 'branch'])
            ->whereHas('customer', function ($query) use ($user) {
                $query->where('email', $user->email)
                    ->orWhere('phone', $user->phone);
            })
            ->latest()
            ->take(10)
            ->get(),
        'franchiseApplications' => FranchiseApplication::query()
            ->where('email', $user->email)
            ->latest()
            ->take(5)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/franchise-apply', [FranchiseApplicationController::class, 'create'])->name('franchise.create');
Route::post('/franchise-apply', [FranchiseApplicationController::class, 'store'])->name('franchise.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::get('/property-enquiries', function () {
            abort_unless(auth()->user()->is_admin || auth()->user()->role === \App\Models\User::ROLE_ADMIN, 403);
            return view('admin.property-enquiries', ['enquiries' => \App\Models\PropertyEnquiry::latest()->paginate(20)]);
        })->name('property-enquiries');
        Route::get('/bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings', [AdminBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
        Route::post('/bookings/{booking}/notes', [AdminBookingController::class, 'storeNote'])->name('bookings.notes.store');
        Route::post('/bookings/{booking}/images', [AdminBookingController::class, 'storeImage'])->name('bookings.images.store');

        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
        Route::post('/customers/{customer}/notes', [AdminCustomerController::class, 'storeNote'])->name('customers.notes.store');

        Route::get('/franchise/export', [AdminFranchiseApplicationController::class, 'export'])->name('franchise.export');
        Route::get('/franchise', [AdminFranchiseApplicationController::class, 'index'])->name('franchise.index');
        Route::get('/franchise/{franchise}', [AdminFranchiseApplicationController::class, 'show'])->name('franchise.show');
        Route::patch('/franchise/{franchise}', [AdminFranchiseApplicationController::class, 'update'])->name('franchise.update');
        Route::post('/franchise/{franchise}/notes', [AdminFranchiseApplicationController::class, 'storeNote'])->name('franchise.notes.store');
        Route::post('/franchise/{franchise}/documents', [AdminFranchiseApplicationController::class, 'storeDocument'])->name('franchise.documents.store');
        Route::post('/franchise/{franchise}/communications', [AdminFranchiseApplicationController::class, 'storeCommunication'])->name('franchise.communications.store');

        Route::get('/tasks', [AdminTaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks', [AdminTaskController::class, 'store'])->name('tasks.store');
        Route::patch('/tasks/{task}', [AdminTaskController::class, 'update'])->name('tasks.update');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/services', [AdminSettingController::class, 'storeService'])->name('settings.services.store');
        Route::post('/settings/time-slots', [AdminSettingController::class, 'storeTimeSlot'])->name('settings.time-slots.store');
        Route::post('/settings/cities', [AdminSettingController::class, 'storeCity'])->name('settings.cities.store');
        Route::post('/settings/branches', [AdminSettingController::class, 'storeBranch'])->name('settings.branches.store');

        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [AdminPageController::class, 'create'])->name('pages.create');
        Route::post('/pages', [AdminPageController::class, 'store'])->name('pages.store');

        Route::get('/seo', [AdminSeoController::class, 'index'])->name('seo.index');
        Route::post('/seo/sync', [AdminSeoController::class, 'sync'])->name('seo.sync');
        Route::get('/seo/create', [AdminSeoController::class, 'create'])->name('seo.create');
        Route::post('/seo', [AdminSeoController::class, 'store'])->name('seo.store');
        Route::get('/seo/{seo}/edit', [AdminSeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo/{seo}', [AdminSeoController::class, 'update'])->name('seo.update');
        Route::delete('/seo/{seo}', [AdminSeoController::class, 'destroy'])->name('seo.destroy');

        Route::post('/logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});

Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
