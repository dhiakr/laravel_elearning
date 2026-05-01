<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UsesDemoStudent;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use UsesDemoStudent;

    public function __invoke(Request $request): View
    {
        $student = $this->demoStudent($request);

        $courses = Course::query()
            ->whereHas('enrollments', fn ($query) => $query->where('user_id', $student->id))
            ->withCount('lessons')
            ->withCount([
                'lessons as completed_lessons_count' => fn ($query) => $query->whereHas(
                    'progress',
                    fn ($progress) => $progress
                        ->where('user_id', $student->id)
                        ->where('is_completed', true)
                ),
            ])
            ->latest()
            ->get();

        return view('dashboard.index', compact('courses', 'student'));
    }
}
