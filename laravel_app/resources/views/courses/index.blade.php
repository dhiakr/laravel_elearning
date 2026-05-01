@extends('layouts.app')

@section('content')
    <section class="hero">
        <div>
            <h1>Laravel Course Catalog</h1>
            <p>These pages are the first migration target. They read the same courses, lessons, enrollments, and progress created by the native PHP app.</p>
        </div>
        <a class="button" href="{{ route('dashboard') }}">Student dashboard</a>
    </section>

    <div class="grid">
        @foreach ($courses as $course)
            <article class="card">
                <span class="badge">{{ $course->level }}</span>
                <h2>{{ $course->title }}</h2>
                <p>{{ $course->description }}</p>
                <p class="muted">
                    {{ $course->lessons_count }} lessons ·
                    {{ $course->price_cents === 0 ? 'Free' : '$'.number_format($course->price_cents / 100, 2) }}
                </p>
                <a class="button secondary" href="{{ route('courses.show', $course) }}">Open</a>
            </article>
        @endforeach
    </div>
@endsection
