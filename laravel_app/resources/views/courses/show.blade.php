@extends('layouts.app')

@section('content')
    <section class="panel">
        <span class="badge">{{ $course->level }}</span>
        <h1>{{ $course->title }}</h1>
        <p>{{ $course->description }}</p>
        <p class="muted">Student context: {{ $student->name }}. Add <code>?user_id=3</code> to test another seeded student.</p>

        @if ($isEnrolled)
            <div class="alert">This student is enrolled.</div>
        @else
            <form method="post" action="{{ route('courses.enroll', ['course' => $course, 'user_id' => $student->id]) }}">
                @csrf
                <button type="submit">Enroll with Laravel</button>
            </form>
        @endif
    </section>

    <h2>Lessons</h2>
    <div class="stack">
        @foreach ($course->lessons as $lesson)
            <article class="lesson">
                <div>
                    <h3>{{ $lesson->position }}. {{ $lesson->title }}</h3>
                    <p>{{ $lesson->content }}</p>
                    <p class="muted">{{ $lesson->duration_minutes }} minutes{{ $lesson->is_preview ? ' · Preview' : '' }}</p>
                </div>
                @if ($isEnrolled)
                    <form method="post" action="{{ route('lessons.progress', ['lesson' => $lesson, 'user_id' => $student->id]) }}">
                        @csrf
                        <button type="submit">{{ $completedLessons->has($lesson->id) ? 'Completed' : 'Mark done' }}</button>
                    </form>
                @endif
            </article>
        @endforeach
    </div>
@endsection
