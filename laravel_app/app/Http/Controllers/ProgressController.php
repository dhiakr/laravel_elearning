<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UsesDemoStudent;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    use UsesDemoStudent;

    public function toggle(Request $request, Lesson $lesson): RedirectResponse
    {
        $student = $this->demoStudent($request);
        $lesson->load('course');

        abort_unless(
            Enrollment::query()
                ->where('user_id', $student->id)
                ->where('course_id', $lesson->course_id)
                ->exists(),
            403
        );

        $progress = LessonProgress::query()->firstOrNew([
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        $progress->is_completed = !$progress->is_completed;
        $progress->completed_at = $progress->is_completed ? now() : null;
        $progress->save();

        return redirect()
            ->route('courses.show', ['course' => $lesson->course->slug, 'user_id' => $student->id])
            ->with('success', 'Progress updated from Laravel.');
    }
}
