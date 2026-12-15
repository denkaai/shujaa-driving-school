<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('pages.courses.index', [
            'school' => config('school'),
        ]);
    }

    public function show(string $slug): View
    {
        $school = config('school');
        $courses = $school['courses'];
        $currentIndex = null;

        foreach ($courses as $index => $course) {
            if ($course['slug'] === $slug) {
                $currentIndex = $index;
                break;
            }
        }

        abort_if($currentIndex === null, 404);

        $course = $courses[$currentIndex];
        $previousCourse = $currentIndex > 0 ? $courses[$currentIndex - 1] : null;
        $nextCourse = $currentIndex < count($courses) - 1 ? $courses[$currentIndex + 1] : null;

        return view('pages.courses.show', [
            'school' => $school,
            'course' => $course,
            'previousCourse' => $previousCourse,
            'nextCourse' => $nextCourse,
        ]);
    }
}
