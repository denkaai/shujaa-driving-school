<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $heroConfig = config('hero');
    $heroSlides = array_values(array_filter($heroConfig['slides'], function (array $slide) {
        if (empty($slide['enabled'])) {
            return false;
        }

        return file_exists(public_path('images/hero/' . $slide['slug'] . '-1920.webp'));
    }));

    return view('home', [
        'school' => config('school'),
        'fleet' => config('fleet'),
        'heroSlides' => $heroSlides,
        'heroAutoplayMs' => $heroConfig['autoplay_ms'] ?? 6000,
    ]);
});
