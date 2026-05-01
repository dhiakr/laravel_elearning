@extends('layouts.app')

@section('content')
    <h1>{{ $student->name }} Dashboard</h1>

    @if ($courses->isEmpty())
        <section class="panel">
            <p>No Laravel-visible enrollments yet.</p>
            <a class="button" href="{{ route('courses.index') }}">Browse courses</a>
        </section>
    @endif

    <div class="grid">
        @foreach ($courses as $course)
            @php
                $percent = $course->lessons_count > 0
                    ? (int) round(($course->completed_lessons_count / $course->lessons_count) * 100)
                    : 0;
            @endphp
            <article class="card">
                <h2>{{ $course->title }}</h2>
                <p class="muted">{{ $course->completed_lessons_count }} of {{ $course->lessons_count }} lessons complete</p>
                <div class="progress"><span style="width: {{ $percent }}%"></span></div>
                <p><strong>{{ $percent }}%</strong> complete</p>
                <a class="button secondary" href="{{ route('courses.show', ['course' => $course, 'user_id' => $student->id]) }}">Continue</a>
            </article>
        @endforeach
    </div>
@endsection
