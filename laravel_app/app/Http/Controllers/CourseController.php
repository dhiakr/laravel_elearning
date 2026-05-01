<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UsesDemoStudent;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    use UsesDemoStudent;

    public function index(): View
    {
        $courses = Course::query()
            ->published()
            ->with('instructor')
            ->withCount('lessons')
            ->latest()
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless($course->published, 404);

        $student = $this->demoStudent($request);
        $course->load(['instructor', 'lessons']);

        $isEnrolled = Enrollment::query()
            ->where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();

        $completedLessons = LessonProgress::query()
            ->where('user_id', $student->id)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->flip();

        return view('courses.show', compact('course', 'student', 'isEnrolled', 'completedLessons'));
    }
}
