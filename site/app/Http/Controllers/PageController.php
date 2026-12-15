<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $heroConfig = config('hero');
        $heroSlides = array_values(array_filter($heroConfig['slides'], function (array $slide): bool {
            if (empty($slide['enabled'])) {
                return false;
            }

            return file_exists(public_path('images/hero/' . $slide['slug'] . '-1920.webp'));
        }));

        return view('pages.home', [
            'school' => config('school'),
            'heroSlides' => $heroSlides,
            'heroAutoplayMs' => $heroConfig['autoplay_ms'] ?? 6000,
        ]);
    }

    public function fees(): View
    {
        return view('pages.fees', [
            'school' => config('school'),
        ]);
    }

    public function endorsement(): View
    {
        return view('pages.endorsement', [
            'school' => config('school'),
        ]);
    }

    public function fleet(): View
    {
        return view('pages.fleet', [
            'school' => config('school'),
            'fleet' => config('fleet'),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'school' => config('school'),
        ]);
    }

    public function sitemap(): Response
    {
        $base = rtrim(config('app.url'), '/');
        $urls = [
            $base . '/',
            $base . '/courses',
            $base . '/courses/class-a',
            $base . '/courses/class-b',
            $base . '/courses/class-c',
            $base . '/courses/class-d',
            $base . '/fees',
            $base . '/endorsement',
            $base . '/fleet',
            $base . '/enrol',
            $base . '/faq',
            $base . '/contact',
        ];

        return response()
            ->view('pages.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
