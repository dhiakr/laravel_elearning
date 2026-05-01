<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UsesDemoStudent;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use UsesDemoStudent;

    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->published, 404);

        $student = $this->demoStudent($request);

        Enrollment::query()->firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ], [
            'status' => 'active',
        ]);

        return redirect()
            ->route('courses.show', ['course' => $course->slug, 'user_id' => $student->id])
            ->with('success', 'Enrollment saved from Laravel against the shared database.');
    }
}
