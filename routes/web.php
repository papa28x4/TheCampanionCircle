<?php

// use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnquiryController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('pages.home');
});

Route::get('about', function () {
    return view('pages.about');
});

Route::get('services', function () {
    return view('pages.services');
});

Route::get('individual-companionship', function () {
    return view('pages.individual-companionship');
});

Route::get('activities', function () {
    return view('pages.activities');
});

Route::get('faqs', function () {
    return view('pages.faqs');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('families', function () {
    return view('pages.families');
});

Route::get('activities', function () {
    return view('pages.activities');
});

Route::get('cookies', function () {
    return view('pages.cookies');
});

Route::get('privacy', function () {
    return view('pages.privacy');
});

Route::get('safeguarding', function () {
    return view('pages.safeguarding');
});

Route::get('terms', function () {
    return view('pages.terms');
});

Route::get('accessibility', function () {
    return view('pages.accessibility');
});

Route::get('testimonials', function () {
    return view('pages.testimonials');
});


Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')     // max 5 submissions per IP per minute
    ->name('enquiries.store');

// Route::get('/', [PagesController::class, 'index'])->name('home');

// Route::get('/about', [PagesController::class, 'about'])->name('about');

