<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])
    ->where('slug', 'class-[a-d]')
    ->name('courses.show');

Route::get('/fees', [PageController::class, 'fees'])->name('fees');
Route::get('/endorsement', [PageController::class, 'endorsement'])->name('endorsement');
Route::get('/fleet', [PageController::class, 'fleet'])->name('fleet');
Route::get('/enrol', [EnquiryController::class, 'enrol'])->name('enrol');
Route::post('/enrol', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('enrol.submit');
Route::get('/enrol/thank-you', [EnquiryController::class, 'thankYou'])->name('enrol.thank-you');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [EnquiryController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
