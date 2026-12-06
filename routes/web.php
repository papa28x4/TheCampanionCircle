<?php

// use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnquiryController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('about', function () {
    return view('pages.about');
})->name('about');

Route::get('services', function () {
    return view('pages.services');
})->name('services');

Route::get('individual-companionship', function () {
    return view('pages.individual-companionship');
})->name('individual-companionship');

Route::get('activities', function () {
    return view('pages.activities');
})->name('activities');

Route::get('faqs', function () {
    return view('pages.faqs');
})->name('faqs');

Route::get('contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('families', function () {
    return view('pages.families');
})->name('families');

Route::get('cookies', function () {
    return view('pages.cookies');
})->name('cookies');

Route::get('privacy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('safeguarding', function () {
    return view('pages.safeguarding');
})->name('safeguarding');

Route::get('terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('accessibility', function () {
    return view('pages.accessibility');
})->name('accessibility');

Route::get('testimonials', function () {
    return view('pages.testimonials');
})->name('testimonials');

Route::get('volunteer', function () {
    return view('pages.volunteer');
})->name('volunteer');

Route::get('community', function () {
    return view('pages.community');
})->name('community');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')     // max 5 submissions per IP per minute
    ->name('enquiries.store');

// Route::get('/', [PagesController::class, 'index'])->name('home');

// Route::get('/about', [PagesController::class, 'about'])->name('about');

